@extends('layouts.app')
{{-- memanggil isi konten layouts --}}
@section('title', 'Daftar Kontak')
{{-- memangil yield title --}}
@section('content')
    {{-- menaggil yield content --}}
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                @if (session('success'))
                    {{-- jika menggunakan logika ditambahkan ‘@’ --}}
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2>Daftar Kontak</h2>
                    <a href="{{ route('async.create') }}" class="btn btn-primary">Tambah Kontak</a>
                    {{-- href bisalangsung pagil route yang dibuat saja --}}
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>nim</th>
                            <th>prodi</th>
                            <th>fakultas</th>
                            <th>universitas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($async as $a)
                            {{-- Cara pemangilan loping array foreach $kontaks variabel dari kontroller --}}
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $a->nama }}</td>
                                <td>{{ $a->nim }}</td>
                                <td>{{ $a->prodi }}</td>
                                <td>{{ $a->fakultas }}</td>
                                <td>{{ $a->universitas }}</td>
                                <td>
                                    <a href="{{ route('async.show', $a->id) }}" class="btn btn-info btn-sm">Lihat</a>
                                    <a href="{{ route('async.edit', $a->id) }}"
                                        class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('async.destroy', $a->id) }}" method="POST"
                                        style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $async->links() }}
                {{-- variabel $kontaks dari controller untuk halman paginate --}}
            </div>
        </div>
    </div>
@endsection
