@extends('layouts.app')

@section('isi')
    <div class="card-tika p-6 mb-6">
        <span class="badge-coksu text-xs font-semibold px-3 py-1 rounded-full">Peran: Mahasiswa</span>
        <h1 class="font-judul text-2xl font-bold mt-3">Halo, {{ auth()->user()->name }}</h1>
        <p class="text-sm text-[#6B5E57]">NIM: {{ auth()->user()->nim_nip }} • Angkatan {{ auth()->user()->angkatan }}</p>

        <!-- Ringkasan Point Tracker & SKKNI -->
        <div class="grid md:grid-cols-2 gap-4 mt-6 pt-6 border-t border-[#E6DDD3]">
            <div class="p-4 rounded-xl bg-[#FAF7F2] border-[1.5px] border-[#CFC1B0]">
                <p class="text-xs font-medium text-[#6B5E57]">Progres Point Tracker (Syarat Sidang: 100 Poin)</p>
                <p class="font-judul text-3xl font-bold text-[#8A3B3E] mt-1">{{ $totalPoin }} <span class="text-base font-normal text-[#6B5E57]">/ 100 Poin</span></p>
                <div class="w-full bg-[#E6DDD3] h-2.5 rounded-full mt-3 overflow-hidden">
                    <div class="bg-[#8A3B3E] h-2.5 rounded-full" @style="width: {{ min($totalPoin, 100) }}%"></div>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-[#FAF7F2] border-[1.5px] border-[#CFC1B0] flex flex-col justify-between">
                <div>
                    <p class="text-xs font-medium text-[#6B5E57]">Syarat Wajib Sertifikat Kompetensi (SKKNI)</p>
                    <p class="font-judul text-xl font-bold mt-1 {{ $punyaSkkni ? 'text-[#5C4332]' : 'text-[#8A3B3E]' }}">
                        {{ $punyaSkkni ? 'Sudah Terpenuhi (Minimal 1)' : 'Belum Terpenuhi' }}
                    </p>
                </div>
                <div class="flex gap-3 mt-4 text-sm">
                    <a href="{{ route('poin.create') }}" class="btn-terracotta px-4 py-2 rounded-xl font-medium">+ Catat Poin</a>
                    <a href="{{ route('poin.index') }}" class="px-4 py-2 rounded-xl border-[1.5px] border-[#CFC1B0] font-medium">Jurnal Saya</a>
                </div>
            </div>
        </div>
    </div>
@endsection