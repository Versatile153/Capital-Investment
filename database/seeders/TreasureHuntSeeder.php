<?php
// database/seeders/TreasureHuntSeeder.php
namespace Database\Seeders;

use App\Models\TreasureHunt;
use App\Models\Clue;
use Illuminate\Database\Seeder;

class TreasureHuntSeeder extends Seeder
{
    public function run()
    {
        $treasureHunt = TreasureHunt::create([
            'name' => 'Treasure Hunt 1',
            'description' => 'A fun treasure hunt game.'
        ]);

        $treasureHunt->clues()->createMany([
            ['title' => 'Clue 1', 'clue_text' => 'Where the sun rises.', 'correct_answer' => 'East'],
            ['title' => 'Clue 2', 'clue_text' => 'A famous red fruit.', 'correct_answer' => 'Apple'],
        ]);
    }
}
