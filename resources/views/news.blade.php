<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Read the latest engineering articles, AI deep-dives, strategy updates, and technical insights from the 7Needle consulting team.">
    <title>News & Insights - 7Needle</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://images.unsplash.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('logo/favicon.png') }}" type="image/png">
    @vite(['resources/css/app.css'])
</head>
<body>
@php($pageSettings = $pageSettings ?? [])

<!-- ===== NAVBAR ===== -->
<nav class="navbar" id="navbar">
    <div class="scroll-progress-container">
        <div class="scroll-progress-bar" id="scrollProgressBar"></div>
    </div>
    <div class="navbar-inner">
        <a href="/" class="logo">
            <img src="{{ $headerSettings['logo_url'] ?? asset('logo/logo.png') }}" alt="7Needle Logo">
        </a>
        <ul class="nav-links">
            <li><a href="/" class="{{ Request::is('/') ? 'active' : '' }}">{{ $headerSettings['nav_home'] ?? 'Home' }}</a></li>
            <li><a href="/case-studies" class="{{ Request::is('case-studies*') ? 'active' : '' }}">{{ $headerSettings['nav_case_studies'] ?? 'Case Studies' }}</a></li>
            <li><a href="/about" class="{{ Request::is('about*') ? 'active' : '' }}">{{ $headerSettings['nav_about'] ?? 'About' }}</a></li>
            <li><a href="/services" class="{{ Request::is('services*') ? 'active' : '' }}">{{ $headerSettings['nav_services'] ?? 'Services' }}</a></li>
            <li><a href="/careers" class="{{ Request::is('careers*') ? 'active' : '' }}">{{ $headerSettings['nav_careers'] ?? 'Careers' }}</a></li>
            <li><a href="/news" class="{{ Request::is('news*') ? 'active' : '' }}">{{ $headerSettings['nav_news'] ?? 'News' }}</a></li>
            <li><a href="/contact" class="{{ Request::is('contact*') ? 'active' : '' }}">{{ $headerSettings['nav_contact'] ?? 'Contact Us' }}</a></li>
            <li class="mobile-socials-wrapper">
                <div class="mobile-socials">
                    <a href="{{ $headerSettings['facebook_url'] ?? '#' }}" target="_blank" aria-label="Facebook"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"></path></svg></a>
                    <a href="{{ $headerSettings['linkedin_url'] ?? '#' }}" target="_blank" aria-label="LinkedIn"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"></path></svg></a>
                </div>
            </li>
        </ul>
        <div class="nav-actions">
            <div class="social-links">
                <a href="{{ $headerSettings['facebook_url'] ?? '#' }}" target="_blank" aria-label="Facebook"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"></path></svg></a>
                <a href="{{ $headerSettings['linkedin_url'] ?? '#' }}" target="_blank" aria-label="LinkedIn"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"></path></svg></a>
            </div>
        </div>
        <!-- Hamburger Menu Toggle Button -->
        <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle navigation">
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
        </button>
    </div>
</nav>

<!-- Mobile Navigation Overlay -->
<div class="nav-overlay" id="navOverlay"></div>

<div class="nav-spacer"></div>

<!-- ===== PAGE HERO ===== -->
<section class="cs-page-hero">
    <div class="container">
        <div class="cs-breadcrumb reveal-on-scroll">
            <a href="/">Home</a>
            <span class="separator">&rarr;</span>
            <span class="current">News</span>
        </div>
        <span class="section-label reveal-on-scroll" style="background: linear-gradient(135deg, #0cb7a0, #00d4ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight: 700; letter-spacing: 2.5px;">{{ $pageSettings['hero_label'] ?? 'UPDATES & INSIGHTS' }}</span>
        <h1 class="cs-hero-title reveal-on-scroll">{{ $pageSettings['hero_title'] ?? 'Latest News' }}</h1>
        <p class="cs-hero-desc reveal-on-scroll">{{ $pageSettings['hero_desc'] ?? 'Practical advice, deep-dives into emerging tech, and architectural insights written by our engineering and digital consulting teams.' }}</p>

    </div>
</section>

