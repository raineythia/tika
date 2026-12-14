<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Rubrik;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kegiatan = Kegiatan::with('rubrik')->latest()->get();
        return view('kegiatan.index', compact('kegiatan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $rubrik = Rubrik::all();
        return view('kegiatan.create', compact('rubrik'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'rubrik_id' => 'required|exists:rubrik_p2pbm,id',
            'nama_kegiatan' => 'required|max:150',
            'penyelenggara' => 'required|max:100',
            'tenggat_pendaftaran' => 'required|date',
            'tautan_daftar' => 'required|url',
            'estimasi_poin' => 'required|integer|min:1',
        ]);

        Kegiatan::create($data);
        return redirect()->route('kegiatan.index')->with('sukses', 'Kegiatan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kegiatan $kegiatan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kegiatan $kegiatan)
    {
        $rubrik = Rubrik::all();
        return view('kegiatan.edit', compact('kegiatan', 'rubrik'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kegiatan $kegiatan)
    {
        $data = $request->validate([
            'rubrik_id' => 'required|exists:rubrik_p2pbm,id',
            'nama_kegiatan' => 'required|max:150',
            'penyelenggara' => 'required|max:100',
            'tenggat_pendaftaran' => 'required|date',
            'tautan_daftar' => 'required|url',
            'estimasi_poin' => 'required|integer|min:1',
        ]);

        $kegiatan->update($data);
        return redirect()->route('kegiatan.index')->with('sukses', 'Kegiatan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kegiatan $kegiatan)
    {
        $kegiatan->delete();
        return redirect()->route('kegiatan.index')->with('sukses', 'Kegiatan berhasil dihapus.');
    }
}
// mengatur CRUD
// index mengambil daftar kegiatan beserta rubriknya
// create & store memvalidasi dan menyimpan kegiatan baru
// edit & update memperbarui data
// destroy menghapus kegiatan