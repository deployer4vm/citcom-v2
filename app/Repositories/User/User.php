<?php

namespace App\Repositories\User;

use Exception;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

use App\Base\BaseRepository;
use App\Models\User as MUser;
use App\Models\UserLog;
use App\Models\UserLoginFailed;
use App\Models\UserProfile;
use Illuminate\Support\Facades\Log;

class User extends BaseRepository implements \App\Contracts\User\User
{
    protected $autoResource = [
        'User' => MUser::class,
        'UserProfile' => UserProfile::class,
        'UserLog' => UserLog::class,
        'LoginFailed' => UserLoginFailed::class,
    ];

    protected $autoResourceSearchField = [
        'User' => ['name', 'username', 'email', 'phone'],
        'UserLog' => ['section', 'subsection'],
    ];

    /**
     * List User
     * 
     * @param array $filter
     * @param int $limit
     * @param bool $withPaginate
     * @param array $orderBy
     */
    public function listUser(
        array $filter, 
        int $limit = 10, 
        bool $withPaginate = true, 
        array $orderBy = []
    )
    {
        if (!isset($filter['with'])) $filter['with'] = [];

        $this->autoResource['User'] = MUser::with($filter['with']);

        if (!empty($filter['q'])) {
            $filter['searchField'] = $this->autoResourceSearchField['User'];
            $this->autoResource['User'] = $this->autoResource['User']
                ->where(function ($m) use ($filter) {
                    $m = $this->_searchString($m, $filter['q'], $filter['searchField']);
                });

            unset($filter['q']);
        }

        if (isset($filter['active'])) {
            $filter[] = ['active', $filter['active']];
            unset($filter['active']);
        }

        if ((isset($filter['role_id']) && !empty($filter['role_id'])) || 
            isset($filter['role_in']) || isset($filter['role_not']) || isset($filter['role_level'])) {
            $this->autoResource['User'] = $this->autoResource['User']
                ->whereHas('roles', function ($modelRole) use ($filter) {
                    if (isset($filter['role_id']) && $filter['role_id']) {
                        $modelRole = $modelRole->where('id', $filter['role_id']);
                    }

                    if (isset($filter['role_in']) && $filter['role_in']) {
                        $modelRole = $modelRole->whereIn('name', $filter['role_in']);
                    }

                    if (isset($filter['role_not']) && $filter['role_not']) {
                        $modelRole = $modelRole->whereNotIn('name', $filter['role_not'][0]);
                    }

                    if (isset($filter['role_level']) && $filter['role_level']) {
                        $modelRole = $modelRole->where('level', '>=', $filter['role_level']);
                    }
                });

            unset($filter['role_id']);
            unset($filter['role_in']);
            unset($filter['role_not']);
        }

        $return = $this->_list(
            $this->autoResource['User'],
            $filter,
            $limit,
            $withPaginate,
            $orderBy
        );

        $this->autoResource['User'] = MUser::class;

        return $return;
    }

    /**
     * List User Notif
     * 
     * @param string $where
     */
    public function listUserNotif(string $where)
    {
        $query = MUser::where('active', 1)->whereJsonContains('notif_setting->'.$where, "1")->get();

        return $query;
    }

