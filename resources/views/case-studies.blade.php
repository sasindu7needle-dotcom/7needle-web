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
                <a href="#"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"></path></svg></a>
                <a href="#"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"></path></svg></a>
            </div>
        </div>
    </div>
</nav>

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
                            <img src="{{ $cs['image_url'] }}" alt="{{ $cs['title'] }}" class="cs-card-img" loading="lazy">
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
                <svg class="footer-link-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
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
            <a href="#">
                <svg class="footer-link-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"></path></svg>
                <span>Twitter / X</span>
            </a>
            <a href="#">
                <svg class="footer-link-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"></path></svg>
                <span>Instagram</span>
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

})();
</script>

</body>
</html>
