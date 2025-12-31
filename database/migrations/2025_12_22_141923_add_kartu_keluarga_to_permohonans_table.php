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
        Schema::table('permohonans', function (Blueprint $table) {
            $table->string('kartu_keluarga')->nullable()->after('lampiran');
        });
    }

    public function down()
    {
        Schema::table('permohonans', function (Blueprint $table) {
            $table->dropColumn('kartu_keluarga');
        });
    }
};
