@extends('layouts.app')
{{-- memanggil isi konten layouts --}}
@section('title', 'Tambah Kontak Baru')
{{-- memangil yield title --}}
@section('content')
    {{-- menaggil yield content --}}
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>Tambah Kontak Baru</h2>
                <form action="{{ route('async.store') }}" method="POST">
                    {{-- memanggil aksi route yang sudah dibuat di controller ‘Store’ --}}
                    @csrf
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label for="nim" class="form-label">Nim</label>
                        <textarea class="form-control" id="nim" name="nim" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="prodi" class="form-label">Prodi</label>
                        <input type="text" class="form-control" id="prodi" name="prodi" required>
                    </div>
                    <div class="mb-3">
                        <label for="fakultas" class="form-label">Fakultas</label>
                        <input type="text" class="form-control" id="fakultas" name="fakultas" required>
                    </div>
                    <div class="mb-3">
                        <label for="universitas" class="form-label">universitas</label>
                        <input type="text" class="form-control" id="universitas" name="universitas" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('async.index') }}" class="btn btn-secondary">Batal</a>
                    {{-- href bisalangsung pagil route yang dibuat saja --}}
                </form>
            </div>
        </div>
    </div>
@endsection
