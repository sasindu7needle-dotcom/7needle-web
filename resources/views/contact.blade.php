<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Get in touch with 7Needle. Contact our software engineering and high-tech consulting team to schedule audits or request custom builds.">
    <title>Contact Us - 7Needle</title>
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
            <span class="current">Contact Us</span>
        </div>
        <span class="section-label reveal-on-scroll" style="background: linear-gradient(135deg, #0cb7a0, #00d4ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight: 700; letter-spacing: 2.5px;">{{ $pageSettings['hero_label'] ?? 'GET IN TOUCH' }}</span>
        <h1 class="cs-hero-title reveal-on-scroll">{{ $pageSettings['hero_title'] ?? "Let's Build Something Great Together" }}</h1>
        <p class="cs-hero-desc reveal-on-scroll">{{ $pageSettings['hero_desc'] ?? "Have a project inquiry, a technical challenge, or looking for strategic tech guidance? Drop us a line and let's coordinate." }}</p>
        
        <div class="cs-hero-stats reveal-on-scroll">
            <div class="cs-stat-pill">
                <span class="number">{{ $pageSettings['stat_one_number'] ?? '24h' }}</span> {{ $pageSettings['stat_one_label'] ?? 'Average Response Time' }}
            </div>
            <div class="cs-stat-pill">
                <span class="number">{{ $pageSettings['stat_two_number'] ?? '100%' }}</span> {{ $pageSettings['stat_two_label'] ?? 'Technical Integrity' }}
            </div>
        </div>
    </div>
</section>

<!-- ===== CONTACT MAIN SECTION ===== -->
<section class="contact-page-main" style="padding: 80px 0 100px; position: relative;">
    <div class="container">
        <div class="contact-grid">
            
            <!-- LEFT COLUMN: OFFICE INFO & MAP -->
            <div class="contact-info-col reveal-left">
                <div class="contact-card-subtle">
                    <h3>{{ $pageSettings['info_title'] ?? 'Headquarters' }}</h3>
                    <p style="color: var(--text-gray); margin-bottom: 24px; font-size: 14px;">{{ $pageSettings['info_desc'] ?? 'Visit our offices or connect with us directly via phone or email.' }}</p>
                    
                    <div class="contact-item-row">
                        <div class="icon-box">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <h5>Office Address</h5>
                            <p>{{ $pageSettings['address'] ?? '93, Kinsey Rd, Colombo 08, Sri Lanka' }}</p>
                        </div>
                    </div>
                    
                    <div class="contact-item-row">
                        <div class="icon-box">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <h5>Email Address</h5>
                            <p><a href="mailto:{{ $pageSettings['email'] ?? 'info@7needle.com' }}" style="color: var(--primary-blue); font-weight: 500;">{{ $pageSettings['email'] ?? 'info@7needle.com' }}</a></p>
                        </div>
                    </div>

                    <div class="contact-item-row">
                        <div class="icon-box">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div>
                            <h5>Direct Call</h5>
                            <p>{{ $pageSettings['phone'] ?? '+94 77 306 7773' }}</p>
                        </div>
                    </div>
                </div>

                <div class="contact-card-subtle" style="margin-top: 30px;">
                    <h3>Office Hours</h3>
                    <div class="hours-row">
                        <span>Monday - Friday</span>
                        <span class="hours-badge">{{ $pageSettings['weekday_hours'] ?? '9:00 AM - 5:00 PM' }}</span>
                    </div>
                    <div class="hours-row">
                        <span>Saturday, Sunday & Holidays</span>
                        <span style="color: var(--text-gray); font-size: 13px; font-weight: 500;">{{ $pageSettings['weekend_hours'] ?? 'Closed' }}</span>
                    </div>
                </div>

                <!-- STYLIZED Google Map Placeholder -->
                <div class="contact-map-container reveal-scale" style="margin-top: 30px;">
                    <iframe src="{{ $pageSettings['map_url'] ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.796328362677!2d79.8747704!3d6.9147565!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae2593a55e07d3b%3A0xbc50b07725ecdfab!2s7+Needle+(Pvt)+Ltd!5e0!3m2!1sen!2slk!4v1710000000000!5m2!1sen!2slk' }}" width="100%" height="240" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="7Needle Headquarters"></iframe>
                </div>
            </div>

            <!-- RIGHT COLUMN: CONTACT FORM -->
            <div class="contact-form-col reveal-right">
                <div class="contact-form-card">
                    <h3>{{ $pageSettings['form_title'] ?? 'Project Inquiry Form' }}</h3>
                    <p style="color: var(--text-gray); margin-bottom: 30px; font-size: 14px;">{{ $pageSettings['form_desc'] ?? 'Fill out this form and a consultant will review your query and provide a project overview.' }}</p>
                    
                    <form id="contactPageForm" onsubmit="event.preventDefault(); handleFormSubmit();">
                        <div class="form-row-double">
                            <div class="form-group">
                                <label for="contact_name">Full Name *</label>
                                <input type="text" id="contact_name" placeholder="John Doe" required>
                            </div>
                            <div class="form-group">
                                <label for="contact_email">Email Address *</label>
                                <input type="email" id="contact_email" placeholder="john@company.com" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="contact_company">Company Name</label>
                            <input type="text" id="contact_company" placeholder="Acme Corp">
                        </div>

                        <div class="form-group">
                            <label for="contact_message">Message / Scope Description *</label>
                            <textarea id="contact_message" placeholder="Provide a brief summary of the goals, challenges, or scope you would like to address..." required></textarea>
                        </div>

                        <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; gap: 10px;">
                            Send Inquiry
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </form>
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

    // ===== TOAST NOTIFICATION =====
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

    // ===== FORM SUBMISSION =====
    window.handleFormSubmit = function() {
        const name = document.getElementById('contact_name').value;
        const email = document.getElementById('contact_email').value;
        const company = document.getElementById('contact_company').value;
        const message = document.getElementById('contact_message').value;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch('/api/contact', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                name: name,
                email: email,
                company: company,
                message: message
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const toEmail = encodeURIComponent("{{ $pageSettings['email'] ?? 'info@7needle.com' }}");
                const mailSubject = encodeURIComponent(`Project Inquiry from ${name}`);
                const mailBody = encodeURIComponent(`Project Inquiry Details:\n----------------------------------------\nFull Name: ${name}\nEmail Address: ${email}\nCompany Name: ${company || 'N/A'}\n\nMessage / Scope Description:\n${message}`);
                
                const gmailUrl = `https://mail.google.com/mail/?view=cm&fs=1&to=${toEmail}&su=${mailSubject}&body=${mailBody}`;
                window.open(gmailUrl, '_blank');

                showToast('Inquiry recorded successfully. Gmail tab has been opened.');
                document.getElementById('contactPageForm').reset();
            } else {
                showToast('Error: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error submitting inquiry:', error);
            showToast('An error occurred. Please try again later.', 'error');
        });
    };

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
