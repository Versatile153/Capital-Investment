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
    Schema::table('user_treasure_hunt_progress', function (Blueprint $table) {
        $table->integer('clues_solved')->default(0)->after('user_id'); // Replace 'user_id' with an appropriate column
    });
}

public function down()
{
    Schema::table('user_treasure_hunt_progress', function (Blueprint $table) {
        $table->dropColumn('clues_solved');
    });
}

};
