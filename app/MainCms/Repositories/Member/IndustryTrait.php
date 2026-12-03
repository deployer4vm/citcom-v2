<?php

namespace App\MainCms\Repositories\Member;

use App\MainCms\Models\Member\CompanyIndustry;
use App\MainCms\Models\Member\CompanyIndustryLang;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

trait IndustryTrait
{
    /**
     * List
     *
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     */
    public function listIndustry(
        array $filter,
        int $limit = 10,
        bool $withPaginate = true,
        array $orderBy = []
    ) {
        if (!isset($filter['with'])) {
            $filter['with'] = [];
        }

        $this->autoResource['Industry'] = CompanyIndustry::with($filter['with']);

        if (!empty($filter['q'])) {
            $filter['searchField'] = $this->autoResourceSearchField['Industry'];
            $this->autoResource['Industry'] = $this->autoResource['Industry']
                ->where(function ($m) use ($filter) {
                    $m = $this->_searchString($m, $filter['q'], $filter['searchField']);
                    $m = $m->orWhereHas('langs', function ($m2) use ($filter) {
                        $m2->where('lang', config('cmsConfig.system.language.default'))
                            ->whereAny(['name', 'description'], 'LIKE', '%' . $filter['q'] . '%');
                    });
                });

            unset($filter['q']);
        }

        $return = $this->_list(
            $this->autoResource['Industry'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['Industry'] = CompanyIndustry::class;

        return $return;
    }

    /**
     * Get Model
     *
     * @param int|array $where
     *
     * @return mixed
     */
    public function getIndustryModel($where)
    {
        $query = CompanyIndustry::query();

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
    public function createIndustry(array $input = [])
    {
        DB::beginTransaction();

        try {

            $create = $this->_autoResourceCreate('createIndustry', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            $this->createIndustry_SetLanguage($create['id'], $input);

            DB::commit();
            return $create;

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\MainCms\Repositories\Member\IndustryTrait createIndustry() : ' . $e);

            $this->error = __('alert.text.create_failed', [
                'attribute' => __('member.industry.name'),
            ]) . ' : ' . $e->getMessage();
            return false;
        }
    }

    /**
     * Set Language
     *
     * @param int $industryId
     * @param array $input
     *
     * @return void
     */
    private function createIndustry_SetLanguage(int $industryId, array $input = []): void
    {
        foreach ($this->listLanguage($input['multiple_lang']) as $key => $value) {
            CompanyIndustryLang::create([
                'industry_id' => $industryId,
                'lang' => $key,
                'name' => $input['name_' . $key],
                'description' => $input['description_' . $key],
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
    public function updateIndustry($where, array $input)
    {
        $oldIndustry = $this->getIndustry($where);
        if (!$oldIndustry) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('member.industry.name'),
            ]);
            return false;
        }

        DB::beginTransaction();

        try {

            $update = $this->_autoResourceUpdate('updateIndustry', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            CompanyIndustryLang::where('industry_id', $oldIndustry['id'])->delete();
            $this->createIndustry_SetLanguage($oldIndustry['id'], $input);

            DB::commit();
            return $this->getIndustry($where);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\MainCms\Repositories\Member\IndustryTrait updateIndustry() : ' . $e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('content.industry.name'),
            ]) . ' : ' . $e->getMessage();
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
    public function updateIndustry_recordHits($where): void
    {
        $industry = $this->getIndustryModel($where);

        if (empty(Session::get('companyIndustryHits-' . $industry['id']))) {
            Session::put('companyIndustryHits-' . $industry['id'], $industry['id']);
            $industry->hits = ($industry['hits'] + 1);
            $industry->timestamps = false;
            $industry->save();
        }
    }

    /**
     * Force Delete
     *
     * @param int|array $where
     *
     * @return bool
     */
    public function forceDeleteIndustry($where): bool
    {
        $oldIndustry = CompanyIndustry::withTrashed()->firstWhere($where);
        if (!$oldIndustry) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('member.industry.name'),
            ]);
            return false;
        }

        try {

            if ($oldIndustry['locked']) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('member.industry.name'),
                ]);
                return false;
            }

            $oldIndustry->langs()->delete();
            $oldIndustry->forceDelete();

            return true;

        } catch (Exception $e) {
            Log::error('app\MainCms\Repositories\Member\IndustryTrait forceDeleteIndustry() : ' . $e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('member.industry.name'),
            ]) . ' : ' . $e->getMessage();
            return false;
        }
    }
    public function updateIndustryCount()
    {
        $industries = CompanyIndustry::get();

        foreach ($industries as $industry) {
            CompanyIndustry::where('id', $industry['id'])->update([
                'hits' => $industry->members()->count()
            ]);
        }

        return true;
    }
}
