<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@tokokita.com'], // email khusus admin
            [
                'nama' => 'Admin Toko Kita',
                'password' => Hash::make('admin123'), // password admin
                'role' => 'admin'
            ]
        );
    }
}
