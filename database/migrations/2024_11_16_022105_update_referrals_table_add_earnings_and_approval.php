<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('referrals', function (Blueprint $table) {
            // Add a new column to track deposit approval status
            $table->boolean('deposit_approved')->default(false)->after('deposit_made');

            // Add a new column to track the earnings of the referrer
            $table->decimal('earnings', 10, 2)->default(0.00)->after('deposit_approved');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('referrals', function (Blueprint $table) {
            // Drop the added columns
            $table->dropColumn('deposit_approved');
            $table->dropColumn('earnings');
        });
    }
};
