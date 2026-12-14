<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'admin:create';

    /**
     * The console command description.
     */
    protected $description = 'Securely create or update an authorized Aarav Enterprises administrator account';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = trim((string) $this->ask('Administrator full name'));
        $email = strtolower(trim((string) $this->ask('Administrator email address')));

        $validator = Validator::make(
            ['name' => $name, 'email' => $email],
            [
                'name' => ['required', 'string', 'max:120'],
                'email' => ['required', 'email', 'max:190'],
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $password = (string) $this->secret('Administrator password (minimum 8 characters)');
        $confirm = (string) $this->secret('Confirm password');

        if (strlen($password) < 8) {
            $this->error('Password must be at least 8 characters long.');

            return self::FAILURE;
        }

        if (! hash_equals($password, $confirm)) {
            $this->error('Password confirmation does not match.');

            return self::FAILURE;
        }

        $user = User::query()->firstOrNew(['email' => $email]);
        $isUpdate = $user->exists;

        $user->name = $name;
        $user->password = $password;
        $user->is_admin = true;
        $user->email_verified_at = $user->email_verified_at ?? now();
        $user->save();

        $action = $isUpdate ? 'updated' : 'created';
        $this->info("Administrator account {$action} for {$user->email}.");

        return self::SUCCESS;
    }
}
