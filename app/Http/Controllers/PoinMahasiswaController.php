<?php

namespace App\Http\Controllers;

use App\Models\PoinMahasiswa;
use Illuminate\Http\Request;
use App\Models\Rubrik;
use Illuminate\Support\Facades\Auth;

class PoinMahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    // mahasiswa
    public function dashboard()
    {
        $userId = Auth::id();

        // hitung total poin terverif
        $totalPoin = PoinMahasiswa::where('user_id', $userId)
            ->where('status_validasi', 'terverifikasi')
            ->sum('poin_diraih');

        // cek min 1 sertif skkni terverif
        $punyaSkkni = PoinMahasiswa::where('user_id', $userId)
            ->where('status_validasi', 'terverifikasi')
            ->whereHas('rubrik', fn ($q) => $q->where('is_skkni', true))
            ->exists();

        return view('mahasiswa.dashboard', compact('totalPoin', 'punyaSkkni'));
    }
    // menghitung otomatis akumulasi poin berstatus terverifikasi dan mengecek syarat sertifikat is_skkni

    public function index()
    {
        $poin = PoinMahasiswa::with('rubrik')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('poin.index', compact('poin'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $rubrik = Rubrik::all();
        return view('poin.create', compact('rubrik'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $data = $request->validate([
            'rubrik_id' => 'required|exists:rubrik_p2pbm,id',
            'nama_kegiatan' => 'required|max:150',
            'dokumen_sertifikat' => 'required|url',
            'poin_diraih' => 'required|integer|min:1',
        ]);

        $data['user_id'] = Auth::id();
        $data['status_validasi'] = 'menunggu';

        PoinMahasiswa::create($data);
        return redirect()->route('poin.index')->with('sukses', 'Catatan poin berhasil dikirim dan menunggu validasi Admin.'); 
    }

    /**
     * Display the specified resource.
     */
    public function show(PoinMahasiswa $poinMahasiswa)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PoinMahasiswa $poin)
    {
        abort_if($poin->user_id !== Auth::id(), 403);
        $rubrik = Rubrik::all();
        return view('poin.edit', compact('poin', 'rubrik'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PoinMahasiswa $poin)
    {
        abort_if($poin->user_id !== Auth::id(), 403);

        $data = $request->validate([
            'rubrik_id' => 'required|exists:rubrik_p2pbm,id',
            'nama_kegiatan' => 'required|max:150',
            'dokumen_sertifikat' => 'required|url',
            'poin_diraih' => 'required|integer|min:1',
        ]);

        $data['status_validasi'] = 'menunggu';
        $poin->update($data);

        return redirect()->route('poin.index')->with('sukses', 'Catatan poin diperbarui dan diajukan ulang.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PoinMahasiswa $poin)
    {
        abort_if($poin->user_id !== Auth::id(), 403);
        $poin->delete();

        return redirect()->route('poin.index')->with('sukses', 'Catatan poin berhasil dihapus.');
    }
    // fungsi index(), create(), store(), edit(), update(), dan destroy() mengatur CRUD jurnal poin milik mahasiswa yang sedang login (Auth::id()

    // admin prodi (memvalidasi)
    public function daftarValidasi()
    {
        $daftarPoin = PoinMahasiswa::with(['user', 'rubrik'])->latest()->get();
        return view('admin.validasi_poin', compact('daftarPoin'));
    }

    public function prosesValidasi(Request $request, PoinMahasiswa $poin)
    {
        $request->validate([
            'status_validasi' => 'required|in:terverifikasi,ditolak',
        ]);

        $poin->update(['status_validasi' => $request->status_validasi]);
        return back()->with('sukses', 'Status validasi poin berhasil diperbarui.');
    }
}
// fungsi daftarValidasi() dan prosesValidasi() dipakai Admin Prodi untuk menyetujui atau menolak pengajuan poin