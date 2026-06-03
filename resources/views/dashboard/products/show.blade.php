@extends('layouts.dashboard')

@section('title', 'Product Details')

@section('breadcrumb')
	@parent
	<li class="breadcrumb-item"><a href="{{ route('dashboard.products.index') }}">Products</a></li>
	<li class="breadcrumb-item active">{{ $product->name }}</li>
@endsection

@push('styles')
	<style>
		.product-show-card {
			border: 0;
			border-radius: 1rem;
			overflow: hidden;
		}

		.product-show-card .card-header {
			background: linear-gradient(135deg, #0f3d5e 0%, #1f6ea4 55%, #39a8db 100%);
			color: #fff;
			border-bottom: 0;
		}

		.product-image {
			width: 100%;
			max-height: 340px;
			object-fit: cover;
			border-radius: 1rem;
			border: 2px solid #e5eef7;
			background: #fff;
		}

		.image-fallback {
			width: 100%;
			height: 240px;
			border-radius: 1rem;
			display: flex;
			align-items: center;
			justify-content: center;
			background: linear-gradient(135deg, #edf6ff 0%, #dbefff 100%);
			border: 2px dashed #bfdaf1;
			color: #2563eb;
			font-weight: 700;
			letter-spacing: 0.04em;
		}

		.meta-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
			gap: 0.85rem;
		}

		.meta-box {
			border: 1px solid #dce8f5;
			border-radius: 0.85rem;
			padding: 0.9rem;
			background: #f8fbff;
		}

		.meta-label {
			font-size: 0.75rem;
			text-transform: uppercase;
			letter-spacing: 0.08em;
			color: #64748b;
			font-weight: 700;
			margin-bottom: 0.35rem;
		}

		.meta-value {
			color: #0f172a;
			font-weight: 700;
		}

		.description-box,
		.options-box {
			border: 1px solid #e2e8f0;
			background: #fff;
			border-radius: 0.9rem;
			padding: 1rem;
		}

		.section-title {
			font-size: 0.95rem;
			font-weight: 700;
			color: #1e293b;
			margin-bottom: 0.6rem;
			text-transform: uppercase;
			letter-spacing: 0.06em;
		}

		.options-pre {
			margin: 0;
			white-space: pre-wrap;
			word-break: break-word;
			color: #334155;
			font-size: 0.9rem;
		}
	</style>
@endpush

@section('content')
	<div class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<div class="card product-show-card shadow-sm">
						<div class="card-header d-flex flex-wrap align-items-center justify-content-between">
							<div>
								<h3 class="card-title mb-1 font-weight-bold">{{ $product->name }}</h3>
								<div class="small" style="opacity: 0.9;">Detailed product information</div>
							</div>
							<div class="d-flex flex-wrap gap-2 mt-2 mt-sm-0">
								<a href="{{ route('dashboard.products.index') }}" class="btn btn-light btn-sm mr-2">
									<i class="fas fa-arrow-left mr-1"></i> Back
								</a>
								<a href="{{ route('dashboard.products.edit', $product->id) }}" class="btn btn-dark btn-sm">
									<i class="fas fa-pen mr-1"></i> Edit
								</a>
							</div>
						</div>

						<div class="card-body">
							<div class="row">
								<div class="col-lg-4 mb-3 mb-lg-0">
									@if ($product->image)
										<img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-image">
									@else
										<div class="image-fallback">NO IMAGE</div>
									@endif
								</div>

								<div class="col-lg-8">
									<div class="meta-grid mb-3">
										<div class="meta-box">
											<div class="meta-label">Product ID</div>
											<div class="meta-value">#{{ $product->id }}</div>
										</div>
										<div class="meta-box">
											<div class="meta-label">Price</div>
											<div class="meta-value">${{ number_format((float) $product->price, 2) }}</div>
										</div>
										<div class="meta-box">
											<div class="meta-label">Compare Price</div>
											<div class="meta-value">
												@if (!is_null($product->compare_price))
													${{ number_format((float) $product->compare_price, 2) }}
												@else
													-
												@endif
											</div>
										</div>
										<div class="meta-box">
											<div class="meta-label">Category</div>
											<div class="meta-value">{{ optional($product->category)->name ?? 'No category' }}</div>
										</div>
										<div class="meta-box">
											<div class="meta-label">Store</div>
											<div class="meta-value">{{ optional($product->store)->name ?? 'No store' }}</div>
										</div>
										<div class="meta-box">
											<div class="meta-label">Status</div>
											<div class="meta-value text-capitalize">{{ $product->status }}</div>
										</div>
										<div class="meta-box">
											<div class="meta-label">Featured</div>
											<div class="meta-value">{{ $product->featured ? 'Yes' : 'No' }}</div>
										</div>
										<div class="meta-box">
											<div class="meta-label">Rating</div>
											<div class="meta-value">{{ $product->rating ?? 'Not rated' }}</div>
										</div>
									</div>

									<div class="description-box mb-3">
										<div class="section-title">Description</div>
										<div class="text-muted">
											{{ $product->description ?: 'No description provided for this product.' }}
										</div>
									</div>

									<div class="options-box mb-3">
										<div class="section-title">Options</div>
										@if ($product->options)
											<pre class="options-pre">{{ is_string($product->options) ? $product->options : json_encode($product->options, JSON_PRETTY_PRINT) }}</pre>
										@else
											<div class="text-muted">No options available.</div>
										@endif
									</div>

									<div class="meta-grid">
										<div class="meta-box">
											<div class="meta-label">Created At</div>
											<div class="meta-value">{{ optional($product->created_at)->format('M d, Y h:i A') }}</div>
										</div>
										<div class="meta-box">
											<div class="meta-label">Updated At</div>
											<div class="meta-value">{{ optional($product->updated_at)->format('M d, Y h:i A') }}</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection
