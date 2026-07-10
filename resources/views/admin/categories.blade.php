@extends('layouts.admin')

@section('title', 'Category Settings')

@section('content')
    <div class="dashboard-header">
        <h1>Category Settings</h1>
        <p>Configure dynamic client project case studies service classifications and icon styling</p>
    </div>

    <!-- PANEL: CATEGORIES MANAGEMENT -->
    <div class="admin-card-section">
        <div class="section-title-bar">
            <h3>Case Study Categories</h3>
            <button type="button" class="tab-btn active" onclick="openAddCategoryModal()" style="font-size: 12px; padding: 6px 12px; border-radius: 4px;">
                + Add Category
            </button>
        </div>

        <div style="overflow-x: auto;">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">Icon</th>
                        <th style="width: 150px;">Category Name</th>
                        <th style="width: 120px;">Slug ID</th>
                        <th>Description</th>
                        <th style="width: 150px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if(!empty($categories))
                        @foreach($categories as $cat)
                            <tr>
                                <td>
                                    <div class="icon-preview-svg">
                                        {!! $cat['icon'] !!}
                                    </div>
                                </td>
                                <td style="font-weight: 600; color: #ffffff;">{{ $cat['name'] }}</td>
                                <td><code style="color: var(--primary-blue);">{{ $cat['slug'] }}</code></td>
                                <td style="font-size: 12px; line-height: 1.4;">{{ Str::limit($cat['description'], 100) }}</td>
                                <td style="text-align: right;">
                                    <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                        <button type="button" class="btn-action-premium btn-edit-premium" 
                                            onclick="openEditCategoryModal('{{ $cat['slug'] }}', '{{ addslashes($cat['name']) }}', '{{ addslashes($cat['description']) }}', '{{ rawurlencode($cat['icon']) }}')">
                                            <svg class="btn-icon" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                            Edit
                                        </button>
                                        <button type="button" class="btn-action-premium btn-delete-premium" onclick="deleteCategoryConfirm('{{ $cat['slug'] }}')">
                                            <svg class="btn-icon" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 30px; color: var(--text-light-gray);">
                                No categories found. Click "+ Add Category" to create one.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL: CATEGORY FORM -->
    <div class="custom-modal" id="categoryModal">
        <div class="modal-content">
            <div class="modal-header">
                <h4 id="categoryModalTitle">Add Category</h4>
                <button type="button" class="modal-close" onclick="closeCategoryModal()">&times;</button>
            </div>
            <form id="categoryForm" onsubmit="submitCategoryForm(event)">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="slug" id="category_slug">
                    
                    <div class="form-group">
                        <label for="category_name">Category Name</label>
                        <input type="text" name="name" id="category_name" class="form-control" placeholder="e.g. Artificial Intelligence" required>
                    </div>

                    <div class="form-group">
                        <label for="category_description">Description</label>
                        <textarea name="description" id="category_description" class="form-control" rows="3" placeholder="Describe this service classification..." required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="category_icon">Icon Raw SVG markup</label>
                        <textarea name="icon" id="category_icon" class="form-control" rows="3" placeholder="&lt;svg ...&gt;...&lt;/svg&gt;" oninput="livePreviewSVG(this.value)" required></textarea>
                        <small style="color: var(--text-light-gray); font-size: 11px; margin-top: 4px; display: block;">Paste clean SVG code containing a viewBox attribute. Avoid custom CSS classes.</small>
                    </div>

                    <div class="form-group">
                        <label>Live Icon Preview</label>
                        <div id="svg-live-preview" style="background: rgba(0,0,0,0.2); padding: 12px; border-radius: 4px; border: 1px solid var(--border-light); display: inline-flex; align-items: center; justify-content: center; min-height: 48px; min-width: 48px; color: var(--primary-blue);">
                            <span style="color: var(--text-light-gray); font-size: 11px;">Paste SVG above to preview</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary-premium" onclick="closeCategoryModal()">Cancel</button>
                    <button type="submit" class="btn-primary-premium">Save Category</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    // Category Modal CRUD controls
    function openAddCategoryModal() {
        document.getElementById('categoryModalTitle').textContent = 'Add Category';
        document.getElementById('category_slug').value = '';
        document.getElementById('categoryForm').reset();
        document.getElementById('category_slug').readOnly = false;
        document.getElementById('svg-live-preview').innerHTML = '<span style="color: var(--text-light-gray); font-size: 11px;">Paste SVG above to preview</span>';
        document.getElementById('categoryModal').style.display = 'flex';
    }

    function openEditCategoryModal(slug, name, description, encodedIcon) {
        const icon = decodeURIComponent(encodedIcon);
        document.getElementById('categoryModalTitle').textContent = 'Edit Category';
        document.getElementById('category_slug').value = slug;
        document.getElementById('category_name').value = name;
        document.getElementById('category_description').value = description;
        document.getElementById('category_icon').value = icon;
        livePreviewSVG(icon);
        document.getElementById('categoryModal').style.display = 'flex';
    }

    function closeCategoryModal() {
        document.getElementById('categoryModal').style.display = 'none';
    }

    function livePreviewSVG(svgMarkup) {
        const preview = document.getElementById('svg-live-preview');
        if (svgMarkup.trim() === '') {
            preview.innerHTML = '<span style="color: var(--text-light-gray); font-size: 11px;">Paste SVG above to preview</span>';
        } else {
            preview.innerHTML = svgMarkup;
        }
    }

    function submitCategoryForm(e) {
        e.preventDefault();
        const form = document.getElementById('categoryForm');
        const formData = new FormData(form);
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch('/api/admin/case-studies/categories', {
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
                    window.location.reload();
                }, 1500);
            } else {
                showToast('Error: ' + data.message, 'error');
            }
        })
        .catch(err => {
            console.error(err);
            showToast('Failed to save category.', 'error');
        });
    }

    function deleteCategoryConfirm(slug) {
        showConfirmModal(
            'Delete Category',
            `Are you absolutely sure you want to delete the category "${slug}"?`,
            function() {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                
                fetch('/api/admin/case-studies/categories/' + slug, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        showToast('Error: ' + data.message, 'error');
                    }
                })
                .catch(err => {
                    console.error(err);
                    showToast('Failed to delete category.', 'error');
                });
            },
            'Delete',
            true,
            'WARNING: Doing so will permanently delete ALL case studies inside this category. This action cannot be undone.'
        );
    }
</script>
@endsection
