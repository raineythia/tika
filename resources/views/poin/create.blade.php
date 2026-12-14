@extends('layouts.app')

@section('isi')
    <div class="max-w-xl mx-auto card-tika p-6">
        <h1 class="font-judul text-xl font-bold mb-4">Catat Kegiatan & Bukti Sertifikat</h1>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-300 text-red-700 p-3 rounded-xl mb-4 text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $pesan)
                        <li>{{ $pesan }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('poin.store') }}" method="POST" class="space-y-4 text-sm">
            @csrf
            <div>
                <label class="block font-medium mb-1">Kategori Rubrik P2PBM</label>
                <select name="rubrik_id" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5">
                    @foreach ($rubrik as $r)
                        <option value="{{ $r->id }}">{{ $r->kategori_kegiatan }} (Standar: {{ $r->bobot_estimasi_poin }} poin)</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-medium mb-1">Nama Kegiatan yang Diikuti</label>
                <input type="text" name="nama_kegiatan" value="{{ old('nama_kegiatan') }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5" placeholder="Contoh: Sertifikasi Junior Web Developer BNSP">
            </div>
            <div>
                <label class="block font-medium mb-1">Poin yang Diajukan</label>
                <input type="number" name="poin_diraih" value="{{ old('poin_diraih') }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5" placeholder="25">
            </div>
            <div>
                <label class="block font-medium mb-1">Tautan Bukti (Google Drive Sertifikat / Surat Tugas / SK)</label>
                <input type="url" name="dokumen_sertifikat" value="{{ old('dokumen_sertifikat') }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5" placeholder="https://drive.google.com/...">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-terracotta px-5 py-2.5 rounded-xl font-medium">Kirim Pengajuan</button>
                <a href="{{ route('poin.index') }}" class="px-5 py-2.5 rounded-xl border-[1.5px] border-[#CFC1B0]">Batal</a>
            </div>
        </form>
    </div>
@endsection