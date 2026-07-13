@extends('layouts.admin')

@section('title', 'Job Applications')

@section('content')
    <div class="dashboard-header">
        <h1>Job Applications</h1>
        <p>Review submitted candidate resumes, cover letters, and application statuses</p>
    </div>

    <div class="customizer-card">
        <div class="customizer-card-header">
            <h3>Candidate Submissions</h3>
        </div>
        
        <!-- Filter dropdown -->
        <div class="form-group" style="margin-bottom: 24px;">
            <label for="filter-position" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">Filter by Target Position</label>
            <select id="filter-position" onchange="filterApplications(this.value)" style="width: 100%; padding: 12px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-size: 14px; height: 46px; cursor: pointer;">
                <option value="all">All Positions</option>
                @if(!empty($settings['jobs']) && is_array($settings['jobs']))
                    @foreach($settings['jobs'] as $job)
                        <option value="{{ $job['role'] ?? '' }}">{{ $job['title'] ?? '' }}</option>
                    @endforeach
                @endif
                <option value="other">Other / General Application</option>
            </select>
        </div>

        <!-- Bulk Action Controls -->
        @if(!empty($applications) && count($applications) > 0)
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; padding: 14px 20px; border-radius: var(--radius-sm); background: rgba(255,255,255,0.02); border: 1px solid var(--border-light);">
                <label style="display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; color: var(--text-gray); cursor: pointer; user-select: none;">
                    <input type="checkbox" id="select-all-apps" onchange="toggleSelectAll(this.checked)" style="cursor: pointer; width: 16px; height: 16px; border-radius: 4px; border: 1px solid var(--border-light); background: var(--bg-page);">
                    Select All Visible
                </label>
                <button type="button" id="btn-bulk-delete" onclick="bulkDeleteSelected()" disabled style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: var(--danger-color); font-size: 12px; font-weight: 700; padding: 8px 16px; border-radius: 4px; cursor: not-allowed; opacity: 0.5; transition: all var(--transition); display: inline-flex; align-items: center; gap: 6px;">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                    Delete Selected (<span id="selected-count">0</span>)
                </button>
            </div>
        @endif

        <div id="applications-list" style="display: flex; flex-direction: column; gap: 20px;">
            @if(!empty($applications) && count($applications) > 0)
                @foreach($applications as $app)
                    <div class="app-card" data-role="{{ $app['role'] ?? '' }}" data-id="{{ $app['id'] }}" style="border: 1px solid var(--border-light); padding: 24px; padding-left: 56px; border-radius: 8px; background: rgba(255,255,255,0.01); position: relative; transition: all var(--transition);">
                        <!-- Checkbox selector -->
                        <div style="position: absolute; top: 28px; left: 20px; z-index: 10;">
                            <input type="checkbox" class="app-selector" data-id="{{ $app['id'] }}" onchange="updateSelectedCount()" style="cursor: pointer; width: 18px; height: 18px; border-radius: 4px; border: 1px solid var(--border-light); background: var(--bg-page);">
                        </div>
                        <!-- Action controls -->
                        <div style="position: absolute; top: 24px; right: 24px; display: flex; align-items: center; gap: 12px; z-index: 10;">
                            <!-- Status Selector -->
                            <select onchange="updateAppStatus({{ $app['id'] }}, this.value)" style="padding: 6px 12px; border-radius: 4px; border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); font-size: 12px; outline: none; height: 32px; cursor: pointer; font-weight: 500;">
                                <option value="New" {{ ($app['status'] ?? '') == 'New' ? 'selected' : '' }}>New</option>
                                <option value="Reviewed" {{ ($app['status'] ?? '') == 'Reviewed' ? 'selected' : '' }}>Reviewed</option>
                                <option value="Rejected" {{ ($app['status'] ?? '') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                            
                            <!-- Delete Button -->
                            <button type="button" onclick="deleteApp({{ $app['id'] }})" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: var(--danger-color); font-size: 11px; font-weight: 600; padding: 0 16px; border-radius: 4px; cursor: pointer; transition: all var(--transition); height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                                Delete
                            </button>
                        </div>

                        <!-- Card Content -->
                        <h4 style="margin: 0 0 8px; color: var(--primary-blue); font-size: 18px; font-weight: 700;">#{{ $loop->iteration }} - {{ $app['name'] }}</h4>
                        <div style="font-size: 13px; color: var(--text-gray); margin-bottom: 16px; display: flex; flex-wrap: wrap; gap: 24px; border-bottom: 1px solid var(--border-light); padding-bottom: 12px;">
                            <span style="display: inline-flex; align-items: center; gap: 6px;">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
                                <a href="mailto:{{ $app['email'] }}" style="color: var(--primary-blue); text-decoration: none;">{{ $app['email'] }}</a>
                            </span>
                            <span style="display: inline-flex; align-items: center; gap: 6px;">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 .621-.504 1.125-1.125 1.125h-14.25A1.125 1.125 0 013.75 18.4V14.15m16.5 0c0-1.242-1.008-2.25-2.25-2.25H6c-1.242 0-2.25 1.008-2.25 2.25m16.5 0v-4.25c0-.621-.504-1.125-1.125-1.125h-14.25A1.125 1.125 0 003.75 9.75V14.15m16.5 0a2.25 2.25 0 00-2.25-2.25H6a2.25 2.25 0 00-2.25 2.25M12 3v13.5m0-13.5L8.25 6.75M12 3l3.75 3.75" /></svg>
                                Applied For: <strong style="color: var(--text-dark);">{{ $app['role_label'] ?? $app['role'] }}</strong>
                            </span>
                            <span style="display: inline-flex; align-items: center; gap: 6px;">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                                Date: {{ $app['created_at'] }}
                            </span>
                        </div>
                        
                        <div style="margin-bottom: 16px; font-size: 13px; color: var(--text-dark);">
                            <strong style="display: block; margin-bottom: 6px; font-size: 12px; font-weight: 600; color: var(--text-gray); text-transform: uppercase;">Portfolio / Resume / GitHub Link:</strong>
                            <a href="{{ $app['portfolio'] }}" target="_blank" style="color: var(--primary-blue); word-break: break-all; font-weight: 500; text-decoration: underline; display: inline-flex; align-items: center; gap: 6px;">
                                {{ $app['portfolio'] }}
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" /></svg>
                            </a>
                        </div>
                        
                        <div style="font-size: 13px; color: var(--text-dark);">
                            <strong style="display: block; margin-bottom: 6px; font-size: 12px; font-weight: 600; color: var(--text-gray); text-transform: uppercase;">Cover Letter / Message:</strong>
                            <p style="margin: 0; background: rgba(0,0,0,0.15); padding: 16px; border-radius: 6px; white-space: pre-wrap; line-height: 1.6; color: var(--text-light-gray); font-family: inherit;">{{ $app['message'] }}</p>
                        </div>
                    </div>
                @endforeach
            @else
                <p id="no-apps-msg" style="text-align: center; color: var(--text-gray); padding: 40px;">No applications found.</p>
            @endif
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function filterApplications(role) {
            const cards = document.querySelectorAll('.app-card');
            let visibleCount = 0;
            
            // Reset bulk selector states on filtering
            const selectAllCheck = document.getElementById('select-all-apps');
            if (selectAllCheck) selectAllCheck.checked = false;
            document.querySelectorAll('.app-selector').forEach(cb => cb.checked = false);
            updateSelectedCount();

            cards.forEach(card => {
                const cardRole = card.getAttribute('data-role');
                if (role === 'all' || cardRole === role) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            let msg = document.getElementById('no-apps-msg');
            if (visibleCount === 0) {
                if (!msg) {
                    msg = document.createElement('p');
                    msg.id = 'no-apps-msg';
                    msg.style.textAlign = 'center';
                    msg.style.color = 'var(--text-gray)';
                    msg.style.padding = '40px';
                    msg.textContent = 'No applications found for this position.';
                    document.getElementById('applications-list').appendChild(msg);
                } else {
                    msg.textContent = 'No applications found for this position.';
                    msg.style.display = 'block';
                }
            } else {
                if (msg) {
                    msg.style.display = 'none';
                }
            }
        }

        function toggleSelectAll(checked) {
            const visibleSelectors = document.querySelectorAll('.app-card[style*="display: block"] .app-selector, .app-card:not([style*="display: none"]) .app-selector');
            visibleSelectors.forEach(cb => {
                cb.checked = checked;
            });
            updateSelectedCount();
        }

        function updateSelectedCount() {
            const checkedSelectors = document.querySelectorAll('.app-selector:checked');
            const count = checkedSelectors.length;
            
            const countEl = document.getElementById('selected-count');
            if (countEl) countEl.textContent = count;
            
            const btnBulkDelete = document.getElementById('btn-bulk-delete');
            if (btnBulkDelete) {
                if (count > 0) {
                    btnBulkDelete.disabled = false;
                    btnBulkDelete.style.cursor = 'pointer';
                    btnBulkDelete.style.opacity = '1';
                } else {
                    btnBulkDelete.disabled = true;
                    btnBulkDelete.style.cursor = 'not-allowed';
                    btnBulkDelete.style.opacity = '0.5';
                }
            }
            
            // Sync select-all checkbox state
            const selectAllCheck = document.getElementById('select-all-apps');
            if (selectAllCheck) {
                const visibleSelectors = document.querySelectorAll('.app-card[style*="display: block"] .app-selector, .app-card:not([style*="display: none"]) .app-selector');
                if (visibleSelectors.length > 0 && checkedSelectors.length === visibleSelectors.length) {
                    selectAllCheck.checked = true;
                } else {
                    selectAllCheck.checked = false;
                }
            }
        }

        function bulkDeleteSelected() {
            const checkedSelectors = document.querySelectorAll('.app-selector:checked');
            const ids = Array.from(checkedSelectors).map(cb => parseInt(cb.getAttribute('data-id')));
            
            if (ids.length === 0) return;
            
            showConfirmModal(
                'Bulk Delete Applications',
                `Are you sure you want to delete the ${ids.length} selected job applications? This action cannot be undone.`,
                function() {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    fetch('/api/submissions/career/bulk-delete', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ ids: ids })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            showToast(data.message, 'success');
                            ids.forEach(id => {
                                const card = document.querySelector(`.app-card[data-id="${id}"]`);
                                if (card) card.remove();
                            });
                            
                            const selectAllCheck = document.getElementById('select-all-apps');
                            if (selectAllCheck) selectAllCheck.checked = false;
                            updateSelectedCount();
                            
                            const cardsLeft = document.querySelectorAll('.app-card');
                            if (cardsLeft.length === 0) {
                                location.reload();
                            }
                        } else {
                            showToast('Error: ' + data.message, 'error');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        showToast('Failed to perform bulk delete', 'error');
                    });
                }
            );
        }

        function updateAppStatus(id, newStatus) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            fetch(`/api/submissions/career/${id}/status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ status: newStatus })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                } else {
                    showToast('Error: ' + data.message, 'error');
                }
            })
            .catch(err => {
                console.error(err);
                showToast('Failed to update status', 'error');
            });
        }

        function deleteApp(id) {
            showConfirmModal(
                'Delete Job Application',
                'Are you sure you want to delete this job application? This action cannot be undone.',
                function() {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    fetch(`/api/submissions/career/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            showToast(data.message, 'success');
                            const card = document.querySelector(`.app-card[data-id="${id}"]`);
                            if (card) {
                                card.remove();
                            }
                            const cardsLeft = document.querySelectorAll('.app-card');
                            if (cardsLeft.length === 0) {
                                filterApplications('all');
                            }
                        } else {
                            showToast('Error: ' + data.message, 'error');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        showToast('Failed to delete application', 'error');
                    });
                }
            );
        }
    </script>
@endsection
