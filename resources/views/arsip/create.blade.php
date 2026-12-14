@extends('layouts.app')

@section('isi')
    <div class="max-w-xl mx-auto card-tika p-6">
        <h1 class="font-judul text-xl font-bold mb-4">Tambah Arsip Karya Prestasi</h1>

        <form action="{{ route('arsip.store') }}" method="POST" class="space-y-4 text-sm">
            @csrf
            <div>
                <label class="block font-medium mb-1">Judul Karya / Proposal</label>
                <input type="text" name="judul_karya" value="{{ old('judul_karya') }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5" placeholder="Contoh: TIKA - Sistem Tracker Poin P2PBM Berbasis Web" required>
            </div>
            <div>
                <label class="block font-medium mb-1">Nama Peserta / Tim</label>
                <input type="text" name="nama_peserta" value="{{ old('nama_peserta', auth()->user()->name) }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5" required>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div class="col-span-2">
                    <label class="block font-medium mb-1">Nama Lomba / Ajang</label>
                    <input type="text" name="nama_lomba" value="{{ old('nama_lomba') }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5" placeholder="GEMASTIK XIX" required>
                </div>
                <div>
                    <label class="block font-medium mb-1">Tahun</label>
                    <input type="number" name="tahun_lomba" value="{{ old('tahun_lomba', 2026) }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5" required>
                </div>
            </div>
            <div>
                <label class="block font-medium mb-1">Kategori Bidang</label>
                <input type="text" name="kategori_bidang" value="{{ old('kategori_bidang') }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5" placeholder="Pengembangan Perangkat Lunak / UI-UX / PKM" required>
            </div>
            <div>
                <label class="block font-medium mb-1">Tautan Dokumen Karya (Google Drive / GitHub)</label>
                <input type="url" name="dokumen_karya" value="{{ old('dokumen_karya') }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5" placeholder="https://..." required>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-terracotta px-5 py-2.5 rounded-xl font-medium">Simpan Arsip</button>
                <a href="{{ route('arsip.index') }}" class="px-5 py-2.5 rounded-xl border-[1.5px] border-[#CFC1B0]">Batal</a>
            </div>
        </form>
    </div>
@endsection