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
     * Run the database seeds.
     */
    public function run(): void
    {
        //atraves desta seeder principal eu poderei executar todas as outras de uma so vez, ou seja, eu posso chamar as outras seeders dentro desta seeder principal
        $this->call([
            UsersTableSeeder1::class,
            UsersTableSeeder2::class,
            UsersTableSeeder3::class,
            UsersTableSeeder4::class
        ]);
        // para rodar apenas as seeders
        // php artisan db:seed --class=UsersTableSeeder

        // para rodar as migrations e as seeders
        // php artisan migrate:refresh --seed --seeder=UsersTableSeeder
    }

}//final da classe
