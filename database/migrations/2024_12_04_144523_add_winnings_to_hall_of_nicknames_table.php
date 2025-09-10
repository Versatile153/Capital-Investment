<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWinningsToHallOfNicknamesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hall_of_nicknames', function (Blueprint $table) {
            $table->integer('winnings')->default(0); // Add 'winnings' column to the table
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hall_of_nicknames', function (Blueprint $table) {
            $table->dropColumn('winnings'); // Drop the 'winnings' column if needed
        });
    }
}
