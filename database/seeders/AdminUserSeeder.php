<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed or update the administrator account when env credentials are provided.
     * Never hardcodes a production password.
     */
    public function run(): void
    {
        $email = strtolower(trim((string) config('hulumart.admin.email')));
        $password = trim((string) config('hulumart.admin.password'));
        $name = trim((string) config('hulumart.admin.name', 'Hulu Mart Admin'));

        if ($email === '' || $password === '') {
            $this->command?->warn('AdminUserSeeder skipped: set HULU_ADMIN_EMAIL and HULU_ADMIN_PASSWORD in environment variables.');

            return;
        }

        $user = User::query()->firstOrNew(['email' => $email]);
        $user->name = $name !== '' ? $name : 'Hulu Mart Admin';
        $user->password = $password;
        $user->is_admin = true;
        $user->email_verified_at ??= now();
        $user->save();

        $this->command?->info("AdminUserSeeder: admin account ready for {$email}.");
    }
}
