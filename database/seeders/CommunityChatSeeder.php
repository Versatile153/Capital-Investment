<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class CommunityChatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create();

        // Array of praise messages for Sure555 company
        $praiseMessages = [
            "I just won big, thanks to Sure555! 🎉",
            "Sure555 Play and Win is the best platform! 🏆",
            "I love the rewards on Sure555, amazing! 💰",
            "Sure555 is my go-to place for fun and rewards. 🎮",
            "Just joined Sure555, and it's already exciting! 🚀",
            "Amazing winnings on Sure555 today! Thank you! 💵",
            "Best jackpot experience ever, thanks Sure555! 🎯",
            "Sure555 is an incredible platform for winning big! 💥",
            "I can't believe how easy it is to win on Sure555! 😲",
            "Sure555 Play and Win is life-changing! 🌟"
        ];

        // Insert 30 records: 20 random and 10 praise messages
        for ($i = 0; $i < 20; $i++) {
            DB::table('community_chats')->insert([
                'player_name' => $faker->name,  // Random player name
                'message' => $faker->sentence,  // Random message
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Insert 10 praise messages for Sure555
        for ($i = 0; $i < 10; $i++) {
            DB::table('community_chats')->insert([
                'player_name' => $faker->name,  // Random player name
                'message' => $praiseMessages[array_rand($praiseMessages)],  // Random praise message
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}


