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
        Schema::create('kandidat', function (Blueprint $table) {
            $table->id();
            // Menghubungkan kandidat ke jabatan yang spesifik
            $table->foreignId('jabatan_id')->constrained('jabatan')->onDelete('cascade');
            $table->string('nama_kandidat');
            $table->string('foto')->nullable(); // Path ke file foto, boleh kosong
            $table->text('visi_misi')->nullable(); // Visi & Misi, boleh kosong
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kandidat');
    }
};