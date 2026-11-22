<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Mengubah nama rombel kelas agar tidak menggunakan penamaan jurusan IPA/IPS
     * (sesuai Kurikulum Merdeka Fase E yang hanya menggunakan Kelas X-1, X-2, X-3, dst.)
     */
    public function up(): void
    {
        DB::table('kelas')->where('nama_kelas', 'Kelas X MIPA 1')->update(['nama_kelas' => 'Kelas X-1']);
        DB::table('kelas')->where('nama_kelas', 'X MIPA 1')->update(['nama_kelas' => 'Kelas X-1']);
        DB::table('kelas')->where('nama_kelas', 'Kelas X MIPA 2')->update(['nama_kelas' => 'Kelas X-2']);
        DB::table('kelas')->where('nama_kelas', 'X MIPA 2')->update(['nama_kelas' => 'Kelas X-2']);
        DB::table('kelas')->where('nama_kelas', 'Kelas X IPS 1')->update(['nama_kelas' => 'Kelas X-3']);
        DB::table('kelas')->where('nama_kelas', 'X IPS 1')->update(['nama_kelas' => 'Kelas X-3']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('kelas')->where('nama_kelas', 'Kelas X-1')->update(['nama_kelas' => 'Kelas X MIPA 1']);
        DB::table('kelas')->where('nama_kelas', 'Kelas X-2')->update(['nama_kelas' => 'Kelas X MIPA 2']);
        DB::table('kelas')->where('nama_kelas', 'Kelas X-3')->update(['nama_kelas' => 'Kelas X IPS 1']);
    }
};
