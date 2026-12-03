<?php

namespace App\Repositories\Inquiry;

use App\Models\Inquiry\InquiryField;
use App\Models\Inquiry\InquiryFieldLang;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

Trait FieldTrait
{
    /**
     * List
     *
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     */
    public function listField(
        array $filter,
        int $limit = 10,
        bool $withPaginate = true,
        array $orderBy = []
    )
    {
        if (!isset($filter['with'])) $filter['with'] = [];

        $this->autoResource['Field'] = InquiryField::with($filter['with']);

        if (!empty($filter['q'])) {
            $this->autoResource['Field'] = $this->autoResource['Field']
                ->where(function ($m) use ($filter) {
                    $m = $m->whereHas('langs',function($m2) use ($filter) {
                        $m2->where('lang', config('cmsConfig.system.language.default'))
                            ->whereAny(['label', 'placeholder'], 'LIKE', '%'.$filter['q'].'%');
                    });
                });

            unset($filter['q']);
        }

        $return = $this->_list(
            $this->autoResource['Field'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['Field'] = InquiryField::class;

        return $return;
    }

    /**
     * Get Model
     *
     * @param int|array $where
     *
     * @return mixed
     */
    public function getFieldModel($where)
    {
        $query = InquiryField::query();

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
    public function createField(array $input = [])
    {
        // validation
        if ($this->createField_Validate($input) == false)
            return false;

        DB::beginTransaction();

        try {

            $position = InquiryField::where('inquiry_id', $input['inquiry_id'])->max('position')+1;
            $input['position'] = $position;

            $create = $this->_autoResourceCreate('createField', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            $this->createField_SetLanguage($create['id'], $input);

            DB::commit();
            return $create;

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Inquiry\FieldTrait createField() : '.$e);

            $this->error =  __('alert.text.create_failed', [
                'attribute' => __('inquiry.field.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

         /**
         * Field Validate
         *
         * @param array $input
         *
         * @return bool
         */
        private function createField_Validate(&$input): bool
        {
            if (isset($input['name'])) {
                $input['name'] = Str::slug(strip_tags($input['name']));
            }

            $validations = config('cmsConfig.module.inquiry.field_type.'.$input['type'].'.validations');
            foreach ($validations as $key => $value) {
                $input['validation'][$key] = isset($input['validation'][$key]) ? $input['validation'][$key] : 0;
            }

            if (isset($input['options'])) {
                $input['options'] = array_filter($input['options']);
            }

            return true;
        }

        /**
         * Set Language
         *
         * @param int $inquiryFieldId
         * @param array $input
         *
         * @return void
         */
        private function createField_SetLanguage(int $inquiryFieldId, array $input = []): void
        {
            foreach ($this->listLanguage($input['multiple_lang']) as $key => $value) {
                InquiryFieldLang::create([
                    'inquiry_field_id' => $inquiryFieldId,
                    'lang' => $key,
                    'label' => $input['label_'.$key],
                    'placeholder' => $input['placeholder_'.$key],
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
    public function updateField($where, array $input)
    {
        $oldField = $this->getField($where);
        if (!$oldField) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('inquiry.field.name')
            ]);
            return false;
        }

         // validation
        if ($this->createField_Validate($input) == false)
            return false;

        DB::beginTransaction();

        try {

            $update = $this->_autoResourceUpdate('updateField', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            InquiryFieldLang::where('inquiry_field_id', $oldField['id'])->delete();
            $this->createField_SetLanguage($oldField['id'], $input);

            DB::commit();
            return $this->getField($where);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\Inquiry\FieldTrait updateField() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('inquiry.field.name')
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
    public function updateField_Only($where, array $input)
    {
        $oldField = $this->getField($where);
        if (!$oldField) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('inquiry.field.name')
            ]);
            return false;
        }

        try {

            $update = $this->_autoResourceUpdate('updateField', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            return $this->getField($where);

        } catch (Exception $e) {

            Log::error('app\Repositories\Inquiry\FieldTrait updateFieldOnly() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('inquiry.field.name')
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
    public function updateField_PositionDrag($where, int $position)
    {
        $oldField = $this->getFieldModel($where);
        if (!$oldField) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('inquiry.field.name')
            ]);
            return false;
        }

        try {

            $oldField->position = $position;
            if (Auth::guard()->check()) {
                $oldField->updated_by = Auth::user()['id'];
            }
            $oldField->save();

            return $oldField;

        } catch (Exception $e) {

            Log::error('app\Repositories\Inquiry\FieldTrait updateField_PositionDrag() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('inquiry.field.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Reset Position
     *
     * @param int $pageId
     *
     * @return bool
     */
    public function updateField_ResetPosition(int $pageId): bool
    {
        try {

           $fields = InquiryField::where('inquiry_id', $pageId)->get();
           foreach ($fields as $key => $value) {
                $position = ($key+1);
                $value->update([
                    'position' => $position
                ]);
           }

           return true;

        } catch (Exception $e) {

            Log::error('app\Repositories\Inquiry\FieldTrait updateField_ResetPosition() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('inquiry.field.name')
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
    public function updateField_Position($where, int $position)
    {
        $oldField = $this->getFieldModel($where);
        if (!$oldField) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('inquiry.field.name')
            ]);
            return false;
        }

        try {

            if ($position >= 1) {

                InquiryField::where('inquiry_id', $oldField['inquiry_id'])
                    ->where('position', $position)
                    ->update([
                        'position' => $oldField['position'],
                    ]);

                $oldField->position = $position;
                if (Auth::guard()->check()) {
                    $oldField->updated_by = Auth::user()['id'];
                }
                $oldField->save();

                return $oldField;

            } else {
                $this->error =  __('alert.text.update_failed', [
                    'attribute' => __('inquiry.field.name')
                ]);
                return false;
            }

        } catch (Exception $e) {

            Log::error('app\Repositories\Inquiry\FieldTrait updateField_Position() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('inquiry.field.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Force Delete
     *
     * @param int|array $where
     *
     * @return bool
     */
    public function forceDeleteField($where): bool
    {
        $oldField = InquiryField::withTrashed()->firstWhere($where);
        if (!$oldField) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('inquiry.field.name')
            ]);
            return false;
        }

        try {

            if ($oldField['locked']) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('inquiry.field.name')
                ]);
                return false;
            }

            $oldField->langs()->delete();
            $oldField->forceDelete();

            return true;

        } catch (Exception $e) {
            Log::error('app\Repositories\Inquiry\FieldTrait forceDeleteField() : '.$e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('inquiry.field.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }
}
