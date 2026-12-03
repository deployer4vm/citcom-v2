<?php

namespace App\Repositories\Document;

use App\Facades\Master;
use App\Models\Document\DocumentFile;
use App\Models\Document\DocumentFileLang;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

trait DocumentFileTrait
{
    public function listDocumentFile(
        array $filter,
        int $limit = 10,
        bool $withPaginate = true,
        array $orderBy = []
    ): mixed {
        if (!isset($filter['with'])) $filter['with'] = [];

        $this->autoResource['DocumentFile'] = DocumentFile::with($filter['with']);

        if (!empty($filter['q'])) {
            $filter['searchField'] = $this->autoResourceSearchField['DocumentFile'];
            $this->autoResource['DocumentFile'] = $this->autoResource['DocumentFile']
                ->where(function ($m) use ($filter) {
                    $m = $this->_searchString($m, $filter['q'], $filter['searchField'])
                        ->orWhereHas('langs', function ($m2) use ($filter) {
                            $m2->where('lang', config('cmsConfig.system.language.default'))
                                ->whereAny(['title', 'description'], 'LIKE', '%' . $filter['q'] . '%');
                        });
                });

            unset($filter['q']);
        }

        $return = $this->_list(
            $this->autoResource['DocumentFile'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['DocumentFile'] = DocumentFile::class;

        return $return;
    }

    public function getDocumentFileModel(int|array $where): DocumentFile
    {
        $query = DocumentFile::query();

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

    public function createDocumentFile(array $data): mixed
    {
        $data['document_id'] = $data['document_id'];

        if (!isset($data['type'])) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('document.file.column_name.type')
            ]);
            return false;
        }

        if ($data['type'] == '0') {
            $file = $data['file_document'];
            $fileName = $file->getClientOriginalName();
            if (file_exists(storage_path('app/public/document/' . $data['document_id'] . '/' . $fileName))) {
                $fileName = str()->random(3) . '-' . $file->getClientOriginalName();
            }

            Storage::put(
                config('cmsConfig.system.file.document.path') . $data['document_id'] . '/' . $fileName,
                file_get_contents($file)
            );

            $data['file'] = $fileName;
        } else if ($data['type'] == '1') {
            $data['file'] = str()->replace(url('/storage'), '', $data['filemanager']);
        } else if ($data['type'] == '2') {
            $data['file'] = $data['file_url'];
        }

        if ($this->setFieldFile($data) == false) {
            return false;
        }

        DB::beginTransaction();
        try {
            $data['position'] = DocumentFile::where('document_id', $data['document_id'])->max('position') + 1;

            if (Auth::guard()->check()) {
                $cfgApproval = config('cmsConfig.module.document.approval.file');
                if ($cfgApproval['active'] && Auth::user()->hasRole($cfgApproval['role'])) {
                    $input['approval'] = 2;
                }
            }
            $data['created_by'] = Auth::user()['id'];

            $create = $this->_autoResourceCreate('createDocumentFile', [$data]);

            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            $this->createDocumentFileSetLanguage($create['id'], $data);

            DB::commit();

            return $create;
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Document\DocumentFileTrait@createDocumentFile : ' . $e);

            $this->error =  __('alert.text.create_failed', [
                'attribute' => __('document.name')
            ]) . ' : ' . $e->getMessage();

            return false;
        }
    }

