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
    Schema::table('profiles', function (Blueprint $table) {
        $table->string('ethereum_wallet')->nullable()->after('bank_name');
        $table->string('bitcoin_wallet')->nullable()->after('ethereum_wallet');
        $table->string('usdt_wallet')->nullable()->after('bitcoin_wallet');
    });
}

public function down()
{
    Schema::table('profiles', function (Blueprint $table) {
        $table->dropColumn(['ethereum_wallet', 'bitcoin_wallet', 'usdt_wallet']);
    });
}

};
