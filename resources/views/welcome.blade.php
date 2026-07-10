<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="7Needle is a high-tech business consulting firm offering website development, software, SEO, e-commerce, AR/VR, and digital strategy services worldwide.">
    <title>7Needle - High-Tech Business Consulting</title>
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
        <a href="#" class="logo">
            <img src="{{ asset('logo/logo.png') }}" alt="7Needle Logo">
        </a>
        <ul class="nav-links">
            <li><a href="#">Home</a></li>
            <li><a href="/case-studies">Case Studies</a></li>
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

<!-- ===== SECTION 1: HERO ===== -->
<section class="hero-section" id="home">
    <!-- Abstract wavy vector lines decoration on the bottom-left -->
    <div class="process-bg-decoration">
        <svg viewBox="0 0 400 400" fill="none" stroke="rgba(255,255,255,0.03)" xmlns="http://www.w3.org/2000/svg">
            <path d="M-100,200 C100,300 200,100 400,200" stroke-width="1.5" />
            <path d="M-100,220 C100,320 200,120 400,220" stroke-width="1.5" />
            <path d="M-100,240 C100,340 200,140 400,240" stroke-width="1.5" />
            <path d="M-100,260 C100,360 200,160 400,260" stroke-width="1.5" />
            <path d="M-100,280 C100,380 200,180 400,280" stroke-width="1.5" />
            <path d="M-100,300 C100,400 200,200 400,300" stroke-width="1.5" />
        </svg>
    </div>
    <div class="hero-inner">
        <div class="hero-content">
            <h1 class="hero-title">{!! $settings['hero_title'] ?? 'Big Ideas, Delivered in<br><span class="highlight">Bite-Sized Brilliance</span>' !!}</h1>
            <p class="hero-desc">{{ $settings['hero_desc'] ?? 'We design, build, and market digital experiences that move the needle - websites, content, and campaigns that actually convert.' }}</p>
            <div class="hero-buttons">
                <a href="{{ $settings['hero_btn_link'] ?? '/contact' }}" class="btn-primary">
                    {{ $settings['hero_btn_text'] ?? 'Schedule A Consultation' }}
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>
        </div>
        <div class="hero-images">
            <div class="deco-dots"></div>
            <div class="hero-img-main">
                <img src="{{ $settings['hero_img_main'] ?? 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=600&h=600&fit=crop' }}" alt="Team collaboration" loading="eager" fetchpriority="high">
            </div>
            <div class="hero-img-small">
                <img src="{{ $settings['hero_img_small'] ?? 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=400&h=400&fit=crop' }}" alt="Business meeting" loading="eager">
            </div>
        </div>
    </div>
</section>

<!-- ===== SECTION 5: CASE STUDIES ===== -->
<section class="case-studies-section" id="case-studies">
    <div class="container">
        <div class="section-header reveal-on-scroll" style="text-align: center; margin-bottom: 40px;">
            <span class="section-label" style="background: linear-gradient(135deg, #0cb7a0, #00d4ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight: 700; letter-spacing: 2.5px;">CASE STUDIES</span>
            <h2 style="font-size: 38px; font-weight: 800; color: var(--text-dark); margin-top: 12px;">Successful Projects Overview</h2>
        </div>

        @if(!empty($caseStudiesData['categories']))
            <div class="case-tabs-wrapper reveal-on-scroll">
                <div class="case-tabs-container">
                    @foreach($caseStudiesData['categories'] as $index => $cat)
                        <div class="case-tab {{ $index === 0 ? 'active' : '' }}" data-category="{{ $cat['slug'] }}">{{ $cat['name'] }}</div>
                    @endforeach
                </div>
            </div>

            <div class="case-content-grid reveal-on-scroll">
                <!-- Left Column: Project Cards -->
                <div class="case-projects-column">
                    @foreach($caseStudiesData['categories'] as $index => $cat)
                        <div class="case-projects-group {{ $index === 0 ? 'active' : '' }}" data-category="{{ $cat['slug'] }}">
                            @php
                                $matchedStudies = array_filter($caseStudiesData['case_studies'] ?? [], function($cs) use ($cat) {
                                    return $cs['category_slug'] === $cat['slug'];
                                });
                            @endphp
                            @if(count($matchedStudies) > 0)
                                @foreach($matchedStudies as $cs)
                                    <a href="{{ route('case-studies.show', $cs['id']) }}" class="case-project-card">
                                        <img src="{{ $cs['image_url'] }}" alt="{{ $cs['title'] }}" loading="lazy" decoding="async">
                                        <div class="case-project-hover-title">{{ $cs['title'] }}</div>
                                    </a>
                                @endforeach
                            @else
                                <div class="cs-empty-state">
                                    No case studies found. We will update this ASAP.
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                
                <!-- Right Column: Category Details Card -->
                <div class="case-details-column">
                    @foreach($caseStudiesData['categories'] as $index => $cat)
                        <div class="case-details-card {{ $index === 0 ? 'active' : '' }}" data-category="{{ $cat['slug'] }}">
                            <div class="case-details-icon">
                                {!! $cat['icon'] !!}
                            </div>
                            <h3>{{ $cat['name'] }}</h3>
                            <p>{{ $cat['description'] }}</p>
                            <a href="/case-studies" class="case-action-btn">
                                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" /></svg>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="cs-empty-state">
                No case study categories created yet. Please add categories in the admin settings panel.
            </div>
        @endif
    </div>
</section>

<!-- ===== SECTION 2: CLIENT LOGOS ===== -->
<section class="clients-section reveal-on-scroll">
    <div class="clients-inner">
        <p class="clients-label">{{ $settings['client_logos_title'] ?? 'TRUSTED BY LEADING BRANDS WORLDWIDE' }}</p>
        <div class="clients-slider">
            <div class="clients-track">
                <!-- Group 1 -->
                @if(!empty($settings['client_logos']) && is_array($settings['client_logos']))
                    @foreach($settings['client_logos'] as $logo)
                        <div class="client-logo">
                            <img src="{{ $logo }}" style="max-height: 48px; max-width: 140px; width: auto; object-fit: contain;" alt="Client Logo">
                        </div>
                    @endforeach
                @else
                    <div class="client-logo">
                        <svg viewBox="0 0 120 30"><g fill="currentColor"><text x="25" y="21" font-family="Inter" font-weight="800" font-style="italic" font-size="18" letter-spacing="-0.5px">stripe</text></g></svg>
                    </div>
                    <div class="client-logo">
                        <svg viewBox="0 0 120 30"><g fill="currentColor"><circle cx="16" cy="10" r="2.5"/><rect x="20" y="7.5" width="5" height="5" rx="2"/><circle cx="20" cy="20" r="2.5"/><rect x="13.5" y="17.5" width="5" height="5" rx="2"/><text x="32" y="20" font-family="Inter" font-weight="700" font-size="15" letter-spacing="-0.5px">slack</text></g></svg>
                    </div>
                    <div class="client-logo">
                        <svg viewBox="0 0 120 30"><g fill="currentColor"><circle cx="20" cy="15" r="9" fill="none" stroke="currentColor" stroke-width="2"/><path d="M15 13.5c2.5-1 5.5-1 8 0M16.5 16c2-0.8 4-0.8 6 0M18 18.5c1.2-0.5 2.5-0.5 3.7 0" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><text x="35" y="20" font-family="Inter" font-weight="700" font-size="14">Spotify</text></g></svg>
                    </div>
                    <div class="client-logo">
                        <svg viewBox="0 0 120 30"><g fill="currentColor"><path d="M18 7c-1.5 0-3 1.5-4 3-1 1.5-1 3.5 0 5s2.5 3 4 3 3-1.5 4-3c1-1.5 1-3.5 0-5-1-1.5-2.5-3-4-3zm0 2c0.8 0 1.5 0.8 2 1.5 0.5 0.8 0.5 2 0 2.8s-1.2 1.7-2 1.7-1.5-0.8-2-1.7-0.5-2 0-2.8c0.5-0.8 1.2-1.5 2-1.5z"/><text x="30" y="20" font-family="Inter" font-weight="700" font-size="14" letter-spacing="-0.5px">airbnb</text></g></svg>
                    </div>
                    <div class="client-logo">
                        <svg viewBox="0 0 120 30"><g fill="currentColor"><rect x="15" y="5" width="9" height="9"/><rect x="26" y="5" width="9" height="9"/><rect x="15" y="16" width="9" height="9"/><rect x="26" y="16" width="9" height="9"/><text x="40" y="20" font-family="Inter" font-weight="700" font-size="14" letter-spacing="-0.5px">Microsoft</text></g></svg>
                    </div>
                    <div class="client-logo">
                        <svg viewBox="0 0 120 30"><g fill="currentColor"><text x="15" y="21" font-family="Inter" font-weight="700" font-size="18" letter-spacing="-0.8px">Google</text></g></svg>
                    </div>
                @endif

                <!-- Group 2 (Duplicated for Marquee Loop) -->
                @if(!empty($settings['client_logos']) && is_array($settings['client_logos']))
                    @foreach($settings['client_logos'] as $logo)
                        <div class="client-logo">
                            <img src="{{ $logo }}" style="max-height: 48px; max-width: 140px; width: auto; object-fit: contain;" alt="Client Logo">
                        </div>
                    @endforeach
                @else
                    <div class="client-logo">
                        <svg viewBox="0 0 120 30"><g fill="currentColor"><text x="25" y="21" font-family="Inter" font-weight="800" font-style="italic" font-size="18" letter-spacing="-0.5px">stripe</text></g></svg>
                    </div>
                    <div class="client-logo">
                        <svg viewBox="0 0 120 30"><g fill="currentColor"><circle cx="16" cy="10" r="2.5"/><rect x="20" y="7.5" width="5" height="5" rx="2"/><circle cx="20" cy="20" r="2.5"/><rect x="13.5" y="17.5" width="5" height="5" rx="2"/><text x="32" y="20" font-family="Inter" font-weight="700" font-size="15" letter-spacing="-0.5px">slack</text></g></svg>
                    </div>
                    <div class="client-logo">
                        <svg viewBox="0 0 120 30"><g fill="currentColor"><circle cx="20" cy="15" r="9" fill="none" stroke="currentColor" stroke-width="2"/><path d="M15 13.5c2.5-1 5.5-1 8 0M16.5 16c2-0.8 4-0.8 6 0M18 18.5c1.2-0.5 2.5-0.5 3.7 0" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><text x="35" y="20" font-family="Inter" font-weight="700" font-size="14">Spotify</text></g></svg>
                    </div>
                    <div class="client-logo">
                        <svg viewBox="0 0 120 30"><g fill="currentColor"><path d="M18 7c-1.5 0-3 1.5-4 3-1 1.5-1 3.5 0 5s2.5 3 4 3 3-1.5 4-3c1-1.5 1-3.5 0-5-1-1.5-2.5-3-4-3zm0 2c0.8 0 1.5 0.8 2 1.5 0.5 0.8 0.5 2 0 2.8s-1.2 1.7-2 1.7-1.5-0.8-2-1.7-0.5-2 0-2.8c0.5-0.8 1.2-1.5 2-1.5z"/><text x="30" y="20" font-family="Inter" font-weight="700" font-size="14" letter-spacing="-0.5px">airbnb</text></g></svg>
                    </div>
                    <div class="client-logo">
                        <svg viewBox="0 0 120 30"><g fill="currentColor"><rect x="15" y="5" width="9" height="9"/><rect x="26" y="5" width="9" height="9"/><rect x="15" y="16" width="9" height="9"/><rect x="26" y="16" width="9" height="9"/><text x="40" y="20" font-family="Inter" font-weight="700" font-size="14" letter-spacing="-0.5px">Microsoft</text></g></svg>
                    </div>
                    <div class="client-logo">
                        <svg viewBox="0 0 120 30"><g fill="currentColor"><text x="15" y="21" font-family="Inter" font-weight="700" font-size="18" letter-spacing="-0.8px">Google</text></g></svg>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- ===== SECTION 10: ABOUT US ===== -->
