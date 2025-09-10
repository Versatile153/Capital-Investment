<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // database/migrations/YYYY_MM_DD_create_spelling_games_table.php

public function up()
{
    Schema::create('spelling_games', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');  // Assumes users table exists
        $table->integer('score')->default(0);
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('spelling_games');
}

};
