<x-layouts.guest title="Dashboard Monitoring Siswa - SMAN 1 Terbanggi Besar">
    <div class="w-full max-w-6xl mx-auto py-8 px-4 sm:px-6 space-y-6">

        <!-- Top Bar Profil Siswa & Tombol Keluar -->
        <div class="rounded-3xl border border-[#E1E4DE] bg-white p-6 sm:p-8 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div class="flex items-start gap-4">
                <div class="w-14 h-14 rounded-2xl bg-[#0E6026] text-white flex items-center justify-center text-xl font-bold flex-shrink-0 shadow-md">
                    {{ strtoupper(substr($siswa->nama, 0, 1)) }}
                </div>
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#E7F4EA] text-[#0E6026]">
                            Siswa Aktif SIAKAD
                        </span>
                        <span class="text-xs text-[#545B52]">
                            Tahun Masuk: <strong class="text-[#1C2620]">{{ $siswa->tahun_masuk ?? date('Y') }}</strong>
                        </span>
                    </div>
                    <h1 class="text-2xl font-extrabold text-[#1C2620] mt-1">
                        {{ $siswa->nama }}
                    </h1>
                    <p class="text-xs text-[#545B52] mt-0.5">
                        NIS: <span class="font-mono font-bold text-[#0E6026]">{{ $siswa->nis ?? '-' }}</span> &bull; NISN: <span class="font-mono font-medium text-[#1C2620]">{{ $siswa->nisn }}</span> &bull; Kelas: <strong class="text-[#1C2620]">{{ $siswa->kelas ? $siswa->kelas->nama_kelas : 'Belum Ditentukan' }}</strong>
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <form method="POST" action="{{ route('monitoring.ortu.keluar') }}">
                    @csrf
                    <button
                        type="submit"
                        class="px-4 py-2 rounded-xl text-xs font-bold bg-white border border-[#C81210]/30 text-[#C81210] hover:bg-[#FDE8E8] transition-colors shadow-2xs"
                    >
                        Keluar dari Monitoring
                    </button>
                </form>
            </div>
        </div>

        <!-- Kartu Kontak Wali Kelas -->
        <div class="p-5 rounded-2xl bg-[#E7F4EA] border border-[#039834]/30 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white text-[#0E6026] flex items-center justify-center font-bold shadow-2xs">
                    <svg class="w-5 h-5 text-[#0E6026]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div>
                    <div class="text-[11px] font-semibold text-[#0E6026] uppercase tracking-wider">Wali Kelas Ananda</div>
                    <div class="text-sm font-bold text-[#1C2620]">
                        {{ $siswa->kelas && $siswa->kelas->waliKelas ? $siswa->kelas->waliKelas->nama_lengkap : 'Wali Kelas Sedang Diproses' }}
                    </div>
                    <div class="text-[11px] text-[#545B52]">
                        NIP: {{ $siswa->kelas && $siswa->kelas->waliKelas && $siswa->kelas->waliKelas->nip ? $siswa->kelas->waliKelas->nip : '-' }}
                    </div>
                </div>
            </div>

            @if($siswa->kelas && $siswa->kelas->waliKelas && $siswa->kelas->waliKelas->no_hp)
                <div>
                    <a
                        href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $siswa->kelas->waliKelas->no_hp)) }}"
                        target="_blank"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-[#0E6026] text-white hover:bg-[#0A4C1E] transition-colors shadow-sm"
                    >
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                        </svg>
                        <span>Hubungi Wali Kelas via WA</span>
                    </a>
                </div>
            @endif
        </div>

        <!-- Statistik Kehadiran Kumulatif -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            <div class="p-4 rounded-xl border border-[#E1E4DE] bg-white shadow-2xs">
                <div class="text-[11px] text-[#545B52]">Persentase Kehadiran</div>
                <div class="text-2xl font-bold {{ $statistik['persentase_hadir'] >= 85 ? 'text-[#0E6026]' : 'text-[#D97706]' }} tabular-nums mt-0.5">
                    {{ $statistik['persentase_hadir'] }}%
                </div>
                <div class="text-[10px] text-[#545B52]">Target ideal &ge; 85%</div>
            </div>

            <div class="p-4 rounded-xl border border-[#E1E4DE] bg-white shadow-2xs">
                <div class="text-[11px] text-[#545B52]">Total Hari Sekolah</div>
                <div class="text-2xl font-bold text-[#1C2620] tabular-nums mt-0.5">{{ $statistik['total_hari'] }}</div>
                <div class="text-[10px] text-[#545B52]">Hari efektif tercatat</div>
            </div>

            <div class="p-4 rounded-xl border border-[#039834]/30 bg-[#E7F4EA]">
                <div class="text-[11px] font-semibold text-[#0E6026]">Hadir (H)</div>
                <div class="text-2xl font-bold text-[#0E6026] tabular-nums mt-0.5">{{ $statistik['hadir'] }}</div>
                <div class="text-[10px] text-[#0E6026]">Masuk tepat waktu</div>
            </div>

            <div class="p-4 rounded-xl border border-[#3B82F6]/30 bg-[#EFF6FF]">
                <div class="text-[11px] font-semibold text-[#1D4ED8]">Sakit (S)</div>
                <div class="text-2xl font-bold text-[#1D4ED8] tabular-nums mt-0.5">{{ $statistik['sakit'] }}</div>
                <div class="text-[10px] text-[#1D4ED8]">Surat dokter/orang tua</div>
            </div>

            <div class="p-4 rounded-xl border border-[#F59E0B]/30 bg-[#FEF3C7]">
                <div class="text-[11px] font-semibold text-[#B45309]">Izin (I)</div>
                <div class="text-2xl font-bold text-[#B45309] tabular-nums mt-0.5">{{ $statistik['izin'] }}</div>
                <div class="text-[10px] text-[#B45309]">Surat permohonan</div>
            </div>

            <div class="p-4 rounded-xl border border-[#EF4444]/30 bg-[#FEE2E2]">
                <div class="text-[11px] font-semibold text-[#B91C1C]">Alpa (A)</div>
                <div class="text-2xl font-bold text-[#B91C1C] tabular-nums mt-0.5">{{ $statistik['alpa'] }}</div>
                <div class="text-[10px] text-[#B91C1C]">Tanpa keterangan</div>
            </div>
        </div>

        <!-- 2 Kolom: Riwayat Presensi & Nilai Rapor -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- Bagian Kiri: Riwayat Presensi Tanggal per Tanggal (7 Kolom) -->
            <div class="lg:col-span-7 space-y-4">
                <div class="rounded-2xl border border-[#E1E4DE] bg-white overflow-hidden shadow-2xs">
                    <div class="p-4 sm:p-5 border-b border-[#E1E4DE] bg-[#F3F5F2] flex items-center justify-between">
                        <div>
                            <h2 class="text-sm font-bold text-[#1C2620]">Riwayat Kehadiran Harian</h2>
                            <p class="text-xs text-[#545B52] mt-0.5">Catatan presensi harian ananda di kelas</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs text-[#1C2620]">
                            <thead class="bg-[#F8FAF8] border-b border-[#E1E4DE] text-[11px] font-bold text-[#545B52] uppercase tracking-wider">
                                <tr>
                                    <th class="py-3 px-4 w-36">Hari & Tanggal</th>
                                    <th class="py-3 px-4 w-28">Status</th>
                                    <th class="py-3 px-4 w-24">Waktu</th>
                                    <th class="py-3 px-4">Keterangan / Catatan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E1E4DE]">
                                @forelse($riwayatPresensi as $item)
                                    <tr class="hover:bg-[#F3F5F2]/50 transition-colors">
                                        <td class="py-3 px-4 font-medium text-[#1C2620]">
                                            {{ \Carbon\Carbon::parse($item->tanggal)->isoFormat('dddd, D MMM Y') }}
                                        </td>
                                        <td class="py-3 px-4">
                                            <span class="inline-flex px-2 py-0.5 rounded text-[11px] font-bold {{ $item->status_badge_class }}">
                                                {{ $item->status_label }}
                                            </span>
                                            <div class="mt-0.5">
                                                <span class="inline-flex px-1.5 py-0.2 rounded text-[10px] font-semibold {{ $item->status_verifikasi_badge_class }}">
                                                    {{ $item->status_verifikasi_label }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4 font-mono text-[#545B52]">
                                            {{ $item->waktu_masuk ?? '-' }}
                                        </td>
                                        <td class="py-3 px-4 text-[#545B52]">
                                            {{ $item->keterangan ?? '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-8 text-center text-[#545B52]">
                                            Belum ada catatan presensi kehadiran yang dimasukkan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($riwayatPresensi->hasPages())
                        <div class="p-4 border-t border-[#E1E4DE] bg-[#F8FAF8]">
                            {{ $riwayatPresensi->links() }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Bagian Kanan: Perkembangan Akademik & Rapor (5 Kolom) -->
            <div class="lg:col-span-5 space-y-4">
                <div class="rounded-2xl border border-[#E1E4DE] bg-white overflow-hidden shadow-2xs">
                    <div class="p-4 sm:p-5 border-b border-[#E1E4DE] bg-[#F3F5F2] flex items-center justify-between">
                        <div>
                            <h2 class="text-sm font-bold text-[#1C2620]">Perkembangan Nilai Rapor</h2>
                            <p class="text-xs text-[#545B52] mt-0.5">Rekapitulasi penilaian mata pelajaran semester berjalan</p>
                        </div>
                        @if($rataRata)
                            <div class="text-right">
                                <div class="text-[10px] text-[#545B52]">Rata-Rata</div>
                                <div class="text-sm font-bold text-[#0E6026] tabular-nums">{{ number_format($rataRata, 1) }}</div>
                            </div>
                        @endif
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs text-[#1C2620]">
                            <thead class="bg-[#F8FAF8] border-b border-[#E1E4DE] text-[11px] font-bold text-[#545B52] uppercase tracking-wider">
                                <tr>
                                    <th class="py-3 px-4 min-w-[140px]">Mata Pelajaran</th>
                                    <th class="py-3 px-2 w-12 text-center">KKM</th>
                                    <th class="py-3 px-3 w-16 text-center">Nilai</th>
                                    <th class="py-3 px-3 w-16 text-center">Predikat</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E1E4DE]">
                                @forelse($daftarNilai as $nilai)
                                    @php
                                        $mapel = $nilai->pengampu?->mataPelajaran;
                                        $kkm = $mapel?->kkm ?? 75;
                                        $tuntas = $nilai->nilai_akhir >= $kkm;
                                    @endphp
                                    <tr class="hover:bg-[#F3F5F2]/50 transition-colors">
                                        <td class="py-3 px-4">
                                            <div class="font-semibold text-[#1C2620]">{{ $mapel ? $mapel->nama_mapel : 'Mata Pelajaran' }}</div>
                                            <div class="text-[10px] text-[#545B52] font-mono">{{ $mapel ? $mapel->kode_mapel : '-' }}</div>
                                        </td>
                                        <td class="py-3 px-2 text-center text-[#545B52] tabular-nums">{{ $kkm }}</td>
                                        <td class="py-3 px-3 text-center font-bold tabular-nums {{ $tuntas ? 'text-[#0E6026]' : 'text-[#DC2626]' }}">
                                            {{ $nilai->nilai_akhir ?? '-' }}
                                        </td>
                                        <td class="py-3 px-3 text-center">
                                            @if($nilai->nilai_akhir)
                                                <span class="inline-flex px-1.5 py-0.5 rounded text-[10px] font-bold {{ $tuntas ? 'bg-[#E7F4EA] text-[#0E6026]' : 'bg-[#FEE2E2] text-[#B91C1C]' }}">
                                                    {{ $tuntas ? 'Tuntas' : 'Remidi' }}
                                                </span>
                                            @else
                                                <span class="text-[10px] text-[#545B52]">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-8 text-center text-[#545B52]">
                                            Nilai akademik semester ini belum diinput oleh guru pengampu.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

    </div>
</x-layouts.guest>
