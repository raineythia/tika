@extends('layouts.app')

@section('isi')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="font-judul text-2xl font-bold">Catatan Perwalian & Pengumuman Prodi</h1>
            <p class="text-sm text-[#6B5E57]">Pesan pembimbingan akademik dan pengumuman resmi untuk mahasiswa.</p>
        </div>
        <a href="{{ route('perwalian.create') }}" class="btn-terracotta px-4 py-2 rounded-xl text-sm font-medium">+ Tulis Pesan</a>
    </div>

    @if (session('sukses'))
        <div class="badge-coksu px-4 py-3 rounded-xl mb-5 text-sm">{{ session('sukses') }}</div>
    @endif

    <div class="space-y-3">
        @forelse ($pesan as $p)
            <div class="card-tika p-5">
                <div class="flex justify-between items-start gap-4">
                    <div>
                        <span class="badge-coksu text-xs font-semibold px-3 py-0.5 rounded-full">
                            Kepada: {{ $p->penerima ? $p->penerima->name . ' (' . $p->penerima->nim_nip . ')' : 'Semua Mahasiswa (Pengumuman)' }}
                        </span>
                        <h2 class="font-judul text-lg font-bold mt-2">{{ $p->judul_pesan }}</h2>
                        <p class="text-sm text-[#1E1B1C] mt-1">{{ $p->isi_pesan }}</p>
                        <p class="text-xs text-[#6B5E57] mt-2">Oleh: {{ $p->pengirim->name }} • {{ $p->created_at->format('d M Y') }}</p>
                    </div>
                    <div class="flex gap-3 text-sm">
                        <a href="{{ route('perwalian.edit', $p->id) }}" class="text-[#8A3B3E] font-medium">Ubah</a>
                        <form action="{{ route('perwalian.destroy', $p->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-[#6B5E57] hover:text-red-700">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="card-tika p-6 text-sm text-[#6B5E57]">Belum ada catatan perwalian atau pengumuman.</div>
        @endforelse
    </div>
@endsection