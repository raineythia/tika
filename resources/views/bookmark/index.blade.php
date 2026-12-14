@extends('layouts.app')

@section('isi')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="font-judul text-2xl font-bold">Bookmark & Pengingat Jadwal</h1>
            <p class="text-sm text-[#6B5E57]">Daftar kegiatan yang kamu simpan beserta tautan sinkronisasi ke Google Calendar.</p>
        </div>
        <a href="{{ route('bookmark.create') }}" class="btn-terracotta px-4 py-2 rounded-xl text-sm font-medium">+ Simpan Jadwal</a>
    </div>

    @if (session('sukses'))
        <div class="badge-coksu px-4 py-3 rounded-xl mb-5 text-sm">{{ session('sukses') }}</div>
    @endif

    <div class="space-y-3">
        @forelse ($bookmark as $item)
            @php
                $mulai = \Carbon\Carbon::parse($item->tanggal_pengingat)->format('Ymd');
                $selesai = \Carbon\Carbon::parse($item->tanggal_pengingat)->addDay()->format('Ymd');
                $gcalUrl = 'https://calendar.google.com/calendar/render?action=TEMPLATE'
                    . '&text=' . urlencode('Pengingat TIKA: ' . $item->kegiatan->nama_kegiatan)
                    . '&dates=' . $mulai . '/' . $selesai
                    . '&details=' . urlencode('Tenggat pendaftaran: ' . $item->kegiatan->tenggat_pendaftaran . ' | Link: ' . $item->kegiatan->tautan_daftar);
            @endphp

            <div class="card-tika p-5 flex flex-wrap justify-between items-center gap-4">
                <div>
                    <span class="badge-coksu text-xs font-semibold px-3 py-0.5 rounded-full">
                        Pengingat: {{ $item->tanggal_pengingat }}
                    </span>
                    <h2 class="font-judul text-lg font-bold mt-2">{{ $item->kegiatan->nama_kegiatan }}</h2>
                    <p class="text-xs text-[#6B5E57]">
                        Penyelenggara: {{ $item->kegiatan->penyelenggara }} • Tenggat Resmi: {{ $item->kegiatan->tenggat_pendaftaran }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 text-sm">
                    <a href="{{ $gcalUrl }}" target="_blank" class="px-3.5 py-1.5 rounded-xl border-[1.5px] border-[#8A3B3E] text-[#8A3B3E] font-medium">
                        + Google Calendar
                    </a>
                    <a href="{{ route('bookmark.edit', $item->id) }}" class="text-[#5C4332] font-medium">Ubah</a>
                    <form action="{{ route('bookmark.destroy', $item->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-[#6B5E57] hover:text-red-700">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="card-tika p-6 text-sm text-[#6B5E57]">Belum ada kegiatan yang disimpan ke pengingat jadwal.</div>
        @endforelse
    </div>
@endsection