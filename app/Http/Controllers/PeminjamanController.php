<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $siswa = Siswa::all();
        $buku = Buku::all();
        $peminjaman = Peminjaman::with(['siswa', 'buku'])->get();

        return view('admin.peminjaman.index', compact('siswa', 'buku', 'peminjaman'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required',
            'buku_id' => 'required'
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        // ❗ cek stok
        if ($buku->stok < 1) {
            return redirect()->back()->with('error', 'Stok buku habis!');
        }

        // simpan peminjaman
        Peminjaman::create([
            'siswa_id' => $request->siswa_id,
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => now(),
            'status' => 'dipinjam'
        ]);

        // kurangi stok
        $buku->stok -= 1;
        $buku->save();

        return redirect()->back()->with('success', 'Buku berhasil dipinjam!');
    }

    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // ❗ kalau sudah dikembalikan, stop
        if ($peminjaman->status == 'dikembalikan') {
            return redirect()->back()->with('error', 'Buku sudah dikembalikan');
        }

        // ubah status
        $peminjaman->status = 'dikembalikan';
        $peminjaman->tanggal_kembali = now();
        $peminjaman->save();

        // tambah stok buku
        $buku = Buku::find($peminjaman->buku_id);
        $buku->stok += 1;
        $buku->save();

        return redirect()->back()->with('success', 'Buku berhasil dikembalikan');
    }

    public function destroy($id)
    {
        Peminjaman::destroy($id);
        return redirect()->back()->with('success', 'Data peminjaman dihapus');
    }
}
