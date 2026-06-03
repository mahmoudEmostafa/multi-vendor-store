@extends('layouts.dashboard')

@section('title', 'Create Product')

@section('breadcrumb')
  @parent
  <li class="breadcrumb-item"><a href="{{ route('dashboard.products.index') }}">Products</a></li>
  <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
<div class="container-fluid px-4">
  <div class="card">
    <div class="card-body">
      <form action="{{ route('dashboard.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">
          <div class="col-md-8">
            <div class="form-group">
              <label for="name">Name</label>
              <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
              @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group mt-3">
              <label for="description">Description</label>
              <textarea id="description" name="description" rows="6" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
              @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row mt-3">
              <div class="col-md-4">
                <div class="form-group">
                  <label for="price">Price</label>
                  <input type="number" step="0.01" id="price" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}" required>
                  @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="compare_price">Compare Price</label>
                  <input type="number" step="0.01" id="compare_price" name="compare_price" class="form-control @error('compare_price') is-invalid @enderror" value="{{ old('compare_price') }}">
                  @error('compare_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label for="rating">Rating</label>
                  <input type="number" id="rating" name="rating" min="1" max="5" class="form-control @error('rating') is-invalid @enderror" value="{{ old('rating') }}">
                  @error('rating') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
              </div>
            </div>

            <div class="form-group mt-3">
              <label for="options">Options (JSON)</label>
              <textarea id="options" name="options" rows="3" class="form-control @error('options') is-invalid @enderror">{{ old('options') }}</textarea>
              @error('options') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

          </div>

          <div class="col-md-4">
            <div class="form-group">
              <label for="category_id">Category</label>
              <select id="category_id" name="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                <option value="">Select category</option>
                @foreach($categories as $cat)
                  <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
              </select>
              @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group mt-3">
              <label for="store_id">Store</label>
              <select id="store_id" name="store_id" class="form-control @error('store_id') is-invalid @enderror" required>
                <option value="">Select store</option>
                @foreach($stores as $store)
                  <option value="{{ $store->id }}" {{ old('store_id') == $store->id ? 'selected' : '' }}>{{ $store->name ?? $store->id }}</option>
                @endforeach
              </select>
              @error('store_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group mt-3">
              <label for="status">Status</label>
              <select id="status" name="status" class="form-control @error('status') is-invalid @enderror">
                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Archived</option>
              </select>
              @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group mt-3">
              <label for="featured">Featured</label>
              <div class="form-check">
                <input type="checkbox" id="featured" name="featured" class="form-check-input" value="1" {{ old('featured') ? 'checked' : '' }}>
                <label class="form-check-label" for="featured">Mark as featured product</label>
              </div>
            </div>

            <div class="form-group mt-3">
              <label for="image">Image</label>
              <input type="file" id="image" name="image" accept="image/*" class="form-control-file @error('image') is-invalid @enderror">
              @error('image') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
              <div class="mt-2" id="imagePreview" style="width:100%;height:200px;border:1px dashed #e8eef7;display:flex;align-items:center;justify-content:center">No image</div>
            </div>

            <div class="mt-4 d-flex justify-content-between">
              <a href="{{ route('dashboard.products.index') }}" class="btn btn-secondary">Cancel</a>
              <button type="submit" class="btn btn-primary">Create Product</button>
            </div>

          </div>
        </div>
      </form>
    </div>
  </div>
</div>

@push('scripts')
<script>
  document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('imagePreview');
    if (!file) { preview.innerHTML = 'No image'; return; }
    const reader = new FileReader();
    reader.onload = function(ev) { preview.innerHTML = '<img src="'+ev.target.result+'" style="max-width:100%;max-height:100%;object-fit:contain;">'; }
    reader.readAsDataURL(file);
  });
</script>
@endpush

@endsection
