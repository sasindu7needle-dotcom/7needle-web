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
                    <a href="{{ $headerSettings['linkedin_url'] ?? '#' }}" target="_blank" aria-label="LinkedIn"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"></path></svg></a>
                </div>
            </li>
        </ul>
        <div class="nav-actions">
            <div class="social-links">
                <a href="{{ $headerSettings['facebook_url'] ?? '#' }}" target="_blank" aria-label="Facebook"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"></path></svg></a>
                <a href="{{ $headerSettings['linkedin_url'] ?? '#' }}" target="_blank" aria-label="LinkedIn"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"></path></svg></a>
            </div>
        </div>
        <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle navigation">
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
        </button>
    </div>
</nav>

<div class="nav-overlay" id="navOverlay"></div>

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
        @php
            $latestCaseStudies = array_slice($caseStudiesData['case_studies'] ?? [], 0, 4);
        @endphp

        @if(!empty($caseStudiesData['categories']))
            <div class="case-tabs-wrapper reveal-on-scroll">
                <div class="case-tabs-container">
                    <div class="case-tab active" data-category="latest">Latest</div>
                    @foreach($caseStudiesData['categories'] as $cat)
                        <div class="case-tab" data-category="{{ $cat['slug'] }}">{{ $cat['name'] }}</div>
                    @endforeach
                </div>
            </div>

            <div class="case-content-grid reveal-on-scroll">
                <!-- Left Column: Project Cards -->
                <div class="case-projects-column">
                    <div class="case-projects-group active" data-category="latest">
                        @if(count($latestCaseStudies) > 0)
                            @foreach($latestCaseStudies as $cs)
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
                    @foreach($caseStudiesData['categories'] as $cat)
                        <div class="case-projects-group" data-category="{{ $cat['slug'] }}">
                            @php
                                $matchedStudies = array_filter($caseStudiesData['case_studies'] ?? [], function($cs) use ($cat) {
                                    return $cs['category_slug'] === $cat['slug'];
                                });
                                $matchedStudies = array_slice($matchedStudies, 0, 4);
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
                    <div class="case-details-card active" data-category="latest">
                        <div class="case-details-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l2.3 6.7H21l-5.4 4 2.1 6.8L12 15.4 6.3 19.5l2.1-6.8L3 8.7h6.7L12 2z"/></svg>
                        </div>
                        <h3>Latest Case Studies</h3>
                        <p>Recently added client success stories from across our project categories.</p>
                        <a href="/case-studies" class="case-action-btn">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" /></svg>
                        </a>
                    </div>
                    @foreach($caseStudiesData['categories'] as $cat)
                        <div class="case-details-card" data-category="{{ $cat['slug'] }}">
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
    @php
        $aboutLeftImage = isset($aboutSettings['about_img_left'])
            ? asset($aboutSettings['about_img_left'])
            : 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=500&h=700&fit=crop';
        $aboutRightImage = isset($aboutSettings['about_img_right'])
            ? asset($aboutSettings['about_img_right'])
            : 'https://images.unsplash.com/photo-1600880292089-90a7e086ee0c?w=500&h=700&fit=crop';
    @endphp
    <div class="about-inner">
        <div class="about-images reveal-left">
            <div class="about-deco-dots"></div>
            <div class="about-img-left">
                <img src="{{ $aboutLeftImage }}" alt="Team meeting" loading="lazy" decoding="async">
            </div>
            <div class="about-img-right">
                <img src="{{ $aboutRightImage }}" alt="Workspace discussion" loading="lazy" decoding="async">
            </div>
            <div class="about-badge-circle">
                <span class="stat-num">{{ $aboutSettings['stat_one_number'] ?? '3+' }}</span>
                {{ $aboutSettings['stat_one_label'] ?? 'Years of Excellence' }}
            </div>
        </div>
        <div class="about-content reveal-right">
            <div class="section-label">{{ $aboutSettings['philosophy_label'] ?? 'OUR PHILOSOPHY' }}</div>
            <h2>{{ $aboutSettings['philosophy_title'] ?? 'Fusing Strategy With Pure Technical Execution' }}</h2>
            <p>{{ $aboutSettings['philosophy_body_one'] ?? 'At 7Needle, we work differently. We partner directly with our clients to fuse marketing strategy, AI-assisted creative, and pixel-perfect engineering into one connected process, instead of three disconnected ones.' }}</p>
            <p>{{ $aboutSettings['philosophy_body_two'] ?? "From AI-generated campaign visuals to custom Laravel built to convert, we've spent years helping brands launch faster, market smarter, and scale infrastructure that holds up under real traffic - not just demo traffic." }}</p>
            <a href="/about" class="btn-primary">
                Learn More About Us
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
                <span class="section-label">{{ $servicesSettings['hero_label'] ?? 'WHAT WE DO' }}</span>
                <h2>{{ $servicesSettings['hero_title'] ?? 'End-to-End Digital Capabilities' }}</h2>
            </div>
            <div class="services-header-right">
                <p>{{ $servicesSettings['hero_desc'] ?? 'We design, build, and optimize high-tech business applications and campaigns that convert visitors, scale traffic, and automate operations.' }}</p>
            </div>
        </div>

        <div class="services-grid">
            @if(!empty($servicesSettings['services']) && is_array($servicesSettings['services']))
                @foreach(array_slice($servicesSettings['services'], 0, 5) as $index => $service)
                    @php
                        $delay = 0.05 * ($index % 5 + 1);
                        $icon = $service['icon'] ?? 'monitor';
                    @endphp
                    <div class="service-card reveal-on-scroll" style="transition-delay: {{ $delay }}s">
                        <div class="service-icon">
                            @if($icon == 'cpu')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" /><path d="M9 3v3M15 3v3M9 18v3M15 18v3M3 9h3M3 15h3M18 9h3M18 15h3M9 9h6v6H9z" /></svg>
                            @elseif($icon == 'box')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" /><polyline points="3.27 6.96 12 12.01 20.73 6.96" /><line x1="12" y1="22.08" x2="12" y2="12" /></svg>
                            @elseif($icon == 'layout')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="12" rx="2" /><path d="M12 16v4M8 20h8" /></svg>
                            @elseif($icon == 'code')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke-linecap="round" stroke-linejoin="round" d="M8.684 10.742l5.632-2.816m-5.632 4.148l5.632 2.816M12 12a3 3 0 11-6 0 3 3 0 016 0zm6-5a3 3 0 11-6 0 3 3 0 016 0zm0 10a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            @elseif($icon == 'shopping-cart')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1" /><circle cx="20" cy="21" r="1" /><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" /><path d="M15 10V6m-2 2h4" /></svg>
                            @elseif($icon == 'search')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2" /><path d="M3 10h18M8 14h.01" /><circle cx="15" cy="15" r="2" /><path d="M17 17l2.5 2.5" /></svg>
                            @elseif($icon == 'settings')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><circle cx="12" cy="12" r="3" /></svg>
                            @elseif($icon == 'gamepad')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="3" /><path d="M12 12h.01M6 12h4M8 10v4M15 11h.01M18 13h.01" /></svg>
                            @elseif($icon == 'briefcase')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2" stroke-dasharray="3 3" /><path d="M3 10h18" /></svg>
                            @else
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2" /><path d="M3 10h18M8 14h.01M12 14h.01M16 14h.01" /></svg>
                            @endif
                        </div>
                        <h4>{{ $service['title'] ?? '' }}</h4>
                        <p>{{ $service['description'] ?? '' }}</p>
                    </div>
                @endforeach
            @else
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
            @endif
        </div>
        <div class="articles-cta reveal-on-scroll">
            <a href="/services" class="btn-outline">
                View All Services &rarr;
            </a>
        </div>
    </div>
</section>

<!-- ===== SECTION 8: INTERESTING ARTICLES ===== -->
<section class="articles-section" id="articles">
    <div class="container">
        @php
            $homeArticles = array_slice($newsSettings['articles'] ?? [], 0, 3);
        @endphp
        <div class="section-header reveal-on-scroll">
            <span class="section-label">{{ $newsSettings['hero_label'] ?? 'UPDATES & INSIGHTS' }}</span>
            <h2>{{ $newsSettings['hero_title'] ?? 'Latest News' }}</h2>
            <p>{{ $newsSettings['hero_desc'] ?? 'Practical advice, deep-dives into emerging tech, and architectural insights written by our engineering and digital consulting teams.' }}</p>
        </div>
        <div class="articles-grid">
            @if(!empty($homeArticles))
                @foreach($homeArticles as $index => $article)
                    @php
                        $articleUrl = !empty($article['id']) ? route('news.show', $article['id']) : '/news';
                    @endphp
                    <article class="article-card reveal-on-scroll" style="transition-delay: {{ 0.1 * ($index + 1) }}s">
                        <div class="article-cover">
                            <a href="{{ $articleUrl }}">
                                <img src="{{ $article['image_url'] ?? 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&h=400&fit=crop' }}" alt="{{ $article['title'] ?? 'News article' }}" loading="lazy" decoding="async">
                            </a>
                        </div>
                        <div class="article-body">
                            <h4><a href="{{ $articleUrl }}">{{ $article['title'] ?? '' }}</a></h4>
                            <p style="font-size: 14px; color: var(--text-gray); margin-bottom: 20px; line-height: 1.5;">{{ $article['description'] ?? '' }}</p>
                            <div class="article-meta">
                                <span>{{ $article['author'] ?? '' }}</span>
                                <span>&middot;</span>
                                <span>{{ $article['date'] ?? '' }}</span>
                                <div class="reading-time">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    {{ $article['read_time'] ?? '' }}
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            @else
                <div class="empty-state-container reveal-on-scroll" style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; border: 1px dashed var(--border-light); border-radius: 12px; background: rgba(255,255,255,0.01);">
                    <h3 style="margin: 0; font-size: 20px; font-weight: 600; color: var(--text-dark);">Currently no articles published.</h3>
                    <p style="margin: 8px 0 0; font-size: 15px; color: var(--text-gray);">It will be updated soon.</p>
                </div>
            @endif
        </div>
        <div class="articles-cta reveal-on-scroll">
            <a href="/news" class="btn-outline">
                View All Articles &rarr;
            </a>
        </div>
    </div>
