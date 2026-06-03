@extends('layouts.dashboard')

@section('title', 'Category Products')

@section('breadcrumb')
	@parent
	<li class="breadcrumb-item"><a href="{{ route('dashboard.categories.index') }}">Categories</a></li>
	<li class="breadcrumb-item active">{{ $category->name }}</li>
@endsection

@push('styles')
	<style>
		.category-products-card {
			border: 0;
			border-radius: 1rem;
			overflow: hidden;
		}

		.category-products-card .card-header {
			background: linear-gradient(135deg, #0f766e 0%, #0ea5a4 60%, #67e8f9 100%);
			color: #fff;
			border-bottom: 0;
		}

		.category-pill {
			display: inline-flex;
			align-items: center;
			gap: 0.4rem;
			padding: 0.45rem 0.85rem;
			border-radius: 999px;
			background: rgba(255, 255, 255, 0.18);
			border: 1px solid rgba(255, 255, 255, 0.24);
			font-weight: 600;
		}

		.meta-card {
			border-radius: 0.9rem;
			border: 1px solid #d6ecf5;
			background: linear-gradient(135deg, #f4fbff 0%, #ecfeff 100%);
			padding: 1rem;
			margin-bottom: 1rem;
		}

		.meta-label {
			font-size: 0.75rem;
			text-transform: uppercase;
			letter-spacing: 0.08em;
			color: #4b5563;
			font-weight: 700;
			margin-bottom: 0.35rem;
		}

		.meta-value {
			color: #111827;
			font-weight: 700;
		}

		.product-table thead th {
			background: #f5fbff;
			color: #4b5c77;
			text-transform: uppercase;
			font-size: 0.74rem;
			letter-spacing: 0.08em;
			border-top: 0;
		}

		.product-table tbody tr {
			transition: background-color 0.2s ease, transform 0.2s ease;
		}

		.product-table tbody tr:hover {
			background: #f8fcff;
			transform: translateY(-1px);
		}

		.product-thumb {
			width: 54px;
			height: 54px;
			border-radius: 0.8rem;
			object-fit: cover;
			background: #fff;
			border: 2px solid #e5eef7;
		}

		.product-thumb-fallback {
			width: 54px;
			height: 54px;
			border-radius: 0.8rem;
			background: linear-gradient(135deg, #e6f7ff 0%, #d9f3ff 100%);
			color: #0f766e;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			font-weight: 700;
		}

		.product-name {
			font-weight: 700;
			color: #111827;
		}

		.product-muted {
			color: #6b7280;
			font-size: 0.9rem;
		}

		.header-actions {
			display: inline-flex;
			gap: 0.5rem;
			flex-wrap: wrap;
		}
	</style>
@endpush

@section('content')
	<div class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<div class="card category-products-card shadow-sm">
						<div class="card-header d-flex flex-wrap align-items-center justify-content-between">
							<div>
								<h3 class="card-title mb-1 font-weight-bold">{{ $category->name }} Products</h3>
								<div class="small" style="opacity: 0.9;">
									Browse all products inside this category.
								</div>
							</div>
							<div class="header-actions mt-2 mt-sm-0">
								<a href="{{ route('dashboard.categories.index') }}" class="btn btn-light btn-sm">
									<i class="fas fa-arrow-left mr-1"></i> Back
								</a>
								<a href="{{ route('dashboard.products.create', ['category_id' => $category->id]) }}" class="btn btn-dark btn-sm">
									<i class="fas fa-plus-circle mr-1"></i> Add Product
								</a>
							</div>
						</div>

						<div class="card-body">
							<div class="row">
								<div class="col-md-3">
									<div class="meta-card">
										<div class="meta-label">Category ID</div>
										<div class="meta-value">#{{ $category->id }}</div>
									</div>
								</div>
								<div class="col-md-3">
									<div class="meta-card">
										<div class="meta-label">Parent</div>
										<div class="meta-value">{{ optional($category->parent)->name ?? 'Root' }}</div>
									</div>
								</div>
								<div class="col-md-3">
									<div class="meta-card">
										<div class="meta-label">Status</div>
										<div class="meta-value text-capitalize">{{ $category->status }}</div>
									</div>
								</div>
								<div class="col-md-3">
									<div class="meta-card">
										<div class="meta-label">Products</div>
										<div class="meta-value">{{ $category->products_count }}</div>
									</div>
								</div>
							</div>

							<div class="table-responsive mt-2">
								<table class="table table-hover table-bordered mb-0 product-table align-middle">
									<thead>
										<tr>
											<th style="width: 86px;">Image</th>
											<th>Product</th>
											<th style="width: 150px;">Store</th>
											<th style="width: 130px;">Price</th>
											<th style="width: 140px;">Compare Price</th>
											<th style="width: 130px;">Status</th>
											<th style="width: 120px;">Featured</th>
											<th style="width: 180px;">Created</th>
										</tr>
									</thead>
									<tbody>
										@forelse($products as $product)
											<tr>
												<td>
													@if ($product->image)
														<img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-thumb">
													@else
														<div class="product-thumb-fallback">N/A</div>
													@endif
												</td>
												<td>
													<div class="product-name">{{ $product->name }}</div>
													<div class="product-muted">#{{ $product->id }}</div>
												</td>
												<td>
													<span class="badge badge-info px-3 py-2">{{ optional($product->store)->name ?? 'No Store' }}</span>
												</td>
												<td>
													<strong>${{ number_format((float) $product->price, 2) }}</strong>
												</td>
												<td>
													@if (!is_null($product->compare_price))
														${{ number_format((float) $product->compare_price, 2) }}
													@else
														<span class="text-muted">-</span>
													@endif
												</td>
												<td>
													@if ($product->status === 'active')
														<span class="badge badge-success px-3 py-2">Active</span>
													@elseif ($product->status === 'draft')
														<span class="badge badge-warning px-3 py-2">Draft</span>
													@else
														<span class="badge badge-secondary px-3 py-2">Archived</span>
													@endif
												</td>
												<td>
													@if ($product->featured)
														<span class="badge badge-primary px-3 py-2">Yes</span>
													@else
														<span class="badge badge-light px-3 py-2">No</span>
													@endif
												</td>
												<td>
													<span class="product-muted">{{ optional($product->created_at)->format('M d, Y h:i A') }}</span>
												</td>
											</tr>
										@empty
											<tr>
												<td colspan="8" class="text-center py-5">
													<div class="mb-2"><i class="fas fa-box-open fa-2x text-muted"></i></div>
													<div class="font-weight-bold">No products found for this category</div>
													<div class="text-muted">Create a product and assign it to this category.</div>
												</td>
											</tr>
										@endforelse
									</tbody>
								</table>
							</div>
						</div>
					</div>

					<div class="d-flex justify-content-center mt-3">
						{{ $products->links() }}
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection
