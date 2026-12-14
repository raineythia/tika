@extends('layouts.app')

@section('isi')
    <div class="flex justify-between items-center mb-6">
        <h1 class="font-judul text-2xl font-bold">Katalog Kegiatan & Estimasi Poin</h1>
        <a href="{{ route('kegiatan.create') }}" class="btn-terracotta px-4 py-2 rounded-xl text-sm font-medium">+ Tambah Kegiatan</a>
    </div>

    @if (session('sukses'))
        <div class="badge-coksu px-4 py-3 rounded-xl mb-5 text-sm">{{ session('sukses') }}</div>
    @endif

    <div class="grid md:grid-cols-2 gap-4">
        @forelse ($kegiatan as $item)
            <div class="card-tika p-5 flex flex-col justify-between gap-4">
                <div>
                    <div class="flex flex-wrap gap-2">
                        <span class="badge-coksu text-xs font-semibold px-3 py-1 rounded-full">
                            Estimasi +{{ $item->estimasi_poin }} Poin
                        </span>
                        <span class="text-xs px-3 py-1 rounded-full border border-[#CFC1B0] text-[#5C4332]">
                            {{ $item->rubrik->kategori_kegiatan }}
                        </span>
                    </div>
                    <h2 class="font-judul text-lg font-bold mt-3">{{ $item->nama_kegiatan }}</h2>
                    <p class="text-sm text-[#6B5E57]">{{ $item->penyelenggara }} • Batas: {{ $item->tenggat_pendaftaran }}</p>
                </div>

                <div class="flex items-center justify-between pt-3 border-t border-[#E6DDD3] text-sm">
                    <a href="{{ $item->tautan_daftar }}" target="_blank" class="text-[#5C4332] underline">Tautan Daftar</a>
                    <div class="flex gap-3">
                        <a href="{{ route('kegiatan.edit', $item->id) }}" class="text-[#8A3B3E] font-medium">Ubah</a>
                        <form action="{{ route('kegiatan.destroy', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-[#6B5E57] hover:text-red-700">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-sm text-[#6B5E57]">Belum ada data kegiatan.</p>
        @endforelse
    </div>
@endsection