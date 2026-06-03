@extends('layouts.dashboard')

@section('title', 'Categories')

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active">Categories</li>
@endsection

@push('styles')
    <style>
        .category-card {
            border: 0;
            border-radius: 1rem;
            overflow: hidden;
        }

        .category-card .card-header {
            background: linear-gradient(135deg, #1f3c88 0%, #2d6cdf 55%, #56c4ff 100%);
            color: #fff;
            border-bottom: 0;
        }

        .category-stat {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 999px;
            padding: 0.45rem 0.9rem;
            font-weight: 600;
            letter-spacing: 0.02em;
        }

        .category-table thead th {
            background: #f8fbff;
            color: #4b5c77;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.08em;
            border-top: 0;
        }

        .category-table tbody tr {
            transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .category-table tbody tr:hover {
            background: #f7fbff;
            transform: translateY(-1px);
        }

        .category-thumb {
            width: 58px;
            height: 58px;
            object-fit: cover;
            border-radius: 0.9rem;
            border: 2px solid #e8eef7;
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.08);
            background: #fff;
        }

        .category-thumb-fallback {
            width: 58px;
            height: 58px;
            border-radius: 0.9rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #eef4ff 0%, #d7e7ff 100%);
            color: #315efb;
            font-weight: 700;
            letter-spacing: 0.04em;
        }

        .category-name {
            font-weight: 700;
            color: #1f2937;
        }

        .category-muted {
            color: #6b7280;
            font-size: 0.9rem;
        }

        .action-links {
            display: inline-flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .action-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.45rem 0.85rem;
            border-radius: 999px;
            font-weight: 600;
            text-decoration: none !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease, color 0.2s ease;
            border: 1px solid transparent;
        }

        .action-link:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.12);
        }

        .action-link.edit {
            background: linear-gradient(135deg, #ebf4ff 0%, #dbeafe 100%);
            color: #2563eb;
            border-color: rgba(37, 99, 235, 0.15);
        }

        .action-link.edit:hover {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            color: #1d4ed8;
        }

        .action-link.delete {
            background: linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%);
            color: #e11d48;
            border-color: rgba(225, 29, 72, 0.15);
        }

        .action-link.delete:hover {
            background: linear-gradient(135deg, #ffe4e6 0%, #fecdd3 100%);
            color: #be123c;
        }

        .btn-create {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: 0;
            color: #fff;
            font-weight: 700;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .btn-create:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(16, 185, 129, 0.3);
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: #fff;
        }

        .btn-create:active {
            transform: translateY(0);
        }

        .filter-panel {
            background: linear-gradient(135deg, #f8fbff 0%, #eef6ff 100%);
            border: 1px solid #dbe7f7;
            border-radius: 1rem;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .filter-label {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #4b5c77;
            margin-bottom: 0.45rem;
        }

        .filter-control {
            border-radius: 0.75rem;
            border: 1px solid #cfdced;
            background: #fff;
            min-height: 46px;
        }

        .filter-control:focus {
            border-color: #2d6cdf;
            box-shadow: 0 0 0 3px rgba(45, 108, 223, 0.12);
        }

        .btn-filter {
            border-radius: 0.75rem;
            min-height: 46px;
            padding: 0.75rem 1.1rem;
            font-weight: 700;
        }

        .btn-filter.reset {
            background: #edf2f7;
            color: #334155;
            border: 1px solid #d7e0ea;
        }

        .btn-filter.reset:hover {
            background: #e2e8f0;
            color: #1f2937;
        }

    </style>
@endpush

@section('content')
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-3" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle mr-2"></i>
                                <div>{{ session('success') }}</div>
                            </div>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if (session('info'))
                        <div class="alert alert-info alert-dismissible fade show shadow-sm border-0 mb-3" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-info-circle mr-2"></i>
                                <div>{{ session('info') }}</div>
                            </div>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <a href="{{ route('dashboard.categories.trash') }}" class="btn btn-secondary mb-3">
                        <i class="fas fa-trash-alt"></i>
                        View Trash
                    </a>

                    <form action="{{ route('dashboard.categories.index') }}" method="GET" class="mb-4">
                        <div class="filter-panel">
                        <div class="row">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="filterName" class="filter-label">Search by Name</label>
                                <input type="text" name="search" id="filterName"
                                    class="form-control filter-control" placeholder="Type category name..."
                                    value="{{ request('search') }}">
                            </div>
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label for="filterStatus" class="filter-label">Filter by Status</label>
                                <select name="status" id="filterStatus" class="form-control filter-control">
                                    <option value="">All Status</option>
                                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active
                                    </option>
                                    <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>
                                        Archived</option>
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-filter btn-primary btn-block">
                                    Filter
                                </button>
                            </div>
                        </div>
                        </div>
                    </form>

                <div class="card category-card shadow-sm">
                    <div class="card-header d-flex flex-wrap align-items-center justify-content-between">
                        <div>
                            <h3 class="card-title mb-1 font-weight-bold">Category Directory</h3>
                            <div class="small" style="opacity: 0.85;">A clean overview of all category records.</div>
                        </div>
                        <div class="d-flex align-items-center gap-3 mt-2 mt-sm-0 flex-wrap">
                            <div class="category-stat">
                                Total Categories: {{ $categories->count() }}
                            </div>
                            <a href="{{ route('dashboard.categories.create') }}" class="btn-create">
                                <i class="fas fa-plus-circle"></i>
                                Create New
                            </a>
                        </div>
                    </div>


                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered mb-0 category-table align-middle">
                                <thead>
                                    <tr>
                                        <th style="width: 90px;">Image</th>
                                        <th style="width: 90px;">ID</th>
                                        <th style="width: 90px;">Product name</th>
                                        <th style="width: 120px;">Parent ID</th>
                                        <th style="width: 120px;">Products_count</th>
                                        <th style="width: 140px;">Status</th>
                                        <th style="width: 180px;">Created At</th>
                                        <th style="width: 160px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($categories as $category)
                                        <tr>
                                            <td>
                                                @if ($category->image)
                                                    <img src="{{ asset('storage/' . $category->image) }}"
                                                        alt="{{ $category->name }}" class="category-thumb">
                                                @else
                                                    <div class="category-thumb-fallback">N/A</div>
                                                @endif
                                            </td>
                                            <td class="font-weight-bold">#{{ $category->id }}</td>
                                            <td>
                                                <div class="category-name"><a href="{{ route('dashboard.categories.show', $category->id) }}">{{ $category->name }}</a></div>
                                                
                                                <div class="category-muted">{{ $category->slug ?? 'No slug available' }}
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge badge-info px-3 py-2">
                                                    {{ optional($category->parent)->name ?? 'Root' }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-primary px-3 py-2">
                                                    {{ $category->products_count ?? 0 }}
                                                </span>
                                            </td>
                                            <td>
                                                @if ($category->status === 'active')
                                                    <span class="badge badge-success px-3 py-2">Active</span>
                                                @elseif ($category->status === 'archived')
                                                    <span class="badge badge-secondary px-3 py-2">Archived</span>
                                                @else
                                                    <span class="badge badge-light px-3 py-2">Unknown</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="category-muted">
                                                    {{ optional($category->created_at)->format('M d, Y h:i A') }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="action-links">
                                                    <a href="{{ route('dashboard.categories.edit', $category->id) }}"
                                                        class="action-link edit">
                                                        <i class="fas fa-pen"></i>
                                                        Update
                                                    </a>
                                                    <form
                                                        action="{{ route('dashboard.categories.destroy', $category->id) }}"
                                                        method="POST" onsubmit="return confirm('Delete this category?');"
                                                        class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="action-link delete border-0">
                                                            <i class="fas fa-trash-alt"></i>
                                                            Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-5">
                                                <div class="mb-2"><i class="fas fa-layer-group fa-2x text-muted"></i>
                                                </div>
                                                <div class="font-weight-bold">No categories found</div>
                                                <div class="text-muted">Add a category to see it appear in this table.</div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                    </div>
                </div>
            </div>
            
        </div>
        
    </div>
     <div class="d-flex justify-content-center mt-3">
        {{ $categories->withQueryString()->links() }}
    </div>
       
  
@endsection