<section class="about-section" id="about">
    <div class="about-inner">
        <div class="about-images reveal-left">
            <div class="about-deco-dots"></div>
            <div class="about-img-left">
                <img src="{{ $settings['about_img_left'] ?? 'https://images.unsplash.com/photo-1553877522-43269d4ea984?w=500&h=700&fit=crop' }}" alt="Business analysis" loading="lazy" decoding="async">
            </div>
            <div class="about-img-right">
                <img src="{{ $settings['about_img_right'] ?? 'https://images.unsplash.com/photo-1600880292089-90a7e086ee0c?w=500&h=700&fit=crop' }}" alt="Team working" loading="lazy" decoding="async">
            </div>
            <div class="about-badge-circle">
                <span class="stat-num">{{ $settings['about_badge_number'] ?? '3+' }}</span>
                {{ $settings['about_badge_label'] ?? 'Years of Excellence' }}
            </div>
        </div>
        <div class="about-content reveal-right">
            <div class="section-label">ABOUT 7NEEDLE</div>
            <h2>{{ $settings['about_title'] ?? 'Who We Are and Why It Matters' }}</h2>
            <p>{{ $settings['about_desc'] ?? "We started 7Needle because we believed most consulting firms were selling fancy slides instead of real change. 3 years and 500+ clients later, that belief hasn't changed. We're a team of 50+ consultants who actually enjoy rolling up our sleeves and getting things done — no egos, no jargon, just results." }}</p>
            <a href="/contact" class="btn-primary">
                Get In Touch
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>
    </div>
