<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name'              => 'Admin',
                'email'             => 'admin@gmail.com',
                'username'          => 'admin',
                'phone'             => '0857123456',
                'role'              => 1,                  
                'publisher_slug'    => null,                
                'password'          => bcrypt('12345678'),
            ],
            [
                'name'              => 'User Toha Putra',
                'email'             => 'toha@gmail.com',
                'username'          => 'tohaputra',
                'phone'             => '0899999999',
                'role'              => 2,                  
                'publisher_slug'    => 'tohaputra',       
                'password'          => bcrypt('12345678'),
            ],
            [
                'name'              => 'User Ummul Qura',
                'email'             => 'ummul@gmail.com',
                'username'          => 'ummulqura',
                'phone'             => '0811111111',
                'role'              => 2,
                'publisher_slug'    => 'ummulqura',
                'password'          => bcrypt('12345678'),
            ],
        ]);
    }
}
