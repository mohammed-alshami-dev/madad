<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => env('ADMIN_EMAIL', 'admin@madad.test')]);
        $admin->name = 'Madad Admin';
        $admin->password = Hash::make(env('ADMIN_PASSWORD', 'password'));
        $admin->email_verified_at = now();
        $admin->forceFill(['type' => 'admin'])->save();

        $this->call(ContentSeeder::class);
    }
}
