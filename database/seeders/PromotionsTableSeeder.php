<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PromotionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
  public function run()
{
    \App\Models\Promotion::create([
        'title' => 'Welcome Bonus',
        'description' => 'Get a 100% bonus on your first deposit up to ₦5000.',
        'status' => 'active',
        'bonus_amount' => 5000,
    ]);

    \App\Models\PromoCode::create([
        'code' => 'WELCOME100',
        'promotion_id' => 1, // assuming Welcome Bonus has ID 1
        'status' => 'active',
    ]);
}

}
