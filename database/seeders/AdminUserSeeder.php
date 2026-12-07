<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@phpkicks.test'],
            [
                'name' => 'Store Admin',
                'password' => Hash::make('Admin12345!'),
            ]
        );

        $admin->is_admin = true;
        $admin->save();
    }
}