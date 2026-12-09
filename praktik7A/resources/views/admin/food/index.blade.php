@extends('admin.layouts.app')

@section('content')
<main class="page-content">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Menu Food</div>
        <div class="ps-3"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
    </div>
    <h6 class="mb-0 text-uppercase">Data Menu Food</h6>
    <hr>
    <div class="card"><div class="card-body">
        <a href="{{ route('admin-food.create') }}" class="btn btn-success mb-3">Tambah Food</a>
        @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead><tr><th>ID</th><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($foods as $food)
                    <tr>
                        <td>{{ $food->id }}</td><td>@if ($food->gambar)<img src="{{ asset('food-images/' . $food->gambar) }}" alt="{{ $food->nama }}" width="70" class="rounded">@else - @endif</td><td>{{ $food->nama }}</td><td>{{ $food->kategori }}</td>
                        <td>Rp {{ number_format($food->harga, 0, ',', '.') }}</td><td>{{ $food->stok }}</td>
                        <td>
                            <a href="{{ route('admin-food.show', ['admin_food' => $food->id]) }}" class="btn btn-sm btn-info">Lihat</a>
                            <a href="{{ route('admin-food.edit', ['admin_food' => $food->id]) }}" class="btn btn-sm btn-warning">Ubah</a>
                            <form action="{{ route('admin-food.destroy', ['admin_food' => $food->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus menu ini?')">
                                @csrf @method('DELETE') <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty <tr><td colspan="7" class="text-center">Belum ada menu food.</td></tr> @endforelse
                </tbody>
            </table>
        </div>
    </div></div>
</main>
@endsection
