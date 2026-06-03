<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'=>'mahmoud mostafa',
            'email'=>'mahmoud@gmail.com',
            'password'=>Hash::make('password'),
            'phone_number'=>'01000000000'
        ]);

        DB::table('users')->insert([
            'name'=>'Admin system',
            'email'=>'admin@gmail.com',
            'password'=>Hash::make('password'),
            'phone_number'=>'01000000002'
        ]);
    }
}
