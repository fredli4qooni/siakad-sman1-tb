<x-layouts.admin title="Presensi Siswa SIAKAD" heading="Presensi Harian Siswa">
    <div class="space-y-6">

        <!-- Header Actions & Navigasi Antar Halaman Presensi -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs text-[#545B52]">
                    Pencatatan dan pemantauan presensi kehadiran harian siswa per rombongan belajar (kelas).
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a
                    href="{{ route('admin.siakad.absensi.rekap', ['kelas_id' => $selectedKelasId, 'bulan' => date('m'), 'tahun' => date('Y')]) }}"
                    class="inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-lg text-xs font-semibold bg-white border border-[#C9CDC3] text-[#1C2620] hover:bg-[#F3F5F2] transition-colors"
                >
                    <svg class="w-4 h-4 text-[#545B52]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Rekapitulasi Bulanan
                </a>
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

        @if ($errors->any())
            <div class="p-4 rounded-xl bg-[#FDE8E8] border border-[#C81210]/30 text-xs font-medium text-[#C81210]">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Filter Kelas dan Tanggal -->
        <div class="p-5 rounded-2xl bg-white border border-[#E1E4DE] shadow-2xs">
            <form method="GET" action="{{ route('admin.siakad.absensi.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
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
                                {{ $k->nama_kelas }} (Tingkat {{ $k->tingkat }}) - {{ $k->waliKelas ? $k->waliKelas->nama_lengkap : 'Wali Kelas Belum Ditentukan' }}
                            </option>
                        @empty
                            <option value="">Belum ada data kelas</option>
                        @endforelse
                    </select>
                </div>

                <div class="sm:col-span-4">
                    <label for="tanggal" class="block text-xs font-semibold text-[#1C2620] mb-1.5">
                        Tanggal Presensi
                    </label>
                    <input
                        type="date"
                        id="tanggal"
                        name="tanggal"
                        value="{{ $selectedTanggal }}"
                        class="w-full text-xs font-medium bg-[#F3F5F2] border border-[#C9CDC3] rounded-lg px-3 py-2 text-[#1C2620] focus:outline-none focus:ring-1 focus:ring-[#0E6026]"
                        onchange="this.form.submit()"
                    >
                </div>

                <div class="sm:col-span-3 flex items-center gap-2">
                    <button
                        type="submit"
                        class="w-full px-4 py-2 rounded-lg text-xs font-semibold bg-[#0E6026] text-white hover:bg-[#0A4C1E] transition-colors"
                    >
                        Tampilkan Data
                    </button>
                </div>
            </form>
        </div>

        @if($selectedKelas)
            <!-- Info Kelas & Ringkasan Kehadiran Hari Terpilih -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                <div class="p-3.5 rounded-xl border border-[#E1E4DE] bg-white">
                    <div class="text-[11px] text-[#545B52]">Total Siswa</div>
                    <div class="text-xl font-bold text-[#1C2620] tabular-nums mt-0.5">{{ $statistik['total_siswa'] }}</div>
                    <div class="text-[10px] text-[#545B52]">Terdaftar di kelas</div>
                </div>

                <div class="p-3.5 rounded-xl border border-[#E1E4DE] bg-white">
                    <div class="text-[11px] text-[#0E6026]">Sudah Presensi</div>
                    <div class="text-xl font-bold text-[#0E6026] tabular-nums mt-0.5">{{ $statistik['sudah_presensi'] }}</div>
                    <div class="text-[10px] text-[#0E6026]">
                        {{ $statistik['total_siswa'] > 0 ? round(($statistik['sudah_presensi'] / $statistik['total_siswa']) * 100) : 0 }}% tercatat
                    </div>
                </div>

                <div class="p-3.5 rounded-xl border border-[#039834]/30 bg-[#E7F4EA]">
                    <div class="text-[11px] font-semibold text-[#0E6026]">Hadir (H)</div>
                    <div class="text-xl font-bold text-[#0E6026] tabular-nums mt-0.5">{{ $statistik['hadir'] }}</div>
                    <div class="text-[10px] text-[#0E6026]">Tepat waktu</div>
                </div>

                <div class="p-3.5 rounded-xl border border-[#3B82F6]/30 bg-[#EFF6FF]">
                    <div class="text-[11px] font-semibold text-[#1D4ED8]">Sakit (S)</div>
                    <div class="text-xl font-bold text-[#1D4ED8] tabular-nums mt-0.5">{{ $statistik['sakit'] }}</div>
                    <div class="text-[10px] text-[#1D4ED8]">Surat dokter/wali</div>
                </div>

                <div class="p-3.5 rounded-xl border border-[#F59E0B]/30 bg-[#FEF3C7]">
                    <div class="text-[11px] font-semibold text-[#B45309]">Izin (I)</div>
                    <div class="text-xl font-bold text-[#B45309] tabular-nums mt-0.5">{{ $statistik['izin'] }}</div>
                    <div class="text-[10px] text-[#B45309]">Keperluan keluarga</div>
                </div>

                <div class="p-3.5 rounded-xl border border-[#EF4444]/30 bg-[#FEE2E2]">
                    <div class="text-[11px] font-semibold text-[#B91C1C]">Alpa (A)</div>
                    <div class="text-xl font-bold text-[#B91C1C] tabular-nums mt-0.5">{{ $statistik['alpa'] }}</div>
                    <div class="text-[10px] text-[#B91C1C]">Tanpa keterangan</div>
                </div>
            </div>

            <!-- Form Lembar Presensi Siswa -->
            <form method="POST" action="{{ route('admin.siakad.absensi.simpan') }}">
                @csrf
                <input type="hidden" name="kelas_id" value="{{ $selectedKelas->id }}">
                <input type="hidden" name="tanggal" value="{{ $selectedTanggal }}">

                <div class="rounded-2xl border border-[#E1E4DE] bg-white overflow-hidden shadow-2xs">
                    <!-- Header Tabel & Tombol Batch -->
                    <div class="p-4 sm:p-5 border-b border-[#E1E4DE] bg-[#F3F5F2] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <h2 class="text-sm font-bold text-[#1C2620]">
                                Lembar Presensi: {{ $selectedKelas->nama_kelas }} &bull; {{ \Carbon\Carbon::parse($selectedTanggal)->isoFormat('dddd, D MMMM Y') }}
                            </h2>
                            <p class="text-xs text-[#545B52] mt-0.5">
                                Wali Kelas: <strong class="text-[#1C2620]">{{ $selectedKelas->waliKelas ? $selectedKelas->waliKelas->nama_lengkap : 'Belum ditentukan' }}</strong>
                            </p>
                        </div>

                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                onclick="tandaiSemuaHadir()"
                                class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-[#C9CDC3] text-[#0E6026] hover:bg-[#E7F4EA] transition-colors"
                            >
                                &check; Tandai Semua Hadir
                            </button>
                            <button
                                type="submit"
                                class="px-4 py-1.5 rounded-lg text-xs font-semibold bg-[#0E6026] text-white hover:bg-[#0A4C1E] transition-colors shadow-sm"
                            >
                                Simpan Presensi
                            </button>
                        </div>
                    </div>

                    <!-- Tabel Siswa -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs text-[#1C2620]">
                            <thead class="bg-[#F8FAF8] border-b border-[#E1E4DE] text-[11px] font-bold text-[#545B52] uppercase tracking-wider">
                                <tr>
                                    <th class="py-3 px-4 w-12 text-center">No</th>
                                    <th class="py-3 px-4 w-28">NIS</th>
                                    <th class="py-3 px-4 w-32">NISN</th>
                                    <th class="py-3 px-4 min-w-[200px]">Nama Lengkap</th>
                                    <th class="py-3 px-4 w-20 text-center">L/P</th>
                                    <th class="py-3 px-4 min-w-[280px]">Status Kehadiran</th>
                                    <th class="py-3 px-4 w-32">Waktu Masuk</th>
                                    <th class="py-3 px-4 min-w-[180px]">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E1E4DE]">
                                @forelse($daftarSiswa as $index => $siswa)
                                    @php
                                        $p = $presensiMap->get($siswa->id);
                                        $currentStatus = old("presensi.{$siswa->id}.status", $p?->status ?? 'HADIR');
                                        $currentKet = old("presensi.{$siswa->id}.keterangan", $p?->keterangan ?? '');
                                    @endphp
                                    <tr class="hover:bg-[#F3F5F2]/50 transition-colors">
                                        <td class="py-3 px-4 text-center font-medium text-[#545B52]">{{ $index + 1 }}</td>
                                        <td class="py-3 px-4 font-mono font-medium text-[#0E6026]">{{ $siswa->nis ?? '-' }}</td>
                                        <td class="py-3 px-4 font-mono text-[#545B52]">{{ $siswa->nisn }}</td>
                                        <td class="py-3 px-4">
                                            <div class="font-semibold text-[#1C2620]">{{ $siswa->nama }}</div>
                                            @if($p && $p->metode === 'mandiri')
                                                <div class="mt-1 flex items-center gap-1.5 flex-wrap">
                                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold {{ $p->status_verifikasi_badge_class }}">
                                                        &bull; {{ $p->status_verifikasi_label }}
                                                    </span>
                                                    @if($p->status_verifikasi === 'menunggu')
                                                        <button
                                                            type="button"
                                                            onclick="batalkanKlaimMandiri({{ $siswa->id }})"
                                                            class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#FDE8E8] text-[#C81210] hover:bg-[#F8D7DA] border border-[#F5C2C7] transition-colors cursor-pointer"
                                                            title="Klik jika siswa mengklaim absen tapi fisiknya tidak masuk kelas"
                                                        >
                                                            &times; Tidak Ada di Kelas (Tandai Alpa)
                                                        </button>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold {{ $siswa->jenis_kelamin === 'L' ? 'bg-[#EFF6FF] text-[#1D4ED8]' : 'bg-[#FDF2F8] text-[#DB2777]' }}">
                                                {{ $siswa->jenis_kelamin ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4">
                                            <div class="flex items-center gap-3">
                                                <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                                    <input
                                                        type="radio"
                                                        name="presensi[{{ $siswa->id }}][status]"
                                                        value="HADIR"
                                                        class="status-radio text-[#0E6026] focus:ring-[#0E6026]"
                                                        {{ $currentStatus === 'HADIR' ? 'checked' : '' }}
                                                    >
                                                    <span class="text-xs font-semibold text-[#0E6026]">Hadir</span>
                                                </label>

                                                <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                                    <input
                                                        type="radio"
                                                        name="presensi[{{ $siswa->id }}][status]"
                                                        value="SAKIT"
                                                        class="status-radio text-[#2563EB] focus:ring-[#2563EB]"
                                                        {{ $currentStatus === 'SAKIT' ? 'checked' : '' }}
                                                    >
                                                    <span class="text-xs font-semibold text-[#2563EB]">Sakit</span>
                                                </label>

                                                <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                                    <input
                                                        type="radio"
                                                        name="presensi[{{ $siswa->id }}][status]"
                                                        value="IZIN"
                                                        class="status-radio text-[#D97706] focus:ring-[#D97706]"
                                                        {{ $currentStatus === 'IZIN' ? 'checked' : '' }}
                                                    >
                                                    <span class="text-xs font-semibold text-[#D97706]">Izin</span>
                                                </label>

                                                <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                                    <input
                                                        type="radio"
                                                        name="presensi[{{ $siswa->id }}][status]"
                                                        value="ALPA"
                                                        class="status-radio text-[#DC2626] focus:ring-[#DC2626]"
                                                        {{ $currentStatus === 'ALPA' ? 'checked' : '' }}
                                                    >
                                                    <span class="text-xs font-semibold text-[#DC2626]">Alpa</span>
                                                </label>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4 font-mono text-[#545B52]">
                                            {{ $p?->waktu_masuk ?? '-' }}
                                        </td>
                                        <td class="py-3 px-4">
                                            <input
                                                type="text"
                                                name="presensi[{{ $siswa->id }}][keterangan]"
                                                value="{{ $currentKet }}"
                                                placeholder="Catatan..."
                                                class="w-full text-xs bg-[#F3F5F2] border border-[#C9CDC3] rounded-md px-2.5 py-1 text-[#1C2620] focus:outline-none focus:ring-1 focus:ring-[#0E6026]"
                                            >
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="py-8 text-center text-[#545B52]">
                                            Belum ada siswa aktif yang terdaftar di rombongan belajar ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Footer Tombol Simpan -->
                    @if($daftarSiswa->isNotEmpty())
                        <div class="p-4 border-t border-[#E1E4DE] bg-[#F8FAF8] flex items-center justify-between">
                            <span class="text-xs text-[#545B52]">
                                Total {{ $daftarSiswa->count() }} siswa di kelas ini.
                            </span>
                            <button
                                type="submit"
                                class="px-5 py-2 rounded-lg text-xs font-semibold bg-[#0E6026] text-white hover:bg-[#0A4C1E] transition-colors shadow-sm"
                            >
                                Simpan Seluruh Presensi Kelas
                            </button>
                        </div>
                    @endif
                </div>
            </form>
        @else
            <div class="p-8 rounded-2xl bg-white border border-[#E1E4DE] text-center text-[#545B52]">
                Silakan pilih rombongan belajar terlebih dahulu untuk mengelola presensi siswa.
            </div>
        @endif

    </div>

    <script>
        function tandaiSemuaHadir() {
            const hadirRadios = document.querySelectorAll('input.status-radio[value="HADIR"]');
            hadirRadios.forEach(radio => {
                radio.checked = true;
            });
        }

        function batalkanKlaimMandiri(siswaId) {
            const alpaRadio = document.querySelector(`input[name="presensi[${siswaId}][status]"][value="ALPA"]`);
            if (alpaRadio) {
                alpaRadio.checked = true;
            }
            const ketInput = document.querySelector(`input[name="presensi[${siswaId}][keterangan]"]`);
            if (ketInput) {
                ketInput.value = 'Dibatalkan Admin/Guru: Siswa tidak berada di ruang kelas saat jam KBM';
                ketInput.classList.add('border-[#C81210]', 'bg-[#FDE8E8]/50');
            }
        }
    </script>
</x-layouts.admin>
