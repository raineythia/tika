<?php

namespace App\Http\Controllers;

use App\Models\BookmarkJadwal;
use Illuminate\Http\Request;
use App\Models\Kegiatan;
use Illuminate\Support\Facades\Auth;

class BookmarkJadwalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bookmark = BookmarkJadwal::with('kegiatan')
            ->where('user_id', Auth::id())
            ->orderBy('tanggal_pengingat')
            ->get();

        return view('bookmark.index', compact('bookmark'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kegiatan = Kegiatan::orderBy('tenggat_pendaftaran')->get();
        return view('bookmark.create', compact('kegiatan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'kegiatan_id' => 'required|exists:kegiatan,id',
            'tanggal_pengingat' => 'required|date',
        ]);

        $data['user_id'] = Auth::id();

        BookmarkJadwal::create($data);
        return redirect()->route('bookmark.index')->with('sukses', 'Jadwal kegiatan berhasil disimpan ke pengingat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(BookmarkJadwal $bookmarkJadwal)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BookmarkJadwal $bookmark)
    {
        abort_if($bookmark->user_id !== Auth::id(), 403);
        $kegiatan = Kegiatan::orderBy('tenggat_pendaftaran')->get();
        return view('bookmark.edit', compact('bookmark', 'kegiatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BookmarkJadwal $bookmark)
    {
        abort_if($bookmark->user_id !== Auth::id(), 403);

        $data = $request->validate([
            'kegiatan_id' => 'required|exists:kegiatan,id',
            'tanggal_pengingat' => 'required|date',
        ]);

        $bookmark->update($data);
        return redirect()->route('bookmark.index')->with('sukses', 'Tanggal pengingat berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BookmarkJadwal $bookmark)
    {
        abort_if($bookmark->user_id !== Auth::id(), 403);
        $bookmark->delete();

        return redirect()->route('bookmark.index')->with('sukses', 'Pengingat jadwal berhasil dihapus.');
    }
}
// mengatur CRUD pengingat jadwal mahasiswa
// mengurutkannya berdasarkan tanggal pengingat terdekat