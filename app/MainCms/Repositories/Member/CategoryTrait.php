<?php

namespace App\MainCms\Repositories\Member;

use App\MainCms\Models\Member\CompanyCategory;
use App\MainCms\Models\Member\CompanyCategoryLang;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

trait CategoryTrait
{
    /**
     * List
     *
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     */
    public function listCategory(
        array $filter,
        int $limit = 10,
        bool $withPaginate = true,
        array $orderBy = []
    ) {
        if (!isset($filter['with'])) {
            $filter['with'] = [];
        }

        $this->autoResource['Category'] = CompanyCategory::with($filter['with']);

        if (!empty($filter['q'])) {
            $filter['searchField'] = $this->autoResourceSearchField['Category'];
            $this->autoResource['Category'] = $this->autoResource['Category']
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
            $this->autoResource['Category'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['Category'] = CompanyCategory::class;

        return $return;
    }

    /**
     * Get Model
     *
     * @param int|array $where
     *
     * @return mixed
     */
    public function getCategoryModel($where)
    {
        $query = CompanyCategory::query();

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
    public function createCategory(array $input = [])
    {
        DB::beginTransaction();

        try {

            $create = $this->_autoResourceCreate('createCategory', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            $this->createCategory_SetLanguage($create['id'], $input);

            DB::commit();
            return $create;

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\MainCms\Repositories\Member\CategoryTrait createCategory() : ' . $e);

            $this->error = __('alert.text.create_failed', [
                'attribute' => __('member.category.name'),
            ]) . ' : ' . $e->getMessage();
            return false;
        }
    }

    /**
     * Set Language
     *
     * @param int $categoryId
     * @param array $input
     *
     * @return void
     */
    private function createCategory_SetLanguage(int $categoryId, array $input = []): void
    {
        foreach ($this->listLanguage($input['multiple_lang']) as $key => $value) {
            CompanyCategoryLang::create([
                'category_id' => $categoryId,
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
    public function updateCategory($where, array $input)
    {
        $oldCategory = $this->getCategory($where);
        if (!$oldCategory) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('member.category.name'),
            ]);
            return false;
        }

        DB::beginTransaction();

        try {

            $update = $this->_autoResourceUpdate('updateCategory', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            // set language
            CompanyCategoryLang::where('category_id', $oldCategory['id'])->delete();
            $this->createCategory_SetLanguage($oldCategory['id'], $input);

            DB::commit();
            return $this->getCategory($where);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\MainCms\Repositories\Member\CategoryTrait updateCategory() : ' . $e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('content.category.name'),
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
    public function updateCategory_recordHits($where): void
    {
        $category = $this->getCategoryModel($where);

        if (empty(Session::get('companyCategoryHits-' . $category['id']))) {
            Session::put('companyCategoryHits-' . $category['id'], $category['id']);
            $category->hits = ($category['hits'] + 1);
            $category->timestamps = false;
            $category->save();
        }
    }

    /**
     * Force Delete
     *
     * @param int|array $where
     *
     * @return bool
     */
    public function forceDeleteCategory($where): bool
    {
        $oldCategory = CompanyCategory::withTrashed()->firstWhere($where);
        if (!$oldCategory) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('member.category.name'),
            ]);
            return false;
        }

        try {

            if ($oldCategory['locked']) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('member.category.name'),
                ]);
                return false;
            }

            $oldCategory->langs()->delete();
            $oldCategory->forceDelete();

            return true;

        } catch (Exception $e) {
            Log::error('app\MainCms\Repositories\Member\CategoryTrait forceDeleteCategory() : ' . $e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('member.category.name'),
            ]) . ' : ' . $e->getMessage();
            return false;
        }
    }

    public function updateCategoryCount()
    {
        $categories = CompanyCategory::get();

        foreach ($categories as $category) {
            CompanyCategory::where('id', $category['id'])->update([
                'hits' => $category->members()->count()
            ]);
        }

        return true;
    }
}
