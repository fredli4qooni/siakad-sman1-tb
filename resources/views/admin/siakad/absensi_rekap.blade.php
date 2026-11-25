<x-layouts.admin title="Rekapitulasi Presensi Siswa" heading="Rekapitulasi Presensi Siswa">
    <div class="space-y-6">

        <!-- Header Actions & Navigasi -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs text-[#545B52]">
                    Laporan akumulasi kehadiran, sakit, izin, dan alpa siswa per rombongan belajar dalam periode bulanan.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a
                    href="{{ route('admin.siakad.absensi.index', ['kelas_id' => $selectedKelasId]) }}"
                    class="inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-lg text-xs font-semibold bg-white border border-[#C9CDC3] text-[#1C2620] hover:bg-[#F3F5F2] transition-colors"
                >
                    &larr; Kembali ke Presensi Harian
                </a>
                <button
                    type="button"
                    onclick="window.print()"
                    class="inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-lg text-xs font-semibold bg-[#0E6026] text-white hover:bg-[#0A4C1E] transition-colors shadow-sm"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Cetak Rekap
                </button>
            </div>
        </div>

        <!-- Filter Kelas, Bulan, Tahun -->
        <div class="p-5 rounded-2xl bg-white border border-[#E1E4DE] shadow-2xs">
            <form method="GET" action="{{ route('admin.siakad.absensi.rekap') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
                <div class="sm:col-span-5">
                    <label for="kelas_id" class="block text-xs font-semibold text-[#1C2620] mb-1.5">
                        Pilih Rombongan Belajar (Kelas)
                    </label>
                    <select
                        id="kelas_id"
                        name="kelas_id"
                        class="w-full text-xs font-medium bg-[#F3F5F2] border border-[#C9CDC3] rounded-lg px-3 py-2 text-[#1C2620] focus:outline-none focus:ring-1 focus:ring-[#0E6026]"
                        onchange="this.form.submit()"
                    >
                        @forelse($kelasList as $k)
                            <option value="{{ $k->id }}" {{ $selectedKelasId == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }} (Tingkat {{ $k->tingkat }})
                            </option>
                        @empty
                            <option value="">Belum ada data kelas</option>
                        @endforelse
                    </select>
                </div>

                <div class="sm:col-span-3">
                    <label for="bulan" class="block text-xs font-semibold text-[#1C2620] mb-1.5">
                        Bulan
                    </label>
                    <select
                        id="bulan"
                        name="bulan"
                        class="w-full text-xs font-medium bg-[#F3F5F2] border border-[#C9CDC3] rounded-lg px-3 py-2 text-[#1C2620] focus:outline-none focus:ring-1 focus:ring-[#0E6026]"
                        onchange="this.form.submit()"
                    >
                        @for($m = 1; $m <= 12; $m++)
                            @php $mFormatted = str_pad($m, 2, '0', STR_PAD_LEFT); @endphp
                            <option value="{{ $mFormatted }}" {{ $selectedBulan == $mFormatted ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create(null, $m, 1)->isoFormat('MMMM') }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="tahun" class="block text-xs font-semibold text-[#1C2620] mb-1.5">
                        Tahun
                    </label>
                    <select
                        id="tahun"
                        name="tahun"
                        class="w-full text-xs font-medium bg-[#F3F5F2] border border-[#C9CDC3] rounded-lg px-3 py-2 text-[#1C2620] focus:outline-none focus:ring-1 focus:ring-[#0E6026]"
                        onchange="this.form.submit()"
                    >
                        @for($y = date('Y') - 1; $y <= date('Y') + 1; $y++)
                            <option value="{{ $y }}" {{ $selectedTahun == $y ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="sm:col-span-2 flex items-center">
                    <button
                        type="submit"
                        class="w-full px-4 py-2 rounded-lg text-xs font-semibold bg-[#0E6026] text-white hover:bg-[#0A4C1E] transition-colors"
                    >
                        Terapkan Filter
                    </button>
                </div>
            </form>
        </div>

        @if($selectedKelas)
            <!-- Kartu Info Rekapitulasi -->
            <div class="p-5 rounded-2xl bg-[#E7F4EA] border border-[#039834]/30 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#0E6026] text-white">
                        Laporan Rekapitulasi Bulanan
                    </span>
                    <h2 class="text-lg font-bold text-[#1C2620] mt-1">
                        {{ $selectedKelas->nama_kelas }} &bull; Periode {{ \Carbon\Carbon::create($selectedTahun, (int)$selectedBulan, 1)->isoFormat('MMMM Y') }}
                    </h2>
                    <p class="text-xs text-[#545B52]">
                        Wali Kelas: <strong class="text-[#1C2620]">{{ $selectedKelas->waliKelas ? $selectedKelas->waliKelas->nama_lengkap : 'Belum Ditentukan' }}</strong> &bull; Total Siswa: <strong class="text-[#1C2620]">{{ $daftarSiswa->count() }} siswa</strong>
                    </p>
                </div>
                <div>
                    <div class="text-xs text-[#545B52]">Kriteria Kehadiran Ideal:</div>
                    <div class="text-xs font-bold text-[#0E6026] mt-0.5">&ge; 85% untuk kelayakan penilaian rapor</div>
                </div>
            </div>

            <!-- Tabel Rekapitulasi Presensi -->
            <div class="rounded-2xl border border-[#E1E4DE] bg-white overflow-hidden shadow-2xs">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-[#1C2620]">
                        <thead class="bg-[#F8FAF8] border-b border-[#E1E4DE] text-[11px] font-bold text-[#545B52] uppercase tracking-wider">
                            <tr>
                                <th class="py-3 px-4 w-12 text-center">No</th>
                                <th class="py-3 px-4 w-28">NIS</th>
                                <th class="py-3 px-4 min-w-[200px]">Nama Lengkap</th>
                                <th class="py-3 px-3 w-16 text-center text-[#0E6026]">Hadir</th>
                                <th class="py-3 px-3 w-16 text-center text-[#1D4ED8]">Sakit</th>
                                <th class="py-3 px-3 w-16 text-center text-[#B45309]">Izin</th>
                                <th class="py-3 px-3 w-16 text-center text-[#B91C1C]">Alpa</th>
                                <th class="py-3 px-3 w-20 text-center font-bold">Total Hari</th>
                                <th class="py-3 px-4 w-32 text-center">% Kehadiran</th>
                                <th class="py-3 px-4 w-28 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E1E4DE]">
                            @forelse($daftarSiswa as $index => $siswa)
                                @php
                                    $stat = $rekapSiswa[$siswa->id] ?? [
                                        'total_hari' => 0, 'hadir' => 0, 'sakit' => 0, 'izin' => 0, 'alpa' => 0, 'persentase_hadir' => 0
                                    ];
                                    $persen = $stat['persentase_hadir'];
                                @endphp
                                <tr class="hover:bg-[#F3F5F2]/50 transition-colors">
                                    <td class="py-3 px-4 text-center font-medium text-[#545B52]">{{ $index + 1 }}</td>
                                    <td class="py-3 px-4 font-mono font-medium text-[#0E6026]">{{ $siswa->nis ?? '-' }}</td>
                                    <td class="py-3 px-4 font-semibold text-[#1C2620]">{{ $siswa->nama }}</td>
                                    <td class="py-3 px-3 text-center font-bold text-[#0E6026] tabular-nums">{{ $stat['hadir'] }}</td>
                                    <td class="py-3 px-3 text-center font-bold text-[#1D4ED8] tabular-nums">{{ $stat['sakit'] }}</td>
                                    <td class="py-3 px-3 text-center font-bold text-[#B45309] tabular-nums">{{ $stat['izin'] }}</td>
                                    <td class="py-3 px-3 text-center font-bold text-[#B91C1C] tabular-nums">{{ $stat['alpa'] }}</td>
                                    <td class="py-3 px-3 text-center font-bold tabular-nums">{{ $stat['total_hari'] }}</td>
                                    <td class="py-3 px-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <div class="w-16 bg-[#E1E4DE] rounded-full h-2 overflow-hidden">
                                                <div
                                                    class="h-2 rounded-full {{ $persen >= 85 ? 'bg-[#0E6026]' : ($persen >= 75 ? 'bg-[#D97706]' : 'bg-[#DC2626]') }}"
                                                    style="width: {{ min(100, $persen) }}%"
                                                ></div>
                                            </div>
                                            <span class="font-bold tabular-nums text-xs {{ $persen >= 85 ? 'text-[#0E6026]' : ($persen >= 75 ? 'text-[#D97706]' : 'text-[#DC2626]') }}">
                                                {{ $persen }}%
                                            </span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        @if($persen >= 85)
                                            <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-[#E7F4EA] text-[#0E6026]">
                                                Sangat Baik
                                            </span>
                                        @elseif($persen >= 75)
                                            <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-[#FEF3C7] text-[#B45309]">
                                                Cukup
                                            </span>
                                        @else
                                            <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-[#FEE2E2] text-[#B91C1C]">
                                                Perlu Perhatian
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="py-8 text-center text-[#545B52]">
                                        Belum ada siswa aktif yang terdaftar di rombongan belajar ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

    </div>
</x-layouts.admin>
