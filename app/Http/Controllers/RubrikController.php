<?php

namespace App\Http\Controllers;

use App\Models\Rubrik;
use Illuminate\Http\Request;

class RubrikController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rubrik = Rubrik::latest()->get();
        return view('rubrik.index', compact('rubrik'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('rubrik.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori_kegiatan' => 'required|max:150',
            'bobot_estimasi_poin' => 'required|integer|min:1',
        ]);

        $data['is_skkni'] = $request->has('is_skkni');

        Rubrik::create($data);
        return redirect()->route('rubrik.index')->with('sukses', 'Kategori rubrik P2PBM berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Rubrik $rubrik)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rubrik $rubrik)
    {
        return view('rubrik.edit', compact('rubrik'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rubrik $rubrik)
    {
        $data = $request->validate([
            'kategori_kegiatan' => 'required|max:150',
            'bobot_estimasi_poin' => 'required|integer|min:1',
        ]);

        $data['is_skkni'] = $request->has('is_skkni');

        $rubrik->update($data);
        return redirect()->route('rubrik.index')->with('sukses', 'Kategori rubrik P2PBM berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rubrik $rubrik)
    {
        $rubrik->delete();
        return redirect()->route('rubrik.index')->with('sukses', 'Kategori rubrik P2PBM berhasil dihapus.');
    }
}
// mengatur proses tambah, lihat, ubah, dan hapus data pada tabel rubrik_p2pbm
// baris $request->has('is_skkni') otomatis bernilai true jika kotak centang SKKNI dipilih dan false jika tidak