@extends('layouts.app')

@section('content')
<div class="container">

    <div class="card mb-3">
        <div class="card-header bg-primary text-white">
            📋 Data Siswa
        </div>
    </div>

    {{-- Form tambah siswa --}}
    <div class="card mb-3">
        <div class="card-body">
            <form action="{{ url('/siswa/simpan') }}" method="POST" class="row g-2">
                @csrf
                <div class="col-md-5">
                    <input type="text"
                           name="nama"
                           class="form-control"
                           placeholder="Nama siswa"
                           required>
                </div>
                <div class="col-md-4">
                    <input type="text"
                           name="kelas"
                           class="form-control"
                           placeholder="Kelas"
                           required>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary w-100">Tambah</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel siswa --}}
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-primary">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswa as $s)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $s->nama }}</td>
                            <td>{{ $s->kelas }}</td>
                            <td>
                                <a href="{{ url('/siswa/'.$s->id.'/edit') }}"
                                   class="btn btn-warning btn-sm">
                                   Edit
                                </a>
                                <a href="{{ url('/siswa/'.$s->id.'/hapus') }}"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin hapus siswa ini?')">
                                   Hapus
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Data siswa belum ada
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
