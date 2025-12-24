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
            'firstname' => 'Admin',
            'lastname' => 'User',
            'mobile' => 'admin@gmail.com',
            'password' => 'password',
            'active' => true,
            'image' => 'https://via.placeholder.com/640x480.png?text=Admin+User',
        ]);
    }
}
