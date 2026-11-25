<?php

namespace App\Http\Controllers\Siakad;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\Presensi;
use App\Models\Siswa;
use App\Services\PresensiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MonitoringOrangTuaController extends Controller
{
    /**
     * Halaman Utama / Form Pencarian Monitoring Siswa oleh Orang Tua.
     */
    public function index(Request $request): View|RedirectResponse
    {
        // Jika sudah ada sesi aktif, langsung arahkan ke dashboard monitoring
        if ($request->session()->has('monitoring_siswa_id')) {
            return redirect()->route('monitoring.ortu.dashboard');
        }

        return view('siakad.monitoring_ortu.index');
    }

    /**
     * Memverifikasi NISN siswa dan No. HP Orang Tua terdaftar.
     */
    public function verifikasi(Request $request, PresensiService $presensiService): RedirectResponse
    {
        $validated = $request->validate([
            'nisn' => ['required', 'string', 'max:20'],
            'no_hp_ortu' => ['required', 'string', 'max:25'],
        ], [
            'nisn.required' => 'Nomor Induk Siswa Nasional (NISN) wajib diisi.',
            'no_hp_ortu.required' => 'Nomor HP Orang Tua / Wali yang terdaftar wajib diisi.',
        ]);

        $siswa = $presensiService->cariDataMonitoringOrangTua(
            $validated['nisn'],
            $validated['no_hp_ortu']
        );

        if (!$siswa) {
            return back()->withInput()->withErrors([
                'verifikasi' => 'Data siswa tidak ditemukan atau Nomor HP Orang Tua tidak cocok dengan data pendaftaran. Pastikan data yang dimasukkan sudah benar.',
            ]);
        }

        // Simpan id siswa di sesi monitoring
        $request->session()->put('monitoring_siswa_id', $siswa->id);

        return redirect()->route('monitoring.ortu.dashboard')
            ->with('success', "Akses berhasil diverifikasi. Selamat datang di Portal Monitoring Orang Tua, Ananda {$siswa->nama}.");
    }

    /**
     * Dasbor Monitoring Kehadiran & Akademik Siswa untuk Orang Tua.
     */
    public function dashboard(Request $request, PresensiService $presensiService): View|RedirectResponse
    {
        $siswaId = $request->session()->get('monitoring_siswa_id');

        if (!$siswaId) {
            return redirect()->route('monitoring.ortu')
                ->with('warning', 'Silakan masukkan NISN dan Nomor HP Orang Tua terlebih dahulu untuk mengakses monitoring.');
        }

        $siswa = Siswa::with(['kelas.waliKelas', 'pendaftar.orangTua'])->find($siswaId);

        if (!$siswa) {
            $request->session()->forget('monitoring_siswa_id');
            return redirect()->route('monitoring.ortu')
                ->with('error', 'Data siswa tidak ditemukan.');
        }

        // 1. Statistik Kehadiran Siswa
        $statistik = $presensiService->hitungStatistikSiswa($siswa->id);

        // 2. Riwayat Presensi Tanggal per Tanggal
        $riwayatPresensi = Presensi::where('siswa_id', $siswa->id)
            ->orderByDesc('tanggal')
            ->paginate(15);

        // 3. Nilai Rapor Akademik Siswa
        $daftarNilai = Nilai::with(['pengampu.mataPelajaran', 'pengampu.guru'])
            ->where('siswa_id', $siswa->id)
            ->get();

        $rataRata = $daftarNilai->whereNotNull('nilai_akhir')->avg('nilai_akhir');

        return view('siakad.monitoring_ortu.dashboard', compact(
            'siswa',
            'statistik',
            'riwayatPresensi',
            'daftarNilai',
            'rataRata'
        ));
    }

    /**
     * Mengakhiri sesi monitoring orang tua.
     */
    public function keluar(Request $request): RedirectResponse
    {
        $request->session()->forget('monitoring_siswa_id');

        return redirect()->route('monitoring.ortu')
            ->with('info', 'Sesi monitoring anak telah berhasil diakhiri.');
    }
}
