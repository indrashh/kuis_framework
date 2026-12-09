@extends('admin.layouts.app')

@section('content')
<main class="page-content"><h6 class="mb-0 text-uppercase">Tambah Menu Food</h6><hr>
    <div class="card"><div class="card-body">@include('admin.food.form', ['food' => null, 'submit' => 'Simpan'])</div></div>
</main>
@endsection
