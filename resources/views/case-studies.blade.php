<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Explore 7Needle's case studies detailing successful software development, e-commerce, SEO, AI, and AR/VR projects across the globe.">
    <title>Case Studies - 7Needle</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://images.unsplash.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('logo/favicon.png') }}" type="image/png">
    @vite(['resources/css/app.css'])
</head>
<body>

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
            <span class="current">Case Studies</span>
        </div>
        <span class="section-label reveal-on-scroll" style="background: linear-gradient(135deg, #0cb7a0, #00d4ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight: 700; letter-spacing: 2.5px;">OUR WORK</span>
        <h1 class="cs-hero-title reveal-on-scroll">Proven Results Across Every Domain</h1>
        <p class="cs-hero-desc reveal-on-scroll">We partner with forward-thinking companies to build solutions that drive efficiency, scale traffic, and unlock new revenue streams.</p>
        
        <div class="cs-hero-stats reveal-on-scroll">
            <div class="cs-stat-pill">
                <span class="number">50+</span> Projects Delivered
            </div>
            <div class="cs-stat-pill">
                <span class="number">50+</span> Companies Serviced
            </div>
        </div>
    </div>
</section>

<!-- ===== FILTER BAR ===== -->
<section class="cs-grid-section" style="padding-bottom: 0;">
    <div class="container">
        <div class="case-tabs-wrapper reveal-on-scroll">
            <div class="case-tabs-container">
                <div class="case-tab active" data-category="all">All</div>
                @if(!empty($caseStudiesData['categories']))
                    @foreach($caseStudiesData['categories'] as $cat)
                        <div class="case-tab" data-category="{{ $cat['slug'] }}">{{ $cat['name'] }}</div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</section>

<!-- ===== CASE STUDIES GRID ===== -->
<section class="cs-grid-section">
    <div class="container">
        <div class="cs-grid reveal-on-scroll">
            @if(!empty($caseStudiesData['case_studies']))
                @foreach($caseStudiesData['case_studies'] as $cs)
                    @php
                        $catName = 'Custom';
                        if (!empty($caseStudiesData['categories'])) {
                            foreach($caseStudiesData['categories'] as $cat) {
                                if($cat['slug'] === $cs['category_slug']) {
                                    $catName = $cat['name'];
                                    break;
                                }
                            }
                        }
                    @endphp
                    <div class="cs-card reveal-on-scroll" data-category="{{ $cs['category_slug'] }}">
                        <div class="cs-card-img-wrapper">
                            <img src="{{ asset($cs['image_url'] ?: 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=600&h=450&fit=crop') }}" alt="{{ $cs['title'] }}" class="cs-card-img" loading="lazy">
                            <div class="cs-card-overlay">
                                <a href="{{ route('case-studies.show', $cs['id']) }}" class="cs-card-overlay-btn">
                                    View Details
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </a>
                            </div>
                        </div>
                        <div class="cs-card-body">
                            <div class="cs-card-meta">
                                <span class="cs-card-category">{{ $catName }}</span>
                            </div>
                            <h3 class="cs-card-title">{{ $cs['title'] }}</h3>
                            <p class="cs-card-desc">{{ $cs['description'] }}</p>
                            <div class="cs-card-tags">
                                @if(!empty($cs['tags']) && is_array($cs['tags']))
                                    @foreach($cs['tags'] as $tag)
                                        <span class="tech-tag">{{ $tag }}</span>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
            <div class="cs-empty-state" style="grid-column: 1 / -1; display: none;">
                No case studies found. We will update this ASAP.
            </div>
        </div>
        
        <!-- ===== PAGINATION ===== -->
        <div class="cs-pagination" id="csPagination" style="margin-top: 50px; display: flex; justify-content: center; align-items: center; gap: 10px;"></div>
    </div>
</section>


