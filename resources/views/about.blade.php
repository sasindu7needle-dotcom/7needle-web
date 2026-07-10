<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Learn more about 7Needle's history, core values, leadership team, and milestones in high-tech business consulting.">
    <title>About Us - 7Needle</title>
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
            <li><a href="/case-studies">Case Studies</a></li>
            <li><a href="/about" class="active">About</a></li>
            <li><a href="/services">Services</a></li>
            <li><a href="/careers">Careers</a></li>
            <li><a href="/blog">Blog</a></li>
            <li><a href="/contact">Contact Us</a></li>
        </ul>
        <div class="nav-actions">
            <div class="social-links">
                <a href="#" aria-label="Facebook"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"></path></svg></a>
                <a href="#" aria-label="Instagram"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"></path></svg></a>
                <a href="#" aria-label="LinkedIn"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"></path></svg></a>
                <a href="#" aria-label="X (Twitter)"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"></path></svg></a>
            </div>
        </div>
    </div>
</nav>

<div class="nav-spacer"></div>

<!-- ===== PAGE HERO ===== -->
<section class="about-page-hero">
    <div class="container">
        <div class="cs-breadcrumb reveal-on-scroll">
            <a href="/">Home</a>
            <span class="separator">&rarr;</span>
            <span class="current">About Us</span>
        </div>
        <span class="section-label reveal-on-scroll" style="background: linear-gradient(135deg, #0cb7a0, #00d4ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight: 700; letter-spacing: 2.5px;">WHO WE ARE</span>
        <h1 class="cs-hero-title reveal-on-scroll">We Are Builders, Thinkers & Innovators</h1>
        <p class="cs-hero-desc reveal-on-scroll">At 7Needle, we design, engineer, and optimize high-tech business solutions that propel companies forward in a digital-first economy.</p>
        
        <div class="cs-hero-stats reveal-on-scroll">
            <div class="cs-stat-pill">
                <span class="number">3+</span> Years of Excellence
            </div>
            <div class="cs-stat-pill">
                <span class="number">50+</span> Projects Completed
            </div>
        </div>
    </div>
</section>

<!-- ===== WHO WE ARE IN-DEPTH ===== -->
<section class="about-section" style="padding: 100px 0; background: var(--bg-white);">
    <div class="about-inner">
        <div class="about-images reveal-left">
            <div class="about-deco-dots"></div>
            <div class="about-img-left">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=500&h=700&fit=crop" alt="Team meeting" loading="lazy">
            </div>
            <div class="about-img-right">
                <img src="https://images.unsplash.com/photo-1600880292089-90a7e086ee0c?w=500&h=700&fit=crop" alt="Workspace discussion" loading="lazy">
            </div>
        </div>
        <div class="about-content reveal-right">
            <div class="section-label">OUR PHILOSOPHY</div>
            <h2>Fusing Strategy With Pure Technical Execution</h2>
            <p>At 7Needle, we work differently. We partner directly with our clients to fuse marketing strategy, AI-assisted creative, and pixel-perfect engineering into one connected process, instead of three disconnected ones.</p>
            <p>From AI-generated campaign visuals to custom Laravel built to convert, we've spent years helping brands launch faster, market smarter, and scale infrastructure that holds up under real traffic — not just demo traffic.</p>
        </div>
    </div>
</section>

<!-- ===== CORE VALUES ===== -->
<section class="core-values-section">
    <div class="container">
        <div class="section-header reveal-on-scroll" style="text-align: center; margin-bottom: 50px;">
            <span class="section-label" style="background: linear-gradient(135deg, #0cb7a0, #00d4ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight: 700; letter-spacing: 2.5px;">OUR FOUNDATION</span>
            <h2 style="font-size: 38px; font-weight: 800; color: var(--text-dark); margin-top: 12px;">Core Values We Hold Close</h2>
            <p>These values define how we treat our clients, how we design software, and how we interact as a global team.</p>
        </div>

        <div class="values-grid">
            <!-- Value 1: Integrity -->
            <div class="value-card reveal-on-scroll" style="transition-delay: 0.05s">
                <div class="value-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h4>Integrity</h4>
                <p>We build secure systems, maintain transparent billing practices, and offer realistic scopes and deliverables.</p>
            </div>

            <!-- Value 2: Innovation -->
            <div class="value-card reveal-on-scroll" style="transition-delay: 0.1s">
                <div class="value-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <h4>Innovation</h4>
                <p>From advanced machine learning agents to immersive AR/VR spatial interfaces, we continuously integrate emerging tech.</p>
            </div>

            <!-- Value 3: Collaboration -->
            <div class="value-card reveal-on-scroll" style="transition-delay: 0.15s">
                <div class="value-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <h4>Collaboration</h4>
                <p>We work in lockstep with internal teams, fostering transparent timelines and maintaining high communications standards.</p>
            </div>

            <!-- Value 4: Precision -->
            <div class="value-card reveal-on-scroll" style="transition-delay: 0.2s">
                <div class="value-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <h4>Precision</h4>
                <p>We write clean, well-tested code and architect highly scalable, robust database systems that stand the test of time.</p>
            </div>
        </div>
    </div>
