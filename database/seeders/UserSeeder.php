<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('users')->insert([

                    //ADMIN
            [
                "name" => "admin",
                "username" =>  "admin",
                "email" =>  "admin@gmail.com",
                "password" =>  Hash::make(111),
                "role" =>  "admin",
                "status" =>  "1",
            ],
                      //staff
            [
                "name" => "staff",
                "username" => "staff",
                "email" =>  "staff@gmail.com",
                "password" => Hash::make(111),
                "role" =>  "staff",
                "status" =>  "1",
            ],
                      //USER
            [
                "name" => "student",
                "username" => "student",
                "email" => "student@gmail.com",
                "password" =>  Hash::make(111),
                "role" =>  "student",
                "status" => "1",
            ],
            ]
        );
    }
}
