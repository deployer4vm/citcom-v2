<?php

namespace App\Repositories\Inquiry;

use App\Base\BaseRepository;
use App\Facades\Master;
use App\Models\Inquiry\Inquiry as MInquiry;
use App\Models\Inquiry\InquiryField;
use App\Models\Inquiry\InquiryForm;
use App\Models\Inquiry\InquiryLang;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class Inquiry extends BaseRepository implements \App\Contracts\Inquiry
{
    use FieldTrait;

    protected $autoResource = [
        'Inquiry' => MInquiry::class,
        'Field' => InquiryField::class,
        'Form' => InquiryForm::class,
    ];

    protected $autoResourceSearchField = [
        'Inquiry' => ['slug'],
        'Field' => ['name'],
        'Media' => ['fields'],
    ];

    /**
     * List
     * 
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     */
    public function listInquiry(
        array $filter, 
        int $limit = 10, 
        bool $withPaginate = true, 
        array $orderBy = []
    )
    {
        if (!isset($filter['with'])) $filter['with'] = [];

        $this->autoResource['Inquiry'] = MInquiry::with($filter['with']);

        if (!empty($filter['q'])) {
            $filter['searchField'] = $this->autoResourceSearchField['Inquiry'];
            $this->autoResource['Inquiry'] = $this->autoResource['Inquiry']
                ->where(function ($m) use ($filter) {
                    $m = $this->_searchString($m, $filter['q'], $filter['searchField']);
                    $m = $m->orWhereHas('langs',function($m2) use ($filter) {
                        $m2->where('lang', config('cmsConfig.system.language.default'))
                            ->whereAny(['name', 'body', 'after_body'], 'LIKE', '%'.$filter['q'].'%');
                    });
                });

            unset($filter['q']);
        }
        
        $return = $this->_list(
            $this->autoResource['Inquiry'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['Inquiry'] = MInquiry::class;

        return $return;
    }

    /**
     * Get Model
     * 
     * @param int|array $where
     * 
     * @return mixed
     */
    public function getInquiryModel($where)
    {
        $query = MInquiry::query();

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

    /**
     * Create
     * 
     * @param array $input
     * 
     * @return bool|array
     */
    public function createInquiry(array $input = [])
    {
        // validation
        if ($this->createInquiry_Validate($input) == false)
            return false;

        // check approval
        $cfgApproval = config('cmsConfig.module.inquiry.approval');
        if ($cfgApproval['active'] && Auth::user()->hasRole($cfgApproval['role'])) {
            $input['approval'] = 2;
        }

        $setPath = 'MainCms/resources/views/web/inquiries/';
        $templateName = $input['slug'].'.blade.php';
        if (!file_exists(app_path($setPath.$templateName))) {
            File::copy(app_path($setPath.'detail.blade.php'), 
                app_path($setPath.$templateName));
        }
        
        DB::beginTransaction();

        try {

            $position = MInquiry::max('position')+1;
            $input['position'] = $position;
            
            $create = $this->_autoResourceCreate('createInquiry', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            $this->createInquiry_SetLanguage($create['id'], $input);

            // get model
            $getModel = $this->getInquiryModel(['id' => $create['id']]);
            
            // create index
            $dataIndex['slug'] = $create['slug'];
            $dataIndex['module'] = 'inquiry';
            $createIndeUrl = Master::createUrlAssociate($dataIndex, $getModel);
            if (!$createIndeUrl) {
                $this->error = Master::error();
                return false;
            }

            DB::commit();
            return $create;
            
        } catch (Exception $e) {
            DB::rollBack();

            if (file_exists(app_path($setPath.$templateName))) {
                File::delete(app_path($setPath.$templateName));
            }

            Log::error('app\Repositories\Inquiry\Inquiry createInquiry() : '.$e);

            $this->error =  __('alert.text.create_failed', [
                'attribute' => __('inquiry.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

        /**
         * Validate
         * 
         * @param array $input
         * 
         * @return bool
         */
        private function createInquiry_Validate(&$input): bool
        {
            if (isset($input['slug'])) {
                $input['slug'] = Str::slug(strip_tags($input['slug']));
            }

            if (isset($input['cover'])) {
                $input['cover'] = [
                    'filepath' => Str::replace(url('/storage'), '', $input['cover']['file']) ?? null,
                    'title' => $input['cover']['title'] ?? null,
                    'alt' => $input['cover']['alt'] ?? null,        
                ];
            }

            if (isset($input['banner'])) {
                $input['banner'] = [
                    'filepath' => Str::replace(url('/storage'), '', $input['banner']['file']) ?? null,
                    'title' => $input['banner']['title'] ?? null,
                    'alt' => $input['banner']['alt'] ?? null,        
                ];
            }

            if ($input['email']) {
                $input['email'] = explode(',', $input['email']);
            }

            $input['config'] = [
                'show_body' => isset($input['config']['show_body']) ? $input['config']['show_body'] : 0,
                'show_after_body' => isset($input['config']['show_after_body']) ? $input['config']['show_after_body'] : 0,
                'show_cover' => isset($input['config']['show_cover']) ? $input['config']['show_cover'] : 0,
                'show_banner' => isset($input['config']['show_banner']) ? $input['config']['show_banner'] : 0,
                'show_map' => isset($input['config']['show_map']) ? $input['config']['show_map'] : 0,
                'googlemap_key' => isset($input['config']['googlemap_key']) ? $input['config']['show_map'] : null,
                'map_longitude' => isset($input['config']['map_longitude']) ? $input['config']['map_longitude'] : null,
                'map_latitude' => isset($input['config']['map_latitude']) ? $input['config']['map_latitude'] : null,
                'show_form' => isset($input['config']['show_form']) ? $input['config']['show_form'] : 0,
                'form_validation_recaptcha' => isset($input['config']['form_validation_recaptcha']) ? $input['config']['form_validation_recaptcha'] : 0,
                'lock_form' => isset($input['config']['lock_form']) ? $input['config']['lock_form'] : 0,
                'lock_form_minute' => isset($input['config']['lock_form_minute']) ? $input['config']['lock_form_minute'] : 120,
                'send_mail_sender' => isset($input['config']['send_mail_sender']) ? $input['config']['send_mail_sender'] : 0,
                'show_custom_field' => isset($input['config']['show_custom_field']) ? $input['config']['show_custom_field'] : 0,
            ];

            if (isset($input['cf_name'])) {
                $customField = [];
                foreach ($input['cf_name'] as $key => $value) {
                    $customField[$value] = $input['cf_value'][$key];
                }
    
                $input['custom_fields'] = $customField;
            }

            return true;
        }

        /**
         * Set Language
         * 
         * @param int $inquiryId
         * @param array $input
         * 
         * @return void
         */
        private function createInquiry_SetLanguage(int $inquiryId, array $input = []): void
        {
            foreach ($this->listLanguage($input['multiple_lang']) as $key => $value) {
                InquiryLang::create([
                    'inquiry_id' => $inquiryId,
                    'lang' => $key,
                    'name' => $input['name_'.$key],
                    'body' => $input['body_'.$key],
                    'after_body' => $input['after_body_'.$key],
                ]);
            }
        }

    /**
     * Update
     * 
     * @param int|array $where
     * @param array $input
     * 
     * @return bool|array
     */
    public function updateInquiry($where, array $input)
    {
        $oldInquiry = $this->getInquiry($where);
        if (!$oldInquiry) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('inquiry.name')
            ]);
            return false;
        }

         // validation
        if ($this->createInquiry_Validate($input) == false)
            return false;

        DB::beginTransaction();

        try {

            if ($input['slug'] != $oldInquiry['slug']) {
                $setPath = 'MainCms/resources/views/web/inquiries/';
                $templateName = $input['slug'].'.blade.php';
                if (!file_exists(app_path($setPath.$templateName))) {
                    File::copy(app_path($setPath.'detail.blade.php'), 
                        app_path($setPath.$templateName));
    
                    File::delete(app_path($setPath.$oldInquiry['slug'].'.blade.php'));
                }
            }
            
            $update = $this->_autoResourceUpdate('updateInquiry', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            InquiryLang::where('inquiry_id', $oldInquiry['id'])->delete();
            $this->createInquiry_SetLanguage($oldInquiry['id'], $input);

            // get model
            $getModel = $this->getInquiryModel(['id' => $oldInquiry['id']]);
            
            // create index
            $updateIndexUrl = Master::updateUrlAssociate($getModel['indexUrl']['id'], $input['slug']);
            if (!$updateIndexUrl) {
                $this->error = Master::error();
                return false;
            }

            DB::commit();
            return $this->getInquiry($where);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Inquiry\Inquiry updateInquiry() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('inquiry.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Update Only
     * 
     * @param int|array $where
     * @param array $input
     * 
     * @return bool|array
     */
    public function updateInquiry_Only($where, array $input)
    {
        $oldInquiry = $this->getInquiry($where);
        if (!$oldInquiry) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('inquiry.name')
            ]);
            return false;
        }

        try {

            $update = $this->_autoResourceUpdate('updateInquiry', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }
            
            return $this->getInquiry($where);

        } catch (Exception $e) {

            Log::error('app\Repositories\Inquiry\Inquiry updateInquiry_Only() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('inquiry.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Update Position Drag
     * 
     * @param int|array $where
     * @param int $position
     * 
     * @return bool|array|object
     */
    public function updateInquiry_PositionDrag($where, int $position)
    {
        $oldInquiry = $this->getInquiryModel($where);
        if (!$oldInquiry) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('inquiry.name')
            ]);
            return false;
        }

        try {
            
            $oldInquiry->position = $position;
            if (Auth::guard()->check()) {
                $oldInquiry->updated_by = Auth::user()['id'];
            }
            $oldInquiry->save();

            return $oldInquiry;
            
        } catch (Exception $e) {

            Log::error('app\Repositories\Inquiry\Inquiry updateInquiry_PositionDrag() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('inquiry.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Reset Position
     * 
     * @return bool
     */
    public function updateInquiry_ResetPosition(): bool
    {
        try {
            
           $inquiries = MInquiry::all();
           foreach ($inquiries as $key => $value) {
                $position = ($key+1);
                $value->update([
                    'position' => $position
                ]);
           }

           return true;
            
        } catch (Exception $e) {

            Log::error('app\Repositories\Inquiry\Inquiry updateInquiry_ResetPosition() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('inquiry.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }
    
    /**
     * Update Position
     * 
     * @param int|array $where
     * @param array $input
     * 
     * @return bool|array|object
     */
    public function updateInquiry_Position($where, int $position)
    {
        $oldInquiry = $this->getInquiryModel($where);
        if (!$oldInquiry) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('inquiry.name')
            ]);
            return false;
        }

        try {
            
            if ($position >= 1) {
                
                MInquiry::where('position', $position)
                    ->update([
                        'position' => $oldInquiry['position'],
                    ]);
    
                $oldInquiry->position = $position;
                if (Auth::guard()->check()) {
                    $oldInquiry->updated_by = Auth::user()['id'];
                }
                $oldInquiry->save();

                return $oldInquiry;
                
            } else {
                $this->error =  __('alert.text.update_failed', [
                    'attribute' => __('inquiry.name')
                ]);
                return false;
            }
            
        } catch (Exception $e) {

            Log::error('app\Repositories\Inquiry\Inquiry updateInquiry_Position() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('inquiry.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Record Hits
     * 
     * @param int|array $where
     * 
     * @return void
     */
    public function updateInquiry_recordHits($where): void
    {
        $inquiry = $this->getInquiryModel($where);

        if (empty(Session::get('inquiryHits-'.$inquiry['id']))) {
            Session::put('inquiryHits-'.$inquiry['id'], $inquiry['id']);
            $inquiry->hits = ($inquiry['hits']+1);
            $inquiry->timestamps = false;
            $inquiry->save();
        }
    }

    /**
     * Force Delete
     * 
     * @param int|array $where
     * 
     * @return bool
     */
    public function forceDeleteInquiry($where): bool
    {
        $oldInquiry = MInquiry::withTrashed()->firstWhere($where);
        if (!$oldInquiry) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('inquiry.name')
            ]);
            return false;
        }

        try {

            if ($oldInquiry['locked'] || $oldInquiry->fields()->count() > 0 || $oldInquiry->forms()->count() > 0) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('inquiry.name')
                ]);
                return false;
            }
            
            $oldInquiry->langs()->delete();
            $oldInquiry->menu()->forceDelete();
            $oldInquiry->widgets()->forceDelete();
            $oldInquiry->indexUrl()->forceDelete();
            $oldInquiry->forceDelete();
    
            return true;
            
        } catch (Exception $e) {
            Log::error('app\Repositories\Inquiry\Inquiry forceDeletePage() : '.$e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('inquiry.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * FORM
     * =========================================================================
     */

    /**
     * List Form
     * 
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     */
    public function listForm(
        array $filter, 
        int $limit = 10, 
        bool $withPaginate = true, 
        array $orderBy = []
    )
    {
        if (!isset($filter['with'])) $filter['with'] = [];

        $this->autoResource['Form'] = InquiryForm::with($filter['with']);

        if (!empty($filter['q'])) {
            $this->autoResource['Form'] = $this->autoResource['Form']->when($filter['q'], function ($query, $q) {
                $query->where('field', 'like', '%'.$q.'%');
            });

            unset($filter['q']);
        }

        if (isset($filter['status'])) {
            if ($filter['status'] == '0') {
                $this->autoResource['Form'] = $this->autoResource['Form']->whereNull('read_at');
            }

            if ($filter['status'] == '1') {
                $this->autoResource['Form'] = $this->autoResource['Form']->whereNotNull('read_at');
            }

            unset($filter['status']);
        }

        $return = $this->_list(
            $this->autoResource['Form'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['Form'] = InquiryForm::class;

        return $return;
    }

    /**
     * Total Form Unread
     * 
     * @param int $inquiryId
     * 
     * @return int
     */
    public function totalFormUnread(?int $inquiryId = null): int
    {
        $query = InquiryForm::query()->when($inquiryId, function($inq) use ($inquiryId) {
            $inq->where('inquiry_id', $inquiryId);
        })->whereNull('read_at');
        
        $count = $query->count();

        return $count;
    }

    /**
     * Create Form
     * 
     * @param array $input
     * 
     * @return bool|array
     */
    public function createForm(array $input = [])
    {
        $inquiry = $this->getInquiry($input['inquiry_id']);
        if (!$inquiry) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('inquiry.name')
            ]);
            return false;
        }

        $fields = $this->listField([
            ['inquiry_id', $inquiry['id']],
            ['publish', 1]
        ], 0, false);
        foreach ($fields as $key => $value) {
            $setFields[$value['name']] = strip_tags($input[$value['name']]) ?? null;
        }

        $input['ip_address'] = request()->ip();
        $input['fields'] = $setFields;
        $input['submit_time'] = now()->format('Y-m-d H:i:s');

        try {

            if ($inquiry['config']['show_form']) {
                
                $create = $this->_autoResourceCreate('createForm', [$input]);
                if ($create == false) {
                    throw new Exception($this->errorFull());
                    return false;
                }

                return $create;
            }

            $this->error =  __('alert.text.create_failed', [
                'attribute' => __('inquiry.form.name')
            ]);
            return false;
            
        } catch (Exception $e) {
            Log::error('app\Repositories\Inquiry\Inquiry createForm() : '.$e);

            $this->error =  __('alert.text.create_failed', [
                'attribute' => __('inquiry.form.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Reset Form
     * 
     * @param int $inquiryId
     * 
     * @return bool
     */
    public function resetForm(int $inquiryId): bool
    {
        $oldInquiry = $this->getInquiry($inquiryId);
        if (!$oldInquiry) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('inquiry.name')
            ]);
            return false;
        }

        try {
            
            InquiryForm::where('inquiry_id', $inquiryId)->delete();
            return true;
            
        } catch (Exception $e) {
            Log::error('app\Repositories\Inquiry\Inquiry resetForm() : '.$e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('inquiry.form.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }
}
