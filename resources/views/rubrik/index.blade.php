@extends('layouts.app')

@section('isi')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="font-judul text-2xl font-bold">Kelola Rubrik Poin P2PBM</h1>
            <p class="text-sm text-[#6B5E57]">Acuan kategori dan bobot poin sesuai Panduan P2PBM UPI Edisi IV.</p>
        </div>
        <a href="{{ route('rubrik.create') }}" class="btn-terracotta px-4 py-2 rounded-xl text-sm font-medium">+ Tambah Rubrik</a>
    </div>

    @if (session('sukses'))
        <div class="badge-coksu px-4 py-3 rounded-xl mb-5 text-sm">{{ session('sukses') }}</div>
    @endif

    <div class="card-tika overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#FAF7F2] border-b-[1.5px] border-[#CFC1B0] text-[#5C4332]">
                <tr>
                    <th class="p-4">Kategori Kegiatan</th>
                    <th class="p-4">Bobot Poin</th>
                    <th class="p-4">Jenis Sertifikat</th>
                    <th class="p-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E6DDD3]">
                @forelse ($rubrik as $r)
                    <tr>
                        <td class="p-4 font-medium">{{ $r->kategori_kegiatan }}</td>
                        <td class="p-4"><span class="badge-coksu px-3 py-1 rounded-full text-xs font-semibold">+{{ $r->bobot_estimasi_poin }} Poin</span></td>
                        <td class="p-4 text-xs">{{ $r->is_skkni ? 'Sertifikat Wajib SKKNI' : 'Kegiatan Reguler' }}</td>
                        <td class="p-4 text-right flex justify-end gap-3">
                            <a href="{{ route('rubrik.edit', $r->id) }}" class="text-[#8A3B3E] font-medium">Ubah</a>
                            <form action="{{ route('rubrik.destroy', $r->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[#6B5E57] hover:text-red-700">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-6 text-center text-[#6B5E57]">Belum ada data rubrik.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection