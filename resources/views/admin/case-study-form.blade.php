@extends('layouts.admin')

@section('title', isset($caseStudy) ? 'Edit Case Study' : 'Add Case Study')

@push('head')
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    <style>
        .admin-toggle-switch {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            user-select: none;
        }

        .admin-toggle-switch input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
            margin: 0;
            padding: 0;
            border: none;
            appearance: none;
            pointer-events: none;
        }

        .admin-toggle-slider {
            display: inline-block;
            position: relative;
            width: 44px;
            height: 24px;
            border-radius: 999px;
            background: #2d3748;
            border: 1px solid #4a5568;
            transition: all 0.2s ease;
        }

        .admin-toggle-slider::after {
            content: "";
            position: absolute;
            top: 3px;
            left: 3px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.25);
            transition: transform 0.2s ease;
        }

        .admin-toggle-switch input:checked + .admin-toggle-slider {
            background: var(--primary-blue);
            border-color: var(--primary-blue);
            box-shadow: 0 0 12px rgba(12, 183, 160, 0.3);
        }

        .admin-toggle-switch input:checked + .admin-toggle-slider::after {
            transform: translateX(20px);
        }

        .admin-toggle-status {
            min-width: 24px;
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
        }
    </style>
@endpush

@section('content')
    <div class="dashboard-header">
        <h1>{{ isset($caseStudy) ? 'Edit Case Study' : 'Add Case Study' }}</h1>
        <p>Fill out the fields below to update the case studies database</p>
    </div>

    <!-- FORM SECTION -->
    <div class="admin-card-section" style="max-width: 800px; margin: 0 auto;">
        <form id="caseStudyForm" onsubmit="submitCaseStudyForm(event)" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" id="cs_id" value="{{ $caseStudy['id'] ?? '' }}">
            
            <div class="form-group" style="margin-bottom: 20px;">
                <label for="cs_category_slug">Category</label>
                <!-- Custom Category Select Dropdown -->
                <div class="custom-select-wrapper" id="customCategorySelect">
                    <input type="hidden" name="category_slug" id="cs_category_slug" value="{{ $caseStudy['category_slug'] ?? '' }}">
                    <button type="button" class="custom-select-trigger" onclick="toggleCustomSelect(this)">
                        <span class="custom-select-label">Select Category</span>
                        <svg class="custom-select-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"></path>
                        </svg>
                    </button>
                    <div class="custom-select-options">
                        @if(!empty($categories))
                            @foreach($categories as $cat)
                                <div class="custom-select-option" data-value="{{ $cat['slug'] }}" onclick="selectCustomOption(this)">
                                    {{ $cat['name'] }}
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label for="cs_post_order">Post Order</label>
                <input type="number" name="post_order" id="cs_post_order" class="form-control" min="1" step="1" placeholder="1" value="{{ $caseStudy['post_order'] ?? '' }}">
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label for="cs_title">Project / Client Title</label>
                <input type="text" name="title" id="cs_title" class="form-control" placeholder="e.g. PropXpert – Simplifying Property Management" value="{{ $caseStudy['title'] ?? '' }}" required>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label for="cs_description">Project Summary Description</label>
                <textarea name="description" id="cs_description" class="form-control" rows="3" placeholder="Brief explanation of challenges, solutions, and operational outcomes..." required>{{ $caseStudy['description'] ?? '' }}</textarea>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label>Case Study Full Details</label>
                <!-- Quill Rich Text Editor -->
                <input type="hidden" name="full_details" id="cs_full_details_hidden">
                <div id="cs_full_details_editor" class="quill-editor-container"></div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div class="form-group">
                    <label for="cs_tags">Technology Tags (Comma Separated)</label>
                    <input type="text" name="tags" id="cs_tags" class="form-control" placeholder="e.g. Laravel, React, TailwindCSS, AWS" value="{{ isset($caseStudy['tags']) ? implode(', ', $caseStudy['tags']) : '' }}" required>
                </div>
                <div class="form-group">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <label for="cs_link" style="margin-bottom: 0;">Visit Live Website URL</label>
                        <label class="admin-toggle-switch" for="show_link_toggle">
                            <input type="checkbox" name="show_link" id="show_link_toggle" value="1" {{ !isset($caseStudy) || !array_key_exists('show_link', $caseStudy) || $caseStudy['show_link'] ? 'checked' : '' }} onchange="toggleLinkInput(this)">
                            <span class="admin-toggle-slider"></span>
                            <span class="admin-toggle-status" id="link_toggle_status">{{ !isset($caseStudy) || !array_key_exists('show_link', $caseStudy) || $caseStudy['show_link'] ? 'On' : 'Off' }}</span>
                        </label>
                    </div>
                    <input type="text" name="link" id="cs_link" class="form-control" placeholder="e.g. https://example.com" value="{{ $caseStudy['link'] ?? '' }}" style="transition: opacity 0.2s ease;">
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 24px;">
                <label for="cs_image">Project Image Thumbnail</label>
                <input type="file" name="image" id="cs_image" class="form-control" accept="image/*" 
                    onchange="previewImageLocal(this, 'cs_image_preview', 'cs_image_label')" style="padding: 10px;">
                <input type="hidden" name="image_url" id="cs_image_url" value="{{ $caseStudy['image_url'] ?? '' }}">
                <input type="hidden" name="remove_image" id="remove_cs_image" value="0">
                
                <div class="admin-img-preview-box" style="margin-top: 12px; display: flex; align-items: center; gap: 16px; background: rgba(255, 255, 255, 0.02); border: 1px solid var(--border-light); padding: 12px; border-radius: 6px; width: fit-content; max-width: 320px;">
                    <img id="cs_image_preview" src="{{ isset($caseStudy['image_url']) ? asset($caseStudy['image_url']) : 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=600&h=450&fit=crop' }}" class="admin-img-preview-img" style="width: 80px; height: 60px; object-fit: cover; border-radius: 4px;">
                    <div style="flex-grow: 1; min-width: 140px;">
                        <span id="cs_image_label" class="admin-img-preview-title" style="font-size: 12px; font-weight: 600; color: var(--text-gray);">{{ isset($caseStudy['image_url']) ? 'Current Image (Applied)' : 'Default Image (Applied)' }}</span>
                        <span class="admin-img-preview-subtitle" style="display: block; font-size: 10px; color: var(--text-light-gray); margin-top: 2px;">Image Preview</span>
                    </div>
                    <button type="button" class="btn-remove-image" id="btn_remove_cs_image" onclick="removeCSImageField('https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=600&h=450&fit=crop')" style="display: {{ empty($caseStudy['image_url']) ? 'none' : 'inline-flex' }};" title="Remove Image">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    </button>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 24px;">
                <label>Project Sub Images Gallery</label>
                <p style="font-size: 11px; color: var(--text-light-gray); margin-top: -4px; margin-bottom: 12px;">Add additional screenshots or detail images for the case study details page.</p>
                
                <div id="sub_images_container" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 16px; margin-bottom: 16px;">
                    <!-- Sub image slots will be generated by JS -->
                </div>
                
                <button type="button" class="btn-secondary-premium" onclick="addSubImageField()" style="display: inline-flex; align-items: center; gap: 8px; font-size: 12px; padding: 8px 16px; border: 1px solid var(--border-light); background: rgba(255, 255, 255, 0.03); color: var(--text-gray); border-radius: 4px; cursor: pointer;">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    Add Sub Image
                </button>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; padding-top: 20px; border-top: 1px solid var(--border-light);">
                <a href="{{ route('admin.case-studies.items') }}" class="btn-secondary-premium" style="text-decoration: none; padding: 10px 24px; border-radius: 6px; font-size: 13px; display: inline-flex; align-items: center; justify-content: center;">Cancel</a>
                <button type="submit" class="btn-primary-premium" style="padding: 10px 24px; border-radius: 6px; font-size: 13px;">Save Case Study</button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
    // ---- Sub Images Gallery Setup ----
    let subImages = {!! json_encode($caseStudy['sub_images'] ?? []) !!};
    let subImageSlots = [];

    // Populate existing sub images on load
    subImages.forEach((imgUrl, idx) => {
        subImageSlots.push({
            id: 'slot_' + idx + '_' + Date.now(),
            type: 'existing',
            url: imgUrl,
            file: null
        });
    });

    function renderSubImageSlots() {
        const container = document.getElementById('sub_images_container');
        if (!container) return;
        
        container.innerHTML = '';
        
        if (subImageSlots.length === 0) {
            container.innerHTML = '<div style="grid-column: 1/-1; font-size: 12px; color: var(--text-light-gray); font-style: italic; background: rgba(255,255,255,0.01); border: 1px dashed var(--border-light); padding: 16px; border-radius: 6px; text-align: center;">No sub-images added yet.</div>';
            return;
        }
        
        subImageSlots.forEach((slot, index) => {
            const slotDiv = document.createElement('div');
            slotDiv.className = 'admin-img-preview-box';
            slotDiv.style.cssText = 'display: flex; flex-direction: column; gap: 10px; background: rgba(255, 255, 255, 0.02); border: 1px solid var(--border-light); padding: 12px; border-radius: 6px; position: relative;';
            
            // Image Preview src
            let imgSrc = 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=600&h=450&fit=crop';
            if (slot.type === 'existing' || slot.type === 'changed') {
                imgSrc = slot.url;
            }
            if (slot.file) {
                imgSrc = URL.createObjectURL(slot.file);
            }
            
            const statusLabel = slot.type === 'existing' ? 'Current Image' : (slot.type === 'changed' ? 'Changed (Unsaved)' : 'New Image (Unsaved)');
            const labelColor = slot.type === 'existing' ? 'var(--text-gray)' : 'var(--primary-blue)';
            
            slotDiv.innerHTML = `
                <img src="${imgSrc}" style="width: 100%; height: 110px; object-fit: cover; border-radius: 4px; border: 1px solid rgba(255,255,255,0.05);">
                <div style="display: flex; flex-direction: column; flex-grow: 1; min-height: 48px; justify-content: space-between;">
                    <div>
                        <span style="font-size: 11px; font-weight: 600; color: ${labelColor};">${statusLabel}</span>
                        <span style="display: block; font-size: 9px; color: var(--text-light-gray); margin-top: 1px;">Sub Image Preview</span>
                    </div>
                    <div style="display: flex; gap: 8px; justify-content: flex-end; margin-top: 8px; border-top: 1px solid rgba(255,255,255,0.03); padding-top: 8px;">
                        <button type="button" class="btn-secondary-premium" onclick="triggerChangeSubImage('${slot.id}')" style="font-size: 10px; padding: 4px 8px; border-radius: 4px; min-height: unset; height: auto; border: 1px solid var(--border-light); background: rgba(255,255,255,0.02); color: var(--text-gray); cursor: pointer;">
                            Change
                        </button>
                        <button type="button" class="btn-remove-image" onclick="deleteSubImageSlot('${slot.id}')" style="display: inline-flex; width: 24px; height: 24px; align-items: center; justify-content: center; padding: 0;" title="Delete Sub Image">
                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
                    </div>
                </div>
                <input type="file" id="input_${slot.id}" accept="image/*" style="display: none;" onchange="handleSubImageFileChange('${slot.id}', this)">
            `;
            
            container.appendChild(slotDiv);
        });
    }

    function addSubImageField() {
        const uniqueId = 'slot_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
        const newSlot = {
            id: uniqueId,
            type: 'new',
            url: '',
            file: null
        };
        
        // Create a temporary file input
        const tempInput = document.createElement('input');
        tempInput.type = 'file';
        tempInput.accept = 'image/*';
        tempInput.onchange = function(e) {
            if (tempInput.files && tempInput.files[0]) {
                newSlot.file = tempInput.files[0];
                subImageSlots.push(newSlot);
                renderSubImageSlots();
            }
        };
        tempInput.click();
    }

    function triggerChangeSubImage(slotId) {
        const input = document.getElementById('input_' + slotId);
        if (input) {
            input.click();
        }
    }

    function handleSubImageFileChange(slotId, input) {
        if (input.files && input.files[0]) {
            const slot = subImageSlots.find(s => s.id === slotId);
            if (slot) {
                slot.file = input.files[0];
                if (slot.type === 'existing') {
                    slot.type = 'changed';
                }
                renderSubImageSlots();
            }
        }
    }

    function deleteSubImageSlot(slotId) {
        subImageSlots = subImageSlots.filter(s => s.id !== slotId);
        renderSubImageSlots();
    }

    // ---- Quill Rich Text Editor Setup ----
    const quill = new Quill('#cs_full_details_editor', {
        theme: 'snow',
        placeholder: 'Provide full breakdown, technical challenge details, implementation methodology, and exact results...',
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
    const existingContent = {!! json_encode($caseStudy['full_details'] ?? '') !!};
    if (existingContent) {
        quill.clipboard.dangerouslyPasteHTML(existingContent);
    }

    function toggleLinkInput(toggle) {
        const linkInput = document.getElementById('cs_link');
        const statusSpan = document.getElementById('link_toggle_status');
        if (toggle.checked) {
            linkInput.disabled = false;
            statusSpan.textContent = 'On';
            linkInput.style.opacity = '1';
            linkInput.style.pointerEvents = 'auto';
        } else {
            linkInput.disabled = true;
            statusSpan.textContent = 'Off';
            linkInput.style.opacity = '0.5';
            linkInput.style.pointerEvents = 'none';
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Render sub images
        renderSubImageSlots();

        // Pre-select category option inside custom dropdown component on load
        const initialVal = document.getElementById('cs_category_slug').value;
        const wrapper = document.getElementById('customCategorySelect');
        
        if (initialVal) {
            const option = wrapper.querySelector(`.custom-select-option[data-value="${initialVal}"]`);
            if (option) {
                selectCustomOption(option);
            }
        } else {
            const firstOption = wrapper.querySelector('.custom-select-option');
            if (firstOption) {
                selectCustomOption(firstOption);
            }
        }

        // Initialize toggle switch state
        const toggleBtn = document.getElementById('show_link_toggle');
        if (toggleBtn) {
            toggleLinkInput(toggleBtn);
        }
    });

    function previewImageLocal(input, previewId, labelId) {
        const preview = document.getElementById(previewId);
        const label = document.getElementById(labelId);
        const removeInput = document.getElementById('remove_cs_image');
        const removeBtn = document.getElementById('btn_remove_cs_image');
        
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
                preview.src = 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=600&h=450&fit=crop';
                if (label) {
                    label.textContent = 'Default Image (Applied)';
                    label.style.color = 'var(--text-gray)';
                }
                if (removeBtn) {
                    removeBtn.style.display = 'none';
                }
            } else {
                const currentVal = document.getElementById('cs_image_url').value;
                preview.src = currentVal || 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=600&h=450&fit=crop';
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

    function removeCSImageField(defaultSrc) {
        const fileInput = document.getElementById('cs_image');
        const removeInput = document.getElementById('remove_cs_image');
        
        if (removeInput) {
            removeInput.value = '1';
        }
        if (fileInput) {
            fileInput.value = '';
            previewImageLocal(fileInput, 'cs_image_preview', 'cs_image_label');
        }
    }

    function submitCaseStudyForm(e) {
        e.preventDefault();

        // Sync Quill HTML content into the hidden field before building FormData
        const htmlContent = quill.getSemanticHTML();
        document.getElementById('cs_full_details_hidden').value = htmlContent;

        const linkInput = document.getElementById('cs_link');
        const wasDisabled = linkInput.disabled;
        if (wasDisabled) {
            linkInput.disabled = false;
        }

        const form = document.getElementById('caseStudyForm');
        const formData = new FormData(form);

        // Append Sub Images configs and files
        const configs = [];
        subImageSlots.forEach((slot, index) => {
            const fileKey = 'sub_image_file_' + index;
            if (slot.type === 'existing') {
                configs.push({
                    type: 'existing',
                    url: slot.url
                });
            } else if (slot.type === 'changed') {
                configs.push({
                    type: 'changed',
                    url: slot.url,
                    file_key: fileKey
                });
                formData.append(fileKey, slot.file);
            } else if (slot.type === 'new') {
                configs.push({
                    type: 'new',
                    file_key: fileKey
                });
                formData.append(fileKey, slot.file);
            }
        });
        formData.append('sub_image_configs', JSON.stringify(configs));

        if (wasDisabled) {
            linkInput.disabled = true;
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Check if category slug is selected
        const categorySlug = document.getElementById('cs_category_slug').value;
        if (!categorySlug) {
            showToast('Please select a category.', 'error');
            return;
        }

        fetch('/api/admin/case-studies/items', {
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
                    window.location.href = '{{ route('admin.case-studies.items') }}';
                }, 1500);
            } else {
                showToast('Error: ' + data.message, 'error');
            }
        })
        .catch(err => {
            console.error(err);
            showToast('Failed to save case study.', 'error');
        });
    }

    // Custom select dropdown event handlers
    function toggleCustomSelect(trigger) {
        const wrapper = trigger.closest('.custom-select-wrapper');
        const isOpen = wrapper.classList.contains('open');
        
        document.querySelectorAll('.custom-select-wrapper').forEach(w => {
            if (w !== wrapper) w.classList.remove('open');
        });
        
        if (isOpen) {
            wrapper.classList.remove('open');
        } else {
            wrapper.classList.add('open');
        }
    }

    function selectCustomOption(option) {
        const wrapper = option.closest('.custom-select-wrapper');
        const trigger = wrapper.querySelector('.custom-select-trigger');
        const label = trigger.querySelector('.custom-select-label');
        const hiddenInput = wrapper.querySelector('input[type="hidden"]');
        
        const value = option.dataset.value;
        const text = option.textContent.trim();
        
        hiddenInput.value = value;
        label.textContent = text;
        
        wrapper.querySelectorAll('.custom-select-option').forEach(opt => {
            opt.classList.toggle('selected', opt === option);
        });
        
        wrapper.classList.remove('open');
        hiddenInput.dispatchEvent(new Event('change'));
    }

    // Close when clicking outside custom dropdowns
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.custom-select-wrapper')) {
            document.querySelectorAll('.custom-select-wrapper').forEach(w => {
                w.classList.remove('open');
            });
        }
    });
</script>
@endsection
