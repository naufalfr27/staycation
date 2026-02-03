<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        DB::table('users')->truncate();

        $users = [
            [
                'name' => 'Staff',
                'email' => 'staff@gmail.com',
                'password' => Hash::make('staff123'),
                'role' => 'staff',
            ], 
            [
                'name' => 'Guest',
                'email' => 'guest@gmail.com',
                'password' => Hash::make('guest123'),
                'role' => 'guest',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }

        Schema::enableForeignKeyConstraints();
    }
}
