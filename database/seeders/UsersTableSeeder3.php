<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UsersTableSeeder3 extends Seeder
{
    // chamada da seeder principal -> database/seeders/UsersTableSeeder.php
    public function run(): void
    {
        // 3-metodo de criação -> valores randomicos
        $users = [];
        for ($i = 0; $i < 10; $i++) {
            $users[] = [
                // use Illuminate\Support\Str;
                "username" => Str::random(10),
                "password" => bcrypt("senha"),
                "active" => (bool) rand(0, 1)
            ];
        }
        // // use Illuminate\Support\Facades\DB;
        DB::table("user")->insert($users);
    }
}
