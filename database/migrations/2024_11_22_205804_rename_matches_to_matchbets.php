<?php



use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameMatchesToMatchbets extends Migration
{
    public function up()
    {
        Schema::rename('matches', 'matchbets');
    }

    public function down()
    {
        Schema::rename('matchbets', 'matches');
    }
}

