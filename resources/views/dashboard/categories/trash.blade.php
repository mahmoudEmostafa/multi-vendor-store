@extends('layouts.dashboard')

@section('title', 'Trashed Categories')

@section('breadcrumb')
	@parent
	<li class="breadcrumb-item"><a href="{{ route('dashboard.categories.index') }}">Categories</a></li>
	<li class="breadcrumb-item active">Trashed Categories</li>
@endsection

@section('content')
	<div class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					@if (session('success'))
						<div class="alert alert-success alert-dismissible fade show" role="alert">
							{{ session('success') }}
							<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
					@endif

					<div class="card shadow-sm">
						<div class="card-header d-flex justify-content-between align-items-center">
							<h3 class="card-title mb-0">Soft Deleted Categories</h3>
							<a href="{{ route('dashboard.categories.index') }}" class="btn btn-outline-primary btn-sm">
								<i class="fas fa-arrow-left mr-1"></i>
								Back to Categories
							</a>
						</div>

						<div class="card-body p-0">
							<div class="table-responsive">
								<table class="table table-bordered table-hover mb-0">
									<thead>
										<tr>
											<th style="width: 80px;">ID</th>
											<th>Name</th>
											<th style="width: 160px;">Status</th>
											<th style="width: 180px;">Deleted At</th>
											<th style="width: 260px;">Action</th>
										</tr>
									</thead>
									<tbody>
										@forelse($categories as $category)
											<tr>
												<td>#{{ $category->id }}</td>
												<td>
													<div class="font-weight-bold">{{ $category->name }}</div>
													<div class="text-muted small">{{ $category->slug }}</div>
												</td>
												<td>
													@if ($category->status === 'active')
														<span class="badge badge-success">Active</span>
													@elseif ($category->status === 'archived')
														<span class="badge badge-secondary">Archived</span>
													@else
														<span class="badge badge-light">Unknown</span>
													@endif
												</td>
												<td>{{ optional($category->deleted_at)->format('M d, Y h:i A') }}</td>
												<td>
													<div class="d-flex flex-wrap" style="gap: .5rem;">
														<form action="{{ route('dashboard.categories.restore', $category->id) }}"
															method="POST">
															@csrf
															@method('PUT')
															<button type="submit" class="btn btn-sm btn-success">
																<i class="fas fa-trash-restore mr-1"></i>
																Restore
															</button>
														</form>

														<form action="{{ route('dashboard.categories.force-delete', $category->id) }}"
															method="POST"
															onsubmit="return confirm('Permanently delete this category?');">
															@csrf
															@method('DELETE')
															<button type="submit" class="btn btn-sm btn-danger">
																<i class="fas fa-trash mr-1"></i>
																Delete Permanently
															</button>
														</form>
													</div>
												</td>
											</tr>
										@empty
											<tr>
												<td colspan="5" class="text-center py-4">
													No soft deleted categories found.
												</td>
											</tr>
										@endforelse
									</tbody>
								</table>
							</div>
						</div>

						<div class="card-footer d-flex justify-content-center">
							{{ $categories->withQueryString()->links() }}
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection
