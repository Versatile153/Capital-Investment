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
    Schema::create('investments', function (Blueprint $table) {
        $table->id(); // Primary Key
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Foreign key to users table
        $table->string('investment_plan'); // Selected investment plan
        $table->decimal('amount', 15, 2); // Investment amount
        $table->timestamps(); // Created at and Updated at
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investments');
    }
};
