<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local')) {
            return;
        }

        User::firstOrCreate(
            ['email' => config('admin.email')],
            [
                'name' => 'Eduardo Robles',
                'password' => Hash::make(config('admin.password')),
            ]
        );
    }
}