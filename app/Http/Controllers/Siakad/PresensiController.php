<?php

namespace App\Http\Controllers\Siakad;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Presensi;
use App\Models\Siswa;
use App\Services\PresensiService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PresensiController extends Controller
{
    /**
     * Halaman Utama Presensi Siswa per Kelas dan Tanggal (Admin/Operator).
     */
    public function index(Request $request, PresensiService $presensiService): View
    {
        $kelasList = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        $selectedKelasId = $request->input('kelas_id', $kelasList->first()?->id);
        $selectedTanggal = $request->input('tanggal', now()->toDateString());

        $selectedKelas = $selectedKelasId ? Kelas::with(['waliKelas'])->find($selectedKelasId) : null;

        $daftarSiswa = $selectedKelasId
            ? Siswa::where('kelas_id', $selectedKelasId)
                ->where('status_aktif', true)
                ->orderBy('nama')
                ->get()
            : collect();

        // Ambil data presensi yang sudah tercatat pada tanggal dan kelas ini
        $presensiMap = $selectedKelasId
            ? Presensi::where('kelas_id', $selectedKelasId)
                ->whereDate('tanggal', $selectedTanggal)
                ->get()
                ->keyBy('siswa_id')
            : collect();

        // Statistik presensi kelas hari ini
        $statistik = $selectedKelasId
            ? $presensiService->hitungStatistikKelas((int) $selectedKelasId, $selectedTanggal)
            : ['total_siswa' => 0, 'sudah_presensi' => 0, 'belum_presensi' => 0, 'hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0];

        return view('admin.siakad.absensi', compact(
            'kelasList',
            'selectedKelasId',
            'selectedTanggal',
            'selectedKelas',
            'daftarSiswa',
            'presensiMap',
            'statistik'
        ));
    }

    /**
     * Simpan / Perbarui Presensi Siswa Massal (Admin).
     */
    public function simpan(Request $request, PresensiService $presensiService): RedirectResponse
    {
        $validated = $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'tanggal' => ['required', 'date'],
            'presensi' => ['required', 'array'],
            'presensi.*.status' => ['required', 'in:HADIR,SAKIT,IZIN,ALPA'],
            'presensi.*.keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $result = $presensiService->simpanPresensiKelas(
            (int) $validated['kelas_id'],
            $validated['tanggal'],
            $validated['presensi'],
            Auth::id(),
            'admin'
        );

        return redirect()->route('admin.siakad.absensi.index', [
            'kelas_id' => $validated['kelas_id'],
            'tanggal' => $validated['tanggal'],
        ])->with('success', $result['message']);
    }

    /**
     * Halaman Rekapitulasi Presensi Bulanan / Semester.
     */
    public function rekap(Request $request, PresensiService $presensiService): View
    {
        $kelasList = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        $selectedKelasId = $request->input('kelas_id', $kelasList->first()?->id);
        $selectedBulan = $request->input('bulan', now()->format('m'));
        $selectedTahun = $request->input('tahun', now()->format('Y'));

        $selectedKelas = $selectedKelasId ? Kelas::with('waliKelas')->find($selectedKelasId) : null;

        $daftarSiswa = $selectedKelasId
            ? Siswa::where('kelas_id', $selectedKelasId)
                ->where('status_aktif', true)
                ->orderBy('nama')
                ->get()
            : collect();

        // Hitung statistik per siswa
        $rekapSiswa = [];
        foreach ($daftarSiswa as $siswa) {
            $rekapSiswa[$siswa->id] = $presensiService->hitungStatistikSiswa($siswa->id, $selectedBulan, $selectedTahun);
        }

        return view('admin.siakad.absensi_rekap', compact(
            'kelasList',
            'selectedKelasId',
            'selectedBulan',
            'selectedTahun',
            'selectedKelas',
            'daftarSiswa',
            'rekapSiswa'
        ));
    }
}
