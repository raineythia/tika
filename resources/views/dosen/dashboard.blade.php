@extends('layouts.app')

@section('isi')
    <div class="card-tika p-6 mb-6 flex flex-wrap justify-between items-center gap-4">
        <div>
            <span class="badge-coksu text-xs font-semibold px-3 py-1 rounded-full">Peran: Dosen Wali</span>
            <h1 class="font-judul text-2xl font-bold mt-3">Selamat Datang, {{ auth()->user()->name }}</h1>
            <p class="text-sm text-[#6B5E57]">NIP: {{ auth()->user()->nim_nip }} • Rekap Poin & Syarat Sidang Mahasiswa Bimbingan</p>
        </div>
        <a href="{{ route('perwalian.create') }}" class="btn-terracotta px-4 py-2 rounded-xl text-sm font-medium">+ Buat Catatan Perwalian</a>
    </div>

    <div class="card-tika overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#FAF7F2] border-b-[1.5px] border-[#CFC1B0] text-[#5C4332]">
                <tr>
                    <th class="p-4">NIM</th>
                    <th class="p-4">Nama Mahasiswa</th>
                    <th class="p-4">Total Poin Terverifikasi</th>
                    <th class="p-4">Sertifikat SKKNI</th>
                    <th class="p-4">Status Syarat Sidang</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E6DDD3]">
                @forelse ($mahasiswa as $m)
                    @php
                        $total = $m->poinMahasiswa->sum('poin_diraih');
                        $skkni = $m->poinMahasiswa->contains(fn ($p) => $p->rubrik && $p->rubrik->is_skkni);
                        $siapSidang = $total >= 100 && $skkni;
                    @endphp
                    <tr>
                        <td class="p-4">{{ $m->nim_nip }}</td>
                        <td class="p-4 font-medium">{{ $m->name }}</td>
                        <td class="p-4 font-bold text-[#8A3B3E]">{{ $total }} / 100 Poin</td>
                        <td class="p-4 text-xs">{{ $skkni ? 'Sudah Ada' : 'Belum Ada' }}</td>
                        <td class="p-4">
                            <span class="badge-coksu text-xs font-semibold px-3 py-1 rounded-full">
                                {{ $siapSidang ? 'Memenuhi Syarat' : 'Dalam Progres' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-6 text-center text-[#6B5E57]">Belum ada mahasiswa bimbingan terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection