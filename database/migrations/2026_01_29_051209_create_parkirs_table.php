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
    Schema::create('parkirs', function (Blueprint $table) {
        $table->id();
        $table->string('jenis_kendaraan');
        $table->string('plat_nomor');
        $table->integer('tarif');
        $table->timestamp('waktu_mulai');
        $table->timestamp('waktu_selesai')->nullable();
        $table->integer('total_biaya')->nullable();
        $table->string('status')->default('parkir');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parkirs');
    }
};
