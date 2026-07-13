@extends('layouts.admin')

@section('title', 'Articles Management')

@section('content')
    <div class="dashboard-header">
        <h1>Articles Management</h1>
        <p>Add, edit, or delete dynamic articles, technical deep-dives, and updates</p>
    </div>

    <!-- PANEL: ARTICLES MANAGEMENT -->
    <div class="admin-card-section">
        <div class="section-title-bar">
            <h3>Articles Database</h3>
            <a href="{{ route('admin.news.articles.create') }}" class="tab-btn active" style="font-size: 12px; padding: 8px 16px; border-radius: 4px; text-decoration: none; display: inline-flex; align-items: center;">
                + Add Article
            </a>
        </div>

        <!-- Search Bar -->
        <div style="margin-bottom: 20px; max-width: 400px; width: 100%;">
            <input type="text" id="adminArticleSearchInput" onkeyup="filterAdminArticles()" placeholder="Search articles by title or author..." style="width: 100%; padding: 10px 14px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-size: 13px;">
        </div>

        <!-- Articles list -->
        <div class="cs-grid-list" id="adminArticleList">
            @if(!empty($articles))
                @foreach($articles as $art)
                    <div class="cs-item-row" id="article-row-{{ $art['id'] }}" data-title="{{ strtolower($art['title'] ?? '') }}" data-author="{{ strtolower($art['author'] ?? '') }}">
                        <img src="{{ asset($art['image_url'] ?: 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&h=400&fit=crop') }}" class="cs-item-thumb" alt="thumbnail" style="width: 80px; height: 60px; object-fit: cover; border-radius: 4px;">
                        <div class="cs-item-info">
                            <h4 class="cs-item-title" style="margin: 0; font-size: 15px; font-weight: 600; color: var(--text-dark);">
                                {{ $art['title'] ?? '' }}
                            </h4>
                            <div class="cs-item-meta" style="margin-top: 4px; font-size: 12px; color: var(--text-gray); display: flex; gap: 12px;">
                                <span>Author: <strong>{{ $art['author'] ?? '' }}</strong></span>
                                <span>Date: <strong>{{ $art['date'] ?? '' }}</strong></span>
                                <span>Reading Time: <strong>{{ $art['read_time'] ?? '' }}</strong></span>
                            </div>
                        </div>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('admin.news.articles.edit', $art['id']) }}" class="btn-action-premium btn-edit-premium" style="text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                                <svg class="btn-icon" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                Edit
                            </a>
                            <button type="button" class="btn-action-premium btn-delete-premium" onclick="deleteArticleConfirm('{{ $art['id'] }}')">
                                <svg class="btn-icon" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                Delete
                            </button>
                        </div>
                    </div>
                @endforeach
            @else
                <div style="padding: 40px; text-align: center; color: var(--text-gray); border: 1px dashed var(--border-light); border-radius: 6px;">
                    No articles found. Click "+ Add Article" to add one.
                </div>
            @endif
        </div>
        
        <div id="adminArticleEmpty" style="display: none; padding: 40px; text-align: center; color: var(--text-gray); border: 1px dashed var(--border-light); border-radius: 6px; margin-top: 10px;">
            No matching articles found.
        </div>
        
        <div class="cs-pagination" id="adminArticlePagination" style="margin-top: 24px; display: none; justify-content: center; align-items: center; gap: 10px;"></div>
    </div>
@endsection

