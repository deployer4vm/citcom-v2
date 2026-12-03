<?php

namespace App\Repositories\Document;

use App\Facades\Master;
use App\Models\Document\Document;
use App\Models\Document\DocumentLang;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

trait DocumentTrait
{
    public function listDocument(
        array $filter,
        int $limit = 10,
        bool $withPaginate = true,
        array $orderBy = []
    ): mixed {
        if (!isset($filter['with'])) $filter['with'] = [];

        $this->autoResource['Document'] = Document::with($filter['with']);

        if (!empty($filter['q'])) {
            $filter['searchField'] = $this->autoResourceSearchField['Document'];
            $this->autoResource['Document'] = $this->autoResource['Document']
                ->where(function ($m) use ($filter) {
                    $m = $this->_searchString($m, $filter['q'], $filter['searchField'])
                        ->orWhereHas('langs', function ($m2) use ($filter) {
                            $m2->where('lang', config('cmsConfig.system.language.default'))
                                ->whereAny(['name', 'description'], 'LIKE', '%' . $filter['q'] . '%');
                        });
                });

            unset($filter['q']);
        }

        $return = $this->_list(
            $this->autoResource['Document'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['Document'] = Document::class;

        return $return;
    }

    public function getDocumentModel(int|array $where): mixed
    {
        $query = Document::query();

        if (isset($where['with']) && is_array($where['with'])) {
            $query->with($where['with']);
        }

        if (is_array($where)) {
            $result = $query->firstWhere($where);
        } else {
            $result = $query->findOrFail($where);
        }

        return $result;
    }

    public function createDocument(array $data): mixed
    {
        if ($this->setFieldDocument($data) == false) {
            return false;
        };

        $data['created_at'] = now()->format('Y-m-d H:i:s');
        $data['updated_at'] = now()->format('Y-m-d H:i:s');
        $data['position'] = Document::max('position') + 1;

        if (Auth::guard()->check()) {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            if ($user->hasRole('editor') && config('module.document.approval') == true) {
                $data['approved'] = 2;
            }
        }

        $data['created_by'] = Auth::user()['id'];

        DB::beginTransaction();
        try {
            $create = $this->_autoResourceCreate('createDocument', [$data]);

            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            $this->createDocument_SetLanguage($create['id'], $data);

            $getModel = $this->getDocumentModel($create['id']);

            // create
            $dataIndex['slug'] = $create['slug'];
            $dataIndex['module'] = 'document';
            $createIndexUrl = Master::createUrlAssociate($dataIndex, $getModel);
            if (!$createIndexUrl) {
                $this->error = Master::error();
                return false;
            }

            DB::commit();

            return $create;
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Document\DocumentTrait@createDocument : ' . $e);

            $this->error =  __('alert.text.create_failed', [
                'attribute' => __('document.name')
            ]) . ' : ' . $e->getMessage();

            return false;
        }
    }

    public function updateDocument(array $data, int|array $where): mixed
    {
        $oldDocument = $this->getDocument($where);
        if ($oldDocument == false) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('page.name')
            ]);
            return false;
        }

        if ($this->setFieldDocument($data) == false) {
            return false;
        };

        $data['updated_at'] = now()->format('Y-m-d H:i:s');

        if (Auth::guard()->check()) {
            $data['updated_by'] = Auth::user()['id'];
        }

        DB::beginTransaction();

        try {
            $update = $this->_autoResourceUpdate('updateDocument', [$where, $data]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            DocumentLang::where('document_id', $where)->delete();
            $this->createDocument_SetLanguage($where, $data);

            $getModel = $this->getDocumentModel($where);

            // update
            $updateIndexUrl = Master::updateUrlAssociate($getModel['indexUrl']['id'], $data['slug']);

            if (!$updateIndexUrl) {
                $this->error = Master::error();
                return false;
            }

            DB::commit();

            return $update;
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Document\DocumentTrait@updatePage : ' . $e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('page.name')
            ]) . ' : ' . $e->getMessage();

