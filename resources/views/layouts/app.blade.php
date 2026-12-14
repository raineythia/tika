<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'TIKA — Tracker Informasi Kegiatan & Asesmen Poin')</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @font-face {
            font-family: 'Tropika';
            src: url('{{ asset("fonts/Tropika.ttf") }}') format('truetype');
        }
        body { background-color: #F7F4F0; color: #1E1B1C; font-family: 'Poppins', sans-serif; }
        .font-tropika { font-family: 'Tropika', 'Plus Jakarta Sans', sans-serif; }
        .font-judul { font-family: 'Plus Jakarta Sans', sans-serif; }
        .card-tika { background: #FFFFFF; border: 1.5px solid #CFC1B0; border-radius: 1rem; }
        .btn-terracotta { background: #8A3B3E; color: #FFFFFF; border: 1.5px solid #8A3B3E; }
        .badge-coksu { background: #EFE4D6; color: #5C4332; border: 1.5px solid #C7B299; }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <header class="bg-white border-b-[1.5px] border-[#CFC1B0] px-6 py-4">
        <div class="max-w-5xl mx-auto flex justify-between items-center">
            <div>
                <a href="/" class="font-tropika text-3xl text-[#8A3B3E]">TIKA</a>
                <p class="font-tropika text-sm text-[#5C4332]">Tracker Informasi Kegiatan & Asesmen Poin</p>
            </div>
            <nav class="flex items-center gap-4 text-sm font-medium">
                <a href="{{ route('kegiatan.index') }}" class="hover:text-[#8A3B3E]">Katalog Kegiatan</a>

                @auth
                    @if (auth()->user()->role === 'admin_prodi')
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-[#8A3B3E]">Dashboard Admin</a>
                        <a href="{{ route('rubrik.index') }}" class="hover:text-[#8A3B3E]">Rubrik P2PBM</a>
                        <a href="{{ route('arsip.index') }}" class="hover:text-[#8A3B3E]">Arsip Karya</a>
                        <a href="{{ route('perwalian.index') }}" class="hover:text-[#8A3B3E]">Perwalian</a>
                    @elseif (auth()->user()->role === 'dosen_wali')
                        <a href="{{ route('dosen.dashboard') }}" class="hover:text-[#8A3B3E]">Dashboard Dosen</a>
                        <a href="{{ route('perwalian.index') }}" class="hover:text-[#8A3B3E]">Catatan Perwalian</a>
                    @else
                        <a href="{{ route('mahasiswa.dashboard') }}" class="hover:text-[#8A3B3E]">Dashboard Saya</a>
                        <a href="{{ route('bookmark.index') }}" class="hover:text-[#8A3B3E]">Pengingat Jadwal</a>
                        <a href="{{ route('arsip.index') }}" class="hover:text-[#8A3B3E]">Arsip Karya</a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-[#8A3B3E] font-semibold">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-terracotta px-4 py-1.5 rounded-xl">Masuk</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-1 max-w-5xl w-full mx-auto px-6 py-8">
        @yield('isi')
    </main>
</body>
</html>