</section>
<!-- ===== MEET THE LEADERSHIP TEAM ===== -->
<section class="team-section">
    <div class="container">
        <div class="section-header reveal-on-scroll">
            <span class="section-label" style="background: linear-gradient(135deg, #0cb7a0, #00d4ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight: 700; letter-spacing: 2.5px;">THE BRAINS</span>
            <h2>Our Leadership Team</h2>
            <p>Driven by industry professionals with decades of cumulative experience in web engineering, AI strategy, and spatial systems design.</p>
        </div>

        <div class="team-grid">
            <!-- Leader 1: Nadeesha Karalage -->
            <div class="team-card reveal-on-scroll" style="transition-delay: 0.05s">
                <div class="team-img-wrapper">
                    <img class="team-img" src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&h=400&fit=crop&crop=face" alt="Nadeesha Karalage" loading="lazy">
                    <div class="team-social-overlay">
                        <a href="#" class="team-social-btn" aria-label="LinkedIn"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.32 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.79M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg></a>
                        <a href="#" class="team-social-btn" aria-label="Twitter"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></a>
                    </div>
                </div>
                <div class="team-info">
                    <h4>Nadeesha Karalage</h4>
                    <span class="team-role">Founder & CEO</span>
                    <p>Visionary developer and tech strategist driving the company towards next-generation software development and learning ecosystems.</p>
                </div>
            </div>

            <!-- Leader 2: Sarah Jenkins -->
            <div class="team-card reveal-on-scroll" style="transition-delay: 0.1s">
                <div class="team-img-wrapper">
                    <img class="team-img" src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&h=400&fit=crop&crop=face" alt="Sarah Jenkins" loading="lazy">
                    <div class="team-social-overlay">
                        <a href="#" class="team-social-btn" aria-label="LinkedIn"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.32 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.79M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg></a>
                        <a href="#" class="team-social-btn" aria-label="Twitter"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></a>
                    </div>
                </div>
                <div class="team-info">
                    <h4>Sarah Jenkins</h4>
                    <span class="team-role">CTO & Co-Founder</span>
                    <p>Enterprise systems architect and scalability expert who designs robust high-throughput database systems and web server integrations.</p>
                </div>
            </div>

            <!-- Leader 3: Marcus Rivera -->
            <div class="team-card reveal-on-scroll" style="transition-delay: 0.15s">
                <div class="team-img-wrapper">
                    <img class="team-img" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=400&fit=crop&crop=face" alt="Marcus Rivera" loading="lazy">
                    <div class="team-social-overlay">
                        <a href="#" class="team-social-btn" aria-label="LinkedIn"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.32 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.79M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg></a>
                        <a href="#" class="team-social-btn" aria-label="Twitter"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></a>
                    </div>
                </div>
                <div class="team-info">
                    <h4>Marcus Rivera</h4>
                    <span class="team-role">Head of AI & ML</span>
                    <p>Leading our smart solutions team, deploying neural architectures, machine learning inference pipelines, and generative agent frameworks.</p>
                </div>
            </div>

            <!-- Leader 4: Emily Watson -->
            <div class="team-card reveal-on-scroll" style="transition-delay: 0.2s">
                <div class="team-img-wrapper">
                    <img class="team-img" src="https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&h=400&fit=crop&crop=face" alt="Emily Watson" loading="lazy">
                    <div class="team-social-overlay">
                        <a href="#" class="team-social-btn" aria-label="LinkedIn"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.32 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.79M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg></a>
                        <a href="#" class="team-social-btn" aria-label="Twitter"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></a>
                    </div>
                </div>
                <div class="team-info">
                    <h4>Emily Watson</h4>
                    <span class="team-role">Head of UX & UI Design</span>
                    <p>Ensuring all applications, dashboards, and digital user portals offer beautiful interface aesthetics and smooth, intuitive client journeys.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== CTA BANNER ===== -->
<section class="cs-cta-section" style="background: var(--bg-white);">
    <div class="container">
        <div class="cs-cta-banner reveal-on-scroll">
            <h2>Ready to Transform Your Operations?</h2>
            <p>Contact our consultants today. We will run an audit on your software stack and draft a custom development plan for your business.</p>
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
            }
        });
    }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });

    document.querySelectorAll('.reveal-on-scroll, .reveal-left, .reveal-right, .reveal-scale').forEach(el => {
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

})();
</script>

</body>
</html>
