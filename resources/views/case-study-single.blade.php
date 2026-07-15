<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ Str::limit($caseStudy['description'], 160) }}">
    
    <!-- Open Graph / Facebook / LinkedIn Meta Tags -->
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $caseStudy['title'] }}">
    <meta property="og:description" content="{{ Str::limit(strip_tags($caseStudy['description']), 200) }}">
    <meta property="og:image" content="{{ $caseStudy['image_url'] ? asset($caseStudy['image_url']) : 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=600&h=450&fit=crop' }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="7Needle">
    <title>{{ $caseStudy['title'] }} - 7Needle Case Study</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('logo/favicon.png') }}" type="image/png">
    @vite(['resources/css/app.css'])
    <style>
        .cs-gallery-item:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
            border-color: var(--primary-blue) !important;
        }
        .cs-gallery-item:hover img {
            transform: scale(1.05);
        }
        
        /* Lightbox Styles */
        .cs-lightbox {
            display: none;
            position: fixed;
            z-index: 9999;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(10, 15, 20, 0.95);
            backdrop-filter: blur(10px);
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .cs-lightbox.show {
            display: flex;
            opacity: 1;
        }
        .cs-lightbox-content {
            position: relative;
            max-width: 85%;
            max-height: 80%;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .cs-lightbox-img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            border-radius: 8px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            opacity: 0;
            transform: scale(0.95);
            transition: opacity 0.3s ease, transform 0.3s ease;
        }
        .cs-lightbox-img.active {
            opacity: 1;
            transform: scale(1);
        }
        .cs-lightbox-close {
            position: absolute;
            top: -40px;
            right: 0;
            background: none;
            border: none;
            color: #ffffff;
            font-size: 32px;
            cursor: pointer;
            transition: color 0.2s ease;
        }
        .cs-lightbox-close:hover {
            color: var(--primary-blue);
        }
        .cs-lightbox-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #ffffff;
            font-size: 24px;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            user-select: none;
        }
        .cs-lightbox-nav:hover {
            background: var(--primary-blue);
            border-color: var(--primary-blue);
            box-shadow: 0 0 12px rgba(12, 183, 160, 0.4);
        }
        .cs-lightbox-prev {
            left: -80px;
        }
        .cs-lightbox-next {
            right: -80px;
        }
        .cs-lightbox-counter {
            position: absolute;
            bottom: -40px;
            left: 50%;
            transform: translateX(-50%);
            color: var(--text-light-gray);
            font-size: 14px;
            font-weight: 500;
        }
        
        @media (max-width: 768px) {
            .cs-lightbox-prev {
                left: -20px;
                background: rgba(10, 15, 20, 0.8);
            }
            .cs-lightbox-next {
                right: -20px;
                background: rgba(10, 15, 20, 0.8);
            }
            .cs-lightbox-close {
                top: -50px;
                right: 10px;
            }
        }
    </style>
</head>
<body class="cs-single-body-page">

<!-- ===== NAVBAR ===== -->
<nav class="navbar nav-scrolled" id="navbar">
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

<!-- ===== CASE STUDY DETAIL HERO ===== -->
<section class="cs-single-hero reveal-on-scroll">
    <div class="container">
        <div class="cs-breadcrumb">
            <a href="/">Home</a>
            <span class="separator">&rarr;</span>
            <a href="/case-studies">Case Studies</a>
            <span class="separator">&rarr;</span>
            <span class="active">{{ $caseStudy['title'] }}</span>
        </div>
        
        <div class="cs-single-header-grid">
            <div class="cs-single-header-info">
                <span class="cs-single-category">{{ $categoryName }}</span>
                <h1>{{ $caseStudy['title'] }}</h1>
            </div>
        </div>
    </div>
</section>

<!-- ===== CASE STUDY CONTENT ===== -->
<section class="cs-single-body-section reveal-on-scroll">
    <div class="container">
        <div class="cs-single-img-card" style="margin-bottom: 48px;">
            <img src="{{ asset($caseStudy['image_url'] ?: 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=600&h=450&fit=crop') }}" alt="{{ $caseStudy['title'] }}" class="cs-single-main-img">
        </div>

        <div class="cs-single-layout-grid">
            <!-- Left Side: Description -->
            <div class="cs-single-main-col">
                @if(!empty($caseStudy['sub_images']) && is_array($caseStudy['sub_images']) && count($caseStudy['sub_images']) > 0)
                    <div class="cs-single-description-box" style="margin-top: 0; margin-bottom: 40px;">
                        <h2>Project Gallery</h2>
                        <div class="cs-gallery-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px; margin-top: 20px;">
                            @foreach($caseStudy['sub_images'] as $index => $subImg)
                                <div class="cs-gallery-item" style="position: relative; overflow: hidden; border-radius: 8px; aspect-ratio: 4/3; cursor: pointer; border: 1px solid var(--border-light); transition: transform 0.3s ease, box-shadow 0.3s ease; background: rgba(0, 0, 0, 0.25);" onclick="openLightbox({{ $index }})">
                                    <img src="{{ asset($subImg) }}" alt="Gallery Image {{ $index + 1 }}" style="width: 100%; height: 100%; object-fit: contain; transition: transform 0.5s ease;">
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="cs-single-description-box" style="margin-top: 0;">
                    <h2>Project Overview</h2>
                    <p class="cs-single-desc-text">{{ $caseStudy['description'] }}</p>
                </div>

                @if(!empty($caseStudy['full_details']))
                    <div class="cs-single-description-box" style="margin-top: 40px; padding-top: 40px; border-top: 1px solid var(--border-light);">
                        <h2>Case Study Full Details</h2>
                        <div class="cs-prose">{!! str_replace(['&nbsp;', "\xc2\xa0", "\xa0"], ' ', $caseStudy['full_details']) !!}</div>
                    </div>
                @endif
            </div>
            
            <!-- Right Side: Sidebar Meta details -->
            <div class="cs-single-sidebar-col">
                <div class="cs-single-meta-card">
                    <h4>Project Details</h4>
                    <div class="cs-meta-item">
                        <span class="meta-label">Category</span>
                        <span class="meta-val">{{ $categoryName }}</span>
                    </div>
                    <div class="cs-meta-item">
                        <span class="meta-label">Technologies Used</span>
                        <div class="cs-meta-tags">
                            @if(!empty($caseStudy['tags']) && is_array($caseStudy['tags']))
                                @foreach($caseStudy['tags'] as $tag)
                                    <span class="tech-tag">{{ $tag }}</span>
                                @endforeach
                            @endif
                        </div>
                    </div>
                    @if(!empty($caseStudy['link']) && (!array_key_exists('show_link', $caseStudy) || $caseStudy['show_link']))
                        <div class="cs-meta-item">
                            <span class="meta-label">Project URL</span>
                            <a href="{{ $caseStudy['link'] }}" target="_blank" class="meta-val project-link" style="color: var(--primary-blue); text-decoration: underline;">
                                Visit Live Website
                            </a>
                        </div>
                    @endif
                </div>
                
                <div class="cs-single-cta-card">
                    <h4>Need a similar solution?</h4>
                    <p>Let's collaborate to build highly scalable custom applications for your business.</p>
                    <a href="/contact" class="btn-primary" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; width: 100%;">
                        Start a Project
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>
        </div>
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
                <svg class="footer-link-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 0 02.22 0L21 8M5 19h14a2 2 0 0 02-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 02 2z"></path></svg>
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