            return false;
        }
    }

    public function updateDocumentRecordHits(int|array $where): void
    {
        $document = $this->getDocumentModel($where);

        if (empty(Session::get('documentHits-' . $document['id']))) {
            Session::put('documentHits-' . $document['id'], $document['id']);
            $document->hits = ($document['hits'] + 1);
            $document->timestamps = false;
            $document->save();
        }
    }

    public function updateStatusDocument(string $field, int|array $where)
    {
        $document = $this->getDocumentModel($where);

        try {
            $value = !$document[$field];
            if ($field == 'approved') {
                $value = $document['approved'] == 1 ? 0 : 1;
            }

            $document->update([
                $field => $value,
                'updated_by' => Auth::guard()->check() ? Auth::user()['id'] : $document['updated_by'],
            ]);

            if ($field == 'publish') {
                $document->menus()->update([
                    'publish' => $document['publish']
                ]);
                $document->widgets()->update([
                    'publish' => $document['publish']
                ]);
            }

            return $document;
        } catch (Exception $e) {
            Log::error('app\Repositories\Document\DocumentTrait@statusDocument : ' . $e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('page.name')
            ]);

            return false;
        }
    }

    public function updateDocumentResetPosition(): bool
    {
        $documents = Document::orderBy('position', 'asc')->get();
        $position = 1;

        foreach ($documents as $document) {
            $document->update([
                'position' => $position
            ]);

            $position++;
        }

        return true;
    }

    public function updateDocumentPosition($where, string $position = 'up')
    {
        $oldDocument = $this->getDocumentModel($where);

        if ($oldDocument == false) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('page.name')
            ]);
            return false;
        }

        DB::beginTransaction();

        try {
            $documents = Document::orderBy('position', 'asc')->get();
            $position = 1;

            foreach ($documents as $document) {
                if ($position == $oldDocument['position']) {
                    if ($position == 1 && $position == $documents->count()) {
                        break;
                    }

                    if ($position == 1 && $position < $documents->count()) {
                        $position = 2;
                    }

                    if ($position > 1 && $position < $documents->count()) {
                        $position = $position + ($position == 2 ? -1 : 1);
                    }

                    if ($position == $documents->count()) {
                        $position = $position - 1;
                    }

                    $document->update([
                        'position' => $position
                    ]);
                }

                $position++;
            }

            $oldDocument->update([
                'position' => $position
            ]);

            DB::commit();

            return true;
        } catch (\Throwable $th) {
            DB::rollBack();

            Log::error('app\Repositories\Document\DocumentTrait@updateDocumentPosition : ' . $th);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('page.name')
            ]);

            return false;
        }
    }

    public function forceDeleteDocument(int|array $where): bool
    {
        $oldDocument = Document::withTrashed()->firstWhere($where);
        if (!$oldDocument) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('page.name')
            ]);
            return false;
        }

        try {

            if ($oldDocument['locked'] || $oldDocument->files()->count() > 0) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('page.name')
                ]);
                return false;
            }

            $oldDocument->langs()->delete();
            $oldDocument->menus()->forceDelete();
            $oldDocument->widgets()->forceDelete();
            $oldDocument->indexUrl()->forceDelete();
            $oldDocument->forceDelete();

            return true;
        } catch (Exception $e) {
            Log::error('app\Repositories\Document\DocumentTrait@forceDeleteDocument : ' . $e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('page.name')
            ]);

            return false;
        }
    }

    private function setFieldDocument(array &$data): bool
    {
        if (isset($data['slug'])) {
            $data['slug'] = str()->slug(strip_tags($data['slug']));
        }

        if (isset($data['roles']) && count($data['roles']) > 0) {
            $data['roles'] = $data['roles'];
        } else {
            $data['roles'] = null;
        }

        if (isset($data['cover'])) {
            $data['cover'] = [
                'filepath' => str()->replace(url('/storage'), '', $data['cover']['file']) ?? null,
                'title' => $data['cover']['title'] ?? null,
                'alt' => $data['cover']['alt'] ?? null,
            ];
        }

        if (isset($data['banner'])) {
            $data['banner'] = [
                'filepath' => str()->replace(url('/storage'), '', $data['banner']['file']) ?? null,
                'title' => $data['banner']['title'] ?? null,
                'alt' => $data['banner']['alt'] ?? null,
            ];
        }

        $data['multiple_lang'] = isset($data['multiple_lang']) ? (bool) $data['multiple_lang'] : false;
        $data['publish'] = isset($data['publish']) ? (bool) $data['publish'] : false;
        $data['public'] = isset($data['public']) ? (bool) $data['public'] : false;
        $data['locked'] = isset($data['locked']) ? (bool) $data['locked'] : false;
        $data['detail'] = isset($data['detail']) ? (bool) $data['detail'] : false;

        $data['config'] = [
            'show_description' => isset($data['config_show_description'])
                ? (bool)$data['config_show_description']
                : false,
            'show_cover' => isset($data['config_show_cover'])
                ? (bool)$data['config_show_cover']
                : false,
            'show_banner' => isset($data['config_show_banner'])
                ? (bool)$data['config_show_banner']
                : false,
            'paginate_file' => isset($data['config_paginate_file'])
                ? (bool)$data['config_paginate_file']
                : false,
            'show_custom_field' => isset($data['config_show_custom_field'])
                ? (bool)$data['config_show_custom_field']
                : false,
            'file_selected' => isset($data['config_file_selected'])
                ? (bool)$data['config_file_selected']
                : false,
            'file_limit' => $data['config_file_limit'],
            'file_order_by' => $data['config_file_order_by'],
            'file_order_type' => $data['config_file_order_type'] ?? 'asc',
        ];

        $data['template_id'] = $data['template_id'] ?? null;

        if (isset($data['cf_name'])) {
            $customField = [];
            foreach ($data['cf_name'] as $key => $value) {
                $customField[$value] = $data['cf_value'][$key];
            }

            $data['custom_fields'] = $customField;
        } else {
            $data['custom_fields'] = null;
        }

        if (Auth::user()->hasRole('webdev|super') && isset($data['af_name'])) {
            $addonField = [];
            foreach ($data['af_name'] as $key => $value) {
                $addonField[$key] = [
                    'name' => $value,
                    'type' => $data['af_type'][$key],
                    'value' => $data['af_value'][$key],
                ];
            }

            $data['addon_fields'] = $addonField;
        }

        return true;
    }

    private function createDocument_SetLanguage(int $documentId, array $input = []): void
    {
        foreach ($this->listLanguage($input['multiple_lang']) as $key => $value) {
            DocumentLang::create([
                'document_id' => $documentId,
                'lang' => $key,
                'name' => $input['name_' . $key],
                'description' => $input['description_' . $key],
            ]);
        }
    }
}
