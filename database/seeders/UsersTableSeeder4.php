<?php

namespace Database\Seeders;

use Faker\Factory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder4 extends Seeder
{
    // chamada da seeder principal -> database/seeders/UsersTableSeeder.php
    public function run(): void
    {
         // 4-metodo de criação -> dados fake
        // use Faker\Factory;
        $faker = Factory::create("pt-br");
        $users = [];
        for ($i = 0; $i < 10; $i++) {
            $users[] = [
                "username" => $faker->userName(),
                "password" => bcrypt("senha"),
                "active" => (bool) rand(0, 1)
            ];
        }
        DB::table("user")->insert($users);
    }
}
