<?php

namespace App\Http\Controllers;

use App\Models\Perwalian;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PerwalianController extends Controller
{
    // dashbord rekap mahasiswa untuk doswal
    public function dashboardDosen()
    {
        $mahasiswa = User::where('role', 'mahasiswa')
            ->where('dosen_wali_id', Auth::id())
            ->with(['poinMahasiswa' => fn ($q) => $q->where('status_validasi', 'terverifikasi')->with('rubrik')])
            ->get();

        return view('dosen.dashboard', compact('mahasiswa'));
    }
    // dashboardDosen() menghitung rekap total poin dan status SKKNI setiap mahasiswa bimbingan

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pesan = Perwalian::with(['pengirim', 'penerima'])->latest()->get();
        return view('perwalian.index', compact('pesan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $mahasiswa = User::where('role', 'mahasiswa')->get();
        return view('perwalian.create', compact('mahasiswa'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'penerima_id' => 'nullable|exists:users,id',
            'judul_pesan' => 'required|max:150',
            'isi_pesan' => 'required',
        ]);

        $data['pengirim_id'] = Auth::id();

        Perwalian::create($data);
        return redirect()->route('perwalian.index')->with('sukses', 'Catatan perwalian / pengumuman berhasil dikirim.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Perwalian $perwalian)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Perwalian $perwalian)
    {
        abort_if(Auth::user()->role !== 'admin_prodi' && $perwalian->pengirim_id !== Auth::id(), 403);
        $mahasiswa = User::where('role', 'mahasiswa')->get();
        return view('perwalian.edit', compact('perwalian', 'mahasiswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Perwalian $perwalian)
    {
        abort_if(Auth::user()->role !== 'admin_prodi' && $perwalian->pengirim_id !== Auth::id(), 403);

        $data = $request->validate([
            'penerima_id' => 'nullable|exists:users,id',
            'judul_pesan' => 'required|max:150',
            'isi_pesan' => 'required',
        ]);

        $perwalian->update($data);
        return redirect()->route('perwalian.index')->with('sukses', 'Catatan perwalian berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Perwalian $perwalian)
    {
        abort_if(Auth::user()->role !== 'admin_prodi' && $perwalian->pengirim_id !== Auth::id(), 403);
        $perwalian->delete();

        return redirect()->route('perwalian.index')->with('sukses', 'Catatan perwalian berhasil dihapus.');
    }
}
// method lainnya menangani CRUD catatan perwalian dan pengumuman