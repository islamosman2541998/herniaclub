<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/** First dashboard account. Email and password come from ADMIN_EMAIL / ADMIN_PASSWORD in .env. */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (User::where('username', 'admin')->exists()) {
            return;
        }
        $password = config('app.admin_password');
        if (! $password) {
            throw new \RuntimeException('Set ADMIN_PASSWORD in .env (then run php artisan config:clear) before creating the first admin.');
        }

        User::create([
            'username' => 'admin',
            'name' => 'مدير الموقع',
            'email' => config('app.admin_email'),
            'password' => $password,
            'role' => 'admin',
            'is_active' => true,
        ]);
    }
}
