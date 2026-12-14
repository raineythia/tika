@extends('layouts.app')

@section('isi')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="font-judul text-2xl font-bold">Arsip Karya Peraih Prestasi</h1>
            <p class="text-sm text-[#6B5E57]">Referensi proposal, karya lomba, dan portofolio prestasi mahasiswa Pilkom.</p>
        </div>
        <a href="{{ route('arsip.create') }}" class="btn-terracotta px-4 py-2 rounded-xl text-sm font-medium">+ Tambah Arsip Karya</a>
    </div>

    @if (session('sukses'))
        <div class="badge-coksu px-4 py-3 rounded-xl mb-5 text-sm">{{ session('sukses') }}</div>
    @endif

    <div class="grid md:grid-cols-2 gap-4">
        @forelse ($arsip as $item)
            <div class="card-tika p-5 flex flex-col justify-between gap-4">
                <div>
                    <div class="flex flex-wrap gap-2 mb-2">
                        <span class="badge-coksu text-xs font-semibold px-3 py-0.5 rounded-full">{{ $item->kategori_bidang }}</span>
                        <span class="text-xs px-3 py-0.5 rounded-full border border-[#CFC1B0] text-[#5C4332]">Tahun {{ $item->tahun_lomba }}</span>
                    </div>
                    <h2 class="font-judul text-lg font-bold">{{ $item->judul_karya }}</h2>
                    <p class="text-sm text-[#6B5E57] mt-1">{{ $item->nama_lomba }} • Oleh: {{ $item->nama_peserta }}</p>
                </div>

                <div class="flex items-center justify-between pt-3 border-t border-[#E6DDD3] text-sm">
                    <a href="{{ $item->dokumen_karya }}" target="_blank" class="text-[#5C4332] underline font-medium">Buka Dokumen Karya</a>

                    @if (auth()->user()->role === 'admin_prodi' || $item->user_id === auth()->id())
                        <div class="flex gap-3">
                            <a href="{{ route('arsip.edit', $item->id) }}" class="text-[#8A3B3E] font-medium">Ubah</a>
                            <form action="{{ route('arsip.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[#6B5E57] hover:text-red-700">Hapus</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-sm text-[#6B5E57]">Belum ada arsip karya yang ditambahkan.</p>
        @endforelse
    </div>
@endsection