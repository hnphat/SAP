<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIpChamCongToCaLamTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ca_lam', function (Blueprint $table) {
            $table->string('ip_cham_cong')->nullable()->after('ra_chieu');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ca_lam', function (Blueprint $table) {
            $table->dropColumn('ip_cham_cong');
        });
    }
}