@if($caseStudiesData['show_testimonials'] ?? true)
<!-- ===== TESTIMONIALS ===== -->
<section class="cs-testimonials">
    <div class="container">
        <div class="section-header reveal-on-scroll" style="text-align: center; margin-bottom: 50px;">
            <span class="section-label" style="background: linear-gradient(135deg, #0cb7a0, #00d4ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight: 700; letter-spacing: 2.5px;">FEEDBACK</span>
            <h2 style="font-size: 38px; font-weight: 800; color: var(--text-dark); margin-top: 12px;">What Our Clients Say</h2>
        </div>
        
        <div class="cs-testimonials-slider" id="csTestimonialsSlider">
            <div class="cs-testimonials-viewport">
                <div class="cs-testimonials-track" id="csTestimonialsTrack">
            @if(!empty($caseStudiesData['testimonials']))
                @foreach($caseStudiesData['testimonials'] as $index => $feedback)
                    <div class="cs-testimonial-card reveal-on-scroll" style="transition-delay: {{ 0.1 + ($index * 0.1) }}s">
                        <div class="cs-stars">
                            @for($i = 0; $i < (int)($feedback['rating'] ?? 5); $i++)
                                &#9733;
                            @endfor
                        </div>
                        <p class="cs-quote">"{{ $feedback['quote'] ?? '' }}"</p>
                        <div class="cs-author">
                            <img src="{{ $feedback['avatar_url'] ?? '' }}" alt="{{ $feedback['name'] ?? 'Client' }}" class="cs-avatar" loading="lazy">
                            <div class="cs-author-info">
                                <h5>{{ $feedback['name'] ?? 'Client' }}</h5>
                                <span>{{ $feedback['role'] ?? '' }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
            
            <!-- Testimonial 1 -->
            <div class="cs-testimonial-card reveal-on-scroll" style="transition-delay: 0.1s">
                <div class="cs-stars">
                    &#9733;&#9733;&#9733;&#9733;&#9733;
                </div>
                <p class="cs-quote">"7Needle was instrumental in helping us rewrite our entire backend stack. Their engineering discipline and strategic insight saved us months of delay."</p>
                <div class="cs-author">
                    <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop&crop=face" alt="Sarah Jenkins" class="cs-avatar" loading="lazy">
                    <div class="cs-author-info">
                        <h5>Sarah Jenkins</h5>
                        <span>CTO, PropXpert</span>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="cs-testimonial-card reveal-on-scroll" style="transition-delay: 0.2s">
                <div class="cs-stars">
                    &#9733;&#9733;&#9733;&#9733;&#9733;
                </div>
                <p class="cs-quote">"They didn't just build the portal — they helped us architect the streaming and WebRTC server infrastructure that handles 10k active learners simultaneously."</p>
                <div class="cs-author">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=face" alt="Nadeesha Karalage" class="cs-avatar" loading="lazy">
                    <div class="cs-author-info">
                        <h5>Nadeesha Karalage</h5>
                        <span>Founder, Karalage E-Learning</span>
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="cs-testimonial-card reveal-on-scroll" style="transition-delay: 0.3s">
                <div class="cs-stars">
                    &#9733;&#9733;&#9733;&#9733;&#9733;
                </div>
                <p class="cs-quote">"Our cloud migration was zero-downtime, on-time, and has already reduced our database and infrastructure bills by 60%. Highly recommend them."</p>
                <div class="cs-author">
                    <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&h=100&fit=crop&crop=face" alt="David Chen" class="cs-avatar" loading="lazy">
                    <div class="cs-author-info">
                        <h5>David Chen</h5>
                        <span>Director of Infrastructure, Retail Group</span>
                    </div>
                </div>
            </div>
            @endif
                </div>
            </div>
            <div class="cs-testimonials-dots" id="csTestimonialsDots"></div>
        </div>
    </div>
</section>
@endif

<!-- ===== CTA BANNER ===== -->
<section class="cs-cta-section">
    <div class="container">
        <div class="cs-cta-banner reveal-on-scroll">
            <h2>Ready to Become Our Next Success Story?</h2>
            <p>Whether you need custom software, high-scalability web engineering, or cutting-edge AI integration, our team is ready to deliver.</p>
            <a href="/contact" class="btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
                Schedule A Consultation
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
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
                // Trigger count-up if this section has counters
                if (entry.target.classList.contains('cs-impact-inner') || entry.target.closest('.cs-impact-inner')) {
                    const counters = entry.target.querySelectorAll('.count-up');
                    counters.forEach(counter => {
                        animateCounter(counter);
                    });
                }
            }
        });
    }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });

    document.querySelectorAll('.reveal-on-scroll, .reveal-left, .reveal-right, .reveal-scale').forEach(el => {
        observer.observe(el);
    });

    const impactInner = document.querySelector('.cs-impact-inner');
    if (impactInner) observer.observe(impactInner);

    // ===== COUNTER ANIMATION =====
    function animateCounter(el) {
        const target = parseInt(el.getAttribute('data-target'), 10);
        if (!target || el.dataset.animated === 'true') return;
        el.dataset.animated = 'true';
        const duration = 1800;
        const steps = 40;
        const increment = target / steps;
        let current = 0;
        const startTime = performance.now();

        function update(time) {
            const elapsed = time - startTime;
            const progress = Math.min(elapsed / duration, 1);
            // Ease out cubic
            const eased = 1 - Math.pow(1 - progress, 3);
            current = Math.round(eased * target);
            el.textContent = current;
            if (progress < 1) {
                requestAnimationFrame(update);
            } else {
                el.textContent = target;
            }
        }
        requestAnimationFrame(update);
    }

    // Check for counters already visible on load
    document.querySelectorAll('.count-up:not([data-animated])').forEach(el => {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight && rect.bottom > 0) {
            animateCounter(el);
        }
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

    // ===== CASE STUDY FILTERING & PAGINATION =====
    const caseTabs = document.querySelectorAll('.case-tab');
    const caseCards = Array.from(document.querySelectorAll('.cs-card'));
    const paginationContainer = document.getElementById('csPagination');
    const itemsPerPage = 6;
    let currentPage = 1;
    let filteredCards = [...caseCards];

    function showPage(page) {
        currentPage = page;
        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex = startIndex + itemsPerPage;

        // Hide all cards first
        caseCards.forEach(card => card.classList.add('hidden'));

        // Show only cards for current page
        filteredCards.forEach((card, index) => {
            if (index >= startIndex && index < endIndex) {
                card.classList.remove('hidden');
                card.classList.add('is-visible');
            }
        });

        renderPaginationControls();
    }

    function renderPaginationControls() {
        if (!paginationContainer) return;
        paginationContainer.innerHTML = '';

        const totalPages = Math.ceil(filteredCards.length / itemsPerPage);
        if (totalPages <= 1) {
            paginationContainer.style.display = 'none';
            return;
        }
        paginationContainer.style.display = 'flex';

        // Prev button
        const prevBtn = document.createElement('button');
        prevBtn.className = `cs-pagination-btn ${currentPage === 1 ? 'disabled' : ''}`;
        prevBtn.innerHTML = `&larr; Prev`;
        prevBtn.disabled = currentPage === 1;
        prevBtn.addEventListener('click', () => {
            if (currentPage > 1) {
                showPage(currentPage - 1);
                scrollToGrid();
            }
        });
        paginationContainer.appendChild(prevBtn);

        // Page numbers
        for (let i = 1; i <= totalPages; i++) {
            const pageBtn = document.createElement('button');
            pageBtn.className = `cs-pagination-btn ${currentPage === i ? 'active' : ''}`;
            pageBtn.textContent = i;
            pageBtn.addEventListener('click', () => {
                showPage(i);
                scrollToGrid();
            });
            paginationContainer.appendChild(pageBtn);
        }

        // Next button
        const nextBtn = document.createElement('button');
        nextBtn.className = `cs-pagination-btn ${currentPage === totalPages ? 'disabled' : ''}`;
        nextBtn.innerHTML = `Next &rarr;`;
        nextBtn.disabled = currentPage === totalPages;
        nextBtn.addEventListener('click', () => {
            if (currentPage < totalPages) {
                showPage(currentPage + 1);
                scrollToGrid();
            }
        });
        paginationContainer.appendChild(nextBtn);
    }

    function scrollToGrid() {
        const gridSection = document.querySelector('.cs-grid-section');
        if (gridSection) {
            gridSection.scrollIntoView({ behavior: 'smooth' });
        }
    }

    // Filter tab listener
    caseTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const category = tab.dataset.category;
            
            // Toggle active tab class
            caseTabs.forEach(t => t.classList.toggle('active', t === tab));
            
            // Filter card elements array
            filteredCards = caseCards.filter(card => {
                const cardCategory = card.dataset.category;
                return category === 'all' || cardCategory === category;
            });

            // Toggle empty state if no matches
            const emptyState = document.querySelector('.cs-empty-state');
            if (emptyState) {
                if (filteredCards.length === 0) {
                    emptyState.style.display = 'block';
                } else {
                    emptyState.style.display = 'none';
                }
            }

            // Show first page of filtered cards
            showPage(1);
        });
    });

    // Initialize pagination on load
    showPage(1);

    // ===== TESTIMONIALS AUTO SLIDER =====
    const testimonialSlider = document.getElementById('csTestimonialsSlider');
    const testimonialTrack = document.getElementById('csTestimonialsTrack');
    const testimonialDots = document.getElementById('csTestimonialsDots');

    if (testimonialSlider && testimonialTrack) {
        const testimonialCards = Array.from(testimonialTrack.querySelectorAll('.cs-testimonial-card'));
        let testimonialIndex = 0;
        let testimonialTimer = null;

        function getTestimonialsPerView() {
            if (window.innerWidth <= 767) return 1;
            if (window.innerWidth <= 991) return 2;
            return 3;
        }

        function getTestimonialsGap() {
            if (window.innerWidth <= 767) return 20;
            if (window.innerWidth <= 991) return 24;
            return 30;
        }

        function getMaxTestimonialIndex() {
            return Math.max(0, testimonialCards.length - getTestimonialsPerView());
        }

        function renderTestimonialDots() {
            if (!testimonialDots) return;

            const dotCount = getMaxTestimonialIndex() + 1;
            testimonialDots.innerHTML = '';

            if (dotCount <= 1) {
                testimonialDots.style.display = 'none';
                return;
            }

            testimonialDots.style.display = 'flex';

            for (let i = 0; i < dotCount; i++) {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.className = `cs-testimonials-dot ${i === testimonialIndex ? 'active' : ''}`;
                dot.setAttribute('aria-label', `Show feedback set ${i + 1}`);
                dot.addEventListener('click', () => {
                    testimonialIndex = i;
                    updateTestimonialsSlider();
                    restartTestimonialsAutoplay();
                });
                testimonialDots.appendChild(dot);
            }
        }

        function updateTestimonialsSlider() {
            const cardWidth = testimonialCards[0] ? testimonialCards[0].getBoundingClientRect().width : 0;
            const translateX = testimonialIndex * (cardWidth + getTestimonialsGap());
            testimonialTrack.style.transform = `translateX(-${translateX}px)`;

            if (testimonialDots) {
                testimonialDots.querySelectorAll('.cs-testimonials-dot').forEach((dot, index) => {
                    dot.classList.toggle('active', index === testimonialIndex);
                });
            }
        }

        function goToNextTestimonialSet() {
            const maxIndex = getMaxTestimonialIndex();
            if (maxIndex === 0) return;

            testimonialIndex = testimonialIndex >= maxIndex ? 0 : testimonialIndex + 1;
            updateTestimonialsSlider();
        }

        function startTestimonialsAutoplay() {
            clearInterval(testimonialTimer);
            if (getMaxTestimonialIndex() === 0) return;
            testimonialTimer = setInterval(goToNextTestimonialSet, 4200);
        }

        function restartTestimonialsAutoplay() {
            startTestimonialsAutoplay();
        }

        function syncTestimonialsLayout() {
            testimonialIndex = Math.min(testimonialIndex, getMaxTestimonialIndex());
            renderTestimonialDots();
            updateTestimonialsSlider();
            startTestimonialsAutoplay();
        }

        testimonialSlider.addEventListener('mouseenter', () => clearInterval(testimonialTimer));
        testimonialSlider.addEventListener('mouseleave', startTestimonialsAutoplay);
        window.addEventListener('resize', syncTestimonialsLayout);

        syncTestimonialsLayout();
    }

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
