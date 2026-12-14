@extends('layouts.app')

@section('isi')
    <div class="max-w-lg mx-auto card-tika p-6">
        <h1 class="font-judul text-xl font-bold mb-4">Ubah Kategori Rubrik P2PBM</h1>

        <form action="{{ route('rubrik.update', $rubrik->id) }}" method="POST" class="space-y-4 text-sm">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-medium mb-1">Nama Kategori Kegiatan</label>
                <input type="text" name="kategori_kegiatan" value="{{ old('kategori_kegiatan', $rubrik->kategori_kegiatan) }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5" required>
            </div>
            <div>
                <label class="block font-medium mb-1">Bobot Estimasi Poin</label>
                <input type="number" name="bobot_estimasi_poin" value="{{ old('bobot_estimasi_poin', $rubrik->bobot_estimasi_poin) }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5" required>
            </div>
            <label class="flex items-center gap-2 pt-1">
                <input type="checkbox" name="is_skkni" value="1" {{ $rubrik->is_skkni ? 'checked' : '' }}>
                <span>Termasuk Sertifikat Kompetensi Kerja (SKKNI)</span>
            </label>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-terracotta px-5 py-2.5 rounded-xl font-medium">Simpan Perubahan</button>
                <a href="{{ route('rubrik.index') }}" class="px-5 py-2.5 rounded-xl border-[1.5px] border-[#CFC1B0]">Batal</a>
            </div>
        </form>
    </div>
@endsection