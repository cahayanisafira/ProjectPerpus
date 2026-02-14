<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Siswa;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /* ======================
       DASHBOARD
       ====================== */
    public function dashboard()
{
    $totalBuku = Buku::count();
    $totalSiswa = Siswa::count();
    $peminjamanAktif = Peminjaman::where('status', 'dipinjam')->count();

    return view('admin.dashboard', compact(
        'totalBuku',
        'totalSiswa',
        'peminjamanAktif'
    ));
}

    /* ======================
       CRUD BUKU
       ====================== */

    public function buku()
    {
        $buku = Buku::all();
        return view('admin.buku.index', compact('buku'));
    }

    public function storeBuku(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'stok' => 'required|integer|min:0',
        ]);

        Buku::create($request->all());
        return redirect()->back();
    }

    public function editBuku($id)
    {
        $buku = Buku::findOrFail($id);
        return view('admin.buku.edit', compact('buku'));
    }

    public function updateBuku(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required',
            'stok' => 'required|integer|min:0',
        ]);

        Buku::findOrFail($id)->update($request->all());
        return redirect('/buku');
    }

    public function deleteBuku($id)
    {
        Buku::findOrFail($id)->delete();
        return redirect()->back();
    }

    /* ======================
       CRUD SISWA
       ====================== */

    // LIST + FORM SISWA
   public function siswa()
{
    $siswa = Siswa::all();
    return view('admin.siswa.tambahsiswa', compact('siswa'));
}

    public function storeSiswa(Request $request)
    {
        $request->validate([
            'nama'  => 'required|string|max:255',
            'kelas' => 'required|string|max:100',
        ]);

        Siswa::create($request->only('nama', 'kelas'));
        return redirect('/siswa')->with('success', 'Siswa berhasil ditambahkan');
    }

    public function editSiswa($id)
{
    $siswa = Siswa::findOrFail($id);
    return view('admin.siswa.editsiswa', compact('siswa'));
}
    public function updateSiswa(Request $request, $id)
    {
        $request->validate([
            'nama'  => 'required|string|max:255',
            'kelas' => 'required|string|max:100',
        ]);

        Siswa::findOrFail($id)->update($request->only('nama', 'kelas'));
        return redirect('/siswa')->with('success', 'Siswa berhasil diperbarui');
    }

    public function deleteSiswa($id)
    {
        Siswa::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Siswa berhasil dihapus');
    }

  /* ======================
   PEMINJAMAN
   ====================== */

public function peminjaman(Request $request)
{
    $siswa = Siswa::all();
    $buku  = Buku::all();

    $query = Peminjaman::with(['siswa', 'buku']);

    // 🔍 FILTER STATUS
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $peminjaman = $query->get();

    return view('admin.peminjaman.index', compact(
        'siswa',
        'buku',
        'peminjaman'
    ));
}

public function storePeminjaman(Request $request)
{
    $request->validate([
        'siswa_id' => 'required|exists:siswa,id',
        'buku_id'  => 'required|exists:buku,id',
    ]);

    $buku = Buku::findOrFail($request->buku_id);

    if ($buku->stok <= 0) {
        return back()->with('error', 'Stok buku habis');
    }

    Peminjaman::create([
        'siswa_id'       => $request->siswa_id,
        'buku_id'        => $request->buku_id,
        'tanggal_pinjam' => now(),
        'status'         => 'dipinjam',
    ]);

    $buku->decrement('stok');

    return back()->with('success', 'Buku berhasil dipinjam');
}

public function kembalikan($id)
{
    $peminjaman = Peminjaman::with('buku')->findOrFail($id);

    if ($peminjaman->status === 'dikembalikan') {
        return back()->with('error', 'Buku sudah dikembalikan');
    }

    $peminjaman->update([
        'status' => 'dikembalikan'
    ]);

    $peminjaman->buku->increment('stok');

    return back()->with('success', 'Buku berhasil dikembalikan');
}

public function hapusPeminjaman($id)
{
    $peminjaman = Peminjaman::with('buku')->findOrFail($id);

    // 🔁 Kalau masih dipinjam, stok dikembalikan dulu
    if ($peminjaman->status === 'dipinjam') {
        $peminjaman->buku->increment('stok');
        $peminjaman->status = 'dikembalikan';
        $peminjaman->save();

    }

    $peminjaman->delete();

    return redirect()->route('peminjaman.index')
        ->with('success', 'Data peminjaman berhasil dihapus');
}

}
