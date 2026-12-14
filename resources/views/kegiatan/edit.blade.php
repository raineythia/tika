@extends('layouts.app')

@section('isi')
    <div class="max-w-xl mx-auto card-tika p-6">
        <h1 class="font-judul text-xl font-bold mb-4">Ubah Informasi Kegiatan</h1>

        <form action="{{ route('kegiatan.update', $kegiatan->id) }}" method="POST" class="space-y-4 text-sm">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-medium mb-1">Kategori Rubrik P2PBM</label>
                <select name="rubrik_id" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5">
                    @foreach ($rubrik as $r)
                        <option value="{{ $r->id }}" {{ $kegiatan->rubrik_id == $r->id ? 'selected' : '' }}>
                            {{ $r->kategori_kegiatan }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-medium mb-1">Nama Kegiatan</label>
                <input type="text" name="nama_kegiatan" value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5">
            </div>
            <div>
                <label class="block font-medium mb-1">Penyelenggara</label>
                <input type="text" name="penyelenggara" value="{{ old('penyelenggara', $kegiatan->penyelenggara) }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-medium mb-1">Tenggat Pendaftaran</label>
                    <input type="date" name="tenggat_pendaftaran" value="{{ old('tenggat_pendaftaran', $kegiatan->tenggat_pendaftaran) }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5">
                </div>
                <div>
                    <label class="block font-medium mb-1">Estimasi Poin</label>
                    <input type="number" name="estimasi_poin" value="{{ old('estimasi_poin', $kegiatan->estimasi_poin) }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5">
                </div>
            </div>
            <div>
                <label class="block font-medium mb-1">Tautan Pendaftaran</label>
                <input type="url" name="tautan_daftar" value="{{ old('tautan_daftar', $kegiatan->tautan_daftar) }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-terracotta px-5 py-2.5 rounded-xl font-medium">Simpan Perubahan</button>
                <a href="{{ route('kegiatan.index') }}" class="px-5 py-2.5 rounded-xl border-[1.5px] border-[#CFC1B0]">Batal</a>
            </div>
        </form>
    </div>
@endsection