<!-- ===== News CONTENT WRAPPER ===== -->
<section class="blog-main-section" style="padding: 60px 0 100px; position: relative;">
    <div class="container">
        


        <!-- ===== ARTICLES GRID ===== -->
        <div class="articles-grid" id="blogGrid" style="margin-top: 40px;">
            @if(!empty($pageSettings['articles']))
                @foreach($pageSettings['articles'] as $article)
                    <article class="article-card reveal-on-scroll" data-search-terms="{{ strtolower(($article['title'] ?? '') . ' ' . ($article['description'] ?? '') . ' ' . ($article['author'] ?? '')) }}">
                        <div class="article-cover">
                            <a href="/news/{{ $article['id'] ?? '' }}">
                                <img src="{{ $article['image_url'] ?? 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&h=400&fit=crop' }}" alt="{{ $article['title'] ?? 'News article' }}" loading="lazy">
                            </a>
                        </div>
                        <div class="article-body">
                            <h4><a href="/news/{{ $article['id'] ?? '' }}">{{ $article['title'] ?? '' }}</a></h4>
                            <p style="font-size: 14px; color: var(--text-gray); margin-bottom: 20px; line-height: 1.5;">{{ $article['description'] ?? '' }}</p>
                            <div class="article-meta">
                                <span>{{ $article['date'] ?? '' }}</span>
                            </div>
                            <div class="article-meta" style="margin-top: 10px; font-size: 12px; justify-content: flex-end;">
                                <div class="reading-time">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    {{ $article['read_time'] ?? '' }}
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            @else
                <div class="empty-state-container reveal-on-scroll" style="grid-column: 1 / -1; text-align: center; padding: 80px 20px; border: 1px dashed var(--border-light); border-radius: 12px; background: rgba(255,255,255,0.01); width: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px;">
                    <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="color: var(--text-gray); margin-bottom: 8px;"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                    <h3 style="margin: 0; font-size: 20px; font-weight: 600; color: var(--text-dark);">Currently no articles published.</h3>
                    <p style="margin: 0; font-size: 15px; color: var(--text-gray);">It will be updated soon.</p>
                </div>
            @endif
        </div>

        <!-- ===== PAGINATION ===== -->
        <div class="cs-pagination" id="newsPagination" style="margin-top: 50px; display: flex; justify-content: center; align-items: center; gap: 10px;"></div>


    </div>
</section>


<!-- ===== FOOTER ===== -->
<footer class="site-footer">
    <div class="footer-glow"></div>
    <div class="footer-glow-alt"></div>
    <div class="footer-inner">
        <div class="footer-brand reveal-on-scroll">
            <a href="/" class="logo">
                <img src="{{ $footerSettings['logo_url'] ?? asset('logo/logo.png') }}" alt="7Needle Logo" style="height: 32px; width: auto; object-fit: contain; filter: brightness(0) invert(1);">
            </a>
            <p>{!! $footerSettings['about_text'] ?? "We're a team of <span class=\"gradient-text-subtle\">consultants, engineers, and designers</span> who help businesses make <span class=\"gradient-text-alt\">better decisions</span> with technology. No buzzwords. No fluff. Just practical expertise from people who've been in the trenches." !!}</p>
        </div>
        <div class="footer-col reveal-on-scroll">
            <h5>{{ $footerSettings['company_heading'] ?? 'Company' }}</h5>
            <a href="/">Home</a>
            <a href="/case-studies">Case Studies</a>
            <a href="/about">About Us</a>
            <a href="/services">Services</a>
            <a href="/careers">Careers</a>
            <a href="/news">News</a>
            <a href="/contact">Contact Us</a>
        </div>
        <div class="footer-col reveal-on-scroll">
            <h5>{{ $footerSettings['services_heading'] ?? 'Services' }}</h5>
            @foreach($footerServices as $service)
                <a href="/services">{{ $service['title'] ?? '' }}</a>
            @endforeach
        </div>
        <div class="footer-col reveal-on-scroll">
            <h5>{{ $footerSettings['connect_heading'] ?? 'Connect' }}</h5>
            <a href="mailto:{{ $footerSettings['email'] ?? 'info@7needle.com' }}">
                <svg class="footer-link-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                <span>{{ $footerSettings['email'] ?? 'info@7needle.com' }}</span>
            </a>
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $footerSettings['phone'] ?? '+94773067773') }}">
                <svg class="footer-link-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                <span>{{ $footerSettings['phone'] ?? '+94 77 306 7773' }}</span>
            </a>
            <a href="{{ $footerSettings['facebook_url'] ?? '#' }}">
                <svg class="footer-link-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"></path></svg>
                <span>Facebook</span>
            </a>
            <a href="{{ $footerSettings['linkedin_url'] ?? '#' }}">
                <svg class="footer-link-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.779-1.75-1.75s.784-1.75 1.75-1.75 1.75.779 1.75 1.75-.784 1.75-1.75 1.75zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"></path></svg>
                <span>LinkedIn</span>
            </a>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; {{ date('Y') }} 7Needle. All rights reserved.
    </div>
</footer>

<button id="backToTop" class="back-to-top" aria-label="Back to Top">
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7 7 7M12 3v18"></path></svg>
</button>

