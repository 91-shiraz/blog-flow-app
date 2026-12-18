@extends('admin.layout.master')

@section('title', 'Categories')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="cat-form-section">
                <h6><i class="bi bi-plus-circle me-2"></i> Add New Category</h6>
                <form method="POST" action="{{ route('admin.categories.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label-sm">Category Name *</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Technology" value="{{ old('name') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-sm">Description</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Brief description of this category...">{{ old('description') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-sm">Category Image URL</label>
                        <input type="url" name="image" class="form-control" placeholder="https://images.unsplash.com/..." value="{{ old('image') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-sm">Status</label>
                        <div class="status-toggle-group">
                            <button type="button" class="status-opt active" data-status="1">Active</button>
                            <button type="button" class="status-opt" data-status="0">Inactive</button>
                        </div>
                        <input type="hidden" name="is_active" value="1">
                    </div>
                    <button type="submit" class="btn btn-accent w-100">Add Category</button>
                    <p class="text-muted-custom mt-3 mb-0" style="font-size:.78rem">Inactive categories won't appear in blog creation dropdown.</p>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="data-table-wrapper">
                <div class="table-header"><h5>Category Listing</h5><span class="badge bg-primary">{{ $categories->total() }}</span></div>
                <div class="p-3">
                    @forelse ($categories as $category)
                        <div class="category-card mb-2">
                            <div class="cat-info">
                                <div class="cat-icon">
                                    @if ($category->image)
                                        <img src="{{ $category->image }}" alt="{{ $category->name }}">
                                    @else
                                        <i class="bi bi-folder"></i>
                                    @endif
                                </div>
                                <div>
                                    <div class="cat-name">{{ $category->name }}</div>
                                    <div class="cat-count">{{ $category->blogs_count }} blogs &middot; {{ $category->is_active ? 'Active' : 'Inactive' }}</div>
                                </div>
                            </div>
                            <div class="d-flex gap-1">
                                <button type="button" class="action-btn" data-bs-toggle="modal" data-bs-target="#editCatModal{{ $category->id }}" title="Edit"><i class="bi bi-pencil"></i></button>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Delete this category?">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="action-btn danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-muted py-4 mb-0">No categories found.</p>
                    @endforelse
                </div>
                <div class="p-3 d-flex justify-content-center">{{ $categories->links() }}</div>
            </div>
        </div>
    </div>

    @foreach ($categories as $category)
        <div class="modal fade" id="editCatModal{{ $category->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                        @csrf @method('PUT')
                        <div class="modal-header"><h5 class="modal-title">Edit Category</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label-sm">Category Name *</label>
                                <input type="text" name="name" class="form-control" value="{{ $category->name }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label-sm">Description</label>
                                <textarea name="description" class="form-control" rows="2">{{ $category->description }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label-sm">Category Image URL</label>
                                <input type="url" name="image" class="form-control" value="{{ $category->image }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label-sm">Status</label>
                                <div class="status-toggle-group">
                                    <button type="button" class="status-opt {{ $category->is_active ? 'active' : '' }}" data-status="1">Active</button>
                                    <button type="button" class="status-opt {{ ! $category->is_active ? 'active' : '' }}" data-status="0">Inactive</button>
                                </div>
                                <input type="hidden" name="is_active" value="{{ $category->is_active ? 1 : 0 }}">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-accent" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-accent">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@section('additional_js')
    <script>
        document.querySelectorAll('.status-toggle-group').forEach((group) => {
            group.querySelectorAll('.status-opt').forEach((option) => {
                option.addEventListener('click', () => {
                    group.querySelectorAll('.status-opt').forEach((item) => item.classList.remove('active'));
                    option.classList.add('active');
                    const hidden = group.parentElement.querySelector('input[name="is_active"]');
                    if (hidden) hidden.value = option.dataset.status;
                });
            });
        });
    </script>
@endsection