</section>



<!-- ===== SECTION 4: WHAT WE'RE OFFERING ===== -->
<section class="services-section" id="services">
    <div class="container">
        <!-- New Header Split Layout -->
        <div class="services-header reveal-on-scroll">
            <div class="services-header-left">
                <span class="section-label">WHAT WE'RE OFFERING</span>
                <h2>Providing comprehensive,<br>professional<br>IT services.</h2>
            </div>
            <div class="services-header-right">
                <p>A fundamental aspect of IT services, involving the design, implementation, and maintenance of software and servers.</p>
            </div>
        </div>
        
        <div class="services-grid">
            <!-- Card 1: AI Development -->
            <div class="service-card reveal-on-scroll" style="transition-delay: 0.05s">
                <div class="service-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" /><path d="M9 3v3M15 3v3M9 18v3M15 18v3M3 9h3M3 15h3M18 9h3M18 15h3M9 9h6v6H9z" /></svg>
                </div>
                <h4>AI Development</h4>
                <p>Building smart solutions, machine learning models, and GenAI integrations.</p>
            </div>

            <!-- Card 2: AR/VR Development -->
            <div class="service-card reveal-on-scroll" style="transition-delay: 0.1s">
                <div class="service-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" /><polyline points="3.27 6.96 12 12.01 20.73 6.96" /><line x1="12" y1="22.08" x2="12" y2="12" /></svg>
                </div>
                <h4>AR/VR Development</h4>
                <p>Creating immersive AR and VR experiences for all industries.</p>
            </div>

            <!-- Card 3: Website Development -->
            <div class="service-card reveal-on-scroll" style="transition-delay: 0.15s">
                <div class="service-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2" /><path d="M3 10h18M8 14h.01M12 14h.01M16 14h.01" /></svg>
                </div>
                <h4>Website Development</h4>
                <p>Comprehensive website development solutions for businesses of all sizes.</p>
            </div>
            
            <!-- Card 4: UX & UI Design and Consulting -->
            <div class="service-card reveal-on-scroll" style="transition-delay: 0.2s">
                <div class="service-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="12" rx="2" /><path d="M12 16v4M8 20h8" /></svg>
                </div>
                <h4>UX & UI Design and Consulting</h4>
                <p>Crafting intuitive user experiences with expert design and consulting.</p>
            </div>
            
            <!-- Card 5: Software Development -->
            <div class="service-card reveal-on-scroll" style="transition-delay: 0.25s">
                <div class="service-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.684 10.742l5.632-2.816m-5.632 4.148l5.632 2.816M12 12a3 3 0 11-6 0 3 3 0 016 0zm6-5a3 3 0 11-6 0 3 3 0 016 0zm0 10a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                </div>
                <h4>Software Development</h4>
                <p>Custom software development to address your unique business needs.</p>
            </div>
            
            <!-- Card 6: E Commerce Development -->
            <div class="service-card reveal-on-scroll" style="transition-delay: 0.05s">
                <div class="service-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1" /><circle cx="20" cy="21" r="1" /><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" /><path d="M15 10V6m-2 2h4" /></svg>
                </div>
                <h4>E Commerce Development</h4>
                <p>Comprehensive e-commerce development to boost your online sales.</p>
            </div>
            
            <!-- Card 7: Search Engine Optimization -->
            <div class="service-card reveal-on-scroll" style="transition-delay: 0.1s">
                <div class="service-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2" /><path d="M3 10h18M8 14h.01" /><circle cx="15" cy="15" r="2" /><path d="M17 17l2.5 2.5" /></svg>
                </div>
                <h4>Search Engine Optimization</h4>
                <p>Boost your online visibility with expert search engine optimization (SEO).</p>
            </div>
            
            <!-- Card 8: Maintenance and Support -->
            <div class="service-card reveal-on-scroll" style="transition-delay: 0.15s">
                <div class="service-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><circle cx="12" cy="12" r="3" /></svg>
                </div>
                <h4>Maintenance and Support</h4>
                <p>Consistent maintenance to ensure your website and software perform at their best.</p>
            </div>
            
            <!-- Card 9: Game Development -->
            <div class="service-card reveal-on-scroll" style="transition-delay: 0.2s">
                <div class="service-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.684 10.742l5.632-2.816m-5.632 4.148l5.632 2.816M12 12a3 3 0 11-6 0 3 3 0 016 0zm6-5a3 3 0 11-6 0 3 3 0 016 0zm0 10a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                </div>
                <h4>Game Development</h4>
                <p>Developing engaging, interactive games for multiple platforms.</p>
            </div>
            
            <!-- Card 10: Website Solution Consultancy -->
            <div class="service-card reveal-on-scroll" style="transition-delay: 0.25s">
                <div class="service-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2" stroke-dasharray="3 3" /><path d="M3 10h18" /></svg>
                </div>
                <h4>Website Solution Consultancy</h4>
                <p>Expert consultation for website development and digital strategy.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== SECTION 8: INTERESTING ARTICLES ===== -->
<section class="articles-section" id="articles">
    <div class="container">
        <div class="section-header reveal-on-scroll">
            <span class="section-label">INSIGHTS</span>
            <h2>From Our Blog</h2>
            <p>Things we've written. Some practical advice, some big-picture thinking. All from people who work in this stuff every day.</p>
        </div>
        <div class="articles-grid">
            <article class="article-card reveal-on-scroll" style="transition-delay: 0.1s">
                <div class="article-cover">
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&h=400&fit=crop" alt="Article" loading="lazy" decoding="async">
                    <span class="article-tag">AI</span>
                </div>
                <div class="article-body">
                    <h4><a href="#">What We've Learned Running GenAI in Production for a Year</a></h4>
                    <div class="article-meta">
                        <div class="author">
                            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=100&h=100&fit=crop&crop=face" alt="Author">
                            <span>Sarah Chen</span>
                        </div>
                        <span>&middot;</span>
                        <span>Jun 12, 2026</span>
                        <div class="reading-time">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            5 min read
                        </div>
                    </div>
                </div>
            </article>
            <article class="article-card reveal-on-scroll" style="transition-delay: 0.2s">
                <div class="article-cover">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600&h=400&fit=crop" alt="Article" loading="lazy" decoding="async">
                    <span class="article-tag">Cloud</span>
                </div>
                <div class="article-body">
                    <h4><a href="#">Why We Ditched Our Single Cloud Provider (And What We Learned)</a></h4>
                    <div class="article-meta">
                        <div class="author">
                            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop&crop=face" alt="Author">
                            <span>Marcus Rivera</span>
                        </div>
                        <span>&middot;</span>
                        <span>Jun 8, 2026</span>
                        <div class="reading-time">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            7 min read
                        </div>
                    </div>
                </div>
            </article>
            <article class="article-card reveal-on-scroll" style="transition-delay: 0.3s">
                <div class="article-cover">
                    <img src="https://images.unsplash.com/photo-1553877522-43269d4ea984?w=600&h=400&fit=crop" alt="Article" loading="lazy" decoding="async">
                    <span class="article-tag">Strategy</span>
                </div>
                <div class="article-body">
                    <h4><a href="#">Digital Transformation: A Realistic Guide for Mid-Sized Companies</a></h4>
                    <div class="article-meta">
                        <div class="author">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=face" alt="Author">
                            <span>James Okonkwo</span>
                        </div>
                        <span>&middot;</span>
                        <span>Jun 3, 2026</span>
                        <div class="reading-time">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            6 min read
                        </div>
                    </div>
                </div>
            </article>
        </div>
        <div class="articles-cta reveal-on-scroll">
            <a href="/blog" class="btn-outline">
                View All Articles &rarr;
            </a>
        </div>
    </div>
</section>

