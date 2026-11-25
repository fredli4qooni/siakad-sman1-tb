<?php

namespace App\Http\Controllers\Siakad;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Presensi;
use App\Models\Siswa;
use App\Services\PresensiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class GuruPresensiController extends Controller
{
    /**
     * Lembar Input Presensi Siswa Khusus Guru / Wali Kelas.
     */
    public function index(Request $request, PresensiService $presensiService): View
    {
        $guru = Auth::user()->guru;

        // Ambil kelas yang diampu oleh guru (baik sebagai wali kelas maupun guru pengampu)
        $kelasWaliIds = $guru ? Kelas::where('wali_kelas_id', $guru->id)->pluck('id') : collect();
        $kelasPengampuIds = $guru ? $guru->pengampu()->pluck('kelas_id') : collect();
        $semuaKelasIds = $kelasWaliIds->merge($kelasPengampuIds)->unique();

        $kelasList = Kelas::whereIn('id', $semuaKelasIds)
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        // Jika guru belum ditugaskan kelas tertentu, tampilkan semua kelas untuk kemudahan operasional
        if ($kelasList->isEmpty()) {
            $kelasList = Kelas::orderBy('tingkat')->orderBy('nama_kelas')->get();
        }

        $selectedKelasId = $request->input('kelas_id', $kelasList->first()?->id);
        $selectedTanggal = $request->input('tanggal', now()->toDateString());

        $selectedKelas = $selectedKelasId ? Kelas::with('waliKelas')->find($selectedKelasId) : null;

        $daftarSiswa = $selectedKelasId
            ? Siswa::where('kelas_id', $selectedKelasId)
                ->where('status_aktif', true)
                ->orderBy('nama')
                ->get()
            : collect();

        $presensiMap = $selectedKelasId
            ? Presensi::where('kelas_id', $selectedKelasId)
                ->whereDate('tanggal', $selectedTanggal)
                ->get()
                ->keyBy('siswa_id')
            : collect();

        $statistik = $selectedKelasId
            ? $presensiService->hitungStatistikKelas((int) $selectedKelasId, $selectedTanggal)
            : ['total_siswa' => 0, 'sudah_presensi' => 0, 'belum_presensi' => 0, 'hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0];

        return view('guru.absensi', compact(
            'guru',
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
     * Simpan Presensi Harian oleh Guru / Wali Kelas.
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
            'guru'
        );

        return redirect()->route('guru.absensi.index', [
            'kelas_id' => $validated['kelas_id'],
            'tanggal' => $validated['tanggal'],
        ])->with('success', $result['message']);
    }
}
