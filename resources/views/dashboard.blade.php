@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Peminjaman Buku</h3>

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form action="/peminjaman" method="POST" class="row mb-4">
            @csrf
            <div class="col-md-4">
                <select name="siswa_id" class="form-control">
                    <option value="">Pilih Siswa</option>
                    @foreach ($siswa as $s)
                        <option value="{{ $s->id }}">{{ $s->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <select name="buku_id" class="form-control">
                    <option value="">Pilih Buku</option>
                    @foreach ($buku as $b)
                        <option value="{{ $b->id }}">
                            {{ $b->judul }} (Stok: {{ $b->stok }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <button class="btn btn-primary w-100">Pinjam</button>
            </div>
        </form>

        <table class="table table-bordered">
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Judul Buku</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>
            @foreach ($data as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->siswa->nama }}</td>
                    <td>{{ $p->buku->judul }}</td>
                    <td>{{ $p->tanggal_pinjam }}</td>
                    <td>{{ $p->status }}</td>
                </tr>
            @endforeach
        </table>
    </div>

    
@endsection
