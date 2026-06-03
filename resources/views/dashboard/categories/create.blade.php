@extends('layouts.dashboard')

@section('title', 'Create Category')

@section('breadcrumb')
  @parent
  <li class="breadcrumb-item"><a href="{{ route('dashboard.categories.index') }}">Categories</a></li>
  <li class="breadcrumb-item active">Create</li>
@endsection

@push('styles')
@include('dashboard.categories.partials._styles')
@endpush
  


@section('content')
@include ('dashboard.categories._form',[
  'action' => route('dashboard.categories.store'),
  'buttonText' => 'Create Category',
]);

@push('scripts')
<script>
  // Image preview on file input change
  document.getElementById('image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(event) {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = `<img src="${event.target.result}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 1rem;">`;
      };
      reader.readAsDataURL(file);
      document.getElementById('fileName').textContent = file.name;
    }
  });

  // Drag and drop for image upload
  const preview = document.getElementById('imagePreview');
  ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
    preview.addEventListener(eventName, preventDefaults, false);
  });

  function preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
  }

  ['dragenter', 'dragover'].forEach(eventName => {
    preview.addEventListener(eventName, highlight, false);
  });

  ['dragleave', 'drop'].forEach(eventName => {
    preview.addEventListener(eventName, unhighlight, false);
  });

  function highlight(e) {
    preview.style.borderColor = '#10b981';
    preview.style.backgroundColor = 'rgba(16, 185, 129, 0.05)';
  }

  function unhighlight(e) {
    preview.style.borderColor = '#e8eef7';
    preview.style.backgroundColor = '';
  }

  preview.addEventListener('drop', handleDrop, false);

  function handleDrop(e) {
    const dt = e.dataTransfer;
    const files = dt.files;
    document.getElementById('image').files = files;
    const event = new Event('change', { bubbles: true });
    document.getElementById('image').dispatchEvent(event);
  }
</script>
@endpush
@endsection
