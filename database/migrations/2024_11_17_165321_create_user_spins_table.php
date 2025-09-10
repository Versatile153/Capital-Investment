<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserSpinsTable extends Migration
{
    public function up()
    {
        Schema::create('user_spins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('email');
            $table->string('account_details');
            $table->decimal('amount_deducted', 10, 2);
            $table->decimal('amount_won', 10, 2);
            $table->integer('spin_level');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_spins');
    }
}
