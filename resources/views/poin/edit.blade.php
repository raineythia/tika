@extends('layouts.app')

@section('isi')
    <div class="max-w-xl mx-auto card-tika p-6">
        <h1 class="font-judul text-xl font-bold mb-4">Ubah Catatan Poin</h1>

        <form action="{{ route('poin.update', $poin->id) }}" method="POST" class="space-y-4 text-sm">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-medium mb-1">Kategori Rubrik P2PBM</label>
                <select name="rubrik_id" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5">
                    @foreach ($rubrik as $r)
                        <option value="{{ $r->id }}" {{ $poin->rubrik_id == $r->id ? 'selected' : '' }}>
                            {{ $r->kategori_kegiatan }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-medium mb-1">Nama Kegiatan</label>
                <input type="text" name="nama_kegiatan" value="{{ old('nama_kegiatan', $poin->nama_kegiatan) }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5">
            </div>
            <div>
                <label class="block font-medium mb-1">Poin yang Diajukan</label>
                <input type="number" name="poin_diraih" value="{{ old('poin_diraih', $poin->poin_diraih) }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5">
            </div>
            <div>
                <label class="block font-medium mb-1">Tautan Bukti</label>
                <input type="url" name="dokumen_sertifikat" value="{{ old('dokumen_sertifikat', $poin->dokumen_sertifikat) }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-terracotta px-5 py-2.5 rounded-xl font-medium">Simpan Perubahan</button>
                <a href="{{ route('poin.index') }}" class="px-5 py-2.5 rounded-xl border-[1.5px] border-[#CFC1B0]">Batal</a>
            </div>
        </form>
    </div>
@endsection