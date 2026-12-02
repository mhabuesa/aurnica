<?php

namespace App\Console\Commands;

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Console\Command;

class BootstrapSuperAdmin extends Command
{
    protected $signature = 'roles:bootstrap-super-admin {email : Email of the existing admin user}';

    protected $description = 'Create permissions and grant the Super Admin role to an existing user';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (!$user) {
            $this->error('No user exists with that email. Create the admin user first.');

            return self::FAILURE;
        }

        if ((string) $user->status !== '1') {
            $this->error('The selected user is disabled. Enable the account before granting Super Admin.');

            return self::FAILURE;
        }

        $seedExitCode = $this->call('db:seed', [
            '--class' => PermissionSeeder::class,
            '--force' => true,
        ]);

        if ($seedExitCode !== self::SUCCESS) {
            return $seedExitCode;
        }

        $user->assignRole('Super Admin');

        $this->info("Super Admin access granted to {$user->email}.");

        return self::SUCCESS;
    }
}
