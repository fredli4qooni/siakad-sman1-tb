<x-layouts.guest title="Portal Monitoring Orang Tua / Wali - SMAN 1 Terbanggi Besar">
    <div class="w-full max-w-2xl mx-auto py-12 px-4 sm:px-6">

        <!-- Card Form Verifikasi Orang Tua -->
        <div class="rounded-3xl border border-[#E1E4DE] bg-white shadow-xl overflow-hidden">
            <!-- Header Brand Card -->
            <div class="p-6 sm:p-8 bg-gradient-to-r from-[#E7F4EA] via-white to-[#F3F5F2] border-b border-[#E1E4DE]">
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-[#0E6026] text-white">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        Layanan Transparansi Sekolah
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1C2620] tracking-tight">
                    Portal Monitoring Kehadiran Siswa
                </h1>
                <p class="text-xs sm:text-sm text-[#545B52] mt-2 leading-relaxed">
                    Khusus Bapak/Ibu Orang Tua atau Wali Murid untuk memantau presensi harian, riwayat kehadiran, dan nilai perkembangan akademik ananda di SMAN 1 Terbanggi Besar secara real-time.
                </p>
            </div>

            <!-- Body Form Verifikasi -->
            <div class="p-6 sm:p-8 space-y-6">

                @if ($errors->has('verifikasi'))
                    <div class="p-4 rounded-xl bg-[#FDE8E8] border border-[#C81210]/30 text-xs text-[#C81210] flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-[#C81210] flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <div class="font-medium">
                            {{ $errors->first('verifikasi') }}
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('monitoring.ortu.verifikasi') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="nisn" class="block text-xs font-bold text-[#1C2620] mb-1.5">
                            Nomor Induk Siswa Nasional (NISN) Ananda <span class="text-[#C81210]">*</span>
                        </label>
                        <input
                            type="text"
                            id="nisn"
                            name="nisn"
                            value="{{ old('nisn') }}"
                            placeholder="Contoh: 0071234567"
                            required
                            maxlength="20"
                            class="w-full text-sm font-medium bg-[#F3F5F2] border @error('nisn') border-[#C81210] @else border-[#C9CDC3] @enderror rounded-xl px-4 py-2.5 text-[#1C2620] focus:outline-none focus:ring-2 focus:ring-[#0E6026] placeholder-[#545B52]/60"
                        >
                        @error('nisn')
                            <p class="text-[11px] text-[#C81210] mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-[11px] text-[#545B52] mt-1">10 digit nomor NISN yang terdaftar di ijazah SMP atau rapor.</p>
                    </div>

                    <div>
                        <label for="no_hp_ortu" class="block text-xs font-bold text-[#1C2620] mb-1.5">
                            Nomor HP / WhatsApp Orang Tua / Wali <span class="text-[#C81210]">*</span>
                        </label>
                        <input
                            type="text"
                            id="no_hp_ortu"
                            name="no_hp_ortu"
                            value="{{ old('no_hp_ortu') }}"
                            placeholder="Contoh: 081234567890"
                            required
                            maxlength="25"
                            class="w-full text-sm font-medium bg-[#F3F5F2] border @error('no_hp_ortu') border-[#C81210] @else border-[#C9CDC3] @enderror rounded-xl px-4 py-2.5 text-[#1C2620] focus:outline-none focus:ring-2 focus:ring-[#0E6026] placeholder-[#545B52]/60"
                        >
                        @error('no_hp_ortu')
                            <p class="text-[11px] text-[#C81210] mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-[11px] text-[#545B52] mt-1">Nomor telepon yang dicantumkan orang tua pada saat pendaftaran SPMB.</p>
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl font-bold text-sm bg-[#0E6026] text-white hover:bg-[#0A4C1E] transition-all shadow-md hover:shadow-lg cursor-pointer"
                        >
                            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                            <span>Akses Data Monitoring Siswa</span>
                        </button>
                    </div>
                </form>

                <!-- Informasi Bantuan & Keamanan -->
                <div class="pt-6 border-t border-[#E1E4DE] text-xs text-[#545B52] space-y-2">
                    <div class="flex items-center gap-2 font-bold text-[#1C2620]">
                        <svg class="w-4 h-4 text-[#0E6026]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Petunjuk Akses Monitoring:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-1 text-[11px] text-[#545B52] leading-relaxed">
                        <li>Pastikan NISN yang dimasukkan sesuai dengan data anak Anda yang telah diterima di SMAN 1 Terbanggi Besar.</li>
                        <li>Sistem menggunakan validasi kecocokan nomor HP untuk menjaga privasi data kependidikan siswa.</li>
                        <li>Jika nomor telepon Anda telah berganti, silakan hubungi Wali Kelas atau Tata Usaha Sekolah untuk pembaruan data kontak.</li>
                    </ul>
                </div>

            </div>
        </div>

    </div>
</x-layouts.guest>
