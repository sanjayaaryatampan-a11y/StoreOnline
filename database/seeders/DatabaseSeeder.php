<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
public function run()
{
    \App\Models\User::create([
        'nama'=>'Admin',
        'email'=>'admin@toko.test',
        'password'=>\Illuminate\Support\Facades\Hash::make('password'),
        'role'=>'admin'
    ]);

    \App\Models\User::create([
        'nama'=>'Customer',
        'email'=>'customer@toko.test',
        'password'=>\Illuminate\Support\Facades\Hash::make('password'),
        'role'=>'customer'
    ]);

    \App\Models\Category::create(['nama'=>'Umum']);
    \App\Models\Category::create(['nama'=>'Elektronik']);
    \App\Models\Category::create(['nama'=>'Pakaian']);
}
}
