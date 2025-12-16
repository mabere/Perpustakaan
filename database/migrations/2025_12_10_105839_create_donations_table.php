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
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat')->nullable();
            $table->integer('serial_number');
            $table->string('penyumbang');
            $table->string('institusi');
            $table->string('alamat')->nullable(); 
            // $table->string('judul');
            // $table->string('pengarang')->nullable();
            // $table->string('penerbit')->nullable();
            // $table->integer('tahun')->nullable();
            // $table->tinyInteger('jumlah')->nullable();
            $table->text('keterangan')->nullable(); 
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
