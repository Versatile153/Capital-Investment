<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PromoCodeSeederAdditional extends Seeder
{
    public function run()
    {
        $promoCodes = [
            [
                'code' => 'WINTER20',
                'promotion_id' => 7, // Example promotion ID
                'status' => 'active',  // Valid value
            ],
            [
                'code' => 'SUMMERSALE',
                'promotion_id' => 8, // Example promotion ID
                'status' => 'active',  // Valid value
            ],
            [
                'code' => 'BLACKFRIDAY',
                'promotion_id' => 9, // Example promotion ID
                'status' => 'active',  // Valid value
            ],
            [
                'code' => 'VIPACCESS',
                'promotion_id' => 10, // Example promotion ID
                'status' => 'expired',  // Valid value (can be 'active', 'expired', or 'used')
            ],
            [
                'code' => 'NEWYEAR2024',
                'promotion_id' => 11, // Example promotion ID
                'status' => 'active',  // Valid value
            ],
            [
                'code' => 'LOYALCUSTOMER',
                'promotion_id' => 12, // Example promotion ID
                'status' => 'used',  // Valid value (can be 'active', 'expired', or 'used')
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
