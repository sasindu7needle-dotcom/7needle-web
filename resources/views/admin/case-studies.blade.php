@extends('layouts.admin')

@section('title', 'Case Studies Settings')

@section('content')
    <div class="dashboard-header">
        <h1>Case Studies Settings</h1>
        <p>Configure dynamic client project success stories, metrics, tags, and category groupings</p>
    </div>

    <!-- PANEL: CASE STUDIES MANAGEMENT -->
    <div class="admin-card-section">
        <div class="section-title-bar">
            <h3>Case Studies Database</h3>
            <a href="{{ route('admin.case-studies.items.create') }}" class="tab-btn active" style="font-size: 12px; padding: 8px 16px; border-radius: 4px; text-decoration: none; display: inline-flex; align-items: center;">
                + Add Case Study
            </a>
        </div>

        @if(!empty($categories))
            <!-- Dynamic tabs based on categories -->
            <div class="cs-tabs">
                <button type="button" class="cs-tab-btn active" data-target-cat="all" onclick="switchCSTab(this, 'all')">
                    All
                </button>
                @foreach($categories as $cat)
                    <button type="button" class="cs-tab-btn"
                        data-target-cat="{{ $cat['slug'] }}" onclick="switchCSTab(this, '{{ $cat['slug'] }}')">
                        {{ $cat['name'] }}
                    </button>
                @endforeach
            </div>

            <!-- Case study listings filtered and paginated by tab -->
            <div class="cs-grid-list" id="adminCaseStudyList">
                @if(!empty($caseStudies))
                    @foreach($caseStudies as $cs)
                        <div class="cs-item-row" id="cs-row-{{ $cs['id'] }}" data-category="{{ $cs['category_slug'] }}">
                            <img src="{{ asset($cs['image_url'] ?: 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=600&h=450&fit=crop') }}" class="cs-item-thumb" alt="thumbnail">
                            <div class="cs-item-info">
                                <h4 class="cs-item-title">
                                    <span style="display: inline-flex; align-items: center; justify-content: center; min-width: 34px; height: 22px; margin-right: 8px; border-radius: 4px; background: rgba(12, 183, 160, 0.12); border: 1px solid rgba(12, 183, 160, 0.28); color: var(--primary-blue); font-size: 11px; font-weight: 800;">
                                        #{{ $cs['post_order'] ?? '-' }}
                                    </span>
                                    {{ $cs['title'] }}
                                </h4>
                                <div class="cs-item-meta">
                                    <span>Live Link: <code style="font-size: 11px;">{{ !empty($cs['link']) ? $cs['link'] : 'None' }}</code></span>
                                </div>
                                <div style="margin-top: 8px; display: flex; flex-wrap: wrap; gap: 4px;">
                                    @if(!empty($cs['tags']))
                                        @foreach($cs['tags'] as $tag)
                                            <span class="cs-tag-pill">{{ $tag }}</span>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                            <div style="display: flex; gap: 8px;">
                                <a href="{{ route('admin.case-studies.items.edit', $cs['id']) }}" class="btn-action-premium btn-edit-premium" style="text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                                    <svg class="btn-icon" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                    Edit
                                </a>
                                <button type="button" class="btn-action-premium btn-delete-premium" onclick="deleteCaseStudyConfirm('{{ $cs['id'] }}')">
                                    <svg class="btn-icon" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                    Delete
                                </button>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
            <div id="adminCaseStudyEmpty" style="display: none; padding: 40px; text-align: center; color: var(--text-light-gray); border: 1px dashed var(--border-light); border-radius: 6px;">
                No case studies found for this tab. Click "+ Add Case Study" to add one.
            </div>
            <div class="cs-pagination" id="adminCaseStudyPagination" style="margin-top: 24px; display: none; justify-content: center; align-items: center; gap: 10px;"></div>
        @else
            <div style="padding: 40px; text-align: center; color: var(--text-light-gray); border: 1px dashed var(--border-light); border-radius: 6px;">
                Please create at least one category before adding case studies.
            </div>
        @endif
    </div>
@endsection