<!-- ===== SECTION 7: CAREERS / JOB VACANCIES ===== -->
<section class="careers-section" id="careers">
    <div class="container">
        <div class="section-header reveal-on-scroll">
            <span class="section-label">WE ARE HIRING</span>
            <h2>Join the 7Needle Team</h2>
            <p>We're looking for builders, thinkers, and innovators to work on cutting-edge technologies. Explore our open positions and build the future with us.</p>
        </div>
        
        <div class="jobs-grid">
            <!-- Job 1 -->
            <div class="job-card reveal-on-scroll" style="transition-delay: 0.1s">
                <div class="job-card-header">
                    <span class="job-badge">Full-time</span>
                    <span class="job-location">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Colombo, Sri Lanka
                    </span>
                </div>
                <h4 class="job-title">AI / Machine Learning Engineer</h4>
                <p class="job-description">Design and deploy high-performance LLM agents, implement custom GenAI integrations, and build scalable machine learning inference pipelines.</p>
                <div class="job-tech-tags">
                    <span class="tech-tag">Python</span>
                    <span class="tech-tag">PyTorch</span>
                    <span class="tech-tag">LangChain</span>
                    <span class="tech-tag">AWS</span>
                </div>
                <div class="job-card-footer">
                    <span class="job-salary">$90k - $130k / year</span>
                    <a href="/careers" class="job-apply-btn">
                        Apply Now
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" /></svg>
                    </a>
                </div>
            </div>

            <!-- Job 2 -->
            <div class="job-card reveal-on-scroll" style="transition-delay: 0.2s">
                <div class="job-card-header">
                    <span class="job-badge">Full-time</span>
                    <span class="job-location">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Colombo, Sri Lanka
                    </span>
                </div>
                <h4 class="job-title">Senior Full-Stack Engineer (Laravel & React)</h4>
                <p class="job-description">Lead the development of scalable SaaS architectures, secure API integrations, and robust database systems while creating smooth reactive user interfaces.</p>
                <div class="job-tech-tags">
                    <span class="tech-tag">Laravel</span>
                    <span class="tech-tag">React</span>
                    <span class="tech-tag">Vite</span>
                    <span class="tech-tag">MySQL</span>
                </div>
                <div class="job-card-footer">
                    <span class="job-salary">$85k - $120k / year</span>
                    <a href="/careers" class="job-apply-btn">
                        Apply Now
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" /></svg>
                    </a>
                </div>
            </div>

            <!-- Job 3 -->
            <div class="job-card reveal-on-scroll" style="transition-delay: 0.3s">
                <div class="job-card-header">
                    <span class="job-badge">Full-time</span>
                    <span class="job-location">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Colombo, Sri Lanka
                    </span>
                </div>
                <h4 class="job-title">AR / VR Unity Developer</h4>
                <p class="job-description">Create cutting-edge immersive spatial computing experiences, design virtual twins, and develop interactive training solutions on multiple platforms.</p>
                <div class="job-tech-tags">
                    <span class="tech-tag">Unity</span>
                    <span class="tech-tag">C#</span>
                    <span class="tech-tag">OpenXR</span>
                    <span class="tech-tag">VisionOS</span>
                </div>
                <div class="job-card-footer">
                    <span class="job-salary">$90k - $125k / year</span>
                    <a href="/careers" class="job-apply-btn">
                        Apply Now
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" /></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>




