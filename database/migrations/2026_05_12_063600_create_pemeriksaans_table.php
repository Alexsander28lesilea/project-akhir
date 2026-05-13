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
       Schema::create('pemeriksaans', function (Blueprint $table) {
    $table->id('id_pemeriksaan');
    
    // Foreign Keys
    $table->foreignId('user_id_pasien')->constrained('pasiens', 'user_id'); 
    $table->foreignId('user_id_pegawai')->constrained('pegawais', 'user_id');

    $table->date('tanggal_pemeriksaan');
    $table->decimal('tinggi_badan', 5, 2);
    $table->decimal('berat_badan', 5, 2);
    $table->integer('lingkar_perut');
    $table->string('tekanan_darah');
    $table->integer('gula_darah');
    $table->integer('kolesterol');
    $table->text('riwayat_keluarga')->nullable();
    $table->boolean('merokok');
    $table->text('aktivitas_fisik');
    $table->timestamps();
});

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemeriksaans');
    }
};
