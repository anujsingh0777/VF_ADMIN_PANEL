<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\AdminUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {

            AdminUser::create([
                'name' => 'Anuj ' . $i,
                'email' => 'anuj' . $i . '@example.com',
                'password' => Hash::make('123456'),
                'is_active' => true
            ]);
        }
    }
}
