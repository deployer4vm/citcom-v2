<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserProfile;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->createRole();
        $this->createPermission();
        $this->createUser();
        $this->setRolePermission();
    }

    /**
     * Create Role
     * proses insert default role
     * 
     * @return void tidak ada return
     */
    private function createRole(): void
    {   
        $roles = [
            [
                'name' => 'webdev',
                'label' => 'Developer',
                'level' => 1,
            ],
            [
                'name' => 'super',
                'label' => 'Super',
                'level' => 2,
            ],
            [
                'name' => 'support',
                'label' => 'Support',
                'level' => 3,
            ],
            [
                'name' => 'admin',
                'label' => 'Admin',
                'level' => 4,
            ],
            [
                'name' => 'editor',
                'label' => 'Editor',
                'level' => 5,
                'with_permission' => 0
            ],
        ];

        foreach ($roles as $item) {
            Role::create([
                'name' => $item['name'],
                'label' => $item['label'],
                'level' => $item['level'],
                'guard_name' => isset($item['guard_name']) ? $item['guard_name'] : 'web',
                'locked' => isset($item['locked']) ? $item['locked'] : 1,
                'with_permission' => isset($item['with_permission']) ? $item['with_permission'] : 1,
            ]);
        }
    }

    /**
     * Create Permission
     * proses insert default permission
     * 
     * @return void tidak ada return
     */
    private function createPermission(): void
    {
        $module = config('cmsConfig.module');
        $permissions = [];
        foreach ($module as $key => $value) {
            if (isset($module[$key]['acl'])) {
                $permissions = recuresive_array_merge($permissions, $module[$key]['acl']);
            }
        }

        foreach ($permissions as $key => $item) {
            Permission::create([
                'level' => $item['level'],
                'parent' => $item['parent'] == '' ? null : $item['parent'],
                'parent_path' => $item['parent_path'],
                'name' => $key,
                'label' => $item['label'],
                'description' => $item['description'],
                'guard_name' => 'web'
            ]);
            
            foreach ($item['childs'] as $keyC => $valC) {
                Permission::create([
                    'level' => $valC['level'],
                    'parent' => $valC['parent'] == '' ? null : $valC['parent'],
                    'parent_path' => $valC['parent_path'],
                    'name' => $keyC,
                    'label' => $valC['label'],
                    'description' => $valC['description'],
                    'guard_name' => 'web'
                ]);
            }
        }
    }

    /**
     * Create User
     * proses insert default user
     * 
     * @return void tidak ada return
     */
    private function createUser(): void
    {
        $code = config('cmsConfig.client.code');

        $users = [
            [
                'name' => 'Web Developer',
                'email' => 'developer@cmsahdim.com',
                'username' => $code.'Dev',
                'password' => Hash::make($code.'Dev#'),
                'roles' => 'webdev',
            ],
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@cmsahdim.com',
                'username' => $code.'Super',
                'password' => Hash::make($code.'Sup#'),
                'roles' => 'super',
            ],
            [
                'name' => 'Support',
                'email' => 'support@cmsahdim.com',
                'username' => $code.'Support',
                'password' => Hash::make($code.'Supp#'),
                'roles' => 'support',
            ],
            [
                'name' => 'Admin',
                'email' => 'admin@admin.com',
                'username' => $code.'Admin',
                'password' => Hash::make($code.'Adm#'),
                'roles' => 'admin',
            ],
            [
                'name' => 'Editor',
                'email' => 'editor@editor.com',
                'username' => $code.'Editor',
                'password' => Hash::make($code.'edit#'),
                'roles' => 'editor',
            ]
        ];

        foreach ($users as $item) {
            
            $user = User::create([
                'name' => $item['name'],
                'email' => $item['email'],
                'username' => $item['username'],
                'password' => $item['password'],
                'email_verified' => isset($item['email_verified']) ? $item['email_verified'] : 1,
                'email_verified_at' => isset($item['email_verified_at']) ? $item['email_verified_at'] : now(),
                'active' => isset($item['active']) ? $item['active'] : 1,
                'active_at' => isset($item['active_at']) ? $item['active_at'] : now(),
                'locked' => isset($item['locked']) ? $item['locked'] : 1,
            ]);

            UserProfile::create([
                'user_id' => $user['id'],
                'gender' => 0,
                'date_of_birth' => null,
                'address' => null,
                'postal_code' => null,
                'social_media' => null,
            ]);

            if (isset($item['roles']))
                $user->assignRole($item['roles']);
        }
    }

    /**
     * Set Role Permission
     * proses insert role permission
     * 
     * @return void tidak ada return
     */
    private function setRolePermission(): void
    {
        foreach (Permission::all() as $item) {
            DB::table('role_has_permissions')->insert([
                'role_id' => 2,
                'permission_id' => $item['id']
            ]);
        }
    }
}