<!-- ===== SECTION 11: CONTACT US ===== -->
<section class="contact-section" id="contact">
    <div class="contact-inner">
        <div class="contact-info reveal-left">
            <h2>Let's Talk</h2>
            <p>Got a project in mind? A problem you can't solve? Or just curious what we do? Drop us a line — we're always up for a good conversation.</p>
            <div class="contact-details">
                <div class="contact-detail">
                    <div class="contact-detail-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <h5>Our Address</h5>
                        <span>93, Kinsey Rd,<br>Colombo 08, Sri Lanka</span>
                    </div>
                </div>
                <div class="contact-detail">
                    <div class="contact-detail-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h5>Email Us</h5>
                        <span>info@7needle.com</span>
                    </div>
                </div>
                <div class="contact-detail">
                    <div class="contact-detail-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <div>
                        <h5>Phone</h5>
                        <span>+94 77 306 7773</span>
                    </div>
                </div>
            </div>
            <div class="contact-social">
                <a href="#" aria-label="Facebook">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </a>
                <a href="#" aria-label="Instagram">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                </a>
                <a href="#" aria-label="LinkedIn">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                </a>
                <a href="#" aria-label="X (Twitter)">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </a>
            </div>
        </div>
        <div class="contact-form reveal-right">
            <form>
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" placeholder="John Doe">
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" placeholder="john@company.com">
                </div>
                <div class="form-group">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" placeholder="How can we help?">
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" placeholder="Tell us about your project..."></textarea>
                </div>
                <button type="submit" class="btn-primary">
                    Send Message
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19V5m0 0l-7 7m7-7l7 7"/></svg>
                </button>
            </form>
        </div>
    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="site-footer">
    <div class="footer-glow"></div>
    <div class="footer-glow-alt"></div>
    <div class="footer-inner">
        <div class="footer-brand reveal-on-scroll">
            <a href="#" class="logo">
                <img src="{{ asset('logo/logo.png') }}" alt="7Needle Logo" style="height: 32px; width: auto; object-fit: contain; filter: brightness(0) invert(1);">
            </a>
            <p>We're a team of <span class="gradient-text-subtle">consultants, engineers, and designers</span> who help businesses make <span class="gradient-text-alt">better decisions</span> with technology. No buzzwords. No fluff. Just practical expertise from people who've been in the trenches.</p>
        </div>
        <div class="footer-col reveal-on-scroll">
            <h5>Company</h5>
            <a href="#">Home</a>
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

    // ===== INTERSECTION OBSERVER (shared) =====
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                // Trigger count-up if this section has counters
                if (entry.target.classList.contains('stats-grid') || entry.target.closest('.stats-grid')) {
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

    // Also watch stats grid separately
    const statsGrid = document.querySelector('.stats-grid');
    if (statsGrid) observer.observe(statsGrid);

    // Process step numbers animation
    const processSteps = document.querySelectorAll('.process-step');
    const stepObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
            }
        });
    }, { threshold: 0.3 });
    processSteps.forEach(step => stepObserver.observe(step));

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
    let lastScroll = 0;
    window.addEventListener('scroll', function() {
        const currentScroll = window.pageYOffset || document.documentElement.scrollTop;
        if (currentScroll > 80) {
            navbar.classList.add('nav-scrolled');
        } else {
            navbar.classList.remove('nav-scrolled');
        }
        lastScroll = currentScroll;
    }, { passive: true });

    // ===== CASE STUDY TABS switcher =====
    const caseTabs = document.querySelectorAll('.case-tab');
    const caseProjects = document.querySelectorAll('.case-projects-group');
    const caseDetails = document.querySelectorAll('.case-details-card');

    let autoSwapTimer = null;
    const swapIntervalDuration = 5000; // Auto swap every 5 seconds

    function showCategory(category) {
        caseTabs.forEach(t => {
            t.classList.toggle('active', t.dataset.category === category);
        });
        caseProjects.forEach(group => {
            group.classList.toggle('active', group.dataset.category === category);
        });
        caseDetails.forEach(card => {
            card.classList.toggle('active', card.dataset.category === category);
        });
    }

    function getNextCategory() {
        const activeTab = document.querySelector('.case-tab.active');
        if (!activeTab) return;
        const tabsArray = Array.from(caseTabs);
        const currentIndex = tabsArray.indexOf(activeTab);
        const nextIndex = (currentIndex + 1) % tabsArray.length;
        return tabsArray[nextIndex].dataset.category;
    }

    function startAutoSwap() {
        if (autoSwapTimer) return;
        autoSwapTimer = setInterval(() => {
            const nextCategory = getNextCategory();
            if (nextCategory) {
                showCategory(nextCategory);
            }
        }, swapIntervalDuration);
    }

    function stopAutoSwap() {
        if (autoSwapTimer) {
            clearInterval(autoSwapTimer);
            autoSwapTimer = null;
        }
    }

    function resetAutoSwap() {
        stopAutoSwap();
        startAutoSwap();
    }

    caseTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const category = tab.dataset.category;
            showCategory(category);
            resetAutoSwap();
        });
    });

    if (caseTabs.length > 0) {
        startAutoSwap();
        const caseSection = document.getElementById('case-studies');
        if (caseSection) {
            caseSection.addEventListener('mouseenter', stopAutoSwap);
            caseSection.addEventListener('mouseleave', startAutoSwap);
        }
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