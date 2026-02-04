<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class ResetAdminPassword extends Command
{
    protected $signature = 'dental:reset-admin-password {--password=admin123 : The new password}';

    protected $description = 'Set admin@clinic.com password (e.g. after using existing DB with old hash)';

    public function handle(): int
    {
        $user = User::where('email', 'admin@clinic.com')->first();

        if (!$user) {
            $this->error('Admin user (admin@clinic.com) not found.');
            return self::FAILURE;
        }

        $password = $this->option('password');
        $user->password = $password;
        $user->save();

        $this->info("Password for admin@clinic.com has been set to: {$password}");
        $this->info('You can now log in with these credentials.');

        return self::SUCCESS;
    }
}
