<?php

namespace App\Console\Commands;

use App\Facades\User\User;
use Illuminate\Console\Command;

class RemoveLoginFailed extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cmsahdim:remove-login-failed';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Hapus data gagal login agar form di sisi user kembali terbuka';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $faileds = User::getLoginFailedList([], 0, false);
        $timeNow = now()->format('Y-m-d H');

        foreach ($faileds as $key => $value) {
            $hour = config('cmsConfig.module.user.auth.login_lock.time');
            $failedTime = $value['failed_time']->addHours($hour)->format('Y-m-d H');
            if ($timeNow >= $failedTime)
                $value->delete();
                
                // sleep(rand(1, 5));
        }

        $this->info('Remove data login failed success');
    }
}