<!-- ===== LIGHTBOX MODAL ===== -->
@if(!empty($caseStudy['sub_images']) && is_array($caseStudy['sub_images']) && count($caseStudy['sub_images']) > 0)
    <div id="csLightbox" class="cs-lightbox" onclick="closeLightboxOnClickOutside(event)">
        <div class="cs-lightbox-content">
            <button class="cs-lightbox-close" onclick="closeLightbox()">&times;</button>
            <button class="cs-lightbox-nav cs-lightbox-prev" onclick="navigateLightbox(-1); event.stopPropagation();">&lsaquo;</button>
            <img id="csLightboxImg" class="cs-lightbox-img" src="" alt="Lightbox Image">
            <button class="cs-lightbox-nav cs-lightbox-next" onclick="navigateLightbox(1); event.stopPropagation();">&rsaquo;</button>
            <div id="csLightboxCounter" class="cs-lightbox-counter">1 / 1</div>
        </div>
    </div>
@endif

<script>
(function() {
    'use strict';
    
    // ===== INTERSECTION OBSERVER FOR TRANSITIONS =====
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
            }
        });
    }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });

    document.querySelectorAll('.reveal-on-scroll').forEach(el => {
        observer.observe(el);
    });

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

@if(!empty($caseStudy['sub_images']) && is_array($caseStudy['sub_images']) && count($caseStudy['sub_images']) > 0)
<script>
    (function() {
        let lightboxIndex = 0;
        const lightboxImages = {!! json_encode(array_map('asset', $caseStudy['sub_images'])) !!};
        
        window.openLightbox = function(index) {
            lightboxIndex = index;
            const lightbox = document.getElementById('csLightbox');
            const img = document.getElementById('csLightboxImg');
            const counter = document.getElementById('csLightboxCounter');
            
            if (lightbox && img && counter) {
                img.src = lightboxImages[lightboxIndex];
                counter.textContent = `${lightboxIndex + 1} / ${lightboxImages.length}`;
                lightbox.classList.add('show');
                document.body.style.overflow = 'hidden';
                setTimeout(() => {
                    img.classList.add('active');
                }, 50);
            }
        };
        
        window.closeLightbox = function() {
            const lightbox = document.getElementById('csLightbox');
            const img = document.getElementById('csLightboxImg');
            if (lightbox && img) {
                img.classList.remove('active');
                setTimeout(() => {
                    lightbox.classList.remove('show');
                    document.body.style.overflow = '';
                }, 300);
            }
        };
        
        window.closeLightboxOnClickOutside = function(event) {
            const content = document.querySelector('.cs-lightbox-content');
            if (content && !content.contains(event.target)) {
                window.closeLightbox();
            }
        };
        
        window.navigateLightbox = function(direction) {
            lightboxIndex = (lightboxIndex + direction + lightboxImages.length) % lightboxImages.length;
            const img = document.getElementById('csLightboxImg');
            const counter = document.getElementById('csLightboxCounter');
            if (img && counter) {
                img.classList.remove('active');
                setTimeout(() => {
                    img.src = lightboxImages[lightboxIndex];
                    counter.textContent = `${lightboxIndex + 1} / ${lightboxImages.length}`;
                    img.classList.add('active');
                }, 200);
            }
        };
        
        // Add keyboard controls for lightbox
        document.addEventListener('keydown', (e) => {
            const lightbox = document.getElementById('csLightbox');
            if (lightbox && lightbox.classList.contains('show')) {
                if (e.key === 'Escape') {
                    window.closeLightbox();
                } else if (e.key === 'ArrowLeft') {
                    window.navigateLightbox(-1);
                } else if (e.key === 'ArrowRight') {
                    window.navigateLightbox(1);
                }
            }
        });
    })();
</script>
@endif

</body>
</html>
