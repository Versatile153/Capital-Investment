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
    Schema::create('alerts', function (Blueprint $table) {
        $table->id(); // Primary key
        $table->string('name'); // Name of the user
        $table->string('country'); // Country name
        $table->decimal('earnings', 15, 2); // Earnings (max 15 digits, 2 decimal places)
        $table->string('plans'); // Plans associated with the user
        $table->timestamps(); // Created_at and updated_at timestamps
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};
