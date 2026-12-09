<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        $this->updatePermission([
            'level' => 1,
            'parent' => ',2,',
            'parent_path' => ',2,6,',
            'description' => 'Can add and edit candidates, monitor live results, and export final results',
        ]);
    }

    public function down(): void
    {
        $this->updatePermission([
            'level' => 0,
            'parent' => null,
            'parent_path' => ',elections,',
            'description' => 'Can view elections, monitor live results, and export final results',
        ]);
    }

    private function updatePermission(array $attributes): void
    {
        DB::table(config('permission.table_names.permissions'))
            ->where(['name' => 'elections', 'guard_name' => 'web'])
            ->update($attributes + ['updated_at' => now()]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
