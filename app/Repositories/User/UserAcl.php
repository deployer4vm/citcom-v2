<?php

namespace App\Repositories\User;

use Exception;

use Illuminate\Support\Facades\DB;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

use App\Base\BaseRepository;
use App\Facades\User\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class UserAcl extends BaseRepository implements \App\Contracts\User\UserAcl
{
    protected $autoResource = [
        'Role' => Role::class,
        'Permission' => Permission::class
    ];

    protected $autoResourceSearchField = [
        'Role' => ['name', 'label'],
    ];
    
    /**
     * List Permission Tree
     * Convert list permission
     * 
     * @param bool $selfPermission
     * 
     * @return array
     */
    public function listPermissionTree(bool $selfPermission = false): array
    {
        if ($selfPermission) {
            $user = User::getUser(['id' => Auth::user()['id']]);

            $permissions = $user->permissions();
            $childs = $user->permissions();
            if (isset($user->roles[0])) {
                $permissions = $user->roles[0]->permissions();
                $childs = $user->roles[0]->permissions();
            }

            $permissions = $permissions->where('level', 0)->orderBy('parent', 'ASC')->get()->toArray();
            $childs = $childs->where('level', '!=', 0)->pluck('id')->toArray();
            
        } else {

            $permissions = $this->listPermission([
                ['level', 0]
            ], 0, false, [
                ['parent', 'ASC']
            ])->toArray();
        }

        $trees = [];
        foreach ($permissions as $key => $value) {
            $trees[$key] = $value;
            if ($selfPermission) {
                $setChild = Permission::whereIn('id', $childs)
                    ->where('parent', 'LIKE', '%'.$value['parent_path'].'%')
                    ->orderBy('parent_path', 'ASC')
                    ->get()
                    ->toArray();
            } else {
                $setChild = Permission::where('level', '!=', 0)
                    ->where('parent', 'LIKE', '%'.$value['parent_path'].'%')
                    ->orderBy('parent_path', 'ASC')
                    ->get()
                    ->toArray();
            }

            $trees[$key]['childs'] = $setChild;
        }

        return $trees;
    }

    /**
     * Create Role
     * Proses insert data role
     * 
     * @param array $input
     *      *name
     *      *label
     *      *level
     *      with_permission
     *      locked
     *      created_at
     *      permissions : array
     * 
     * @return bool|array
     */
    public function createRole(array $input)
    {
        DB::beginTransaction();

        try {
            
            $create = $this->_autoResourceCreate('createRole', [$input]);
            if ($create == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            if (isset($input['permissions']) && count($input['permissions']) > 0)
                $this->syncPermission($create['id'], $input['permissions']);

            DB::commit();
            return $create;

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\User\UserAcl createRole() : '.$e);

            $this->error =  __('alert.text.create_failed', [
                'attribute' => __('user.role.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Update Role
     * Proses update data role
     * 
     * @param int|array $where
     * @param array $input
     *      *name
     *      *label
     *      *level
     *      with_permission
     *      locked
     *      updated_at
     *      permissions : array
     * 
     * @return bool|array
     */
    public function updateRole($where, array $input)
    {
        $oldRole = $this->getRole($where);
        if (!$oldRole) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('user.role.name')
            ]);
            return false;
        }

        DB::beginTransaction();

        try {
            
            $update = $this->_autoResourceUpdate('updateRole', [$where, $input]);
            if ($update == false) {
                throw new Exception($this->errorFull());
                return false;
            }

            $permissions = [];
            if (isset($input['permissions']) && count($input['permissions']) > 0) {
                $permissions = $input['permissions'];
            }

            $this->syncPermission($oldRole['id'], $permissions);

            DB::commit();
            return $this->getRole($where);

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\User\UserAcl updateRole() : '.$e);

            $this->error =  __('alert.text.update_failed', [
                'attribute' => __('user.role.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

        /**
         * Sync Permission
         * Proses insert role permission
         * 
         * @param int $id
         * @param array $data
         * 
         * @return object
         */
        private function syncPermission($id, $data): object
        {
            $role = Role::find($id);
            $role->syncPermissions($data);

            return $role;
        }

    /**
     * Delete Role
     * Proses delete data role
     * 
     * @param int|array $where
     * 
     * @return bool
     */
    public function deleteRole($where): bool
    {
        $oldRole = $this->getRole($where);
        if (!$oldRole) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('user.role.name')
            ]);
            return false;
        }

        DB::beginTransaction();

        try {
            
            $hasRole = DB::table('model_has_roles')
                ->where('role_id', $oldRole['id'])
                ->count();

            if ($oldRole['locked'] == 0 && $hasRole == 0) {
                
                DB::table('role_has_permissions')->where('role_id', $oldRole['id'])->delete();
                $delete = Role::where('id', $oldRole['id'])->delete();
                if ($delete == false) {
                    throw new Exception($this->errorFull());
                    return false;
                }

                DB::commit();
                return true;
            } else {
                $this->error = __('alert.text.delete_failed_used', [
                    'attribute' => __('user.role.name')
                ]);
                return false;
            }

        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\User\UserAcl deleteRole() : '.$e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('user.role.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }
}