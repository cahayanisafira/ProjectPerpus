@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header fw-bold">
            Form Peminjaman Buku
        </div>

        <div class="card-body">

            {{-- ALERT --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            {{-- FORM PEMINJAMAN --}}
            <form action="{{ route('peminjaman.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Siswa</label>
                    <select name="siswa_id" class="form-control" required>
                        <option value="">-- Pilih Siswa --</option>
                        @foreach ($siswa as $s)
                            <option value="{{ $s->id }}">
                                {{ $s->nama }} - {{ $s->kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Judul Buku</label>
                    <select name="buku_id" class="form-control" required>
                        <option value="">-- Pilih Buku --</option>
                        @foreach($buku as $b)
                            <option value="{{ $b->id }}">
                                {{ $b->judul }} (stok: {{ $b->stok }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <button class="btn btn-primary w-100">
                    Pinjam Buku
                </button>
            </form>

            <hr>

            {{-- TABEL PEMINJAMAN --}}
            <h5>Data Peminjaman</h5>

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Siswa</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>

                    @forelse($peminjaman as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $p->siswa->nama }}</td>
                            <td>{{ $p->buku->judul }}</td>
                            <td>{{ $p->tanggal_pinjam }}</td>

                            {{-- STATUS --}}
                            <td>
                                @if ($p->status == 'pinjam')
                                    <span class="badge bg-warning text-dark">
                                        Dipinjam
                                    </span>
                                @else
                                    <span class="badge bg-success">
                                        Dikembalikan
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td>
                                @if ($p->status == 'pinjam')
                                    <form action="{{ route('peminjaman.kembalikan', $p->id) }}"
                                          method="POST"
                                          style="display:inline;"
                                          onsubmit="return confirm('Yakin buku ini sudah dikembalikan?')">
                                        @csrf
                                        <button class="btn btn-success btn-sm">
                                            Kembalikan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-success fw-bold">
                                        Selesai
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                Data peminjaman belum ada
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
