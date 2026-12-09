@extends('admin.layouts.app')

@section('content')
<main class="page-content">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Movie</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin-movie.index') }}">Data Movie</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Movie</li>
                </ol>
            </nav>
        </div>
    </div>

    <h6 class="mb-0 text-uppercase">Edit Movie</h6>
    <hr>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin-movie.update', $movie->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label class="font-weight-bold">POSTER</label>
                    <div class="mb-2">
                        <img src="{{ asset('movieposter/' . $movie->poster) }}" class="rounded" style="width:120px" alt="{{ $movie->judul }}">
                    </div>
                    <input type="file" class="form-control @error('poster') is-invalid @enderror" name="poster">
                    <small class="text-muted">Kosongkan kalau poster tidak ingin diganti.</small>
                    @error('poster')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">JUDUL</label>
                    <input type="text" class="form-control @error('judul') is-invalid @enderror"
                        name="judul" value="{{ old('judul', $movie->judul) }}" placeholder="Masukkan Judul Movie">
                    @error('judul')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">SUTRADARA</label>
                    <input type="text" class="form-control @error('sutradara') is-invalid @enderror"
                        name="sutradara" value="{{ old('sutradara', $movie->sutradara) }}" placeholder="Masukkan Nama Sutradara">
                    @error('sutradara')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">DURASI</label>
                    <input type="time" class="form-control @error('durasi') is-invalid @enderror"
                        name="durasi" value="{{ old('durasi', substr((string) $movie->durasi, 0, 5)) }}" step="60">
                    @error('durasi')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">SINOPSIS</label>
                    <textarea class="form-control @error('sinopsis') is-invalid @enderror" name="sinopsis" rows="5"
                        placeholder="Masukkan Sinopsis Movie">{{ old('sinopsis', $movie->sinopsis) }}</textarea>
                    @error('sinopsis')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-md btn-primary">UPDATE</button>
                <a href="{{ route('admin-movie.index') }}" class="btn btn-md btn-secondary">BATAL</a>
            </form>
        </div>
    </div>
</main>
@endsection
