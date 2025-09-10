<?php
// database/migrations/xxxx_xx_xx_xxxxxx_add_device_and_ip_address_to_activity_logs_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDeviceAndIpAddressToActivityLogsTable extends Migration
{
    public function up()
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->string('device')->nullable()->after('description');  // Add device column
            $table->string('ip_address')->nullable()->after('device');  // Add ip_address column
        });
    }

    public function down()
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropColumn('device');  // Drop device column
            $table->dropColumn('ip_address');  // Drop ip_address column
        });
    }
}
