<?php

namespace App\Console\Commands;

use App\Facades\User\User;
use Illuminate\Console\Command;

class RemoveLog extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cmsahdim:remove-log';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Hapus data log user yang sudah melebihi waktu 1 bulan';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $logs = User::getUserLogList([], 0, false);
        $dateNow = now()->format('Y-m-d H');

        foreach ($logs as $log) {
            $logDate = $log['created_at']->addMonths(1)->format('Y-m-d');
            if ($logDate == $dateNow)
                $log->delete();

                //sleep(rand(1, 5));
        }

        $this->info('Remove log user success');
    }
}
