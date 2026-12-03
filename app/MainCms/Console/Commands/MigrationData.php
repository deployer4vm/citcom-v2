<?php

namespace App\MainCms\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MigrationData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cmsahdim:migration-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrasi database lama ke db baru (cms ahdim)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dbConnect = DB::connection('migration');
    }
}
