<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Promotion;  // Use the Promotion model

class PromotionSeeder extends Seeder
{
    public function run()
    {
        Promotion::create([
            'title' => 'Welcome Bonus',
            'description' => 'Get a 100% bonus on your first deposit up to ₦5000.',
            'status' => 'active',
            'bonus_amount' => 5000,
        ]);

        Promotion::create([
            'title' => 'Referral Bonus',
            'description' => 'Earn ₦1000 for each friend you refer who makes their first deposit.',
            'status' => 'active',
            'bonus_amount' => 1000,
        ]);

        Promotion::create([
            'title' => 'Loyalty Rewards',
            'description' => 'Earn rewards as you deposit and participate in the platform.',
            'status' => 'active',
            'bonus_amount' => 2000,
        ]);

        Promotion::create([
            'title' => 'Seasonal Sale',
            'description' => 'Get 20% off on all deposits made in December.',
            'status' => 'inactive',
            'bonus_amount' => 0,
        ]);

        Promotion::create([
            'title' => 'Anniversary Offer',
            'description' => 'Celebrate with us! Get a 50% bonus on your next deposit.',
            'status' => 'active',
            'bonus_amount' => 2500,
        ]);

        Promotion::create([
            'title' => 'Birthday Bonus',
            'description' => 'Receive a special bonus for your birthday month.',
            'status' => 'active',
            'bonus_amount' => 1500,
        ]);

        Promotion::create([
            'title' => 'Flash Sale',
            'description' => 'A surprise 30% bonus on all deposits made today only.',
            'status' => 'inactive',
            'bonus_amount' => 3000,
        ]);
    }
}
