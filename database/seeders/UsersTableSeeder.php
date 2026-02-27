<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory;


class UsersTableSeeder extends Seeder
{
    /**
     * Método reponsavel para criar os dados para povoar a tabela
     */
    // ==============================================================
    // CRIAÇÃO DE SEEDER
    // ==============================================================
    // php artisan make:seeder UsersTableSeeder

    // ==============================================================
    // RODAR A SEEDER
    // ==============================================================
    // php artisan db:seed --class=UserTableSeeder


    public function run(): void
    {
        // 1 - metodo de criação -> metodo direto
        // use Illuminate\Support\Facades\DB;
        // DB::table("user")->insert([
        //     "username" => "user1",
        //     "password" => bcrypt("senha"),
        //     // "password" => password_hash("senha", PASSWORD_DEFAULT),
        //     "active" => true
        // ]);


        // 2-metodo de criação ->multiplos registros
        // use Illuminate\Support\Facades\DB;
        // $users = [
        //     [
        //         "username" => "user2",
        //         "password" => bcrypt("senha"),
        //         "active" => false
        //     ],
        //     [
        //         "username" => "user3",
        //         "password" => bcrypt("outrasenha"),
        //         "active" => true
        //     ],
        // ];
        // use Illuminate\Support\Facades\DB;
        // DB::table("user")->insert($users);


        // 3-metodo de criação -> valores randomicos
        // $users = [];
        // for ($i = 0; $i < 10; $i++) {
        //     $users[] = [
        //         // use Illuminate\Support\Str;
        //         "username" => Str::random(10),
        //         "password" => bcrypt("senha"),
        //         "active" => (bool) rand(0, 1)
        //     ];
        // }
        // // use Illuminate\Support\Facades\DB;
        // DB::table("user")->insert($users);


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

}//final da classe


