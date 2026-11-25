<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'SPMB & SIAKAD' }} — SMAN 1 Terbanggi Besar</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex flex-col text-[#1C2620] relative" style="background-image: linear-gradient(180deg, rgba(243, 245, 242, 0.62) 0%, rgba(243, 245, 242, 0.72) 100%), url('{{ asset('images/latar-belakang.jpeg') }}'); background-size: cover; background-position: center top; background-attachment: fixed;">
    <!-- Header Navigasi Publik -->
    <header class="border-b border-[#E1E4DE] bg-white/95 backdrop-blur-md sticky top-0 z-30">
        <div class="w-full px-6 sm:px-10 lg:px-16 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ url('/') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-sma.png') }}" alt="Logo SMAN 1 TB" class="w-10 h-10 object-contain">
                    <div>
                        <div class="text-sm font-bold text-[#1C2620] leading-tight">SMAN 1 Terbanggi Besar</div>
                        <div class="text-xs text-[#545B52]">Portal SPMB & SIAKAD Terintegrasi</div>
                    </div>
                </a>
            </div>

            <nav class="flex items-center gap-3">
                <a href="{{ url('/') }}" class="text-sm font-medium text-[#1C2620] hover:text-[#0E6026] px-3 py-2 rounded-lg transition-colors">
                    Beranda
                </a>
                <a href="{{ url('/spmb/alur') }}" class="text-sm font-medium text-[#1C2620] hover:text-[#0E6026] px-3 py-2 rounded-lg transition-colors">
                    Alur & Kuota
                </a>
                <a href="{{ url('/spmb/pengumuman') }}" class="text-sm font-medium text-[#1C2620] hover:text-[#0E6026] px-3 py-2 rounded-lg transition-colors">
                    Pengumuman
                </a>
                <a href="{{ route('monitoring.ortu') }}" class="text-sm font-semibold text-[#0E6026] hover:bg-[#E7F4EA] px-3 py-2 rounded-lg transition-colors flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    Monitoring Orang Tua
                </a>

                @auth
                    @if (auth()->user()->role === 'admin' || auth()->user()->role === 'operator')
                        <a href="{{ url('/admin/dashboard') }}" class="text-sm font-medium bg-[#0E6026] text-white px-4 py-2 rounded-lg hover:bg-[#0A4C1E] transition-colors">
                            Dashboard Admin
                        </a>
                    @elseif (auth()->user()->role === 'guru')
                        <a href="{{ url('/guru/dashboard') }}" class="text-sm font-medium bg-[#0E6026] text-white px-4 py-2 rounded-lg hover:bg-[#0A4C1E] transition-colors">
                            Portal Guru
                        </a>
                    @elseif (auth()->user()->role === 'siswa')
                        <a href="{{ route('siakad.siswa.dashboard') }}" class="text-sm font-medium bg-[#0E6026] text-white px-4 py-2 rounded-lg hover:bg-[#0A4C1E] transition-colors">
                            Portal SIAKAD
                        </a>
                    @else
                        <a href="{{ url('/pendaftar/dashboard') }}" class="text-sm font-medium bg-[#0E6026] text-white px-4 py-2 rounded-lg hover:bg-[#0A4C1E] transition-colors">
                            Portal SPMB
                        </a>
                    @endif
                @else
                    <a href="{{ route('spmb.login') }}" class="text-sm font-medium text-[#0E6026] hover:bg-[#E7F4EA] px-3 py-2 rounded-lg transition-colors">
                        Login SPMB
                    </a>
                    <a href="{{ route('siakad.login') }}" class="text-sm font-medium text-[#1C2620] hover:bg-[#E1E4DE] px-3 py-2 rounded-lg transition-colors border border-[#C9CDC3]">
                        Login SIAKAD
                    </a>
                    <a href="{{ route('auth.register') }}" class="text-sm font-medium bg-[#0E6026] text-white px-4 py-2 rounded-lg hover:bg-[#0A4C1E] transition-colors">
                        Daftar Baru
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="flex-1">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="border-t border-[#E1E4DE] bg-[#F3F5F2]/90 backdrop-blur-md py-8 text-center text-xs text-[#545B52]">
        <div class="w-full px-6 sm:px-10 lg:px-16 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                © {{ date('Y') }} SMAN 1 Terbanggi Besar — Sistem Informasi SPMB Terintegrasi SIAKAD
            </div>
            <div class="text-xs text-[#9FA29E]">
                Single Sign-On (OIDC) & Sinkronisasi Otomatis
            </div>
        </div>
    </footer>
</body>
</html>
