<?php

namespace App\Services;

use App\Models\Kelas;
use App\Models\Presensi;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PresensiService
{
    /**
     * Menyimpan presensi massal seluruh siswa dalam satu kelas pada tanggal tertentu.
     * Bersifat idempotent (updateOrCreate).
     */
    public function simpanPresensiKelas(
        int $kelasId,
        string $tanggal,
        array $absensiData,
        ?int $dicatatOleh = null,
        string $metode = 'guru'
    ): array {
        $kelas = Kelas::findOrFail($kelasId);
        $waktuSekarang = now()->format('H:i:s');
        $tercatat = 0;
        $tanggalStr = Carbon::parse($tanggal)->toDateString();

        DB::transaction(function () use ($kelas, $tanggalStr, $absensiData, $dicatatOleh, $metode, $waktuSekarang, &$tercatat) {
            foreach ($absensiData as $siswaId => $data) {
                $status = strtoupper($data['status'] ?? 'HADIR');
                if (!in_array($status, ['HADIR', 'SAKIT', 'IZIN', 'ALPA'])) {
                    $status = 'HADIR';
                }
                $keterangan = !empty($data['keterangan']) ? trim($data['keterangan']) : null;

                $existing = Presensi::where('siswa_id', $siswaId)
                    ->whereDate('tanggal', $tanggalStr)
                    ->first();

                // Tentukan status verifikasi guru & keterangan cerdas
                $statusVerifikasi = 'terverifikasi';
                if ($existing && $existing->metode === 'mandiri' && $status === 'ALPA') {
                    // Siswa absen mandiri tapi guru menandai Alpa (tidak ada di kelas)
                    $statusVerifikasi = 'dibatalkan';
                    if (!$keterangan) {
                        $keterangan = 'Dibatalkan Guru: Siswa tidak berada di ruang kelas saat jam KBM';
                    }
                } elseif ($status === 'HADIR' && $existing && $existing->metode === 'mandiri') {
                    if (!$keterangan) {
                        $keterangan = 'Hadir & dikonfirmasi fisik oleh Guru';
                    }
                }

                if ($existing) {
                    $existing->update([
                        'kelas_id' => $kelas->id,
                        'status' => $status,
                        'status_verifikasi' => $statusVerifikasi,
                        'waktu_masuk' => $status === 'HADIR' ? ($existing->waktu_masuk ?? $waktuSekarang) : null,
                        'keterangan' => $keterangan,
                        'metode' => $metode,
                        'dicatat_oleh' => $dicatatOleh,
                        'diverifikasi_oleh' => $dicatatOleh,
                    ]);
                } else {
                    Presensi::create([
                        'siswa_id' => $siswaId,
                        'kelas_id' => $kelas->id,
                        'tanggal' => $tanggalStr,
                        'status' => $status,
                        'status_verifikasi' => $statusVerifikasi,
                        'waktu_masuk' => $status === 'HADIR' ? $waktuSekarang : null,
                        'keterangan' => $keterangan,
                        'metode' => $metode,
                        'dicatat_oleh' => $dicatatOleh,
                        'diverifikasi_oleh' => $dicatatOleh,
                    ]);
                }

                $tercatat++;
            }
        });

        return [
            'success' => true,
            'message' => "Presensi untuk {$tercatat} siswa kelas {$kelas->nama_kelas} tanggal " . Carbon::parse($tanggal)->format('d/m/Y') . " berhasil disimpan.",
            'total' => $tercatat,
        ];
    }

    /**
     * Melakukan presensi mandiri oleh siswa pada hari ini.
     */
    public function presensiMandiriSiswa(Siswa $siswa, string $status = 'HADIR', ?string $keterangan = null): array
    {
        if (!$siswa->kelas_id) {
            return [
                'success' => false,
                'message' => 'Anda belum ditempatkan ke dalam rombel kelas. Hubungi operator sekolah.',
            ];
        }

        $tanggalHariIni = now()->toDateString();
        $presensiHariIni = Presensi::where('siswa_id', $siswa->id)
            ->whereDate('tanggal', $tanggalHariIni)
            ->first();

        if ($presensiHariIni && in_array($presensiHariIni->status, ['HADIR', 'IZIN', 'SAKIT'])) {
            return [
                'success' => true,
                'already' => true,
                'presensi' => $presensiHariIni,
                'message' => "Anda sudah melakukan presensi hari ini ({$presensiHariIni->status_label}) pada pukul " . Carbon::parse($presensiHariIni->waktu_masuk)->format('H:i') . " WIB.",
            ];
        }

        if ($presensiHariIni) {
            $presensiHariIni->update([
                'kelas_id' => $siswa->kelas_id,
                'status' => strtoupper($status),
                'status_verifikasi' => 'menunggu',
                'waktu_masuk' => now()->format('H:i:s'),
                'keterangan' => $keterangan ?? 'Presensi mandiri siswa (menunggu verifikasi guru)',
                'metode' => 'mandiri',
                'dicatat_oleh' => $siswa->user_id,
            ]);
            $presensi = $presensiHariIni;
        } else {
            $presensi = Presensi::create([
                'siswa_id' => $siswa->id,
                'kelas_id' => $siswa->kelas_id,
                'tanggal' => $tanggalHariIni,
                'status' => strtoupper($status),
                'status_verifikasi' => 'menunggu',
                'waktu_masuk' => now()->format('H:i:s'),
                'keterangan' => $keterangan ?? 'Presensi mandiri siswa (menunggu verifikasi guru)',
                'metode' => 'mandiri',
                'dicatat_oleh' => $siswa->user_id,
            ]);
        }

        return [
            'success' => true,
            'already' => false,
            'presensi' => $presensi,
            'message' => 'Presensi masuk hari ini berhasil dicatat pada pukul ' . now()->format('H:i') . ' WIB.',
        ];
    }

    /**
     * Menghitung statistik presensi seorang siswa (keseluruhan atau per periode).
     */
    public function hitungStatistikSiswa(int $siswaId, ?string $bulan = null, ?string $tahun = null): array
    {
        $query = Presensi::where('siswa_id', $siswaId);

        if ($bulan) {
            $query->whereMonth('tanggal', $bulan);
        }
        if ($tahun) {
            $query->whereYear('tanggal', $tahun);
        }

        $totalHari = (clone $query)->count();
        $hadir = (clone $query)->where('status', 'HADIR')->count();
        $sakit = (clone $query)->where('status', 'SAKIT')->count();
        $izin = (clone $query)->where('status', 'IZIN')->count();
        $alpa = (clone $query)->where('status', 'ALPA')->count();

        $persentase = $totalHari > 0 ? round(($hadir / $totalHari) * 100, 1) : 100.0;

        return [
            'total_hari' => $totalHari,
            'hadir' => $hadir,
            'sakit' => $sakit,
            'izin' => $izin,
            'alpa' => $alpa,
            'persentase_kehadiran' => $persentase,
            'persentase_hadir' => $persentase,
        ];
    }

    /**
     * Menghitung ringkasan status presensi pada satu rombel kelas untuk tanggal tertentu.
     */
    public function hitungStatistikKelas(int $kelasId, string $tanggal): array
    {
        $kelas = Kelas::withCount('siswa')->find($kelasId);
        $totalSiswa = $kelas ? $kelas->siswa_count : 0;

        $hadir = Presensi::where('kelas_id', $kelasId)->whereDate('tanggal', $tanggal)->where('status', 'HADIR')->count();
        $sakit = Presensi::where('kelas_id', $kelasId)->whereDate('tanggal', $tanggal)->where('status', 'SAKIT')->count();
        $izin = Presensi::where('kelas_id', $kelasId)->whereDate('tanggal', $tanggal)->where('status', 'IZIN')->count();
        $alpa = Presensi::where('kelas_id', $kelasId)->whereDate('tanggal', $tanggal)->where('status', 'ALPA')->count();

        $sudahPresensi = $hadir + $sakit + $izin + $alpa;
        $belumPresensi = max(0, $totalSiswa - $sudahPresensi);

        return [
            'total_siswa' => $totalSiswa,
            'sudah_presensi' => $sudahPresensi,
            'belum_presensi' => $belumPresensi,
            'hadir' => $hadir,
            'sakit' => $sakit,
            'izin' => $izin,
            'alpa' => $alpa,
        ];
    }

    /**
     * Memverifikasi identitas anak dan nomor handphone orang tua untuk akses portal monitoring.
     */
    public function cariDataMonitoringOrangTua(string $nisn, string $noHpOrtu): ?Siswa
    {
        $nisnClean = trim($nisn);
        $noHpClean = preg_replace('/[^0-9]/', '', $noHpOrtu);

        $siswa = Siswa::with(['kelas.waliKelas', 'pendaftar.orangTua'])
            ->where('nisn', $nisnClean)
            ->first();

        if (!$siswa) {
            return null;
        }

        // Ambil nomor HP orang tua dari data pendaftar/orangTua
        $noHpOrtuTercatat = $siswa->pendaftar?->orangTua?->no_hp_ortu;
        if (!$noHpOrtuTercatat) {
            // Jika data no HP orang tua kosong di profil ortu, coba periksa no_hp pendaftar
            $noHpOrtuTercatat = $siswa->pendaftar?->no_hp;
        }

        if (!$noHpOrtuTercatat) {
            return null;
        }

        $noHpOrtuTercatatClean = preg_replace('/[^0-9]/', '', $noHpOrtuTercatat);

        // Pencocokan nomor HP (bisa format 08xxx atau 628xxx)
        $noHpSuffix = substr($noHpClean, -8);
        $tercatatSuffix = substr($noHpOrtuTercatatClean, -8);

        if ($noHpSuffix !== $tercatatSuffix) {
            return null;
        }

        return $siswa;
    }
}
