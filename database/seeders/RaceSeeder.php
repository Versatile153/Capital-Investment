<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
  use App\Models\Race;
use App\Models\Participant;

class RaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
 

public function run() {
    $race = Race::create(['status' => 'pending']);
    for ($i = 1; $i <= 5; $i++) {
        Participant::create([
            'race_id' => $race->id,
            'name' => 'Car ' . $i,
            'odds' => rand(100, 500) / 100, // Random odds like 1.5, 2.0
        ]);
    }
}

}
