@extends('admin.layouts.app')

@section('content')
<main class="page-content"><h6 class="mb-0 text-uppercase">Ubah Menu Food</h6><hr>
    <div class="card"><div class="card-body">@include('admin.food.form', ['submit' => 'Update'])</div></div>
</main>
@endsection
