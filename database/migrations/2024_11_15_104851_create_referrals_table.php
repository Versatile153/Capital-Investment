<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('referrals', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id'); // The referred person
        $table->unsignedBigInteger('referrer_id'); // The referrer
        $table->boolean('deposit_made')->default(false); // Track approved deposits
        $table->timestamps();

        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('referrer_id')->references('id')->on('users')->onDelete('cascade');
    });
}

public function down()
{
    Schema::dropIfExists('referrals');
}

};
