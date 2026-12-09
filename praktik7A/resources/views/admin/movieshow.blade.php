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
                    <li class="breadcrumb-item active" aria-current="page">Detail Movie</li>
                </ol>
            </nav>
        </div>
    </div>

    <h6 class="mb-0 text-uppercase">Detail Movie</h6>
    <hr>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <img src="{{ asset('movieposter/' . $movie->poster) }}" class="img-fluid rounded" alt="{{ $movie->judul }}">
                </div>
                <div class="col-md-9">
                    <h4>{{ $movie->judul }}</h4>
                    <table class="table table-borderless">
                        <tr>
                            <th style="width:150px">Sutradara</th>
                            <td>{{ $movie->sutradara }}</td>
                        </tr>
                        <tr>
                            <th>Durasi</th>
                            <td>{{ $movie->durasi_formatted }}</td>
                        </tr>
                        <tr>
                            <th>Sinopsis</th>
                            <td>{{ $movie->sinopsis }}</td>
                        </tr>
                    </table>

                    <a href="{{ route('admin-movie.index') }}" class="btn btn-md btn-secondary">KEMBALI</a>
                    <a href="{{ route('admin-movie.edit', $movie->id) }}" class="btn btn-md btn-warning">UBAH</a>
                </div>
            </div>
        </div>
    </div>
</main>

@endsection
