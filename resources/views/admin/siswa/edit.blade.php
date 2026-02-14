@extends('layouts.app')

@section('content')
<div class="container">

    <!-- Judul -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            ✏️ Edit Siswa
        </div>
    </div>

    <!-- Pesan sukses -->
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Pesan error validasi -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Edit Siswa -->
    <div class="card">
        <div class="card-body">
            <form action="{{ url('/siswa/'.$siswa->id.'/update') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Nama Siswa</label>
                    <input type="text" name="nama" class="form-control" 
                           value="{{ old('nama', $siswa->nama) }}" required>
                </div>
                <div class="mb-3">
                    <label>Kelas</label>
                    <input type="text" name="kelas" class="form-control" 
                           value="{{ old('kelas', $siswa->kelas) }}" required>
                </div>
                <button class="btn btn-success">Update</button>
                <a href="{{ url('/siswa') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>

</div>
@endsection