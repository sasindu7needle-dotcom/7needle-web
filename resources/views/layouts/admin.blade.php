<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - 7Needle</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('logo/favicon.png') }}" type="image/png">
    @vite(['resources/css/app.css'])
    @yield('styles')
    @stack('head')
</head>
<body class="admin-body">

    <!-- NAV BAR -->
    <nav class="admin-nav">
        <div class="admin-nav-inner">
            <div style="display: flex; align-items: center; gap: 12px;">
                <button type="button" class="admin-sidebar-toggle" id="adminSidebarToggle" onclick="toggleAdminSidebar()">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                    </svg>
                </button>
                <a href="/" class="logo">
                    <img src="{{ asset('logo/logo.png') }}" alt="7Needle Logo">
                </a>
            </div>
            <div class="user-menu">
                <div class="user-badge">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    <span>Administrator</span>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-logout">Sign Out</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Admin Sidebar Overlay -->
    <div class="admin-sidebar-overlay" id="adminSidebarOverlay" onclick="closeAdminSidebar()"></div>

    <!-- TWO-COLUMN WORKSPACE WRAPPER -->
    <div class="admin-layout-wrapper">
        
        <!-- SIDEBAR PANEL -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-title">Page Customizer</div>
            <div class="sidebar-menu">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link @if(Route::is('admin.dashboard')) active @endif">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Home Page</span>
                </a>
                <div class="sidebar-dropdown-wrapper @if(Route::is('admin.case-studies.*')) open @endif">
                    <button type="button" class="sidebar-link dropdown-toggle" onclick="toggleSidebarDropdown(this)">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                        <span>Case Studies</span>
                        <svg class="dropdown-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5" style="margin-left: auto; width: 10px; height: 10px; transition: transform 0.2s; @if(Route::is('admin.case-studies.*')) transform: rotate(180deg); @endif">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>
                    <div class="sidebar-dropdown-menu" style="@if(Route::is('admin.case-studies.*')) display: flex; @else display: none; @endif">
                        <a href="{{ route('admin.case-studies.categories') }}" class="sidebar-link sub-link @if(Route::is('admin.case-studies.categories')) active @endif">
                            <span>Categories</span>
                        </a>
                        <a href="{{ route('admin.case-studies.items') }}" class="sidebar-link sub-link @if(Route::is('admin.case-studies.items')) active @endif">
                            <span>Case Studies</span>
                        </a>
                        <a href="{{ route('admin.case-studies.feedback') }}" class="sidebar-link sub-link @if(Route::is('admin.case-studies.feedback')) active @endif">
                            <span>Client Feedback</span>
                        </a>
                    </div>
                </div>
                <a href="{{ route('admin.about') }}" class="sidebar-link @if(Route::is('admin.about')) active @endif">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>About Us</span>
                </a>
                <a href="{{ route('admin.services') }}" class="sidebar-link @if(Route::is('admin.services')) active @endif">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <span>Services</span>
                </a>
                <div class="sidebar-dropdown-wrapper @if(Route::is('admin.careers') || Route::is('admin.careers.applications')) open @endif">
                    <button type="button" class="sidebar-link dropdown-toggle" onclick="toggleSidebarDropdown(this)">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 4a2 2 0 00-2-2m2 2a2 2 0 11-4 0m4 0a2 2 0 01-2 2m-2-2H9m3 4H9m1.5 4h-1.5"/>
                        </svg>
                        <span>Careers</span>
                        <svg class="dropdown-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5" style="margin-left: auto; width: 10px; height: 10px; transition: transform 0.2s; @if(Route::is('admin.careers') || Route::is('admin.careers.applications')) transform: rotate(180deg); @endif">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>
                    <div class="sidebar-dropdown-menu" style="@if(Route::is('admin.careers') || Route::is('admin.careers.applications')) display: flex; @else display: none; @endif">
                        <a href="{{ route('admin.careers') }}" class="sidebar-link sub-link @if(Route::is('admin.careers')) active @endif">
                            <span>Customize Page</span>
                        </a>
                        <a href="{{ route('admin.careers.applications') }}" class="sidebar-link sub-link @if(Route::is('admin.careers.applications')) active @endif">
                            <span>Applications</span>
                        </a>
                    </div>
                </div>
                <div class="sidebar-dropdown-wrapper @if(Route::is('admin.news*')) open @endif">
                    <button type="button" class="sidebar-link dropdown-toggle" onclick="toggleSidebarDropdown(this)">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1M9 9h6m-6 4h6m-6 4h3"/>
                        </svg>
                        <span>News</span>
                        <svg class="dropdown-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5" style="margin-left: auto; width: 10px; height: 10px; transition: transform 0.2s; @if(Route::is('admin.news*')) transform: rotate(180deg); @endif">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>
                    <div class="sidebar-dropdown-menu" style="@if(Route::is('admin.news*')) display: flex; @else display: none; @endif">
                        <a href="{{ route('admin.news') }}" class="sidebar-link sub-link @if(Route::is('admin.news') && !Route::is('admin.news.articles*')) active @endif">
                            <span>Customize Page</span>
                        </a>
                        <a href="{{ route('admin.news.articles') }}" class="sidebar-link sub-link @if(Route::is('admin.news.articles*')) active @endif">
                            <span>Articles</span>
                        </a>
                    </div>
                </div>
                <a href="{{ route('admin.contact') }}" class="sidebar-link @if(Route::is('admin.contact')) active @endif">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <span>Contact Us</span>
                </a>
                <a href="{{ route('admin.header-footer') }}" class="sidebar-link @if(Route::is('admin.header-footer')) active @endif">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    <span>Header & Footer</span>
                </a>
            </div>
        </aside>

        <!-- MAIN CONTENT WORKSPACE -->
        <main class="admin-main-content">
            @yield('content')
        </main>
    </div>

    <!-- GLOBAL CONFIRM MODAL -->
    <div class="custom-modal" id="confirmModal">
        <div class="modal-content" style="max-width: 450px;">
            <div class="modal-header" style="border-bottom: none; padding-bottom: 0;">
                <h4 id="confirmModalTitle">Confirm Action</h4>
                <button type="button" class="modal-close" onclick="closeConfirmModal()">&times;</button>
            </div>
            <div class="modal-body" style="padding-top: 10px; padding-bottom: 10px;">
                <p id="confirmModalMessage" style="color: var(--text-gray); font-size: 13px; line-height: 1.5; margin: 0;"></p>
                <div id="confirmModalWarning" style="color: #ef4444; font-size: 12px; font-weight: 600; margin-top: 12px; display: none; line-height: 1.4;"></div>
            </div>
            <div class="modal-footer" style="border-top: none; padding-top: 0; gap: 8px;">
                <button type="button" class="btn-secondary-premium" onclick="closeConfirmModal()">Cancel</button>
                <button type="button" id="confirmModalBtn" class="btn-primary-premium" style="background: #ef4444; border-color: #ef4444;">Delete</button>
            </div>
        </div>
    </div>

    @yield('scripts')
    <script>
        let confirmCallback = null;

        function showConfirmModal(title, message, onConfirm, actionText = 'Delete', isDestructive = true, warningText = '') {
            document.getElementById('confirmModalTitle').textContent = title;
            document.getElementById('confirmModalMessage').textContent = message;
            
            const warningEl = document.getElementById('confirmModalWarning');
            if (warningText) {
                warningEl.textContent = warningText;
                warningEl.style.display = 'block';
            } else {
                warningEl.textContent = '';
                warningEl.style.display = 'none';
            }
            
            const confirmBtn = document.getElementById('confirmModalBtn');
            confirmBtn.textContent = actionText;
            
            if (isDestructive) {
                confirmBtn.style.background = '#ef4444';
                confirmBtn.style.borderColor = '#ef4444';
            } else {
                confirmBtn.style.background = 'var(--primary-blue)';
                confirmBtn.style.borderColor = 'var(--primary-blue)';
            }
            
            confirmCallback = onConfirm;
            document.getElementById('confirmModal').style.display = 'flex';
        }

        function closeConfirmModal() {
            document.getElementById('confirmModal').style.display = 'none';
            confirmCallback = null;
        }

        document.addEventListener('DOMContentLoaded', () => {
            const confirmBtn = document.getElementById('confirmModalBtn');
            if (confirmBtn) {
                confirmBtn.addEventListener('click', () => {
                    if (confirmCallback) {
                        confirmCallback();
                    }
                    closeConfirmModal();
                });
            }
        });

        function toggleSidebarDropdown(btn) {
            const wrapper = btn.closest('.sidebar-dropdown-wrapper');
            const menu = wrapper.querySelector('.sidebar-dropdown-menu');
            
            const isOpen = wrapper.classList.contains('open');
            if (isOpen) {
                wrapper.classList.remove('open');
                menu.style.display = 'none';
            } else {
                wrapper.classList.add('open');
                menu.style.display = 'flex';
            }
        }

        /* Admin sidebar drawer toggle */
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('adminSidebarOverlay');
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
        }

        function closeAdminSidebar() {
            document.getElementById('adminSidebar').classList.remove('open');
            document.getElementById('adminSidebarOverlay').classList.remove('active');
        }

        /* Close sidebar when a sidebar link is clicked (on mobile) */
        document.querySelectorAll('.admin-sidebar .sidebar-link:not(.dropdown-toggle)').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 992) {
                    closeAdminSidebar();
                }
            });
        });
        function showToast(message, type = 'success') {
            let container = document.getElementById('toast-container');
            if (!container) {
                container = document.createElement('div');
                container.id = 'toast-container';
                document.body.appendChild(container);
            }
            
            const toast = document.createElement('div');
            toast.className = `toast-card ${type}`;
            
            let icon = '';
            if (type === 'success') {
                icon = `<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>`;
            } else if (type === 'error') {
                icon = `<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>`;
            } else {
                icon = `<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 111.063.852l-.708 2.836a.75.75 0 001.063.852l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>`;
            }
            
            toast.innerHTML = `
                <div class="toast-icon">${icon}</div>
                <div class="toast-message">${message}</div>
                <button class="toast-close" onclick="this.parentElement.remove()">&times;</button>
            `;
            
            container.appendChild(toast);
            
            setTimeout(() => {
                toast.classList.add('visible');
            }, 10);
            
            setTimeout(() => {
                toast.classList.remove('visible');
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }, 4000);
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

        @if(session('success'))
            showToast("{{ session('success') }}", 'success');
        @endif
        @if(session('error'))
            showToast("{{ session('error') }}", 'error');
        @endif
    </script>
    @yield('scripts')
</body>
</html>