</section>

<!-- ===== SECTION 7: CAREERS / JOB VACANCIES ===== -->
<section class="careers-section" id="careers">
    <div class="container">
        @php
            $homeJobs = array_slice($careersSettings['jobs'] ?? [], 0, 3);
        @endphp
        <div class="section-header reveal-on-scroll">
            <span class="section-label">{{ $careersSettings['jobs_label'] ?? 'OPENINGS' }}</span>
            <h2>{{ $careersSettings['jobs_title'] ?? 'Active Open Positions' }}</h2>
            <p>{{ $careersSettings['jobs_desc'] ?? 'Explore our current opportunities and apply to join our global engineering and design team.' }}</p>
        </div>

        <div class="jobs-grid">
            @if(!empty($homeJobs))
                @foreach($homeJobs as $index => $job)
                    <div class="job-card reveal-on-scroll" style="transition-delay: {{ 0.1 * ($index + 1) }}s">
                        <div class="job-card-header">
                            <span class="job-badge">{{ $job['type'] ?? 'Full-time' }}</span>
                            <span class="job-location">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $job['location'] ?? '' }}
                            </span>
                        </div>
                        <h4 class="job-title">{{ $job['title'] ?? '' }}</h4>
                        <p class="job-description">{{ $job['description'] ?? '' }}</p>
                        <div class="job-tech-tags">
                            @foreach(array_filter(array_map('trim', explode(',', $job['tags'] ?? ''))) as $tag)
                                <span class="tech-tag">{{ $tag }}</span>
                            @endforeach
                        </div>
                        <div class="job-card-footer">
                            <span class="job-salary">{{ $job['salary'] ?? '' }}</span>
                            <a href="/careers" class="job-apply-btn">
                                Apply Now
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" /></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-state-container reveal-on-scroll" style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; border: 1px dashed var(--border-light); border-radius: 12px; background: rgba(255,255,255,0.01);">
                    <h3 style="margin: 0; font-size: 20px; font-weight: 600; color: var(--text-dark);">Currently no active open vacancies.</h3>
                    <p style="margin: 8px 0 0; font-size: 15px; color: var(--text-gray);">You can still submit a general application from the careers page.</p>
                </div>
            @endif
        </div>
        <div class="articles-cta reveal-on-scroll">
            <a href="/careers" class="btn-outline">
                View All Careers &rarr;
            </a>
        </div>
    </div>
