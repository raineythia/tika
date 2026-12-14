@extends('layouts.app')

@section('isi')
    <div class="card-tika p-6">
        <span class="badge-coksu text-xs font-semibold px-3 py-1 rounded-full">Peran: Dosen Wali</span>
        <h1 class="font-judul text-2xl font-bold mt-3">Selamat Datang, {{ auth()->user()->name }}</h1>
        <p class="text-sm text-[#6B5E57]">NIP: {{ auth()->user()->nim_nip }} • Monitoring Poin & Sertifikat Mahasiswa Bimbingan</p>
    </div>
@endsection