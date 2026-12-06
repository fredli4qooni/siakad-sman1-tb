<x-layouts.admin title="Manajemen Guru" heading="Data Guru & Tenaga Pendidik">
    <div class="space-y-6">

        <!-- Info Kredensial Login Portal Guru -->
        <div class="p-4 rounded-xl bg-[#E7F4EA] border border-[#039834]/30 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="text-xs text-[#1C2620] leading-relaxed">
                <span class="font-bold text-[#0E6026]">Akses Portal Guru SIAKAD:</span>
                Setiap guru yang ditambahkan otomatis memiliki akun login SSO ber-role <strong class="font-mono">guru</strong> untuk menginput nilai rapor & presensi siswa melalui halaman
                <a href="{{ route('siakad.login') }}" target="_blank" class="font-semibold text-[#0E6026] underline">Login SIAKAD</a>
                menggunakan <strong>Email</strong> atau <strong>NIP</strong>. Jika kata sandi awal dikosongkan, sistem mengatur kata sandi bawaan: <code class="px-1.5 py-0.5 rounded bg-white border border-[#039834]/20 font-mono text-[#0E6026]">password</code>.
            </div>
            <a href="{{ route('admin.siakad.pengampu.index') }}" class="flex-shrink-0 inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-[#C9CDC3] text-[#1C2620] hover:bg-[#F3F5F2] transition-colors">
                Atur Guru Pengampu
            </a>
        </div>

        <!-- Form Tambah Guru Baru -->
        <x-card title="Tambah Data Guru & Akun SSO" subtitle="Guru otomatis didaftarkan akun Single Sign-On (SSO) untuk login ke portal nilai & presensi">
            <form action="{{ route('admin.siakad.guru.simpan') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
                @csrf
                <div>
                    <x-input
                        label="Nama Lengkap"
                        name="nama_lengkap"
                        required
                        placeholder="Contoh: Ahmad Fauzi"
                        :value="old('nama_lengkap')"
                    />
                </div>

                <div>
                    <x-input
                        label="Gelar Akademik"
                        name="gelar"
                        placeholder="Contoh: S.Pd., M.Pd."
                        :value="old('gelar')"
                    />
                </div>

                <div>
                    <x-input
                        label="NIP Guru"
                        name="nip"
                        required
                        class="tabular-nums"
                        placeholder="18 digit NIP"
                        :value="old('nip')"
                    />
                </div>

                <div>
                    <x-input
                        label="Email (Login SSO)"
                        name="email"
                        type="email"
                        required
                        placeholder="nama@sman1tb.sch.id"
                        :value="old('email')"
                    />
                </div>

                <div>
                    <x-input
                        label="No. HP / WhatsApp"
                        name="no_hp"
                        class="tabular-nums"
                        placeholder="081234567890"
                        :value="old('no_hp')"
                    />
                </div>

                <div>
                    <x-input
                        label="Kata Sandi Awal"
                        name="password"
                        type="password"
                        placeholder="Default: password"
                    />
                </div>

                <div class="sm:col-span-2 lg:col-span-6 flex justify-end pt-2">
                    <x-button type="submit" variant="primary">
                        Simpan Data Guru & Buat Akun
                    </x-button>
                </div>
            </form>
        </x-card>

        <!-- Tabel Daftar Guru -->
        <x-card title="Daftar Guru Terdaftar" subtitle="Total {{ $guruList->count() }} guru terdaftar dengan akun login SSO">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-[#1C2620]">
                    <thead>
                        <tr class="border-b border-[#C9CDC3] text-xs font-semibold text-[#545B52]">
                            <th class="py-3 px-3">NIP</th>
                            <th class="py-3 px-3">Nama Lengkap & Gelar</th>
                            <th class="py-3 px-3">Email Akun SSO</th>
                            <th class="py-3 px-3">No. HP</th>
                            <th class="py-3 px-3">Penugasan</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E1E4DE] text-xs">
                        @forelse($guruList as $g)
                            <tr class="hover:bg-[#F3F5F2] transition-colors">
                                <td class="py-3 px-3 font-mono tabular-nums text-[#545B52]">{{ $g->nip }}</td>
                                <td class="py-3 px-3">
                                    <div class="font-semibold text-[#1C2620]">
                                        {{ $g->nama_lengkap }}{{ $g->gelar ? ', ' . $g->gelar : '' }}
                                    </div>
                                    @if($g->kelasWali->isNotEmpty())
                                        <span class="inline-flex mt-0.5 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-[#E7F4EA] text-[#0E6026]">
                                            Wali Kelas: {{ $g->kelasWali->pluck('nama_kelas')->join(', ') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-3">
                                    <div class="text-[#1C2620]">{{ $g->user->email ?? '-' }}</div>
                                    @if($g->user && $g->user->status_aktif)
                                        <span class="text-[10px] font-semibold text-[#0E6026]">Akun SSO Aktif</span>
                                    @else
                                        <span class="text-[10px] font-semibold text-[#C81210]">Akun Belum Aktif</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 font-mono tabular-nums text-[#545B52]">{{ $g->no_hp ?? '-' }}</td>
                                <td class="py-3 px-3 tabular-nums font-semibold text-[#0E6026]">
                                    {{ $g->pengampu_count }} Kelas/Mapel
                                </td>
                                <td class="py-3 px-3 text-right">
                                    @php
                                        $editGuruData = [
                                            'id' => $g->id,
                                            'nama_lengkap' => $g->nama_lengkap,
                                            'gelar' => $g->gelar ?? '',
                                            'nip' => $g->nip ?? '',
                                            'email' => $g->user->email ?? '',
                                            'no_hp' => $g->no_hp ?? '',
                                            'action' => route('admin.siakad.guru.update', $g->id),
                                        ];
                                        $resetGuruData = [
                                            'nama' => $g->nama_lengkap . ($g->gelar ? ', ' . $g->gelar : ''),
                                            'email' => $g->user->email ?? '-',
                                            'action' => route('admin.siakad.guru.reset_password', $g->id),
                                        ];
                                    @endphp
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <button
                                            type="button"
                                            onclick='openEditGuruModal(@json($editGuruData))'
                                            class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-white border border-[#C9CDC3] text-[#1C2620] hover:bg-[#E1E4DE]/50 transition-colors cursor-pointer"
                                        >
                                            Edit
                                        </button>
                                        <button
                                            type="button"
                                            onclick='openResetPasswordGuruModal(@json($resetGuruData))'
                                            class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-[#E7F4EA] border border-[#039834]/30 text-[#0E6026] hover:bg-[#D5ECDA] transition-colors cursor-pointer"
                                        >
                                            Reset Sandi
                                        </button>
                                        <form action="{{ route('admin.siakad.guru.hapus', $g->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data guru {{ addslashes($g->nama_lengkap) }} beserta akun SSO terkait? Penugasan mengajar guru ini juga akan terhapus.')">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-[#FBEAEA] border border-[#C81210]/20 text-[#C81210] hover:bg-[#F7D7D7] transition-colors cursor-pointer"
                                            >
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-xs text-[#545B52]">
                                    Belum ada data guru terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>

    <!-- Modal Edit Data Guru -->
    <div id="editGuruModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="w-full max-w-lg rounded-2xl bg-white border border-[#E1E4DE] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#E1E4DE] bg-[#F3F5F2] flex items-center justify-between">
                <h3 class="text-sm font-bold text-[#1C2620]">Edit Data Guru & Akun SSO</h3>
                <button type="button" onclick="closeEditGuruModal()" class="text-[#545B52] hover:text-[#1C2620] text-lg font-bold leading-none">&times;</button>
            </div>
            <form id="editGuruForm" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="edit_nama_lengkap" class="block text-xs font-semibold text-[#1C2620] mb-1">Nama Lengkap</label>
                        <input id="edit_nama_lengkap" name="nama_lengkap" type="text" required class="w-full rounded-lg border border-[#C9CDC3] bg-white px-3 py-2 text-xs text-[#1C2620] focus:border-[#0E6026] focus:outline-none">
                    </div>
                    <div>
                        <label for="edit_gelar" class="block text-xs font-semibold text-[#1C2620] mb-1">Gelar Akademik</label>
                        <input id="edit_gelar" name="gelar" type="text" class="w-full rounded-lg border border-[#C9CDC3] bg-white px-3 py-2 text-xs text-[#1C2620] focus:border-[#0E6026] focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="edit_nip" class="block text-xs font-semibold text-[#1C2620] mb-1">NIP Guru</label>
                        <input id="edit_nip" name="nip" type="text" required class="w-full rounded-lg border border-[#C9CDC3] bg-white px-3 py-2 text-xs font-mono text-[#1C2620] focus:border-[#0E6026] focus:outline-none">
                    </div>
                    <div>
                        <label for="edit_no_hp" class="block text-xs font-semibold text-[#1C2620] mb-1">No. HP / WhatsApp</label>
                        <input id="edit_no_hp" name="no_hp" type="text" class="w-full rounded-lg border border-[#C9CDC3] bg-white px-3 py-2 text-xs font-mono text-[#1C2620] focus:border-[#0E6026] focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="edit_email" class="block text-xs font-semibold text-[#1C2620] mb-1">Alamat Email (Login SSO)</label>
                    <input id="edit_email" name="email" type="email" required class="w-full rounded-lg border border-[#C9CDC3] bg-white px-3 py-2 text-xs text-[#1C2620] focus:border-[#0E6026] focus:outline-none">
                </div>

                <div class="pt-3 border-t border-[#E1E4DE] flex items-center justify-end gap-2">
                    <button type="button" onclick="closeEditGuruModal()" class="px-4 py-2 rounded-lg text-xs font-semibold bg-white border border-[#C9CDC3] text-[#1C2620] hover:bg-[#F3F5F2]">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-lg text-xs font-semibold bg-[#0E6026] text-white hover:bg-[#0A4C1E]">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Reset Kata Sandi Guru -->
    <div id="resetPasswordGuruModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="w-full max-w-md rounded-2xl bg-white border border-[#E1E4DE] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#E1E4DE] bg-[#F3F5F2] flex items-center justify-between">
                <h3 class="text-sm font-bold text-[#1C2620]">Reset Kata Sandi Akun Guru</h3>
                <button type="button" onclick="closeResetPasswordGuruModal()" class="text-[#545B52] hover:text-[#1C2620] text-lg font-bold leading-none">&times;</button>
            </div>
            <form id="resetPasswordGuruForm" method="POST" class="p-6 space-y-4">
                @csrf
                <div class="p-3 rounded-lg bg-[#F3F5F2] border border-[#E1E4DE] text-xs">
                    <div class="font-bold text-[#1C2620]" id="reset_guru_nama"></div>
                    <div class="text-[#545B52] mt-0.5" id="reset_guru_email"></div>
                </div>

                <div>
                    <label for="reset_guru_password" class="block text-xs font-semibold text-[#1C2620] mb-1">Kata Sandi Baru</label>
                    <input id="reset_guru_password" name="password" type="password" required minlength="6" placeholder="Minimal 6 karakter" class="w-full rounded-lg border border-[#C9CDC3] bg-white px-3 py-2 text-xs text-[#1C2620] focus:border-[#0E6026] focus:outline-none">
                </div>

                <div class="pt-3 border-t border-[#E1E4DE] flex items-center justify-end gap-2">
                    <button type="button" onclick="closeResetPasswordGuruModal()" class="px-4 py-2 rounded-lg text-xs font-semibold bg-white border border-[#C9CDC3] text-[#1C2620] hover:bg-[#F3F5F2]">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-lg text-xs font-semibold bg-[#0E6026] text-white hover:bg-[#0A4C1E]">
                        Reset Kata Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditGuruModal(data) {
            document.getElementById('editGuruForm').action = data.action;
            document.getElementById('edit_nama_lengkap').value = data.nama_lengkap || '';
            document.getElementById('edit_gelar').value = data.gelar || '';
            document.getElementById('edit_nip').value = data.nip || '';
            document.getElementById('edit_email').value = data.email || '';
            document.getElementById('edit_no_hp').value = data.no_hp || '';

            const modal = document.getElementById('editGuruModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditGuruModal() {
            const modal = document.getElementById('editGuruModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function openResetPasswordGuruModal(data) {
            document.getElementById('resetPasswordGuruForm').action = data.action;
            document.getElementById('reset_guru_nama').textContent = data.nama;
            document.getElementById('reset_guru_email').textContent = 'Email SSO: ' + data.email;
            document.getElementById('reset_guru_password').value = '';

            const modal = document.getElementById('resetPasswordGuruModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeResetPasswordGuruModal() {
            const modal = document.getElementById('resetPasswordGuruModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</x-layouts.admin>
