@extends('layouts.admin')

@section('title', 'Client Feedback Settings')

@section('styles')
<style>
    .feedback-visibility-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .feedback-visibility-row h3 {
        margin: 0;
        color: #ffffff;
        font-size: 16px;
        font-weight: 700;
    }

    .feedback-visibility-row p {
        margin: 6px 0 0;
        color: var(--text-light-gray);
        font-size: 13px;
        line-height: 1.5;
    }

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
        pointer-events: none;
    }

    .admin-toggle-slider {
        position: relative;
        width: 52px;
        height: 28px;
        border-radius: 999px;
        background: rgba(239, 68, 68, 0.16);
        border: 1px solid rgba(239, 68, 68, 0.35);
        transition: all 0.2s ease;
    }

    .admin-toggle-slider::after {
        content: "";
        position: absolute;
        top: 4px;
        left: 4px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #ffffff;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
        transition: transform 0.2s ease;
    }

    .admin-toggle-switch input:checked + .admin-toggle-slider {
        background: rgba(12, 183, 160, 0.22);
        border-color: rgba(12, 183, 160, 0.55);
        box-shadow: 0 0 18px rgba(12, 183, 160, 0.16);
    }

    .admin-toggle-switch input:checked + .admin-toggle-slider::after {
        transform: translateX(24px);
    }

    .admin-toggle-status {
        min-width: 24px;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
    }

    @media (max-width: 640px) {
        .feedback-visibility-row {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endsection

@section('content')
    <div class="dashboard-header">
        <h1>Client Feedback Settings</h1>
        <p>Customize the feedback cards displayed on the public case studies page</p>
    </div>

    <div class="admin-card-section">
        <div class="feedback-visibility-row">
            <div>
                <h3>Client Feedback Section</h3>
                <p>Show or hide the full client feedback section on the public case studies page.</p>
            </div>
            <label class="admin-toggle-switch" for="show_testimonials_toggle">
                <input type="checkbox" id="show_testimonials_toggle" onchange="saveFeedbackVisibility(this)" {{ $showTestimonials ? 'checked' : '' }}>
                <span class="admin-toggle-slider"></span>
                <span class="admin-toggle-status" id="feedback_visibility_status">{{ $showTestimonials ? 'On' : 'Off' }}</span>
            </label>
        </div>
    </div>

    <div class="admin-card-section">
        <div class="section-title-bar">
            <h3>Client Feedback</h3>
            <button type="button" class="tab-btn active" onclick="openAddFeedbackModal()" style="font-size: 12px; padding: 6px 12px; border-radius: 4px;">
                + Add Feedback
            </button>
        </div>

        <div style="overflow-x: auto;">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th style="width: 80px;">Avatar</th>
                        <th style="width: 180px;">Client</th>
                        <th>Feedback</th>
                        <th style="width: 90px;">Rating</th>
                        <th style="width: 150px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if(!empty($testimonials))
                        @foreach($testimonials as $feedback)
                            <tr>
                                <td>
                                    <img src="{{ asset($feedback['avatar_url'] ?: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop&crop=face') }}" alt="{{ $feedback['name'] ?? 'Client' }}" style="width: 46px; height: 46px; border-radius: 50%; object-fit: cover; border: 1px solid var(--border-light);">
                                </td>
                                <td>
                                    <div style="font-weight: 700; color: #ffffff;">{{ $feedback['name'] }}</div>
                                    <div style="font-size: 12px; color: var(--text-light-gray); margin-top: 4px;">{{ $feedback['role'] }}</div>
                                </td>
                                <td style="font-size: 12px; line-height: 1.5;">{{ Str::limit($feedback['quote'], 150) }}</td>
                                <td style="color: #ff9f00; letter-spacing: 1px;">{{ str_repeat('★', (int)($feedback['rating'] ?? 5)) }}</td>
                                <td style="text-align: right;">
                                    <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                        <button type="button" class="btn-action-premium btn-edit-premium" onclick="openEditFeedbackModal('{{ $feedback['id'] }}')">
                                            <svg class="btn-icon" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                            Edit
                                        </button>
                                        <button type="button" class="btn-action-premium btn-delete-premium" onclick="deleteFeedbackConfirm('{{ $feedback['id'] }}')">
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
                                No client feedback found. Click "+ Add Feedback" to create one.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <div class="custom-modal" id="feedbackModal">
        <div class="modal-content">
            <div class="modal-header">
                <h4 id="feedbackModalTitle">Add Feedback</h4>
                <button type="button" class="modal-close" onclick="closeFeedbackModal()">&times;</button>
            </div>
            <form id="feedbackForm" onsubmit="submitFeedbackForm(event)" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="id" id="feedback_id">
                    <input type="hidden" name="avatar_url" id="feedback_avatar_url">
                    <input type="hidden" name="remove_avatar" id="remove_feedback_avatar" value="0">

                    <div class="form-group">
                        <label for="feedback_name">Client Name</label>
                        <input type="text" name="name" id="feedback_name" class="form-control" placeholder="e.g. Sarah Jenkins" required>
                    </div>

                    <div class="form-group">
                        <label for="feedback_role">Role / Company</label>
                        <input type="text" name="role" id="feedback_role" class="form-control" placeholder="e.g. CTO, PropXpert" required>
                    </div>

                    <div class="form-group">
                        <label for="feedback_quote">Feedback Quote</label>
                        <textarea name="quote" id="feedback_quote" class="form-control" rows="4" placeholder="Write the testimonial text without surrounding quotes..." required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="feedback_rating">Rating</label>
                        <div class="custom-select-wrapper" id="feedbackRatingSelect">
                            <input type="hidden" name="rating" id="feedback_rating" value="5">
                            <button type="button" class="custom-select-trigger" onclick="toggleFeedbackSelect(this)">
                                <span class="custom-select-label">5 Stars</span>
                                <svg class="custom-select-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"></path>
                                </svg>
                            </button>
                            <div class="custom-select-options">
                                <div class="custom-select-option selected" data-value="5" onclick="selectFeedbackRating(this)">5 Stars</div>
                                <div class="custom-select-option" data-value="4" onclick="selectFeedbackRating(this)">4 Stars</div>
                                <div class="custom-select-option" data-value="3" onclick="selectFeedbackRating(this)">3 Stars</div>
                                <div class="custom-select-option" data-value="2" onclick="selectFeedbackRating(this)">2 Stars</div>
                                <div class="custom-select-option" data-value="1" onclick="selectFeedbackRating(this)">1 Star</div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="feedback_avatar">Client Avatar</label>
                        <input type="file" name="avatar" id="feedback_avatar" class="form-control" accept="image/*" onchange="previewFeedbackAvatar(this)" style="padding: 10px;">
                        <div class="admin-img-preview-box" style="margin-top: 12px; display: flex; align-items: center; gap: 16px; background: rgba(255, 255, 255, 0.02); border: 1px solid var(--border-light); padding: 12px; border-radius: 6px; width: fit-content; max-width: 320px;">
                            <img id="feedback_avatar_preview" src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop&crop=face" class="admin-img-preview-img" style="width: 58px; height: 58px; object-fit: cover; border-radius: 50%;">
                            <div style="flex-grow: 1; min-width: 140px;">
                                <span id="feedback_avatar_label" class="admin-img-preview-title" style="font-size: 12px; font-weight: 600; color: var(--text-gray);">Default Avatar (Applied)</span>
                                <span class="admin-img-preview-subtitle" style="display: block; font-size: 10px; color: var(--text-light-gray); margin-top: 2px;">Image Preview</span>
                            </div>
                            <button type="button" class="btn-remove-image" id="btn_remove_feedback_avatar" onclick="removeFeedbackAvatar()" style="display: none;" title="Remove Avatar">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary-premium" onclick="closeFeedbackModal()">Cancel</button>
                    <button type="submit" class="btn-primary-premium">Save Feedback</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    const feedbackItems = @json($testimonials);
    const defaultAvatar = 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop&crop=face';

    function saveFeedbackVisibility(toggle) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const statusLabel = document.getElementById('feedback_visibility_status');
        const originalValue = !toggle.checked;

        toggle.disabled = true;
        statusLabel.textContent = toggle.checked ? 'On' : 'Off';

        fetch('/api/admin/case-studies/feedback/settings', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                show_testimonials: toggle.checked
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
            } else {
                toggle.checked = originalValue;
                statusLabel.textContent = originalValue ? 'On' : 'Off';
                showToast('Error: ' + data.message, 'error');
            }
        })
        .catch(err => {
            console.error(err);
            toggle.checked = originalValue;
            statusLabel.textContent = originalValue ? 'On' : 'Off';
            showToast('Failed to update client feedback visibility.', 'error');
        })
        .finally(() => {
            toggle.disabled = false;
        });
    }

    function openAddFeedbackModal() {
        document.getElementById('feedbackModalTitle').textContent = 'Add Feedback';
        document.getElementById('feedbackForm').reset();
        document.getElementById('feedback_id').value = '';
        document.getElementById('feedback_avatar_url').value = '';
        document.getElementById('remove_feedback_avatar').value = '0';
        setFeedbackRatingValue('5');
        setFeedbackAvatarPreview(defaultAvatar, 'Default Avatar (Applied)', false);
        document.getElementById('feedbackModal').style.display = 'flex';
    }

    function openEditFeedbackModal(id) {
        const feedback = feedbackItems.find(item => item.id === id);
        if (!feedback) return;

        document.getElementById('feedbackModalTitle').textContent = 'Edit Feedback';
        document.getElementById('feedback_id').value = feedback.id;
        document.getElementById('feedback_name').value = feedback.name || '';
        document.getElementById('feedback_role').value = feedback.role || '';
        document.getElementById('feedback_quote').value = feedback.quote || '';
        setFeedbackRatingValue(String(feedback.rating || 5));
        document.getElementById('feedback_avatar').value = '';
        document.getElementById('feedback_avatar_url').value = feedback.avatar_url || '';
        document.getElementById('remove_feedback_avatar').value = '0';
        setFeedbackAvatarPreview(feedback.avatar_url || defaultAvatar, feedback.avatar_url ? 'Current Avatar (Applied)' : 'Default Avatar (Applied)', !!feedback.avatar_url);
        document.getElementById('feedbackModal').style.display = 'flex';
    }

    function closeFeedbackModal() {
        document.getElementById('feedbackModal').style.display = 'none';
    }

    function toggleFeedbackSelect(trigger) {
        const wrapper = trigger.closest('.custom-select-wrapper');
        const isOpen = wrapper.classList.contains('open');

        document.querySelectorAll('.custom-select-wrapper').forEach(item => {
            if (item !== wrapper) {
                item.classList.remove('open');
            }
        });

        wrapper.classList.toggle('open', !isOpen);
    }

    function selectFeedbackRating(option) {
        const wrapper = option.closest('.custom-select-wrapper');
        const value = option.dataset.value;
        const text = option.textContent.trim();

        wrapper.querySelector('#feedback_rating').value = value;
        wrapper.querySelector('.custom-select-label').textContent = text;
        wrapper.querySelectorAll('.custom-select-option').forEach(item => {
            item.classList.toggle('selected', item === option);
        });
        wrapper.classList.remove('open');
    }

    function setFeedbackRatingValue(value) {
        const wrapper = document.getElementById('feedbackRatingSelect');
        const option = wrapper.querySelector(`.custom-select-option[data-value="${value}"]`);
        if (option) {
            selectFeedbackRating(option);
        }
    }

    function setFeedbackAvatarPreview(src, label, showRemove) {
        document.getElementById('feedback_avatar_preview').src = src;
        document.getElementById('feedback_avatar_label').textContent = label;
        document.getElementById('feedback_avatar_label').style.color = label.includes('New') ? 'var(--primary-blue)' : 'var(--text-gray)';
        document.getElementById('btn_remove_feedback_avatar').style.display = showRemove ? 'inline-flex' : 'none';
    }

    function previewFeedbackAvatar(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('remove_feedback_avatar').value = '0';
                setFeedbackAvatarPreview(e.target.result, 'New Avatar (Not Saved)', true);
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removeFeedbackAvatar() {
        document.getElementById('feedback_avatar').value = '';
        document.getElementById('remove_feedback_avatar').value = '1';
        setFeedbackAvatarPreview(defaultAvatar, 'Default Avatar (Applied)', false);
    }

    function submitFeedbackForm(e) {
        e.preventDefault();
        const form = document.getElementById('feedbackForm');
        const formData = new FormData(form);
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch('/api/admin/case-studies/feedback', {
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
            showToast('Failed to save client feedback.', 'error');
        });
    }

    function deleteFeedbackConfirm(id) {
        showConfirmModal(
            'Delete Client Feedback',
            'Are you sure you want to delete this client feedback card?',
            function() {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                fetch('/api/admin/case-studies/feedback/' + id, {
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
                    showToast('Failed to delete client feedback.', 'error');
                });
            },
            'Delete',
            true,
            'WARNING: This action cannot be undone.'
        );
    }

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.custom-select-wrapper')) {
            document.querySelectorAll('.custom-select-wrapper').forEach(wrapper => {
                wrapper.classList.remove('open');
            });
        }
    });
</script>
@endsection
