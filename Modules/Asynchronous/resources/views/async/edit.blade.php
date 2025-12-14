@extends('layouts.app')
{{-- memanggil isi konten layouts --}}
@section('title', 'Edit Kontak')
{{-- memangil yield title --}}
@section('content')
    {{-- menaggil yield content --}}
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>Edit Kontak</h2>
                <form action="{{ route('async.update', $async->id) }}" method="POST">
                    {{-- memanggil aksi route yang sudah dibuat di controller ‘Update’ --}}
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="{{ $async->nama }}"
                            required>
                    </div>
                    <div class="mb-3">
                        <label for="nim" class="form-label">nim</label>
                        <textarea class="form-control" id="nim" name="nim" rows="3" required>{{ $async->nim }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="prodi" class="form-label">prodi</label>
                        <input type="text" class="form-control" id="prodi" name="prodi"
                            value="{{ $async->prodi }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="fakultas" class="form-label">fakultas</label>
                        <input type="text" class="form-control" id="fakultas" name="fakultas"
                            value="{{ $async->fakultas }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="universitas" class="form-label">universitas</label>
                        <input type="text" class="form-control" id="universitas" name="universitas"
                            value="{{ $async->universitas }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('async.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
@endsection