</section>




<!-- ===== SECTION 11: CONTACT US ===== -->
<section class="contact-section" id="contact">
    <div class="contact-inner">
        <div class="contact-info reveal-left">
            <h2>{{ $contactSettings['hero_title'] ?? "Let's Build Something Great Together" }}</h2>
            <p>{{ $contactSettings['hero_desc'] ?? "Have a project inquiry, a technical challenge, or looking for strategic tech guidance? Drop us a line and let's coordinate." }}</p>
            <div class="contact-details">
                <div class="contact-detail">
                    <div class="contact-detail-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <h5>Our Address</h5>
                        <span>{{ $contactSettings['address'] ?? '93, Kinsey Rd, Colombo 08, Sri Lanka' }}</span>
                    </div>
                </div>
                <div class="contact-detail">
                    <div class="contact-detail-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h5>Email Us</h5>
                        <span>{{ $contactSettings['email'] ?? 'info@7needle.com' }}</span>
                    </div>
                </div>
                <div class="contact-detail">
                    <div class="contact-detail-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <div>
                        <h5>Phone</h5>
                        <span>{{ $contactSettings['phone'] ?? '+94 77 306 7773' }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="contact-form reveal-right">
            <form id="homepageContactGmailForm">
                <h3>{{ $contactSettings['form_title'] ?? 'Project Inquiry Form' }}</h3>
                <p style="color: var(--text-gray); margin-bottom: 24px; font-size: 14px;">{{ $contactSettings['form_desc'] ?? 'Fill out this form and a consultant will review your query and provide a project overview.' }}</p>
                <div class="form-group">
                    <label for="homepage_contact_name">Full Name</label>
                    <input type="text" id="homepage_contact_name" placeholder="John Doe" required>
                </div>
                <div class="form-group">
                    <label for="homepage_contact_email">Email Address</label>
                    <input type="email" id="homepage_contact_email" placeholder="john@company.com" required>
                </div>
                <div class="form-group">
                    <label for="homepage_contact_subject">Subject</label>
                    <input type="text" id="homepage_contact_subject" placeholder="How can we help?" required>
                </div>
                <div class="form-group">
                    <label for="homepage_contact_message">Message</label>
                    <textarea id="homepage_contact_message" placeholder="Tell us about your project..." required></textarea>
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

    // ===== HOMEPAGE CONTACT FORM TO GMAIL =====
    const homepageContactForm = document.getElementById('homepageContactGmailForm');
    if (homepageContactForm) {
        homepageContactForm.addEventListener('submit', function(event) {
            event.preventDefault();

            const name = document.getElementById('homepage_contact_name')?.value.trim() || '';
            const email = document.getElementById('homepage_contact_email')?.value.trim() || '';
            const subject = document.getElementById('homepage_contact_subject')?.value.trim() || 'Project Inquiry';
            const message = document.getElementById('homepage_contact_message')?.value.trim() || '';
            const recipient = @json($contactSettings['email'] ?? 'info@7needle.com');
            const body = [
                'Name: ' + name,
                'Email: ' + email,
                '',
                'Message:',
                message
            ].join('\n');

            const gmailUrl = 'https://mail.google.com/mail/?view=cm&fs=1'
                + '&to=' + encodeURIComponent(recipient)
                + '&su=' + encodeURIComponent(subject)
                + '&body=' + encodeURIComponent(body);

            window.open(gmailUrl, '_blank', 'noopener');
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
