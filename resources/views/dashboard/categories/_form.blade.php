<!-- نمرر الـ Action والـ Method ديناميكياً لتناسب الإنشاء والتعديل -->
<form action="{{ $action }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($method) && $method !== 'POST')
        @method($method)
    @endif

    <!-- Basic Information Section -->
    <div class="form-section">
        <div class="form-section-title">
            <i class="fas fa-info-circle"></i> Basic Information
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="name"><i class="fas fa-tag" style="color: #10b981; margin-right: 0.5rem;"></i>Category Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $category->name ?? '') }}" placeholder="Enter category name" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="form-text">The name that appears in your store.</small>
            </div>

            <div class="form-group">
                <label for="slug"><i class="fas fa-link" style="color: #10b981; margin-right: 0.5rem;"></i>URL Slug</label>
                <input type="text" class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $category->slug ?? '') }}" placeholder="category-slug" required>
                @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="form-text">Used in URLs. Keep it short and descriptive.</small>
            </div>
        </div>

        <div class="form-group">
            <label for="description"><i class="fas fa-align-left" style="color: #10b981; margin-right: 0.5rem;"></i>Description</label>
            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="Enter a detailed description of this category">{{ old('description', $category->description ?? '') }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <small class="form-text">Help customers understand what this category contains.</small>
        </div>
    </div>

    <!-- Image Section -->
    <div class="form-section">
        <div class="form-section-title">
            <i class="fas fa-image"></i> Category Image
        </div>
        <div class="form-row align-items-start">
            <div>
                <div class="image-preview-wrapper">
                    <div class="image-preview" id="imagePreview">
                        @if(isset($category) && $category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" alt="Preview" style="max-width: 100%; height: auto;">
                        @else
                            <i class="fas fa-image"></i>
                        @endif
                    </div>
                    <div class="image-upload-overlay" onclick="document.getElementById('image').click();">
                        <div class="image-upload-text">
                            <i class="fas fa-cloud-upload-alt d-block mb-2"></i> Click to Upload
                        </div>
                    </div>
                </div>
            </div>
            <div style="flex: 1;">
                <div class="form-group">
                    <label for="image"><i class="fas fa-upload" style="color: #10b981; margin-right: 0.5rem;"></i>Upload Image</label>
                    <input type="file" class="form-file-input @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                    <div class="custom-file-input pt-3">
                        <label class="btn btn-outline-secondary btn-block text-left">
                            <i class="fas fa-folder-open mr-2"></i>
                            <span id="fileName">Choose image or drag & drop</span>
                        </label>
                    </div>
                    @error('image') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    <small class="form-text mt-2">JPG, PNG, GIF up to 5MB. Recommended size: 500x500px</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Organization Section -->
    <div class="form-section">
        <div class="form-section-title">
            <i class="fas fa-sitemap"></i> Organization
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="parent_id"><i class="fas fa-folder-tree" style="color: #10b981; margin-right: 0.5rem;"></i>Parent Category</label>
                <select class="form-select @error('parent_id') is-invalid @enderror" id="parent_id" name="parent_id">
                    <option value="">None (Root Category)</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('parent_id', $category->parent_id ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('parent_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="form-text">Create a hierarchy by selecting a parent category.</small>
            </div>

            <div class="form-group">
                <label for="status"><i class="fas fa-toggle-on" style="color: #10b981; margin-right: 0.5rem;"></i>Status</label>
                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                    <option value="active" {{ old('status', $category->status ?? 'active') === 'active' ? 'selected' : '' }}>✓ Active</option>
                    <option value="archived" {{ old('status', $category->status ?? '') === 'archived' ? 'selected' : '' }}>⊘ Archived</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="form-text">Control whether this category is visible in your store.</small>
            </div>
        </div>
    </div>

    <!-- Form Actions -->
    <div class="form-section">
        <div class="d-flex gap-2 justify-content-between">
            <a href="{{ route('dashboard.categories.index') }}" class="btn btn-secondary-modern">
                <i class="fas fa-arrow-left mr-2"></i>Cancel
            </a>
            <button type="submit" class="btn btn-primary-modern">
                <i class="fas fa-plus-circle mr-2"></i>{{ $buttonText }}
            </button>
        </div>
    </div>
</form>