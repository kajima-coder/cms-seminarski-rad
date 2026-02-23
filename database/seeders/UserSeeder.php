<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $adminRole = \App\Models\Role::where('slug', 'administrator')->first();

        \App\Models\User::create([
        'name' => 'Super',
        'email' => 'admin@admin.com',
        'password' => bcrypt('password'),
        'role_id' => $adminRole->id
    ]);
    }
}
