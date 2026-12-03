<?php

namespace App\MainCms\Repositories\Member;

use App\MainCms\Models\Member\CompanyStack;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

trait StackTrait
{
    /**
     * List
     *
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     */
    public function listStack(
        array $filter,
        int $limit = 10,
        bool $withPaginate = true,
        array $orderBy = []
    ) {
        if (!isset($filter['with'])) {
            $filter['with'] = [];
        }

        $this->autoResource['Stack'] = CompanyStack::with($filter['with']);

        if (!empty($filter['q'])) {
            $filter['searchField'] = $this->autoResourceSearchField['Stack'];
            $this->autoResource['Stack'] = $this->autoResource['Stack']
                ->where(function ($m) use ($filter) {
                    $m = $this->_searchString($m, $filter['q'], $filter['searchField']);
                });

            unset($filter['q']);
        }

        if (isset($filter['parent_path']) && $filter['parent_path']) {
            $this->autoResource['Stack'] = $this->autoResource['Stack']->where('parent_path', 'LIKE', '%,' . $filter['parent_path'] . ',%');

            unset($filter['parent_path']);
        }

        if (isset($filter['level']) && $filter['level']) {
            $this->autoResource['Stack'] = $this->autoResource['Stack']->where('level', $filter['level']);

            unset($filter['level']);
        }

        if (isset($filter['parent_id']) && $filter['parent_id']) {
            $this->autoResource['Page'] = $this->autoResource['Stack']->filterByParentId($filter['parent_id'], in_array('is_only_parent', $filter));

            unset($filter['parent_id']);
        }

        $return = $this->_list(
            $this->autoResource['Stack'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['Stack'] = CompanyStack::class;

        return $return;
    }

    /**
     * Get Model
     *
     * @param int|array $where
     *
     * @return mixed
     */
    public function getStackModel($where)
    {
        $query = CompanyStack::query();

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
    public function createStack(array $input = [])
    {

        // parent path
        if (!isset($input['parent'])) {
            $input['parent'] = 0;
        }

        $parentPath = $this->createStack_SetParentPath($input['parent']);
        $input['level'] = $parentPath['level'];
        $input['parent_path'] = $parentPath['parent_path'];

        // position
        $input['position'] = $parentPath['position'];

        DB::beginTransaction();

        try {

            $create = $this->_autoResourceCreate('createStack', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            DB::commit();
            return $create;

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\MainCms\Repositories\Member\StackTrait createStack() : ' . $e);

            $this->error = __('alert.text.create_failed', [
                'attribute' => __('member.stack.name'),
            ]) . ' : ' . $e->getMessage();
            return false;
        }
    }

    /**
     * Set Parent Path
     *
     * @param int $parent
     *
     * @return array
     */
    private function createStack_SetParentPath(int $parent): array
    {
        $getParent = $this->getStack($parent);
        if (!$getParent) {
            $position = CompanyStack::where('level', 0)->count();
            return [
                'parent_path' => null,
                'level' => 0,
                'position' => ($position + 1),
            ];
        }

        $child = CompanyStack::where('parent', $parent)->count();

        $parentPath = $getParent['parent_path'];
        if (!$getParent['parent_path']) {
            $parentPath = $parent . ',';
        }

        $convertPath = explode(',', $parentPath);
        $convertPath = array_filter($convertPath);

        if (!in_array($getParent['id'], $convertPath)) {
            array_push($convertPath, $getParent['id']);
        }

        sort($convertPath);
        $convertPath = implode(',', $convertPath);

        return [
            'parent_path' => ',' . $convertPath . ',',
            'level' => $getParent['level'] + 1,
            'position' => $getParent['position'] . ',' . ($child + 1),
        ];
    }

    /**
     * Update
     *
     * @param int|array $where
     * @param array $input
     *
     * @return bool|array
     */
    public function updateStack($where, array $input)
    {
        $oldStack = $this->getStack($where);
        if (!$oldStack) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('member.stack.name'),
            ]);
            return false;
        }

        DB::beginTransaction();

        try {

            $update = $this->_autoResourceUpdate('updateStack', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            DB::commit();
            return $this->getStack($where);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\MainCms\Repositories\Member\StackTrait updateStack() : ' . $e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('content.stack.name'),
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
    public function updateStack_recordHits($where): void
    {
        $stack = $this->getStackModel($where);

        if (empty(Session::get('companyStackHits-' . $stack['id']))) {
            Session::put('companyStackHits-' . $stack['id'], $stack['id']);
            $stack->hits = ($stack['hits'] + 1);
            $stack->timestamps = false;
            $stack->save();
        }
    }

    /**
     * Force Delete
     *
     * @param int|array $where
     *
     * @return bool
     */
    public function forceDeleteStack($where): bool
    {
        $oldStack = CompanyStack::withTrashed()->firstWhere($where);
        if (!$oldStack) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('member.stack.name'),
            ]);
            return false;
        }

        try {

            if ($oldStack['locked']) {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('member.stack.name'),
                ]);
                return false;
            }

            $oldStack->forceDelete();

            return true;

        } catch (Exception $e) {
            Log::error('app\MainCms\Repositories\Member\StackTrait forceDeleteStack() : ' . $e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('member.stack.name'),
            ]) . ' : ' . $e->getMessage();
            return false;
        }
    }

    
    public function updateStackCount()
    {
        $stacks = CompanyStack::get();

        foreach ($stacks as $stack) {
            CompanyStack::where('id', $stack['id'])->update([
                'hits' => $stack->members()->count()
            ]);
        }

        return true;
    }
}