    public function updateDocumentFile(array $data, int|array $where): mixed
    {
        $oldDocumentFile = $this->getDocumentFile($where);
        $data['document_id'] = $oldDocumentFile['document_id'];

        if ($oldDocumentFile['type'] == '0' && isset($data['file_document'])) {
            $file = $data['file_document'];
            $fileName = $file->getClientOriginalName();
            if (file_exists(storage_path('app/public/document/' . $oldDocumentFile['document_id'] . '/' . $fileName))) {
                $fileName = str()->random(3) . '-' . $file->getClientOriginalName();
            }

            Storage::delete(config('cmsConfig.system.file.document.path') . $oldDocumentFile['document_id'] .
                '/' . $data['old_file']);

            Storage::put(
                config('cmsConfig.system.file.document.path') . $oldDocumentFile['document_id'] . '/' . $fileName,
                file_get_contents($file)
            );

            $oldDocumentFile['file'] = $fileName;
        }

        if ($oldDocumentFile['type'] == '1') {
            $oldDocumentFile['file'] = str()->replace(url('/storage'), '', $data['filemanager']);
        }

        if ($oldDocumentFile['type'] == '2') {
            $oldDocumentFile['file'] = $data['file_url'];
        }

        $this->setFieldFile($data, $oldDocumentFile);
        if (Auth::guard()->check()) {
            $oldDocumentFile['updated_by'] = Auth::user()['id'];
        }

        DB::beginTransaction();
        try {
            $update = $this->_autoResourceUpdate('updateDocumentFile', [$where, $data]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            DocumentFileLang::where('document_file_id', $oldDocumentFile['id'])->delete();
            $this->createDocumentFileSetLanguage($oldDocumentFile['id'], $data);

            DB::commit();

            return $update;
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Document\DocumentFileTrait@updateDocumentFile : ' . $e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('document.name')
            ]) . ' : ' . $e->getMessage();

            return false;
        }
    }

    public function updateStatusDocumentFile(string $field, int|array $where)
    {
        $document = $this->getDocumentFileModel($where);

        try {
            $value = !$document[$field];
            if ($field == 'approved') {
                $value = $document['approved'] == 1 ? 0 : 1;
            }

            $document->update([
                $field => $value,
                'updated_by' => Auth::guard()->check() ? Auth::user()['id'] : $document['updated_by'],
            ]);

            return $document;
        } catch (Exception $e) {
            Log::error('app\Repositories\Document\DocumentTrait@statusDocument : ' . $e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('document.file.column_name.file')
            ]);

            return false;
        }
    }

    public function updateDocumentFileResetPosition(int $documentId): bool
    {
        $documents = DocumentFile::where('document_id', $documentId)
            ->orderBy('position', 'asc')
            ->get();
        $position = 1;

        foreach ($documents as $document) {
            $document->update([
                'position' => $position
            ]);

            $position++;
        }

        return true;
    }

    public function updateDocumentFilePosition($where, string $position = 'up')
    {
        $oldDocument = $this->getDocumentFileModel($where);

        if ($oldDocument == false) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('document.file.column_name.file')
            ]);
            return false;
        }

        DB::beginTransaction();

        try {
            $documents = DocumentFile::orderBy('position', 'asc')->get();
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

            Log::error('app\Repositories\Document\DocumentFileTrait@updateDocumentFilePosition : ' . $th);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('document.file.column_name.file')
            ]);

            return false;
        }
    }

    public function updateDocumentFilePositionDrag($where, int $position)
    {
        $oldDocumentFile = $this->getDocumentFileModel($where);
        if (!$oldDocumentFile) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('document.file.name')
            ]);
            return false;
        }

        try {

            $oldDocumentFile->position = $position;
            if (Auth::guard()->check()) {
                $oldDocumentFile->updated_by = Auth::user()['id'];
            }
            $oldDocumentFile->save();

            return $oldDocumentFile;

        } catch (Exception $e) {

            Log::error('app\Repositories\Document\DocumentFileTrait updateDocumentFilePositionDrag() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('document.file.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    public function forceDeleteDocumentFile(int|array $where): bool
    {
        $oldDocument = DocumentFile::withTrashed()->firstWhere($where);
        if (!$oldDocument) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('document.file.column_name.file')
            ]);
            return false;
        }

        try {

            if ($oldDocument['locked']) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('document.file.column_name.file')
                ]);
                return false;
            }

            $oldDocument->langs()->delete();
            $oldDocument->forceDelete();

            return true;
        } catch (Exception $e) {
            Log::error('app\Repositories\Document\DocumentFileTrait@forceDeleteDocument : ' . $e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('document.file.column_name.file')
            ]);

            return false;
        }
    }

    public function checkRoleDocumentFile(int|array $where, $role)
    {
        $query = DocumentFile::query();

        $query->where($where);
        $query->whereJsonContains('roles', $role);

        $result = $query->count();

        return $result;
    }

    public function recordDownload(int|array $where)
    {
        $file = $this->getDocumentFileModel($where);

        if (empty(Session::get('documentDownload-'.$file['id']))) {
            Session::put('documentDownload-'.$file['id'], $file['id']);
            $file->download = ($file->download+1);
            $file->timestamps = false;
            $file->save();
        }

        return $file;
    }

    private function createDocumentFileSetLanguage(int $documentId, array $input = []): void
    {
        foreach ($this->listLanguage($input['multiple_lang']) as $key => $value) {
            DocumentFileLang::create([
                'document_file_id' => $documentId,
                'lang' => $key,
                'title' => $input['title_'.$key],
                'description' => $input['description_'.$key],
            ]);
        }
    }

    private function setFieldFile(array &$data): mixed
    {
        if (isset($data['cover'])) {
            $data['cover'] = [
                'filepath' => str()->replace(url('/storage'), '', $data['cover']['file']) ?? null,
                'title' => $data['cover']['title'] ?? null,
                'alt' => $data['cover']['alt'] ?? null,
            ];
        }
        $data['multiple_lang'] = isset($data['multiple_lang']) ? (bool) $data['multiple_lang'] : false;
        $data['publish'] = isset($data['publish']) ? (bool) $data['publish'] : false;
        $data['public'] = isset($data['public']) ? (bool) $data['public'] : false;
        $data['locked'] = isset($data['locked']) ? (bool) $data['locked'] : false;
        $data['config'] = [
            'show_title' => isset($data['config']['show_title'])
                ? (bool) $data['config']['show_title']
                : false,
            'show_description' => isset($data['config']['show_description'])
                ? (bool) $data['config']['show_description']
                : false,
            'show_cover' => isset($data['config']['show_cover'])
                ? (bool) $data['config']['show_cover']
                : false,
            'show_custom_field' => isset($data['config']['show_custom_field'])
                ? (bool) $data['config']['show_custom_field']
                : false,
        ];

        if (isset($data['cf_name'])) {
            $customField = [];
            foreach ($data['cf_name'] as $key => $value) {
                $customField[$value] = $data['cf_value'][$key];
            }

            $data['custom_fields'] = $customField;
        } else {
            $data['custom_fields'] = null;
        }

        if (isset($data['document_id'])) {
            $document = $this->getDocument($data['document_id']);
            if ($document['addon_fields']) {
                $addonField = null;
                foreach ($document['addon_fields'] as $key => $value) {
                    if (isset($data['af_'.$value['name']])) {
                        if ($value['type'] == 'checkbox') {
                            $addonField[$value['name']] = $data['af_'.$value['name']];
                        } else {
                            $addonField[$value['name']] = str()->replace('"', '', $data['af_'.$value['name']]);
                        }
                    }
                }

                $data['addon_fields'] = $addonField;
            }
        }

        return $data;
    }
}
