<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::truncate();
        User::updateOrCreate(
            ['role' => 'admin','name' => 'Admin', 'email' => 'admin@gmail.com', 'password' => Hash::make('admin@123')],
            ['id' => 1]
        );
    }
}
