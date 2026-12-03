<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Permission;

class RegeneratePermission extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cmsahdim:regenerate-permission';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Regenerate data permission baru dari config jika belum masuk ke table';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $module = config('cmsConfig.module');
        $permissions = [];
        foreach ($module as $key => $value) {
            if (isset($module[$key]['acl'])) {
                $permissions = recuresive_array_merge($permissions, $module[$key]['acl']);
            }
        }

        foreach ($permissions as $key => $item) {
            Permission::updateOrCreate([
                'name' => $key,
            ], [
                'level' => $item['level'],
                'parent' => $item['parent'] == '' ? null : $item['parent'],
                'parent_path' => $item['parent_path'],
                'name' => $key,
                'label' => $item['label'],
                'description' => $item['description'],
                'guard_name' => 'web'
            ]);
            
            foreach ($item['childs'] as $keyC => $valC) {
                Permission::updateOrCreate([
                    'name' => $keyC,
                ], [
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

        $this->info('Regenerate data permission success');
    }
}
