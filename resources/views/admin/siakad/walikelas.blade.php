<x-layouts.admin title="Penugasan Wali Kelas" heading="Manajemen Penugasan Wali Kelas">
    <div class="space-y-6">

        <!-- 4 Statistik Ringkas Penugasan -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 rounded-xl border border-[#E1E4DE] bg-white">
                <div class="text-xs text-[#545B52]">Total Rombongan Belajar</div>
                <div class="text-2xl font-bold text-[#1C2620] tabular-nums mt-1">{{ number_format($totalKelas, 0, ',', '.') }}</div>
            </div>
            <div class="p-4 rounded-xl border border-[#E1E4DE] bg-white">
                <div class="text-xs text-[#0E6026]">Memiliki Wali Kelas</div>
                <div class="text-2xl font-bold text-[#0E6026] tabular-nums mt-1">{{ number_format($kelasAdaWali, 0, ',', '.') }}</div>
            </div>
            <div class="p-4 rounded-xl border border-[#E1E4DE] bg-white">
                <div class="text-xs text-[#C81210]">Belum Memiliki Wali Kelas</div>
                <div class="text-2xl font-bold text-[#C81210] tabular-nums mt-1">{{ number_format($kelasBelumWali, 0, ',', '.') }}</div>
            </div>
            <div class="p-4 rounded-xl border border-[#E1E4DE] bg-white">
                <div class="text-xs text-[#545B52]">Total Guru Tersedia</div>
                <div class="text-2xl font-bold text-[#1C2620] tabular-nums mt-1">{{ number_format($totalGuru, 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- Formulir Penetapan Wali Kelas Baru -->
        <x-card title="Tetapkan Penugasan Wali Kelas" subtitle="Alokasikan guru sebagai penanggung jawab dan wali kelas rombongan belajar">
            <form action="{{ route('admin.siakad.walikelas.simpan') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 items-end">
                @csrf
                <div>
                    <label class="block text-[13px] font-medium text-[#1C2620] mb-1.5">Pilih Rombongan Belajar (Kelas)</label>
                    <select name="kelas_id" required class="w-full rounded-lg border border-[#C9CDC3] px-3.5 py-2 text-sm text-[#1C2620] bg-white focus:outline-none focus:border-[#039834]">
                        <option value="">-- Pilih Rombel Kelas --</option>
                        @foreach($daftarKelas as $k)
                            <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }} (Tingkat {{ $k->tingkat }}) &bull; {{ $k->tahun_ajaran }} {{ $k->wali_kelas_id ? '— [Sudah Ada Wali]' : '— [Kosong]' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[13px] font-medium text-[#1C2620] mb-1.5">Pilih Guru Wali Kelas</label>
                    <select name="wali_kelas_id" required class="w-full rounded-lg border border-[#C9CDC3] px-3.5 py-2 text-sm text-[#1C2620] bg-white focus:outline-none focus:border-[#039834]">
                        <option value="">-- Pilih Guru --</option>
                        @foreach($daftarGuru as $g)
                            <option value="{{ $g->id }}" {{ old('wali_kelas_id') == $g->id ? 'selected' : '' }}>
                                {{ $g->nama_lengkap }}{{ $g->gelar ? ', ' . $g->gelar : '' }} (NIP: {{ $g->nip }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-end">
                    <x-button type="submit" variant="primary" class="w-full sm:w-auto">
                        Tetapkan Wali Kelas
                    </x-button>
                </div>
            </form>
        </x-card>

        <!-- Filter & Pencarian -->
        <x-card>
            <form action="{{ route('admin.siakad.walikelas.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
                <div class="sm:col-span-2">
                    <x-input
                        label="Pencarian"
                        name="keyword"
                        placeholder="Cari Nama Kelas, Nama Guru, atau NIP"
                        :value="request('keyword')"
                    />
                </div>

                <div>
                    <label class="block text-[13px] font-medium text-[#1C2620] mb-1.5">Tingkat</label>
                    <select name="tingkat" class="w-full rounded-lg border border-[#C9CDC3] px-3.5 py-2 text-sm text-[#1C2620] bg-white focus:outline-none focus:border-[#039834]">
                        <option value="semua">Semua Tingkat</option>
                        <option value="X" {{ request('tingkat') === 'X' ? 'selected' : '' }}>Tingkat X</option>
                        <option value="XI" {{ request('tingkat') === 'XI' ? 'selected' : '' }}>Tingkat XI</option>
                        <option value="XII" {{ request('tingkat') === 'XII' ? 'selected' : '' }}>Tingkat XII</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <div class="flex-1">
                        <label class="block text-[13px] font-medium text-[#1C2620] mb-1.5">Status Penugasan</label>
                        <select name="status" class="w-full rounded-lg border border-[#C9CDC3] px-3.5 py-2 text-sm text-[#1C2620] bg-white focus:outline-none focus:border-[#039834]">
                            <option value="semua">Semua Status</option>
                            <option value="sudah_ada" {{ request('status') === 'sudah_ada' ? 'selected' : '' }}>Memiliki Wali Kelas</option>
                            <option value="belum_ada" {{ request('status') === 'belum_ada' ? 'selected' : '' }}>Belum Ada Wali</option>
                        </select>
                    </div>

                    <div class="pt-6 flex items-center gap-2">
                        <x-button type="submit" variant="primary">
                            Filter
                        </x-button>
                        @if(request()->hasAny(['keyword', 'tingkat', 'status']))
                            <a href="{{ route('admin.siakad.walikelas.index') }}" class="p-2 text-xs text-[#545B52] hover:text-[#1C2620]">
                                Reset
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </x-card>

        <!-- Tabel Daftar Wali Kelas -->
        <x-card title="Daftar Penugasan Wali Kelas Rombel">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-[#1C2620]">
                    <thead>
                        <tr class="border-b border-[#C9CDC3] text-xs font-semibold text-[#545B52]">
                            <th class="py-3 px-3">Rombongan Belajar</th>
                            <th class="py-3 px-3">Tingkat</th>
                            <th class="py-3 px-3">Tahun Ajaran</th>
                            <th class="py-3 px-3">Wali Kelas</th>
                            <th class="py-3 px-3">Kontak Guru</th>
                            <th class="py-3 px-3 text-right">Siswa Terdaftar</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E1E4DE] text-xs">
                        @forelse($kelasList as $k)
                            <tr class="hover:bg-[#F3F5F2] transition-colors">
                                <td class="py-3 px-3 font-semibold text-[#1C2620]">
                                    {{ $k->nama_kelas }}
                                </td>
                                <td class="py-3 px-3">
                                    <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-[#E7F4EA] text-[#0E6026]">
                                        Tingkat {{ $k->tingkat }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 tabular-nums text-[#545B52]">
                                    {{ $k->tahun_ajaran }}
                                </td>
                                <td class="py-3 px-3">
                                    @if($k->waliKelas)
                                        <div class="font-semibold text-[#1C2620]">
                                            {{ $k->waliKelas->nama_lengkap }}{{ $k->waliKelas->gelar ? ', ' . $k->waliKelas->gelar : '' }}
                                        </div>
                                        <div class="text-[11px] font-mono text-[#545B52]">
                                            NIP: {{ $k->waliKelas->nip }}
                                        </div>
                                    @else
                                        <span class="text-[#C81210] italic">Belum Ditentukan</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-[#545B52] tabular-nums">
                                    @if($k->waliKelas && $k->waliKelas->no_hp)
                                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $k->waliKelas->no_hp)) }}" target="_blank" class="hover:underline text-[#0E6026]">
                                            {{ $k->waliKelas->no_hp }}
                                        </a>
                                    @else
                                        <span class="text-neutral-400">-</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-right tabular-nums">
                                    <a href="{{ route('admin.siakad.siswa.index', ['kelas_id' => $k->id]) }}" class="font-semibold text-[#0E6026] hover:underline">
                                        {{ $k->siswa_count }} Siswa
                                    </a>
                                </td>
                                <td class="py-3 px-3">
                                    @if($k->wali_kelas_id)
                                        <span class="px-2.5 py-1 rounded text-[11px] font-bold bg-[#E7F4EA] text-[#0E6026]">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded text-[11px] font-bold bg-[#FBEAEA] text-[#C81210]">
                                            Belum Ada
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-right">
                                    <div class="flex items-center justify-end gap-2.5">
                                        <button
                                            type="button"
                                            onclick="openEditWaliModal('{{ $k->id }}', '{{ addslashes($k->nama_kelas) }}', '{{ $k->tingkat }}', '{{ $k->wali_kelas_id ?? '' }}')"
                                            class="text-xs font-semibold text-[#0E6026] hover:underline"
                                        >
                                            {{ $k->wali_kelas_id ? 'Ganti' : 'Tetapkan' }}
                                        </button>

                                        @if($k->wali_kelas_id)
                                            <form action="{{ route('admin.siakad.walikelas.hapus', $k->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin melepas penugasan wali kelas untuk rombel {{ addslashes($k->nama_kelas) }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs text-[#C81210] hover:underline" title="Lepas Penugasan">
                                                    Lepas
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-8 text-center text-xs text-[#545B52]">
                                    Belum ada data rombongan belajar atau wali kelas yang sesuai filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($kelasList->hasPages())
                <div class="pt-4 border-t border-[#E1E4DE]">
                    {{ $kelasList->links() }}
                </div>
            @endif
        </x-card>
    </div>

    <!-- Modal Edit / Ganti Wali Kelas -->
    <div id="modal-edit-walikelas" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 hidden p-4">
        <div class="bg-white rounded-2xl border border-[#E1E4DE] shadow-xl max-w-md w-full p-6 space-y-4">
            <div>
                <h3 class="text-base font-bold text-[#1C2620]">Penugasan Wali Kelas</h3>
                <p class="text-xs text-[#545B52] mt-0.5" id="modal-rombel-title">
                    Pilih guru wali kelas untuk rombongan belajar ini.
                </p>
            </div>

            <form id="form-edit-walikelas" method="POST" action="">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    <div>
                        <label class="block text-[13px] font-medium text-[#1C2620] mb-1.5">Guru Wali Kelas</label>
                        <select name="wali_kelas_id" id="modal-wali-select" required class="w-full rounded-lg border border-[#C9CDC3] px-3.5 py-2 text-sm text-[#1C2620] bg-white focus:outline-none focus:border-[#039834]">
                            <option value="">-- Pilih Guru Wali Kelas --</option>
                            @foreach($daftarGuru as $g)
                                <option value="{{ $g->id }}">
                                    {{ $g->nama_lengkap }}{{ $g->gelar ? ', ' . $g->gelar : '' }} (NIP: {{ $g->nip }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-4 border-t border-[#E1E4DE] mt-4">
                    <x-button type="button" variant="secondary" onclick="closeEditWaliModal()">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Simpan Penugasan
                    </x-button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditWaliModal(kelasId, namaKelas, tingkat, currentWaliId) {
            const form = document.getElementById('form-edit-walikelas');
            form.action = `/admin/siakad/wali-kelas/${kelasId}`;

            const subtitle = document.getElementById('modal-rombel-title');
            subtitle.innerText = `Menetapkan guru wali kelas untuk rombel: ${namaKelas} (Tingkat ${tingkat})`;

            const select = document.getElementById('modal-wali-select');
            select.value = currentWaliId || '';

            document.getElementById('modal-edit-walikelas').classList.remove('hidden');
        }

        function closeEditWaliModal() {
            document.getElementById('modal-edit-walikelas').classList.add('hidden');
        }

        // Close on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeEditWaliModal();
            }
        });
    </script>
</x-layouts.admin>
