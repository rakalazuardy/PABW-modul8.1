@extends('layouts.app')
{{-- memanggil isi konten layouts --}}
@section('title', 'Detail Kontak')
{{-- memangil yield title --}}
@section('content')
    {{-- menaggil yield content --}}
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>Detail Kontak</h2>
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ $async->nama }}</h5>
                        {{-- memanggil aray dari variabel controller “Kontak” --}}
                        <p class="card-text"><strong>nama:</strong> {{ $async->nama }}</p>
                        <p class="card-text"><strong>nim:</strong> {{ $async->nim }}</p>
                        <p class="card-text"><strong>prodi:</strong> {{ $async->prodi }}</p>
                        <p class="card-text"><strong>fakultas:</strong> {{ $async->fakultas }}</p>
                        <p class="card-text"><strong>universitas:</strong> {{ $async->universitas }}</p>
                        <a href="{{ route('async.edit', $async->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('async.destroy', $async->id) }}" method="POST"
                            style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Apakah Anda yakin ingin menghapus?')">Hapus</button>
                        </form>
                        <a href="{{ route('async.index') }}" class="btn btnsecondary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
