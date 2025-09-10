<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SportsAndMatchesSeeder extends Seeder
{
    public function run()
    {
        // Seed sports table
        $sports = [
            ['name' => 'Football', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Basketball', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tennis', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('sports')->insert($sports);

        // Fetch sport IDs
        $sportIds = DB::table('sports')->pluck('id')->toArray();

        // Seed matches table
        $matches = [];
        foreach ($sportIds as $sportId) {
            for ($i = 0; $i < 5; $i++) {
                $matches[] = [
                    'sport_id' => $sportId,
                    'team_1' => 'Team ' . strtoupper(uniqid()),
                    'team_2' => 'Team ' . strtoupper(uniqid()),
                    'match_time' => now()->addDays(rand(1, 30))->addHours(rand(0, 23))->format('Y-m-d H:i:s'),
                    'status' => 'upcoming', // Default status for new matches
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        DB::table('matches')->insert($matches);
    }
}
