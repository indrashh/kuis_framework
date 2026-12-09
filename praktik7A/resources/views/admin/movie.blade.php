@extends('admin.layouts.app')

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
@endsection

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
                    <li class="breadcrumb-item active" aria-current="page">Data Movie</li>
                </ol>
            </nav>
        </div>
    </div>

    <h6 class="mb-0 text-uppercase">Data Movie</h6>
    <hr>

    <div class="card">
        <div class="card-body">
            <a href="{{ route('admin-movie.create') }}" class="btn btn-md btn-success mb-3">Tambah Data</a>

            <div class="table-responsive">
                <table id="tabel-movie" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Poster</th>
                            <th>Judul</th>
                            <th>Sutradara</th>
                            <th>Durasi</th>
                            <th style="width:230px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($movies as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="text-center">
                                <img src="{{ asset('movieposter/' . $item->poster) }}" class="rounded" style="width:100px" alt="{{ $item->judul }}">
                            </td>
                            <td>{{ strtoupper($item->judul) }}</td>
                            <td>{{ strtoupper($item->sutradara) }}</td>
                            <td>{{ $item->durasi_formatted }}</td>
                            <td>
                                <form action="{{ route('admin-movie.destroy', $item->id) }}" method="POST" id="delete-form-{{  $item->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <a href="{{ route('admin-movie.show', $item->id) }}" class="btn btn-sm btn-light">LIHAT</a>
                                    <a href="{{ route('admin-movie.edit', $item->id) }}" class="btn btn-sm btn-warning">UBAH</a>
                                    <button type="button" class="btn btn-sm btn-danger btn-hapus" data-judul="{{ $item->judul }}">HAPUS</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
@endsection

@section('scripts')
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(function () {
        $('#tabel-movie').DataTable({
            language: { emptyTable: 'Data Movie belum tersedia.' },
            columnDefs: [{ targets: -1, orderable: false }]
        });

        $(document).on('click', '.btn-hapus', function () {
            const form = $(this).closest('form');
            Swal.fire({
                icon: 'warning',
                title: 'Yakin hapus?',
                text: 'Movie "' + $(this).data('judul') + '" akan dihapus permanen.',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then(function (result) {
                if (result.isConfirmed) form[0].submit();
            });
        });
    });
</script>
@if (session('success'))
<script>
    Swal.fire({ icon: 'success', title: 'BERHASIL', text: @json(session('success')), showConfirmButton: false, timer: 2000 });
</script>
@elseif (session('error'))
<script>
    Swal.fire({ icon: 'error', title: 'GAGAL', text: @json(session('error')), showConfirmButton: false, timer: 2000 });
</script>
@endif
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endsection
