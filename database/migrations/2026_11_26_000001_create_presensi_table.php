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
        Schema::create('presensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
            $table->date('tanggal');
            $table->string('status', 20)->default('HADIR'); // HADIR, SAKIT, IZIN, ALPA
            $table->time('waktu_masuk')->nullable();
            $table->string('keterangan')->nullable();
            $table->string('metode', 30)->default('guru'); // guru, admin, mandiri
            $table->foreignId('dicatat_oleh')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->unique(['siswa_id', 'tanggal'], 'presensi_siswa_tanggal_unique');
            $table->index(['kelas_id', 'tanggal'], 'presensi_kelas_tanggal_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presensi');
    }
};
