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

<!-- ===== NAVBAR ===== -->
<nav class="navbar" id="navbar">
    <div class="navbar-inner">
        <a href="/" class="logo">
            <img src="{{ asset('logo/logo.png') }}" alt="7Needle Logo">
        </a>
        <ul class="nav-links">
            <li><a href="/">Home</a></li>
            <li><a href="/case-studies">Case Studies</a></li>
            <li><a href="/about">About</a></li>
            <li><a href="/services">Services</a></li>
            <li><a href="/careers">Careers</a></li>
            <li><a href="/blog">Blog</a></li>
            <li><a href="/contact" class="active">Contact Us</a></li>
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
<section class="cs-page-hero">
    <div class="container">
        <div class="cs-breadcrumb reveal-on-scroll">
            <a href="/">Home</a>
            <span class="separator">&rarr;</span>
            <span class="current">Contact Us</span>
        </div>
        <span class="section-label reveal-on-scroll" style="background: linear-gradient(135deg, #0cb7a0, #00d4ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight: 700; letter-spacing: 2.5px;">GET IN TOUCH</span>
        <h1 class="cs-hero-title reveal-on-scroll">Let's Build Something Great Together</h1>
        <p class="cs-hero-desc reveal-on-scroll">Have a project inquiry, a technical challenge, or looking for strategic tech guidance? Drop us a line and let's coordinate.</p>
        
        <div class="cs-hero-stats reveal-on-scroll">
            <div class="cs-stat-pill">
                <span class="number">24h</span> Average Response Time
            </div>
            <div class="cs-stat-pill">
                <span class="number">100%</span> Technical Integrity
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
                    <h3>Headquarters</h3>
                    <p style="color: var(--text-gray); margin-bottom: 24px; font-size: 14px;">Visit our offices or connect with us directly via phone or email.</p>
                    
                    <div class="contact-item-row">
                        <div class="icon-box">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <h5>Office Address</h5>
                            <p>93, Kinsey Rd, Colombo 08, Sri Lanka</p>
                        </div>
                    </div>
                    
                    <div class="contact-item-row">
                        <div class="icon-box">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <h5>Email Address</h5>
                            <p><a href="mailto:info@7needle.com" style="color: var(--primary-blue); font-weight: 500;">info@7needle.com</a></p>
                        </div>
                    </div>

                    <div class="contact-item-row">
                        <div class="icon-box">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div>
                            <h5>Direct Call</h5>
                            <p>+94 77 306 7773</p>
                        </div>
                    </div>
                </div>

                <div class="contact-card-subtle" style="margin-top: 30px;">
                    <h3>Office Hours</h3>
                    <div class="hours-row">
                        <span>Monday - Friday</span>
                        <span class="hours-badge">9:00 AM - 5:00 PM</span>
                    </div>
                    <div class="hours-row">
                        <span>Saturday, Sunday & Holidays</span>
                        <span style="color: var(--text-gray); font-size: 13px; font-weight: 500;">Closed</span>
                    </div>
                </div>

                <!-- STYLIZED Google Map Placeholder -->
                <div class="contact-map-container reveal-scale" style="margin-top: 30px;">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.796328362677!2d79.8747704!3d6.9147565!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae2593a55e07d3b%3A0xbc50b07725ecdfab!2s7+Needle+(Pvt)+Ltd!5e0!3m2!1sen!2slk!4v1710000000000!5m2!1sen!2slk" width="100%" height="240" style="border:0; filter: grayscale(1) invert(0.9) contrast(1.1);" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="7Needle Headquarters"></iframe>
                </div>
            </div>

            <!-- RIGHT COLUMN: CONTACT FORM -->
            <div class="contact-form-col reveal-right">
                <div class="contact-form-card">
                    <h3>Project Inquiry Form</h3>
                    <p style="color: var(--text-gray); margin-bottom: 30px; font-size: 14px;">Fill out this form and a consultant will review your query and provide a project overview.</p>
                    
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

                        <div class="form-row-double">
                            <div class="form-group">
                                <label for="contact_company">Company Name</label>
                                <input type="text" id="contact_company" placeholder="Acme Corp">
                            </div>
                            <div class="form-group">
                                <label for="contact_service">Service Interest *</label>
                                <select id="contact_service" required>
                                    <option value="" disabled selected>Select a Service</option>
                                    <option value="Enterprise Custom Software">Enterprise Custom Software</option>
                                    <option value="AI & Machine Learning Consulting">AI & Machine Learning Consulting</option>
                                    <option value="Cloud Architecture & Migration">Cloud Architecture & Migration</option>
                                    <option value="Digital Strategy & Solutions Audit">Digital Strategy & Solutions Audit</option>
                                    <option value="UI/UX Design & Branding">UI/UX Design & Branding</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="contact_budget">Estimated Budget Range *</label>
                            <select id="contact_budget" required>
                                <option value="" disabled selected>Select Budget Range</option>
                                <option value="Under $10,000">Under $10,000</option>
                                <option value="$10,000 - $25,000">$10,000 - $25,000</option>
                                <option value="$25,000 - $50,000">$25,000 - $50,000</option>
                                <option value="$50,000+">$50,000+</option>
                            </select>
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

<!-- ===== SUCCESS OVERLAY MODAL ===== -->
<div id="contactSuccessModal" class="contact-modal-overlay">
    <div class="contact-modal-card">
        <div class="success-icon-wrapper">
            <svg width="40" height="40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        </div>
        <h2>Inquiry Submitted!</h2>
        <p>Thank you for reaching out to 7Needle. We have received your project details and scheduled them for review. One of our technical directors will get in touch with you within 24 hours.</p>
        <button onclick="closeSuccessModal()" class="btn-primary">Return to Homepage</button>
    </div>
</div>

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

    // ===== FORM SUBMISSION =====
    window.handleFormSubmit = function() {
        const name = document.getElementById('contact_name').value;
        const email = document.getElementById('contact_email').value;
        const company = document.getElementById('contact_company').value;
        const service = document.getElementById('contact_service').value;
        const budget = document.getElementById('contact_budget').value;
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
                service: service,
                budget: budget,
                message: message
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const successModal = document.getElementById('contactSuccessModal');
                if (successModal) {
                    successModal.classList.add('active');
                    document.body.style.overflow = 'hidden'; // Lock scrolling
                }
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error submitting inquiry:', error);
            alert('An error occurred. Please try again later.');
        });
    };

    window.closeSuccessModal = function() {
        const successModal = document.getElementById('contactSuccessModal');
        if (successModal) {
            successModal.classList.remove('active');
            document.body.style.overflow = ''; // Unlock scrolling
            document.getElementById('contactPageForm').reset();
            window.location.href = '/';
        }
    };

})();
</script>

</body>
</html>
