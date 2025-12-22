<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Admin::create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'mobile' => 'admin@gmail.com',
            'password' => 'password',
            'is_active' => true,
        ]);
    }
}
