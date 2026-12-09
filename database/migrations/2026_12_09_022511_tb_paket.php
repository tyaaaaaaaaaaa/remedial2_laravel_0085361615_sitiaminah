<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tb_paket',function (Blueprint $table) {
            $table->increments('id_paket')->unique();
            $table->string('kode_resi');
            $table->string('nama_pengirim');
            $table->string('tujuan_pengirim');
            $table->integer('berat_kg');
            $table->date('tanggal_kirim');
            $table->enum('status',['Diproses','Terkirim'])->default('Diproses');
            $table->timestamp('');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_paket');
    }
};
