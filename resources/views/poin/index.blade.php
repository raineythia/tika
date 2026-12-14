@extends('layouts.app')

@section('isi')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="font-judul text-2xl font-bold">Jurnal Kegiatan & Poin Saya</h1>
            <p class="text-sm text-[#6B5E57]">Daftar kegiatan dan bukti sertifikat yang telah dicatat.</p>
        </div>
        <a href="{{ route('poin.create') }}" class="btn-terracotta px-4 py-2 rounded-xl text-sm font-medium">+ Catat Kegiatan</a>
    </div>

    @if (session('sukses'))
        <div class="badge-coksu px-4 py-3 rounded-xl mb-5 text-sm">{{ session('sukses') }}</div>
    @endif

    <div class="space-y-3">
        @forelse ($poin as $item)
            <div class="card-tika p-5 flex flex-wrap justify-between items-center gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="badge-coksu text-xs font-semibold px-3 py-0.5 rounded-full">+{{ $item->poin_diraih }} Poin</span>
                        <span class="text-xs px-3 py-0.5 rounded-full border border-[#CFC1B0] uppercase font-medium">
                            Status: {{ $item->status_validasi }}
                        </span>
                    </div>
                    <h2 class="font-judul text-lg font-bold">{{ $item->nama_kegiatan }}</h2>
                    <p class="text-xs text-[#6B5E57]">{{ $item->rubrik->kategori_kegiatan }} • <a href="{{ $item->dokumen_sertifikat }}" target="_blank" class="underline text-[#8A3B3E]">Lihat Bukti Sertifikat</a></p>
                </div>

                <div class="flex items-center gap-3 text-sm">
                    <a href="{{ route('poin.edit', $item->id) }}" class="text-[#8A3B3E] font-medium">Ubah</a>
                    <form action="{{ route('poin.destroy', $item->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-[#6B5E57] hover:text-red-700">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="card-tika p-6 text-sm text-[#6B5E57]">Belum ada catatan kegiatan. Klik "+ Catat Kegiatan" untuk mulai mengisi jurnal poinmu.</div>
        @endforelse
    </div>
@endsection