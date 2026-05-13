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
        Schema::create('pasiens', function (Blueprint $table) {
            // PK & FK: Mengacu ke tabel users
            // primary() memastikan satu user hanya punya satu data pasien (One-to-One)
            $table->foreignId('user_id')->primary()->constrained('users')->onDelete('cascade');
            
            $table->string('no_rm')->unique(); // Nomor Rekam Medis (Unik)
            $table->string('nama_lengkap');
            $table->date('tgl_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']); // Sesuai ENUM di ERD
            $table->text('alamat');
            $table->string('no_hp');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pasiens');
    }
};
