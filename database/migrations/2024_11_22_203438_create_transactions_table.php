<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // database/migrations/xxxx_xx_xx_create_transactions_table.php
public function up()
{
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained(); // reference to users table
        $table->enum('transaction_type', ['deposit', 'withdrawal', 'betting', 'winnings']);
        $table->float('amount');
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('transactions');
}

};
