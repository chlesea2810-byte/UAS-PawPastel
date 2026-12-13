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
        Schema::create('hewan_peliharaans', function (Blueprint $table) {
            $table->id();
            $table->string('id_hewan')->unique();
            $table->string('gambar')->nullable();
            $table->string('nama_hewan');
            $table->string('jenis');
            $table->string('usia');
            $table->string('pemilik');
            $table->string('ras_spesies');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hewan_peliharaans');
    }
};
