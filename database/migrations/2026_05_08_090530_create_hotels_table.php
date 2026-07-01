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
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->string('gambar');
            $table->string('tipe_kamar');
            $table->decimal('harga_per_malam', 12, 2);
            $table->text('fasilitas');
            $table->enum('status', ['Tersedia', 'Terisi']);
            $table->integer('kapasitas_orang');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotels');
    }
};