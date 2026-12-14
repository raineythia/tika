@extends('layouts.app')

@section('isi')
    <div class="max-w-md mx-auto card-tika p-6 mt-6">
        <h1 class="font-judul text-2xl font-bold mb-1">Masuk ke TIKA</h1>
        <p class="text-sm text-[#6B5E57] mb-5">Gunakan akun Mahasiswa, Dosen Wali, atau Admin Prodi.</p>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-300 text-red-700 p-3 rounded-xl mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.proses') }}" method="POST" class="space-y-4 text-sm">
            @csrf
            <div>
                <label class="block font-medium mb-1">Email UPI</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5" placeholder="nama@upi.edu" required>
            </div>
            <div>
                <label class="block font-medium mb-1">Kata Sandi</label>
                <input type="password" name="password" class="w-full border-[1.5px] border-[#CFC1B0] rounded-xl p-2.5" required>
            </div>
            <button type="submit" class="btn-terracotta w-full py-2.5 rounded-xl font-medium">Masuk</button>
        </form>
    </div>
@endsection