    /**
     * Get User
     * @override
     * 
     * @param int|array $where
     * 
     * @return object
     */
    public function getUser($where): object
    {
        $query = MUser::query();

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
     * Create User
     * Proses insert data user
     * 
     * @param array $input
     *      *name
     *      *email : unique
     *      *username " unique
     *      email_verified : 1 = verified, 0 = not verified
     *      email_verified_at : datetime
     *      active : 1 = verified, 0 = not verified
     *      active_at : datetime
     *      phone
     *      avatar : file
     *      locked : 1 = tidak bisa dihapus, 0 = bisa dihapus
     *      *password
     *      note
     *      created_by
     *      roles
     *      permissions
     * 
     * @return bool|array
     */
    public function createUser(array $input = [])
    {
        DB::beginTransaction();

        try {

            $user = new MUser;
            $user->name = $input['name'];
            $user->email = $input['email'];
            $user->username = $input['username'];
            $user->email_verified = isset($input['email_verified']) ? $input['email_verified'] : 0;
            $user->email_verified_at = isset($input['email_verified_at']) ? $input['email_verified_at'] : null;
            $user->active = isset($input['active']) ? $input['active'] : 0;
            $user->active_at = isset($input['active_at']) ? $input['active_at'] : null;
            $user->phone = isset($input['phone']) ? $input['phone'] : null;

            if (isset($input['avatar'])) {
            
                $avatar = $input['avatar'];
                $name = Str::slug($input['username'], '-');
                $fileType = $avatar->getClientOriginalExtension();
                $fileName = $name.'.'.$fileType;
                $fileSize = $avatar->getSize();
    
                Storage::put(config('cmsConfig.system.file.avatar.path').
                    $fileName, file_get_contents($avatar));
    
                $user->avatar = [
                    'filename' => $fileName,
                    'filetype' => $fileType,
                    'filesize' => $fileSize
                ];
            }

            $user->locked = isset($input['locked']) ? $input['locked'] : 0;
            $user->password = Hash::make($input['password']);
            $user->notif_setting = isset($input['notif_setting']) ? $input['notif_setting'] : null;
            $user->note = isset($input['note']) ? $input['note'] : null;
            $user->created_by = isset($input['created_by']) ? $input['created_by'] : null;

            if (isset($input['roles']))
                $user->assignRole($input['roles']);

            $user->save();

            if (isset($input['permissions']) && is_array($input['permissions']))
                $this->syncPermission($user['id'], $input['permissions']);

            // create profile
            $input['user_id'] = $user['id'];
            $this->createUserProfile($input);
            
            DB::commit();

            return $user;
            
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('app\Repositories\User\User createUser() : '.$e);

            $this->error = __('alert.text.create_failed', [
                'attribute' => __('user.data.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Update User
     * Proses update data user
     * 
     * @param int|array $where
     *      *name
     *      *email : unique
     *      *username " unique
     *      email_verified : 1 = verified, 0 = not verified
     *      email_verified_at : datetime
     *      active : 1 = verified, 0 = not verified
     *      active_at : datetime
     *      phone
     *      avatar : file
     *      locked : 1 = tidak bisa dihapus, 0 = bisa dihapus
     *      *password
     *      note
     *      created_by
     *      roles
     *      permissions
     * 
     * @return bool|array
     */
    public function updateUser($where, array $input = [])
    {
        $user = $this->getUser($where);
        if (!$user) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('user.data.name')
            ]);
            return false;
        }

        try {
            
            $user->name = isset($input['name']) ? $input['name'] : $user['name'];
            $user->email = isset($input['email']) ? $input['email'] : $user['email'];
            $user->username = isset($input['username']) ? $input['username'] : $user['username'];

            if (isset($input['email']) && isset($input['old_email']) && $input['email'] != $input['old_email']) {
                $user->email_verified = 0;
                $user->email_verified_at = null;
            } else {
                $user->email_verified = isset($input['email_verified']) ? $input['email_verified'] : $user['email_verified'];
                $user->email_verified_at = isset($input['email_verified_at']) ? $input['email_verified_at'] : $user['email_verified_at'];
            }

            $user->active = isset($input['active']) ? $input['active'] : $user['active'];
            $user->active_at = isset($input['active_at']) ? $input['active_at'] : $user['active_at'];
            $user->phone = isset($input['phone']) ? $input['phone'] : $user['phone'];

            if (isset($input['avatar'])) {
            
                $avatar = $input['avatar'];
                $name = Str::slug($input['username'], '-');
                $fileType = $avatar->getClientOriginalExtension();
                $fileName = $name.'.'.$fileType;
                $fileSize = $avatar->getSize();

                if (isset($input['old_avatar']) && $input['old_avatar']) {
                    Storage::delete(config('cmsConfig.system.file.avatar.path').$input['old_avatar']);
                }
    
                Storage::put(config('cmsConfig.system.file.avatar.path').
                    $fileName, file_get_contents($avatar));
    
                $user->avatar = [
                    'filename' => $fileName,
                    'filetype' => $fileType,
                    'filesize' => $fileSize
                ];
            }

            $user->locked = isset($input['locked']) ? $input['locked'] : $user['locked'];

            if (isset($input['password']) && $input['password'] != '')
                $user->password = Hash::make($input['password']);

            $user->notif_setting = isset($input['notif_setting']) ? $input['notif_setting'] : null;
            $user->note = isset($input['note']) ? $input['note'] : $user['note'];
            $user->updated_by = isset($input['updated_by']) ? $input['updated_by'] : $user['updated_by'];

            if (isset($input['roles']))
                $user->syncRoles($input['roles']);

            if (isset($input['roles']) && $input['roles'] != 'editor')
                $user->permissions()->delete();

            $user->save();

            $permissions = [];
            if (isset($input['permissions']) && !empty($input['permissions']))
                $permissions = $input['permissions'];
                
            $this->syncPermission($user['id'], $permissions);

            // update profile
            $this->updateUserProfile([['user_id', $user['id']]], $input);
            
            return $user;

        } catch (Exception $e) {
            Log::error('app\Repositories\User\User updateUser() : '.$e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('user.data.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

        /**
         * Sync Permission
         * 
         * @param int $id
         * @param array $permission
         * 
         * @return object
         */
        private function syncPermission(int $id, array $permission): object
        {
            $user = $this->getUser($id);
            $user->syncPermissions($permission);

            return $user;
        }

    /**
     * Change Avatar
     * Proses ubah avatar / foto profile user
     * 
     * @param int|array $where
     * @param array $input
     *      *avatar : file baru
     *      old_avatar : file nama
     * 
     * @return bool|array
     */
    public function changeAvatar($where, array $input = [])
    {
        $user = $this->getUser($where);
        if (!$user) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('user.data.name')
            ]);
            return false;
        }

        try {

            if (isset($input['avatar'])) {
            
                $avatar = $input['avatar'];
                $name = Str::slug($user['username'], '-');
                $fileType = $avatar->getClientOriginalExtension();
                $fileName = $name.'.'.$fileType;
                $fileSize = $avatar->getSize();

                if (isset($input['old_avatar']))
                    Storage::delete(config('cmsConfig.system.file.avatar.path').$input['old_avatar']);
    
                Storage::put(config('cmsConfig.system.file.avatar.path').
                    $fileName, file_get_contents($avatar));
    
                $user->avatar = [
                    'filename' => $fileName,
                    'filetype' => $fileType,
                    'filesize' => $fileSize
                ];
            }

            if (isset($input['updated_by']))
                $user->updated_by = $input['updated_by'];

            $user->save();

            return $user;

        } catch (Exception $e) {
            Log::error('app\Repositories\User\User changeAvatar() : '.$e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('user.data.field_name.avatar')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Remove Avatar
     * Proses hapus avatar / foto profile user
     * 
     * @param int|array $where
     * @param array $input
     * 
     * @return bool|array
     */
    public function removeAvatar($where, array $input = [])
    {
        $user = $this->getUser($where);
        if (!$user) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('user.data.name')
            ]);
            return false;
        }

        try {
            
            Storage::delete(config('cmsConfig.system.file.avatar.path').$user['avatar']['filename']);
            $user->avatar = null;

            if (isset($input['updated_by']))
                $user->updated_by = $input['updated_by'];

            $user->save();

            return $user;
            
        } catch (Exception $e) {
            Log::error('app\Repositories\User\User removeAvatar() : '.$e);

            $this->error = __('alert.text.update_failed', [
                'attribute' => __('user.data.field_name.avatar')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Activate Account
     * Proses aktivasi akun
     * 
     * @param array|int $where
     * @param array $input
     * 
     * @return bool|array
     */
    public function activateAccount($where, array $input)
    {
        $user = $this->getUser($where);
        if (!$user) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('user.data.name')
            ]);
            return false;
        }

        try {

            $user->active = !$user['active'];
            $user->active_at = $user['active'] == 1 ? now() : null;

            if (isset($input['updated_by']))
                $user->updated_by = $input['updated_by'];

            $user->save();

            return $user;

        } catch (Exception $e) {
            Log::error('app\Repositories\User\User activateAccount() : '.$e);

            $this->error = __('user.alert.activate').' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Verification Email
     * Proses verifikasi email
     * 
     * @param string $email
     * 
     * @return bool
     */
    public function verificationEmail(string $email): bool
    {
        $user = $this->getUser(['email' => $email]);
        if (!$user) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('user.data.name')
            ]);
            return false;
        }

        try {
            
            $user->email_verified = 1;
            $user->email_verified_at = now();
            $user->save();

            return true;

        } catch (Exception $e) {
            Log::error('app\Repositories\User\User verificationEmail() : '.$e);

            $this->error = __('user.alert.verification_mail').' : '.$e->getMessage();
            return true;
        }
    }

    /**
     * Trash User
     * Proses hapus sementara data user (data tidak muncul tapi masih ada di DB)
     * 
     * @param int|array $where
     * @param array $input
     * 
     * @return bool
     */
    public function trashUser($where, $data = []): bool
    {
        $user = $this->getUser($where);
        if (!$user) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('user.data.name')
            ]);
            return false;
        }

        try {
            
            $logs = $user['logs']->count();

            if ($user['locked'] == 0 && $logs == 0) {

                if (isset($data['deleted_by']))
                    $user->deleted_by = $data['deleted_by'];
                    $user->save();

                $user->delete();

                return true;

            } else {
                $this->error =  __('alert.text.delete_failed_used', [
                    'attribute' => __('user.name')
                ]);
                return false;
            }

        } catch (Exception $e) {
            Log::error('app\Repositories\User\User trashUser() : '.$e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('user.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Restore User
     * Proses pengembalian data user yang sudah dihapus sementara
     * 
     * @param int|array $where
     * 
     * @return bool|array
     */
    public function restoreUser($where)
    {
        $user = MUser::onlyTrashed()->firstWhere($where);
        if (!$user) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('user.data.name')
            ]);
            return false;
        }

        try {
            
            $restore = $user->restore();

            return $restore;
            
        } catch (Exception $e) {
            Log::error('app\Repositories\User\User restoreUser() : '.$e);

            $this->error = __('alert.text.restore_failed', [
                'attribute' => __('user.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Delete User
     * Proses delete data user secara permanen
     * 
     * @param int|array $where
     * 
     * @return bool
     */
    public function deleteUser($where): bool
    {
        $user = MUser::withTrashed()->with('permissions')->firstWhere($where);
        if (!$user) {
            $this->error = __('global.data.not_found', [
                'attribute' => __('user.data.name')
            ]);
            return false;
        }

        try {

            if ($user['locked'] == 1) {
                $this->error =  __('alert.text.delete_failed_used', [
                    'attribute' => __('user.name')
                ]);
                return false;
            }
            
            if (!empty($user['avatar']))
                Storage::delete(config('cmsConfig.system.file.avatar.path').$user['avatar']['filename']);

            $user->session()->delete();
            $user->profile()->delete();
            $user->logs()->delete();
            $user->notifications()->delete();
            DB::table('model_has_permissions')->where([
                'model_type' => 'App\Models\User',
                'model_id' => $user['id']
            ])->delete();
            $user->forceDelete();

            return true;

        } catch (Exception $e) {
            Log::error('app\Repositories\User\User deleteUser() : '.$e);

            $this->error = __('alert.text.delete_failed', [
                'attribute' => __('user.data.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Reset Log
     * Proses reset semua data log
     * 
     * @return bool
     */
    public function resetLog(): bool
    {
        $log = new UserLog();

        try {
            
            if ($log->count() == 0) {
                $this->error = __('global.data.empty', [
                    'attribute' => __('user.log.name')
                ]);
                return false;
            }

            $log->truncate();

            return true;
            
        } catch (Exception $e) {
            Log::error('app\Repositories\User\User resetLog() : '.$e);

            $this->error = __('alert.text.reset_failed', [
                'attribute' => __('user.log.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }

    /**
     * Login Failed Total
     *
     * @param int|array $where
     * 
     * @return int
     */
    public function loginFailedTotal($where): int
    {
        $query = UserLoginFailed::where($where);
        $count = $query->count();

        return $count;
    }

    /**
     * Reset Login Failed
     * Proses reset semua data log
     * 
     * @return bool
     */
    public function resetLoginFailed(): bool
    {
        $log = new UserLoginFailed();

        try {
            
            if ($log->count() == 0) {
                $this->error = __('global.data.empty', [
                    'attribute' => __('user.login_failed.name')
                ]);
                return false;
            }

            $log->truncate();

            return true;
            
        } catch (Exception $e) {
            Log::error('app\Repositories\User\User resetLoginFailed() : '.$e);

            $this->error = __('alert.text.reset_failed', [
                'attribute' => __('user.login_failed.name')
            ]).' : '.$e->getMessage();
            return false;
        }
    }
}