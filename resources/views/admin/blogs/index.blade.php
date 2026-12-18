@extends('admin.layout.master')

@section('title', 'Manage Blogs')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div class="d-flex gap-2">
            <button class="filter-btn {{ $status === '' ? 'active' : '' }}" data-filter="all">All</button>
            <button class="filter-btn {{ $status === 'published' ? 'active' : '' }}" data-filter="published">Published</button>
            <button class="filter-btn {{ $status === 'draft' ? 'active' : '' }}" data-filter="draft">Draft</button>
        </div>
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-accent"><i class="bi bi-plus-lg me-1"></i> New Blog</a>
    </div>

    <div class="data-table-wrapper">
        <div class="table-header"><h5><i class="bi bi-file-text me-1"></i> Blog Listing</h5><span class="text-muted-custom">{{ $blogs->total() }} blogs</span></div>
        <div style="overflow-x:auto">
            <table class="data-table">
                <thead><tr><th>Blog</th><th>Category</th><th>Status</th><th>Date</th><th>Views</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse ($blogs as $blog)
                        <tr data-searchable-row data-status-row="{{ $blog->status }}">
                            <td><div class="blog-title-cell"><img src="{{ $blog->image }}" alt="{{ $blog->title }}"><div><div class="title">{{ $blog->title }}</div><div class="excerpt">{{ \Illuminate\Support\Str::limit($blog->excerpt, 50) }}</div></div></div></td>
                            <td><span class="tag" style="margin:0">{{ $blog->category?->name }}</span></td>
                            <td><span class="status-badge {{ $blog->status }}">{{ ucfirst($blog->status) }}</span></td>
                            <td>{{ $blog->created_at->format('M d, Y') }}</td>
                            <td>{{ number_format($blog->views) }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.blogs.show', $blog) }}" class="action-btn" title="View"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('admin.blogs.edit', $blog) }}" class="action-btn" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form method="POST" action="{{ route('admin.blogs.destroy', $blog) }}" data-confirm="Are you sure you want to delete this blog?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="action-btn danger" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">No blogs found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 d-flex justify-content-center">{{ $blogs->links() }}</div>
    </div>
@endsection