@section('scripts')
<script>
    let activeCategory = 'all';
    let currentAdminCaseStudyPage = 1;
    const adminCaseStudiesPerPage = 6;
    const adminCaseStudyRows = Array.from(document.querySelectorAll('#adminCaseStudyList .cs-item-row'));
    const adminCaseStudyPagination = document.getElementById('adminCaseStudyPagination');
    const adminCaseStudyEmpty = document.getElementById('adminCaseStudyEmpty');

    // Switch Case Study tab list
    function switchCSTab(btn, catSlug) {
        document.querySelectorAll('.cs-tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        activeCategory = catSlug;
        currentAdminCaseStudyPage = 1;
        renderAdminCaseStudiesPage();
    }

    function getFilteredAdminCaseStudyRows() {
        return adminCaseStudyRows.filter(row => {
            return activeCategory === 'all' || row.dataset.category === activeCategory;
        });
    }

    function renderAdminCaseStudiesPage() {
        const filteredRows = getFilteredAdminCaseStudyRows();
        const totalPages = Math.max(1, Math.ceil(filteredRows.length / adminCaseStudiesPerPage));

        if (currentAdminCaseStudyPage > totalPages) {
            currentAdminCaseStudyPage = totalPages;
        }

        const startIndex = (currentAdminCaseStudyPage - 1) * adminCaseStudiesPerPage;
        const endIndex = startIndex + adminCaseStudiesPerPage;

        adminCaseStudyRows.forEach(row => {
            row.style.display = 'none';
        });

        filteredRows.forEach((row, index) => {
            row.style.display = index >= startIndex && index < endIndex ? 'flex' : 'none';
        });

        if (adminCaseStudyEmpty) {
            adminCaseStudyEmpty.style.display = filteredRows.length === 0 ? 'block' : 'none';
        }

        renderAdminCaseStudyPagination(filteredRows.length);
    }

    function renderAdminCaseStudyPagination(totalItems) {
        if (!adminCaseStudyPagination) return;

        const totalPages = Math.ceil(totalItems / adminCaseStudiesPerPage);
        adminCaseStudyPagination.innerHTML = '';

        if (totalPages <= 1) {
            adminCaseStudyPagination.style.display = 'none';
            return;
        }

        adminCaseStudyPagination.style.display = 'flex';

        const prevBtn = document.createElement('button');
        prevBtn.type = 'button';
        prevBtn.className = `cs-pagination-btn ${currentAdminCaseStudyPage === 1 ? 'disabled' : ''}`;
        prevBtn.innerHTML = '&larr; Prev';
        prevBtn.disabled = currentAdminCaseStudyPage === 1;
        prevBtn.addEventListener('click', () => {
            if (currentAdminCaseStudyPage > 1) {
                currentAdminCaseStudyPage -= 1;
                renderAdminCaseStudiesPage();
            }
        });
        adminCaseStudyPagination.appendChild(prevBtn);

        for (let page = 1; page <= totalPages; page++) {
            const pageBtn = document.createElement('button');
            pageBtn.type = 'button';
            pageBtn.className = `cs-pagination-btn ${currentAdminCaseStudyPage === page ? 'active' : ''}`;
            pageBtn.textContent = page;
            pageBtn.addEventListener('click', () => {
                currentAdminCaseStudyPage = page;
                renderAdminCaseStudiesPage();
            });
            adminCaseStudyPagination.appendChild(pageBtn);
        }

        const nextBtn = document.createElement('button');
        nextBtn.type = 'button';
        nextBtn.className = `cs-pagination-btn ${currentAdminCaseStudyPage === totalPages ? 'disabled' : ''}`;
        nextBtn.innerHTML = 'Next &rarr;';
        nextBtn.disabled = currentAdminCaseStudyPage === totalPages;
        nextBtn.addEventListener('click', () => {
            if (currentAdminCaseStudyPage < totalPages) {
                currentAdminCaseStudyPage += 1;
                renderAdminCaseStudiesPage();
            }
        });
        adminCaseStudyPagination.appendChild(nextBtn);
    }

    function deleteCaseStudyConfirm(id) {
        showConfirmModal(
            'Delete Case Study',
            'Are you sure you want to delete this case study?',
            function() {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                
                fetch('/api/admin/case-studies/items/' + id, {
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
                    showToast('Failed to delete case study.', 'error');
                });
            },
            'Delete',
            true,
            'WARNING: This action cannot be undone.'
        );
    }

    renderAdminCaseStudiesPage();
</script>
@endsection
