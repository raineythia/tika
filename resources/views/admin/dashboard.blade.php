@extends('layouts.app')

@section('isi')
    <div class="card-tika p-6 flex flex-wrap justify-between items-center gap-4">
        <div>
            <span class="badge-coksu text-xs font-semibold px-3 py-1 rounded-full">Peran: Admin Prodi</span>
            <h1 class="font-judul text-2xl font-bold mt-3">Dashboard Admin Program Studi</h1>
            <p class="text-sm text-[#6B5E57]">Kelola katalog kegiatan, rubrik P2PBM, dan validasi poin mahasiswa.</p>
        </div>
        <div class="flex flex-wrap gap-3 text-sm">
            <a href="{{ route('admin.validasi') }}" class="px-4 py-2 rounded-xl border-[1.5px] border-[#8A3B3E] text-[#8A3B3E] font-medium">Validasi Poin Mahasiswa</a>
            <a href="{{ route('kegiatan.create') }}" class="btn-terracotta px-4 py-2 rounded-xl font-medium">+ Tambah Kegiatan</a>
        </div>
    </div>
@endsection