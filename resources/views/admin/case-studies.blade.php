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
                @foreach($categories as $index => $cat)
                    <button type="button" class="cs-tab-btn {{ $index === 0 ? 'active' : '' }}" 
                        data-target-cat="{{ $cat['slug'] }}" onclick="switchCSTab(this, '{{ $cat['slug'] }}')">
                        {{ $cat['name'] }}
                    </button>
                @endforeach
            </div>

            <!-- Case study listings grouped by category -->
            @foreach($categories as $index => $cat)
                <div class="cs-category-list-wrapper" id="cs-list-{{ $cat['slug'] }}" style="{{ $index === 0 ? '' : 'display: none;' }}">
                    @php
                        $matchedCS = array_filter($caseStudies, function($cs) use ($cat) {
                            return $cs['category_slug'] === $cat['slug'];
                        });
                    @endphp
                    
                    <div class="cs-grid-list">
                        @if(count($matchedCS) > 0)
                            @foreach($matchedCS as $cs)
                                <div class="cs-item-row" id="cs-row-{{ $cs['id'] }}">
                                    <img src="{{ $cs['image_url'] }}" class="cs-item-thumb" alt="thumbnail">
                                    <div class="cs-item-info">
                                        <h4 class="cs-item-title">{{ $cs['title'] }}</h4>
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
                        @else
                            <div style="padding: 40px; text-align: center; color: var(--text-light-gray); border: 1px dashed var(--border-light); border-radius: 6px;">
                                No case studies added to this category yet. Click "+ Add Case Study" to add one.
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        @else
            <div style="padding: 40px; text-align: center; color: var(--text-light-gray); border: 1px dashed var(--border-light); border-radius: 6px;">
                Please create at least one category before adding case studies.
            </div>
        @endif
    </div>
@endsection

@section('scripts')
<script>
    let activeCategory = '{{ !empty($categories) ? $categories[0]['slug'] : '' }}';

    // Switch Case Study tab list
    function switchCSTab(btn, catSlug) {
        document.querySelectorAll('.cs-tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        document.querySelectorAll('.cs-category-list-wrapper').forEach(wrapper => {
            wrapper.style.display = 'none';
        });

        const target = document.getElementById('cs-list-' + catSlug);
        if (target) {
            target.style.display = 'block';
        }
        activeCategory = catSlug;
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
</script>
@endsection
