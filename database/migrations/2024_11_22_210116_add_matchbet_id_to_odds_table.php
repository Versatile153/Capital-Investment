<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMatchbetIdToOddsTable extends Migration
{
    public function up()
    {
        Schema::table('odds', function (Blueprint $table) {
            $table->foreignId('matchbet_id')->constrained('matchbets')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('odds', function (Blueprint $table) {
            $table->dropForeign(['matchbet_id']);
            $table->dropColumn('matchbet_id');
        });
    }
}
