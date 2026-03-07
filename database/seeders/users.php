<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class users extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'first_name' => 'Mohammad',
                'last_name' => 'Atiyyat',
                'email' => 'mohammad@example.com',
                'password' => bcrypt('password'),
            ],
        ]);
    }
}
