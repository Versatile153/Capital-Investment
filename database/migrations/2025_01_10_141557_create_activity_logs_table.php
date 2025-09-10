<?php

// database/migrations/xxxx_xx_xx_create_activity_logs_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateActivityLogsTable extends Migration
{
    public function up()
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Link to users table
            $table->string('activity_type'); // E.g., login, transaction, KYC submission
            $table->text('description'); // Details about the activity
            $table->timestamp('created_at')->useCurrent(); // Time of the activity
        });
    }

    public function down()
    {
        Schema::dropIfExists('activity_logs');
    }
}

