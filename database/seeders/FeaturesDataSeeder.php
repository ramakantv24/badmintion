<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Features;

class FeaturesDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Features::truncate();
        Features::updateOrCreate(
            ['name' => 'Parking Available','avatar' => null],
            ['id' => 1]
        );
        Features::updateOrCreate(
            ['name' => 'Food Available','avatar' => null],
            ['id' => 2]
        );
        Features::updateOrCreate(
            ['name' => 'Changing Room Available','avatar' => null],
            ['id' => 3]
        );
        Features::updateOrCreate(
            ['name' => 'Waiting Room Available','avatar' => null],
            ['id' => 4]
        );
    }
}
