@extends('layouts.app')

@section('content')
<div class="container">

    <!-- ROW STATISTIK -->
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <h5>Total Siswa</h5>
                    <h2>2</h2>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card bg-warning text-white h-100">
                <div class="card-body">
                    <h5>Peminjaman Aktif</h5>
                    <h2>1</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- ROW MENU -->
    <div class="row align-items-stretch">

        <!-- Kelola Buku -->
        <div class="col-md-6 mb-3">
            <div class="card h-100 border-success">
                <div class="card-body text-center">
                    <h5 class="card-title text-success">📚 Kelola Buku</h5>
                    <p class="card-text">
                        Tambah, edit, dan hapus data buku perpustakaan.
                    </p>
                    <a href="/buku" class="btn btn-success">Masuk</a>
                </div>
            </div>
        </div>

        <!-- Peminjaman Buku -->
        <div class="col-md-6 mb-3">
            <div class="card h-100 border-success">
                <div class="card-body text-center">
                    <h5 class="card-title text-success">📖 Peminjaman Buku</h5>
                    <p class="card-text">
                        Kelola peminjaman dan pengembalian buku.
                    </p>
                    <a href="/peminjaman" class="btn btn-success">Masuk</a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
