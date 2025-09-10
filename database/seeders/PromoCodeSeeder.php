<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PromoCodeSeeder extends Seeder
{
    public function run()
    {
       $promoCodes = [
    [
        'code' => 'WELCOME2024',
        'promotion_id' => 1,
        'status' => 'active',  // Valid value
    ],
    [
        'code' => 'REFERRAL1000',
        'promotion_id' => 2,
        'status' => 'active',  // Valid value
    ],
    [
        'code' => 'LOYALTYBONUS',
        'promotion_id' => 3,
        'status' => 'active',  // Valid value
    ],
    [
        'code' => 'SEASONALSALE',
        'promotion_id' => 4,
        'status' => 'expired',  // Change inactive to expired or used
    ],
    [
        'code' => 'ANNIVERSARY50',
        'promotion_id' => 5,
        'status' => 'active',  // Valid value
    ],
    [
        'code' => 'BIRTHDAYGIFT',
        'promotion_id' => 6,
        'status' => 'active',  // Valid value
    ],
];


        foreach ($promoCodes as $promoCode) {
            // Check if the promo code already exists in the database
            if (!DB::table('promo_codes')->where('code', $promoCode['code'])->exists()) {
                DB::table('promo_codes')->insert([
                    'code' => $promoCode['code'],
                    'promotion_id' => $promoCode['promotion_id'],
                    'status' => $promoCode['status'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
