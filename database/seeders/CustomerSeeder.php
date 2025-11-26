<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CustomerSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'customer@tokokita.com'], // email khusus customer
            [
                'nama' => 'Customer Toko Kita',
                'password' => Hash::make('customer123'), // password customer
                'role' => 'customer'
            ]
        );
    }
}
