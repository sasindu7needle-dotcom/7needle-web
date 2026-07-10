<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ Str::limit($caseStudy['description'], 160) }}">
    <title>{{ $caseStudy['title'] }} - 7Needle Case Study</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('logo/favicon.png') }}" type="image/png">
    @vite(['resources/css/app.css'])
</head>
<body class="cs-single-body-page">

<!-- ===== NAVBAR ===== -->
<nav class="navbar nav-scrolled" id="navbar">
    <div class="navbar-inner">
        <a href="/" class="logo">
            <img src="{{ asset('logo/logo.png') }}" alt="7Needle Logo">
        </a>
        <ul class="nav-links">
            <li><a href="/">Home</a></li>
            <li><a href="/case-studies" class="active">Case Studies</a></li>
            <li><a href="/about">About</a></li>
            <li><a href="/services">Services</a></li>
            <li><a href="/careers">Careers</a></li>
            <li><a href="/blog">Blog</a></li>
            <li><a href="/contact">Contact Us</a></li>
        </ul>
        <div class="nav-actions">
            <div class="social-links">
                <a href="#"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"></path></svg></a>
                <a href="#"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"></path></svg></a>
                <a href="#"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.225 0h.003z"></path></svg></a>
                <a href="#"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"></path></svg></a>
            </div>
        </div>
    </div>
</nav>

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
            <img src="{{ $caseStudy['image_url'] }}" alt="{{ $caseStudy['title'] }}" class="cs-single-main-img">
        </div>

        <div class="cs-single-layout-grid">
            <!-- Left Side: Description -->
            <div class="cs-single-main-col">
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
                    @if(!empty($caseStudy['link']))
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
                <img src="{{ asset('logo/logo.png') }}" alt="7Needle Logo" style="height: 32px; width: auto; object-fit: contain; filter: brightness(0) invert(1);">
            </a>
            <p>We're a team of <span class="gradient-text-subtle">consultants, engineers, and designers</span> who help businesses make <span class="gradient-text-alt">better decisions</span> with technology. No buzzwords. No fluff. Just practical expertise from people who've been in the trenches.</p>
        </div>
        <div class="footer-col reveal-on-scroll">
            <h5>Company</h5>
            <a href="/">Home</a>
            <a href="/case-studies">Case Studies</a>
            <a href="/about">About Us</a>
            <a href="/services">Services</a>
            <a href="/careers">Careers</a>
            <a href="/blog">Blog</a>
            <a href="/contact">Contact Us</a>
        </div>
        <div class="footer-col reveal-on-scroll">
            <h5>Services</h5>
            <a href="/services">Enterprise Software</a>
            <a href="/services">AI Consulting</a>
            <a href="/services">Cloud Architecture</a>
            <a href="/services">Digital Strategy</a>
            <a href="/services">UI/UX Design</a>
        </div>
        <div class="footer-col reveal-on-scroll">
            <h5>Connect</h5>
            <a href="mailto:info@7needle.com">
                <svg class="footer-link-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 0 02.22 0L21 8M5 19h14a2 2 0 0 02-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 02 2z"></path></svg>
                <span>info@7needle.com</span>
            </a>
            <a href="tel:+94773067773">
                <svg class="footer-link-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                <span>+94 77 306 7773</span>
            </a>
            <a href="#">
                <svg class="footer-link-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.779-1.75-1.75s.784-1.75 1.75-1.75 1.75.779 1.75 1.75-.784 1.75-1.75 1.75zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"></path></svg>
                <span>LinkedIn</span>
            </a>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; {{ date('Y') }} 7Needle. All rights reserved.
    </div>
</footer>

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
})();
</script>

</body>
</html>
