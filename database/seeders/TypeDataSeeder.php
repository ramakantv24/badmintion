<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CourtType;

class TypeDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        CourtType::truncate();
        CourtType::updateOrCreate(
            ['name' => 'Wooden'],
            ['id' => 1]
        );
        CourtType::updateOrCreate(
            ['name' => 'Synthetic'],
            ['id' => 2]
        );
    }
}
