<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder1 extends Seeder
{
    // chamada da seeder principal -> database/seeders/UsersTableSeeder.php
    public function run(): void
    {
        // 1 - metodo de criação -> metodo direto
        // use Illuminate\Support\Facades\DB;
        DB::table("user")->insert([
            "username" => "user1",
            "password" => bcrypt("senha"),
            // "password" => password_hash("senha", PASSWORD_DEFAULT),
            "active" => true
        ]);
    }
}
