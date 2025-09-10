<?php

namespace Database\Seeders;
// database/seeders/NotificationSeeder.php
use Illuminate\Database\Seeder;
use App\Models\Notification;

class NotificationSeeder extends Seeder
{
    public function run()
    {
        Notification::create(['title' => 'Welcome', 'message' => 'Thank you for visiting our website!']);
        Notification::create(['title' => 'Update', 'message' => 'Our services are now available 24/7.']);
    }
}

