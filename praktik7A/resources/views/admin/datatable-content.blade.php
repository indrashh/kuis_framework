<main class="page-content">
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">Movie</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Data Movie</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
						<div class="btn-group">
							<button type="button" class="btn btn-primary">Settings</button>
							<button type="button" class="btn btn-primary split-bg-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">	<span class="visually-hidden">Toggle Dropdown</span>
							</button>
							<div class="dropdown-menu dropdown-menu-right dropdown-menu-lg-end">	<a class="dropdown-item" href="javascript:;">Action</a>
								<a class="dropdown-item" href="javascript:;">Another action</a>
								<a class="dropdown-item" href="javascript:;">Something else here</a>
								<div class="dropdown-divider"></div>	<a class="dropdown-item" href="javascript:;">Separated link</a>
							</div>
						</div>
					</div>
				</div>
				<!--end breadcrumb-->
				<h6 class="mb-0 text-uppercase">Data Movie</h6>
				<hr/>
				<div class="card">
					<div class="card-body">
						<a href="{{ Route::has('admin-movie.create') ? route('admin-movie.create') : url('/movie/create') }}" class="btn btn-md btn-success mb-3">Tambah Data</a>
						<div class="table-responsive">
							<table id="example" class="table table-striped table-bordered" style="width:100%">
								<thead>
									<tr>
										<th>No</th>
										<th>Poster</th>
										<th>Judul</th>
										<th>Sutradara</th>
										<th>Durasi</th>
										<th>Aksi</th>
									</tr>
								</thead>
								<tbody>
									@forelse (($movies ?? []) as $item)
									<tr>
										<td>{{ $loop->iteration }}</td>
										<td class="text-center">
											<img src="{{ asset('/storage/movieposter/'.$item->poster) }}" class="rounded" style="width:150px" />
										</td>
										<td>{{ strtoupper($item->judul) }}</td>
										<td>{{ strtoupper($item->sutradara) }}</td>
										<td>{{ $item->durasi_formatted }}</td>
										<td></td>
									</tr>
									@empty
									    <div class="alert alert-danger">
									        Data Movie belum Tersedia.
									    </div>
									@endforelse
								</tbody>
								<tfoot>
									<tr>
										<th>Name</th>
										<th>Position</th>
										<th>Office</th>
										<th>Age</th>
										<th>Start date</th>
										<th>Salary</th>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>
			</main>
