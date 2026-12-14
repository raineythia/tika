<?php

namespace App\Http\Controllers;

use App\Models\ArsipKarya;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArsipKaryaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $arsip = ArsipKarya::latest()->get();
        return view('arsip.index', compact('arsip'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('arsip.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'judul_karya' => 'required|max:200',
            'nama_peserta' => 'required|max:150',
            'nama_lomba' => 'required|max:150',
            'tahun_lomba' => 'required|integer|min:2020|max:2030',
            'kategori_bidang' => 'required|max:100',
            'dokumen_karya' => 'required|url',
        ]);

        $data['user_id'] = Auth::id();

        ArsipKarya::create($data);
        return redirect()->route('arsip.index')->with('sukses', 'Arsip karya prestasi berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ArsipKarya $arsip)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ArsipKarya $arsip)
    {
        abort_if(Auth::user()->role !== 'admin_prodi' && $arsip->user_id !== Auth::id(), 403);
        return view('arsip.edit', compact('arsip'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ArsipKarya $arsip)
    {
        abort_if(Auth::user()->role !== 'admin_prodi' && $arsip->user_id !== Auth::id(), 403);

        $data = $request->validate([
            'judul_karya' => 'required|max:200',
            'nama_peserta' => 'required|max:150',
            'nama_lomba' => 'required|max:150',
            'tahun_lomba' => 'required|integer|min:2020|max:2030',
            'kategori_bidang' => 'required|max:100',
            'dokumen_karya' => 'required|url',
        ]);

        $arsip->update($data);
        return redirect()->route('arsip.index')->with('sukses', 'Arsip karya berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ArsipKarya $arsip)
    {
        abort_if(Auth::user()->role !== 'admin_prodi' && $arsip->user_id !== Auth::id(), 403);
        $arsip->delete();

        return redirect()->route('arsip.index')->with('sukses', 'Arsip karya berhasil dihapus.');
    }
}
// mengelola CRUD arsip karya prestasi. Semua Mahasiswa dan Admin Prodi dapat melihat dan menambah arsip
// tombol Ubah dan Hapus hanya bisa dilakukan oleh pemilik karya atau Admin Prodi