<script>
(function() {
    'use strict';

    // ===== INTERSECTION OBSERVER =====
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
            }
        });
    }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });

    document.querySelectorAll('.reveal-on-scroll, .reveal-left, .reveal-right').forEach(el => {
        observer.observe(el);
    });

    // ===== STICKY NAVBAR =====
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', function() {
        const currentScroll = window.pageYOffset || document.documentElement.scrollTop;
        if (currentScroll > 80) {
            navbar.classList.add('nav-scrolled');
        } else {
            navbar.classList.remove('nav-scrolled');
        }
    }, { passive: true });

    // ===== FLOATING BACK-TO-TOP BUTTON =====
    const backToTopBtn = document.getElementById('backToTop');
    if (backToTopBtn) {
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 400) {
                backToTopBtn.classList.add('is-visible');
            } else {
                backToTopBtn.classList.remove('is-visible');
            }
        }, { passive: true });

        backToTopBtn.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // ===== PAGINATION =====
    const blogGrid = document.getElementById('blogGrid');
    const blogCards = Array.from(document.querySelectorAll('#blogGrid .article-card'));
    const paginationContainer = document.getElementById('newsPagination');

    const articlesPerPage = 6;
    let currentArticlesPage = 1;

    function showArticlesPage(page) {
        currentArticlesPage = page;
        const startIndex = (currentArticlesPage - 1) * articlesPerPage;
        const endIndex = startIndex + articlesPerPage;

        if (blogCards.length === 0) {
            if (paginationContainer) paginationContainer.style.display = 'none';
        } else {
            if (blogGrid) blogGrid.style.display = 'grid';

            blogCards.forEach((card, index) => {
                if (index >= startIndex && index < endIndex) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });

            renderPaginationControls();
        }
    }

    function renderPaginationControls() {
        if (!paginationContainer) return;
        paginationContainer.innerHTML = '';

        const totalPages = Math.ceil(blogCards.length / articlesPerPage);
        if (totalPages <= 1) {
            paginationContainer.style.display = 'none';
            return;
        }
        paginationContainer.style.display = 'flex';

        // Prev button
        const prevBtn = document.createElement('button');
        prevBtn.className = `cs-pagination-btn ${currentArticlesPage === 1 ? 'disabled' : ''}`;
        prevBtn.innerHTML = `&larr; Prev`;
        prevBtn.disabled = currentArticlesPage === 1;
        prevBtn.addEventListener('click', () => {
            if (currentArticlesPage > 1) {
                showArticlesPage(currentArticlesPage - 1);
                scrollToGrid();
            }
        });
        paginationContainer.appendChild(prevBtn);

        // Page numbers
        for (let i = 1; i <= totalPages; i++) {
            const pageBtn = document.createElement('button');
            pageBtn.className = `cs-pagination-btn ${currentArticlesPage === i ? 'active' : ''}`;
            pageBtn.textContent = i;
            pageBtn.addEventListener('click', () => {
                showArticlesPage(i);
                scrollToGrid();
            });
            paginationContainer.appendChild(pageBtn);
        }

        // Next button
        const nextBtn = document.createElement('button');
        nextBtn.className = `cs-pagination-btn ${currentArticlesPage === totalPages ? 'disabled' : ''}`;
        nextBtn.innerHTML = `Next &rarr;`;
        nextBtn.disabled = currentArticlesPage === totalPages;
        nextBtn.addEventListener('click', () => {
            if (currentArticlesPage < totalPages) {
                showArticlesPage(currentArticlesPage + 1);
                scrollToGrid();
            }
        });
        paginationContainer.appendChild(nextBtn);
    }

    function scrollToGrid() {
        const gridSection = document.getElementById('blogGrid');
        if (gridSection) {
            gridSection.scrollIntoView({ behavior: 'smooth' });
        }
    }

    // Initialize pagination on load
    showArticlesPage(1);

    // ===== MOBILE NAVBAR DRAWER TOGGLE =====
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const navLinks = document.querySelector('.nav-links');
    const navOverlay = document.getElementById('navOverlay');

    if (mobileMenuToggle && navLinks && navOverlay) {
        function toggleMenu() {
            mobileMenuToggle.classList.toggle('active');
            navLinks.classList.toggle('active');
            navOverlay.classList.toggle('active');
            document.body.classList.toggle('no-scroll');
        }

        function closeMenu() {
            mobileMenuToggle.classList.remove('active');
            navLinks.classList.remove('active');
            navOverlay.classList.remove('active');
            document.body.classList.remove('no-scroll');
        }

        mobileMenuToggle.addEventListener('click', toggleMenu);
        navOverlay.addEventListener('click', closeMenu);

        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', closeMenu);
        });
    }

    // Scroll Progress bar logic
    window.addEventListener('scroll', () => {
        const winScroll = document.documentElement.scrollTop || document.body.scrollTop;
        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrolled = height > 0 ? (winScroll / height) * 100 : 0;
        const bar = document.getElementById('scrollProgressBar');
        if (bar) {
            bar.style.width = scrolled + '%';
        }
    });

})();
</script>

</body>
</html>
