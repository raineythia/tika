@extends('layouts.app')

@section('isi')
    <div class="max-w-lg mx-auto card-tika p-6">
        <h1 class="font-judul text-xl font-bold mb-4">Tulis Catatan Perwalian / Pengumuman</h1>

        <form action="{{ route('perwalian.store') }}" method="POST" class="space-y-4 text-sm">
            @csrf
            <div>
                <label class="block font-medium mb-1">Target Penerima</label>
                <select name="penerima_id" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5">
                    <option value="">-- Semua Mahasiswa (Pengumuman Umum) --</option>
                    @foreach ($mahasiswa as $m)
                        <option value="{{ $m->id }}">{{ $m->name }} ({{ $m->nim_nip }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-medium mb-1">Judul Pesan</label>
                <input type="text" name="judul_pesan" value="{{ old('judul_pesan') }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5" placeholder="Contoh: Evaluasi Poin P2PBM Semester 3" required>
            </div>
            <div>
                <label class="block font-medium mb-1">Isi Pesan</label>
                <textarea name="isi_pesan" rows="4" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5" required>{{ old('isi_pesan') }}</textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-terracotta px-5 py-2.5 rounded-xl font-medium">Kirim Pesan</button>
                <a href="{{ route('perwalian.index') }}" class="px-5 py-2.5 rounded-xl border-[1.5px] border-[#CFC1B0]">Batal</a>
            </div>
        </form>
    </div>
@endsection