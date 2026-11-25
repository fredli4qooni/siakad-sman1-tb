<x-layouts.siakad title="Presensi Kehadiran" heading="Presensi Kehadiran Siswa">
    <div class="space-y-6">

        <!-- Banner Sambutan & Aksi Presensi Hari Ini -->
        <div class="p-6 rounded-2xl bg-gradient-to-r from-[#E7F4EA] to-[#F3F5F2] border border-[#039834]/30 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#0E6026] text-white">
                        Presensi Siswa Mandiri
                    </span>
                    <span class="text-xs text-[#545B52] tabular-nums">
                        {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}
                    </span>
                </div>
                <h1 class="text-2xl font-bold text-[#1C2620]">
                    Kehadiran Ananda: {{ $siswa->nama }}
                </h1>
                <p class="text-sm text-[#545B52]">
                    Kelas: <strong class="text-[#1C2620]">{{ $siswa->kelas ? $siswa->kelas->nama_kelas : 'Belum Ditentukan' }}</strong> &bull; Wali Kelas: <strong class="text-[#1C2620]">{{ $siswa->kelas && $siswa->kelas->waliKelas ? $siswa->kelas->waliKelas->nama_lengkap : 'Belum Ditugaskan' }}</strong>
                </p>
            </div>

            <!-- Tombol / Status Presensi Hari Ini -->
            <div>
                @if($presensiHariIni)
                    <div class="p-3 bg-white rounded-xl border border-[#039834]/40 shadow-2xs flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-[#E7F4EA] text-[#0E6026] flex items-center justify-center font-bold">
                            &check;
                        </div>
                        <div>
                            <div class="text-xs text-[#545B52]">Presensi Hari Ini:</div>
                            <div class="text-sm font-bold text-[#0E6026] flex items-center gap-1.5">
                                <span>{{ $presensiHariIni->status_label }}</span>
                                <span class="text-xs font-mono text-[#545B52]">({{ $presensiHariIni->waktu_masuk ?? '-' }})</span>
                            </div>
                            <div class="mt-1">
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold {{ $presensiHariIni->status_verifikasi_badge_class }}">
                                    &bull; {{ $presensiHariIni->status_verifikasi_label }}
                                </span>
                            </div>
                        </div>
                    </div>
                @else
                    <form method="POST" action="{{ route('siakad.siswa.absensi.mandiri') }}">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl font-bold text-sm bg-[#0E6026] text-white hover:bg-[#0A4C1E] transition-all shadow-md"
                        >
                            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Presensi Hadir Sekarang</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <!-- Alert Notifikasi -->
        @if (session('success'))
            <div class="p-4 rounded-xl bg-[#E7F4EA] border border-[#039834]/30 text-xs font-medium text-[#0E6026] flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#039834] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if (session('info'))
            <div class="p-4 rounded-xl bg-[#EFF6FF] border border-[#3B82F6]/30 text-xs font-medium text-[#1D4ED8]">
                {{ session('info') }}
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 rounded-xl bg-[#FDE8E8] border border-[#C81210]/30 text-xs font-medium text-[#C81210]">
                {{ session('error') }}
            </div>
        @endif

        <!-- Statistik Kehadiran Kumulatif Siswa -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            <div class="p-4 rounded-xl border border-[#E1E4DE] bg-white">
                <div class="text-[11px] text-[#545B52]">Persentase Hadir</div>
                <div class="text-2xl font-bold {{ $statistik['persentase_hadir'] >= 85 ? 'text-[#0E6026]' : 'text-[#D97706]' }} tabular-nums mt-0.5">
                    {{ $statistik['persentase_hadir'] }}%
                </div>
                <div class="text-[10px] text-[#545B52]">Dari total pertemuan</div>
            </div>

            <div class="p-4 rounded-xl border border-[#E1E4DE] bg-white">
                <div class="text-[11px] text-[#545B52]">Total Pertemuan</div>
                <div class="text-2xl font-bold text-[#1C2620] tabular-nums mt-0.5">{{ $statistik['total_hari'] }}</div>
                <div class="text-[10px] text-[#545B52]">Hari efektif presensi</div>
            </div>

            <div class="p-4 rounded-xl border border-[#039834]/30 bg-[#E7F4EA]">
                <div class="text-[11px] font-semibold text-[#0E6026]">Hadir (H)</div>
                <div class="text-2xl font-bold text-[#0E6026] tabular-nums mt-0.5">{{ $statistik['hadir'] }}</div>
                <div class="text-[10px] text-[#0E6026]">Tepat waktu</div>
            </div>

            <div class="p-4 rounded-xl border border-[#3B82F6]/30 bg-[#EFF6FF]">
                <div class="text-[11px] font-semibold text-[#1D4ED8]">Sakit (S)</div>
                <div class="text-2xl font-bold text-[#1D4ED8] tabular-nums mt-0.5">{{ $statistik['sakit'] }}</div>
                <div class="text-[10px] text-[#1D4ED8]">Surat dokter/wali</div>
            </div>

            <div class="p-4 rounded-xl border border-[#F59E0B]/30 bg-[#FEF3C7]">
                <div class="text-[11px] font-semibold text-[#B45309]">Izin (I)</div>
                <div class="text-2xl font-bold text-[#B45309] tabular-nums mt-0.5">{{ $statistik['izin'] }}</div>
                <div class="text-[10px] text-[#B45309]">Surat izin</div>
            </div>

            <div class="p-4 rounded-xl border border-[#EF4444]/30 bg-[#FEE2E2]">
                <div class="text-[11px] font-semibold text-[#B91C1C]">Alpa (A)</div>
                <div class="text-2xl font-bold text-[#B91C1C] tabular-nums mt-0.5">{{ $statistik['alpa'] }}</div>
                <div class="text-[10px] text-[#B91C1C]">Tanpa keterangan</div>
            </div>
        </div>

        <!-- Tabel Riwayat Presensi -->
        <div class="rounded-2xl border border-[#E1E4DE] bg-white overflow-hidden shadow-2xs">
            <div class="p-4 sm:p-5 border-b border-[#E1E4DE] bg-[#F3F5F2] flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-[#1C2620]">Riwayat Catatan Kehadiran</h2>
                    <p class="text-xs text-[#545B52] mt-0.5">Daftar kehadiran harian yang tercatat di sistem SIAKAD</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-[#1C2620]">
                    <thead class="bg-[#F8FAF8] border-b border-[#E1E4DE] text-[11px] font-bold text-[#545B52] uppercase tracking-wider">
                        <tr>
                            <th class="py-3 px-4 w-12 text-center">No</th>
                            <th class="py-3 px-4 w-40">Hari & Tanggal</th>
                            <th class="py-3 px-4 w-32">Status Kehadiran</th>
                            <th class="py-3 px-4 w-28">Waktu Masuk</th>
                            <th class="py-3 px-4 min-w-[200px]">Catatan / Keterangan</th>
                            <th class="py-3 px-4 w-36">Metode Input</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E1E4DE]">
                        @forelse($riwayatPresensi as $index => $item)
                            <tr class="hover:bg-[#F3F5F2]/50 transition-colors">
                                <td class="py-3 px-4 text-center font-medium text-[#545B52]">
                                    {{ $riwayatPresensi->firstItem() + $index }}
                                </td>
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
                                <td class="py-3 px-4">
                                    <span class="inline-flex items-center gap-1 text-[11px] font-medium {{ $item->metode === 'mandiri' ? 'text-[#0E6026]' : 'text-[#545B52]' }}">
                                        {{ $item->metode === 'mandiri' ? 'Presensi Mandiri' : 'Oleh Guru / Wali Kelas' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-[#545B52]">
                                    Belum ada catatan presensi yang tercatat untuk akun Anda.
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
</x-layouts.siakad>
