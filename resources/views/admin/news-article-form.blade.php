@extends('layouts.admin')

@section('title', isset($article) ? 'Edit Article' : 'Add Article')

@push('head')
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
@endpush

@section('content')
    <div class="dashboard-header">
        <h1>{{ isset($article) ? 'Edit Article' : 'Add Article' }}</h1>
        <p>Fill out the fields below to update the articles database</p>
    </div>

    <!-- FORM SECTION -->
    <div class="admin-card-section" style="max-width: 800px; margin: 0 auto;">
        <form id="articleForm" onsubmit="submitArticleForm(event)" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" id="art_id" value="{{ $article['id'] ?? '' }}">
            
            <div class="form-group" style="margin-bottom: 20px;">
                <label for="art_title">Article Title</label>
                <input type="text" name="title" id="art_title" class="form-control" placeholder="e.g. Laravel 11 in Action" value="{{ $article['title'] ?? '' }}" required>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label for="art_description">Short Summary Description</label>
                <textarea name="description" id="art_description" class="form-control" rows="3" placeholder="Brief summary displayed on listings..." required>{{ $article['description'] ?? '' }}</textarea>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label>Article Body / Full Details</label>
                <!-- Quill Rich Text Editor -->
                <input type="hidden" name="full_details" id="art_full_details_hidden">
                <div id="art_full_details_editor" class="quill-editor-container"></div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div class="form-group">
                    <label for="art_author">Author</label>
                    <input type="text" name="author" id="art_author" class="form-control" placeholder="e.g. Sarah Chen" value="{{ $article['author'] ?? '' }}" required>
                </div>
                <div class="form-group">
                    <label for="art_date">Date</label>
                    <input type="text" name="date" id="art_date" class="form-control" placeholder="e.g. Jun 12, 2026" value="{{ $article['date'] ?? '' }}" required>
                </div>
                <div class="form-group">
                    <label for="art_read_time">Reading Time</label>
                    <input type="text" name="read_time" id="art_read_time" class="form-control" placeholder="e.g. 5 min read" value="{{ $article['read_time'] ?? '' }}" required>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 24px;">
                <label for="art_image">Cover Image</label>
                <input type="file" name="image" id="art_image" class="form-control" accept="image/*" 
                    onchange="previewImageLocal(this, 'art_image_preview', 'art_image_label')" style="padding: 10px;">
                <input type="hidden" name="image_url" id="art_image_url" value="{{ $article['image_url'] ?? '' }}">
                <input type="hidden" name="remove_image" id="remove_art_image" value="0">
                
                <div class="admin-img-preview-box" style="margin-top: 12px; display: flex; align-items: center; gap: 16px; background: rgba(255, 255, 255, 0.02); border: 1px solid var(--border-light); padding: 12px; border-radius: 6px; width: fit-content; max-width: 320px;">
                    <img id="art_image_preview" src="{{ isset($article['image_url']) ? asset($article['image_url']) : 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&h=400&fit=crop' }}" class="admin-img-preview-img" style="width: 80px; height: 60px; object-fit: cover; border-radius: 4px;">
                    <div style="flex-grow: 1; min-width: 140px;">
                        <span id="art_image_label" class="admin-img-preview-title" style="font-size: 12px; font-weight: 600; color: var(--text-gray);">{{ isset($article['image_url']) ? 'Current Image (Applied)' : 'Default Image (Applied)' }}</span>
                        <span class="admin-img-preview-subtitle" style="display: block; font-size: 10px; color: var(--text-light-gray); margin-top: 2px;">Image Preview</span>
                    </div>
                    <button type="button" class="btn-remove-image" id="btn_remove_art_image" onclick="removeArtImageField('https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&h=400&fit=crop')" style="display: {{ empty($article['image_url']) ? 'none' : 'inline-flex' }};" title="Remove Image">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    </button>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; padding-top: 20px; border-top: 1px solid var(--border-light);">
                <a href="{{ route('admin.news.articles') }}" class="btn-secondary-premium" style="text-decoration: none; padding: 10px 24px; border-radius: 6px; font-size: 13px; display: inline-flex; align-items: center; justify-content: center;">Cancel</a>
                <button type="submit" class="btn-primary-premium" style="padding: 10px 24px; border-radius: 6px; font-size: 13px;">Save Article</button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
    // ---- Quill Rich Text Editor Setup ----
    const quill = new Quill('#art_full_details_editor', {
        theme: 'snow',
        placeholder: 'Write the main body and detailed content of the article here...',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                [{ 'indent': '-1' }, { 'indent': '+1' }],
                ['blockquote', 'link'],
                ['clean']
            ]
        }
    });

    // Load existing content for edit mode
    const existingContent = {!! json_encode($article['full_details'] ?? '') !!};
    if (existingContent) {
        quill.clipboard.dangerouslyPasteHTML(existingContent);
    }

    function previewImageLocal(input, previewId, labelId) {
        const preview = document.getElementById(previewId);
        const label = document.getElementById(labelId);
        const removeInput = document.getElementById('remove_art_image');
        const removeBtn = document.getElementById('btn_remove_art_image');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                if (label) {
                    label.textContent = 'New Image (Not Saved)';
                    label.style.color = 'var(--primary-blue)';
                }
                if (removeInput) {
                    removeInput.value = '0';
                }
                if (removeBtn) {
                    removeBtn.style.display = 'inline-flex';
                }
            }
            reader.readAsDataURL(input.files[0]);
        } else {
            if (removeInput && removeInput.value === '1') {
                preview.src = 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&h=400&fit=crop';
                if (label) {
                    label.textContent = 'Default Image (Applied)';
                    label.style.color = 'var(--text-gray)';
                }
                if (removeBtn) {
                    removeBtn.style.display = 'none';
                }
            } else {
                const currentVal = document.getElementById('art_image_url').value;
                preview.src = currentVal || 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&h=400&fit=crop';
                if (label) {
                    label.textContent = currentVal ? 'Current Image (Applied)' : 'Default Image (Applied)';
                    label.style.color = 'var(--text-gray)';
                }
                if (removeBtn) {
                    removeBtn.style.display = currentVal ? 'inline-flex' : 'none';
                }
            }
        }
    }

    function removeArtImageField(defaultSrc) {
        const fileInput = document.getElementById('art_image');
        const removeInput = document.getElementById('remove_art_image');
        
        if (removeInput) {
            removeInput.value = '1';
        }
        if (fileInput) {
            fileInput.value = '';
            previewImageLocal(fileInput, 'art_image_preview', 'art_image_label');
        }
    }

    function submitArticleForm(e) {
        e.preventDefault();

        // Sync Quill HTML content into the hidden field before building FormData
        const htmlContent = quill.getSemanticHTML();
        document.getElementById('art_full_details_hidden').value = htmlContent;

        const form = document.getElementById('articleForm');
        const formData = new FormData(form);
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch('/api/admin/news/articles', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                setTimeout(() => {
                    window.location.href = '{{ route('admin.news.articles') }}';
                }, 1500);
            } else {
                showToast('Error: ' + data.message, 'error');
            }
        })
        .catch(err => {
            console.error(err);
            showToast('Failed to save article.', 'error');
        });
    }
</script>
@endsection
