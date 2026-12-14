@extends('layouts.app')

@section('isi')
    <div class="max-w-xl mx-auto card-tika p-6">
        <h1 class="font-judul text-xl font-bold mb-4">Tambah Informasi Kegiatan</h1>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-300 text-red-700 p-3 rounded-xl mb-4 text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $pesan)
                        <li>{{ $pesan }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('kegiatan.store') }}" method="POST" class="space-y-4 text-sm">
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
                <label class="block font-medium mb-1">Nama Kegiatan</label>
                <input type="text" name="nama_kegiatan" value="{{ old('nama_kegiatan') }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5" placeholder="Contoh: GEMASTIK XIX - Divisi Desain UX">
            </div>
            <div>
                <label class="block font-medium mb-1">Penyelenggara</label>
                <input type="text" name="penyelenggara" value="{{ old('penyelenggara') }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5" placeholder="Contoh: Kemendikbudristek">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-medium mb-1">Tenggat Pendaftaran</label>
                    <input type="date" name="tenggat_pendaftaran" value="{{ old('tenggat_pendaftaran') }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5">
                </div>
                <div>
                    <label class="block font-medium mb-1">Estimasi Poin</label>
                    <input type="number" name="estimasi_poin" value="{{ old('estimasi_poin') }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5" placeholder="30">
                </div>
            </div>
            <div>
                <label class="block font-medium mb-1">Tautan Pendaftaran</label>
                <input type="url" name="tautan_daftar" value="{{ old('tautan_daftar') }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5" placeholder="https://...">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-terracotta px-5 py-2.5 rounded-xl font-medium">Simpan Kegiatan</button>
                <a href="{{ route('kegiatan.index') }}" class="px-5 py-2.5 rounded-xl border-[1.5px] border-[#CFC1B0]">Batal</a>
            </div>
        </form>
    </div>
@endsection