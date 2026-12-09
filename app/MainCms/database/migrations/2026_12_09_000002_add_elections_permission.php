<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        DB::table(config('permission.table_names.permissions'))->insertOrIgnore([
            'name' => 'elections',
            'guard_name' => 'web',
            'label' => 'Elections',
            'description' => 'Can view elections, monitor live results, and export final results',
            'level' => 0,
            'parent' => null,
            'parent_path' => ',elections,',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        DB::table(config('permission.table_names.permissions'))->where('name', 'elections')->where('guard_name', 'web')->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