@section('scripts')
<script>
    let currentAdminArticlePage = 1;
    const adminArticlesPerPage = 6;
    const adminArticleRows = Array.from(document.querySelectorAll('#adminArticleList .cs-item-row'));
    const adminArticlePagination = document.getElementById('adminArticlePagination');
    const adminArticleEmpty = document.getElementById('adminArticleEmpty');

    function filterAdminArticles() {
        const query = document.getElementById('adminArticleSearchInput').value.toLowerCase().trim();
        let visibleCount = 0;
        
        adminArticleRows.forEach(row => {
            const title = row.dataset.title || '';
            const author = row.dataset.author || '';
            const matches = title.includes(query) || author.includes(query);
            
            if (matches) {
                row.classList.remove('filtered-out');
                visibleCount++;
            } else {
                row.classList.add('filtered-out');
            }
        });
        
        currentAdminArticlePage = 1;
        renderAdminArticlesPage();
    }

    function getFilteredAdminArticleRows() {
        return adminArticleRows.filter(row => !row.classList.contains('filtered-out'));
    }

    function renderAdminArticlesPage() {
        const filteredRows = getFilteredAdminArticleRows();
        const totalPages = Math.max(1, Math.ceil(filteredRows.length / adminArticlesPerPage));

        if (currentAdminArticlePage > totalPages) {
            currentAdminArticlePage = totalPages;
        }

        const startIndex = (currentAdminArticlePage - 1) * adminArticlesPerPage;
        const endIndex = startIndex + adminArticlesPerPage;

        adminArticleRows.forEach(row => {
            row.style.display = 'none';
        });

        filteredRows.forEach((row, index) => {
            row.style.display = index >= startIndex && index < endIndex ? 'flex' : 'none';
        });

        if (adminArticleEmpty) {
            adminArticleEmpty.style.display = filteredRows.length === 0 ? 'block' : 'none';
        }

        renderAdminArticlePagination(filteredRows.length);
    }

    function renderAdminArticlePagination(totalItems) {
        if (!adminArticlePagination) return;

        const totalPages = Math.ceil(totalItems / adminArticlesPerPage);
        adminArticlePagination.innerHTML = '';

        if (totalPages <= 1) {
            adminArticlePagination.style.display = 'none';
            return;
        }

        adminArticlePagination.style.display = 'flex';

        const prevBtn = document.createElement('button');
        prevBtn.type = 'button';
        prevBtn.className = `cs-pagination-btn ${currentAdminArticlePage === 1 ? 'disabled' : ''}`;
        prevBtn.innerHTML = '&larr; Prev';
        prevBtn.disabled = currentAdminArticlePage === 1;
        prevBtn.addEventListener('click', () => {
            if (currentAdminArticlePage > 1) {
                currentAdminArticlePage -= 1;
                renderAdminArticlesPage();
            }
        });
        adminArticlePagination.appendChild(prevBtn);

        for (let page = 1; page <= totalPages; page++) {
            const pageBtn = document.createElement('button');
            pageBtn.type = 'button';
            pageBtn.className = `cs-pagination-btn ${currentAdminArticlePage === page ? 'active' : ''}`;
            pageBtn.textContent = page;
            pageBtn.addEventListener('click', () => {
                currentAdminArticlePage = page;
                renderAdminArticlesPage();
            });
            adminArticlePagination.appendChild(pageBtn);
        }

        const nextBtn = document.createElement('button');
        nextBtn.type = 'button';
        nextBtn.className = `cs-pagination-btn ${currentAdminArticlePage === totalPages ? 'disabled' : ''}`;
        nextBtn.innerHTML = 'Next &rarr;';
        nextBtn.disabled = currentAdminArticlePage === totalPages;
        nextBtn.addEventListener('click', () => {
            if (currentAdminArticlePage < totalPages) {
                currentAdminArticlePage += 1;
                renderAdminArticlesPage();
            }
        });
        adminArticlePagination.appendChild(nextBtn);
    }

    function deleteArticleConfirm(id) {
        showConfirmModal(
            'Delete Article',
            'Are you sure you want to delete this article?',
            function() {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                
                fetch('/api/admin/news/articles/' + id, {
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
                    showToast('Failed to delete article.', 'error');
                });
            },
            'Delete',
            true,
            'WARNING: This action cannot be undone.'
        );
    }

    renderAdminArticlesPage();
</script>
@endsection
