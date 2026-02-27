<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder2 extends Seeder
{
   // chamada da seeder principal -> database/seeders/UsersTableSeeder.php
    public function run(): void
    {
        // 2-metodo de criação ->multiplos registros
        // use Illuminate\Support\Facades\DB;
        $users = [
            [
                "username" => "user2",
                "password" => bcrypt("senha"),
                "active" => false
            ],
            [
                "username" => "user3",
                "password" => bcrypt("outrasenha"),
                "active" => true
            ],
        ];
        // use Illuminate\Support\Facades\DB;
        DB::table("user")->insert($users);
    }
}
