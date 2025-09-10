<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_xx_xx_xxxxxx_create_treasure_hunts_table.php
public function up()
{
    Schema::create('treasure_hunts', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Name of the treasure hunt
        $table->text('description'); // A description of the treasure hunt
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('treasure_hunts');
}

};
