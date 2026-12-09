<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Password;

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
        Password::broker()->getRepository()->deleteExpired();
        $this->info('Expired password reset tokens cleared.');
    }
}
