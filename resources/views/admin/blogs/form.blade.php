@extends('admin.layout.master')

@section('title', $blog->exists ? 'Edit Blog' : 'Create New Blog')

@section('content')
    @if ($blog->exists)
        <div class="mb-3"><a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-accent btn-sm"><i class="bi bi-arrow-left me-1"></i> Back</a></div>
    @endif

    <form method="POST" action="{{ $blog->exists ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}" enctype="multipart/form-data">
        @csrf
        @if ($blog->exists) @method('PUT') @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="create-blog-form">
                    <h5 class="fw-bold mb-4"><i class="bi bi-pencil-square me-2"></i> {{ $blog->exists ? 'Edit Blog' : 'Create New Blog' }}</h5>

                    <div class="mb-3">
                        <label class="form-label">Blog Title *</label>
                        <input type="text" name="title" class="form-control" placeholder="Enter an engaging title..." value="{{ old('title', $blog->title) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Excerpt / Short Description *</label>
                        <textarea name="excerpt" class="form-control" rows="3" placeholder="Write a brief summary of your blog..." required>{{ old('excerpt', $blog->excerpt) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Blog Content *</label>
                        <textarea name="content" class="form-control" rows="14" placeholder="Write your blog content here..." required>{{ old('content', $blog->content) }}</textarea>
                        <small class="text-muted-custom">Basic HTML tags are supported.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cover Image URL</label>
                        <input type="url" name="image" id="image-url" class="form-control" placeholder="https://images.unsplash.com/..." value="{{ old('image', $blog->image) }}">
                    </div>
                    <div class="image-upload-area" id="upload-area">
                        <i class="bi bi-cloud-arrow-up"></i>
                        <p>Click or drag to upload a cover image</p>
                        <small class="text-muted-custom">JPG, PNG, GIF up to 5MB</small>
                        <input type="file" name="image_file" id="image-file" accept="image/*">
                    </div>
                    <div class="image-upload-preview mt-3" id="image-preview">
                        <img src="" alt="Preview" id="preview-img">
                        <button type="button" class="remove-img" id="remove-img"><i class="bi bi-x"></i></button>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cat-form-section mb-3">
                    <h6><i class="bi bi-gear me-2"></i> Publish Settings</h6>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            @foreach (['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('status', $blog->status ?: 'draft') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-accent w-100">{{ $blog->exists ? 'Update Blog' : 'Publish Blog' }}</button>
                </div>

                <div class="cat-form-section mb-3">
                    <h6><i class="bi bi-folder me-2"></i> Category</h6>
                    <select name="category_id" class="form-select" required>
                        <option value="">Select category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $blog->category_id) === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="cat-form-section mb-3">
                    <h6><i class="bi bi-tags me-2"></i> Tags</h6>
                    <input type="text" name="tags" id="blog-tags" class="form-control" placeholder="e.g. javascript, react, tutorial" value="{{ old('tags', $blog->tags) }}">
                    <small class="text-muted-custom">Separate tags with commas</small>
                    <div class="mt-2" id="tags-preview"></div>
                </div>

                <div class="cat-form-section">
                    <h6><i class="bi bi-lightbulb me-2"></i> Writing Tips</h6>
                    <ul class="mb-0 text-muted-custom" style="font-size:.85rem;padding-left:1.2rem">
                        <li>Use a compelling title</li>
                        <li>Write a clear, engaging excerpt</li>
                        <li>Add relevant categories and tags</li>
                        <li>Include a high-quality cover image</li>
                        <li>Preview before publishing</li>
                    </ul>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('additional_js')
    <script>
        const fileInput = document.getElementById('image-file');
        const preview = document.getElementById('image-preview');
        const previewImage = document.getElementById('preview-img');
        const imageUrl = document.getElementById('image-url');

        fileInput?.addEventListener('change', () => {
            const file = fileInput.files[0];
            if (!file) return;
            if (file.size > 5 * 1024 * 1024) { window.BlogFlowNotify?.('Image must be under 5MB', 'error'); return; }
            const reader = new FileReader();
            reader.onload = () => {
                previewImage.src = reader.result;
                imageUrl.value = '';
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        });

        document.getElementById('remove-img')?.addEventListener('click', () => {
            fileInput.value = '';
            preview.style.display = 'none';
        });

        const renderTags = () => {
            const container = document.getElementById('tags-preview');
            container.innerHTML = document.getElementById('blog-tags').value
                .split(',').map((tag) => tag.trim()).filter(Boolean)
                .map((tag) => `<span class="tag">#${tag}</span>`).join('');
        };
        document.getElementById('blog-tags')?.addEventListener('input', renderTags);
        renderTags();
    </script>
@endsection
