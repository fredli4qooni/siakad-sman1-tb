<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Bersihkan duplikat log lama jika ada (hanya simpan record ID terbaru per pendaftar_id)
        $duplicates = DB::table('sync_log')
            ->select('pendaftar_id', DB::raw('MAX(id) as max_id'))
            ->whereNotNull('pendaftar_id')
            ->groupBy('pendaftar_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $dup) {
            DB::table('sync_log')
                ->where('pendaftar_id', $dup->pendaftar_id)
                ->where('id', '<', $dup->max_id)
                ->delete();
        }

        // 2. Tambahkan batasan UNIQUE pada pendaftar_id agar tidak pernah terjadi entri ganda
        $indexes = collect(Schema::getIndexes('sync_log'))->pluck('name')->toArray();

        Schema::table('sync_log', function (Blueprint $table) use ($indexes) {
            if (!in_array('sync_log_pendaftar_id_unique', $indexes)) {
                $table->unique('pendaftar_id', 'sync_log_pendaftar_id_unique');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $indexes = collect(Schema::getIndexes('sync_log'))->pluck('name')->toArray();

        Schema::table('sync_log', function (Blueprint $table) use ($indexes) {
            if (!in_array('sync_log_pendaftar_id_index', $indexes)) {
                $table->index('pendaftar_id', 'sync_log_pendaftar_id_index');
            }
            if (in_array('sync_log_pendaftar_id_unique', $indexes)) {
                $table->dropUnique('sync_log_pendaftar_id_unique');
            }
        });
    }
};
