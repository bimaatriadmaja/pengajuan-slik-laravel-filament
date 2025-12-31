<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permohonans', function (Blueprint $table) {
            $table->id();
            $table->date('tgl_permintaan');
            $table->string('nik');
            $table->string('ttl');
            $table->string('nama_debitur');
            $table->text('tujuan');
            $table->enum('status', ['belum dicek', 'pending', 'sudah dicek'])->default('belum dicek');
            $table->text('keterangan')->nullable();
            $table->string('lampiran')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permohonans');
    }
};
