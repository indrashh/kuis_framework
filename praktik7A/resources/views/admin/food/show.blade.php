@extends('admin.layouts.app')

@section('content')
<main class="page-content">
    <h6 class="mb-0 text-uppercase">Detail Menu Food</h6>
    <hr>
    <div class="card"><div class="card-body">
        @if ($food->gambar)
            <img src="{{ asset('food-images/' . $food->gambar) }}" alt="{{ $food->nama }}" width="220" class="rounded mb-3">
        @endif
        <dl class="row">
            <dt class="col-sm-3">ID</dt><dd class="col-sm-9">{{ $food->id }}</dd>
            <dt class="col-sm-3">Nama</dt><dd class="col-sm-9">{{ $food->nama }}</dd>
            <dt class="col-sm-3">Kategori</dt><dd class="col-sm-9">{{ ucfirst($food->kategori) }}</dd>
            <dt class="col-sm-3">Harga</dt><dd class="col-sm-9">Rp {{ number_format($food->harga, 2, ',', '.') }}</dd>
            <dt class="col-sm-3">Stok</dt><dd class="col-sm-9">{{ $food->stok }}</dd>
            <dt class="col-sm-3">Dibuat</dt><dd class="col-sm-9">{{ $food->created_at?->format('d-m-Y H:i') }}</dd>
        </dl>
        <a href="{{ route('admin-food.index') }}" class="btn btn-secondary">Kembali</a>
        <a href="{{ route('admin-food.edit', ['admin_food' => $food->id]) }}" class="btn btn-warning">Ubah</a>
    </div></div>
</main>
@endsection
