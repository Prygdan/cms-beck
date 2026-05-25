<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate([
            'name'              =>  'Admin',
            'email'             =>  'admin@shop.mail',
            'password'          =>  'qwerty1230',
            'role'              =>  'admin',
            'email_verified_at' =>  now()
        ]);
    }
}