<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RemoveTokenResetPassword extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cmsahdim:remove-token-reset-password';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Menghapus token reset password yang sudah kedaluarsa';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $passwordReset = DB::table('password_resets')->get();
        $timeNow = now()->format('Y-m-d H');

        foreach ($passwordReset as $key => $value) {
            $createdAt = Carbon::parse($value->created_at)->addHours(3)->format('Y-m-d H');
            if ($timeNow >= $createdAt)
                DB::table('password_resets')->where('token', $value->token)->delete();
                
                // sleep(rand(1, 5));
        }

        $this->info('Remove token expired reset password success');
    }
}
