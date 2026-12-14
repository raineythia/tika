@extends('layouts.app')

@section('isi')
    <div class="max-w-lg mx-auto card-tika p-6">
        <h1 class="font-judul text-xl font-bold mb-4">Ubah Pengingat Jadwal</h1>

        <form action="{{ route('bookmark.update', $bookmark->id) }}" method="POST" class="space-y-4 text-sm">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-medium mb-1">Kegiatan</label>
                <select name="kegiatan_id" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5" required>
                    @foreach ($kegiatan as $k)
                        <option value="{{ $k->id }}" {{ $bookmark->kegiatan_id == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kegiatan }} (Tenggat: {{ $k->tenggat_pendaftaran }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-medium mb-1">Tanggal Pengingat</label>
                <input type="date" name="tanggal_pengingat" value="{{ old('tanggal_pengingat', $bookmark->tanggal_pengingat) }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5" required>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-terracotta px-5 py-2.5 rounded-xl font-medium">Simpan Perubahan</button>
                <a href="{{ route('bookmark.index') }}" class="px-5 py-2.5 rounded-xl border-[1.5px] border-[#CFC1B0]">Batal</a>
            </div>
        </form>
    </div>
@endsection