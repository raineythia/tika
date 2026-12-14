@extends('layouts.app')

@section('isi')
    <h1 class="font-judul text-2xl font-bold mb-2">Validasi Poin & Sertifikat Mahasiswa</h1>
    <p class="text-sm text-[#6B5E57] mb-6">Periksa tautan bukti sertifikat sebelum menyetujui poin P2PBM mahasiswa.</p>

    @if (session('sukses'))
        <div class="badge-coksu px-4 py-3 rounded-xl mb-5 text-sm">{{ session('sukses') }}</div>
    @endif

    <div class="space-y-3">
        @forelse ($daftarPoin as $item)
            <div class="card-tika p-5 flex flex-wrap justify-between items-center gap-4">
                <div>
                    <p class="text-xs font-semibold text-[#8A3B3E]">{{ $item->user->name }} ({{ $item->user->nim_nip }})</p>
                    <h2 class="font-judul text-lg font-bold">{{ $item->nama_kegiatan }} (+{{ $item->poin_diraih }} Poin)</h2>
                    <p class="text-xs text-[#6B5E57]">
                        {{ $item->rubrik->kategori_kegiatan }} • 
                        <a href="{{ $item->dokumen_sertifikat }}" target="_blank" class="underline font-medium">Buka Bukti</a> • 
                        Status: <strong class="uppercase">{{ $item->status_validasi }}</strong>
                    </p>
                </div>

                <div class="flex gap-2 text-sm">
                    <form action="{{ route('admin.validasi.proses', $item->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status_validasi" value="terverifikasi">
                        <button type="submit" class="btn-terracotta px-3.5 py-1.5 rounded-xl font-medium">Verifikasi</button>
                    </form>
                    <form action="{{ route('admin.validasi.proses', $item->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status_validasi" value="ditolak">
                        <button type="submit" class="px-3.5 py-1.5 rounded-xl border-[1.5px] border-[#CFC1B0] text-[#5C4332]">Tolak</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="card-tika p-6 text-sm text-[#6B5E57]">Belum ada pengajuan poin mahasiswa.</div>
        @endforelse
    </div>
@endsection