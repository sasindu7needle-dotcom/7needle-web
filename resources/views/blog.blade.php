<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Read the latest engineering articles, AI deep-dives, strategy updates, and technical insights from the 7Needle consulting team.">
    <title>Blog & Insights - 7Needle</title>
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
            <li><a href="/blog" class="active">Blog</a></li>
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
<section class="cs-page-hero">
    <div class="container">
        <div class="cs-breadcrumb reveal-on-scroll">
            <a href="/">Home</a>
            <span class="separator">&rarr;</span>
            <span class="current">Blog</span>
        </div>
        <span class="section-label reveal-on-scroll" style="background: linear-gradient(135deg, #0cb7a0, #00d4ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight: 700; letter-spacing: 2.5px;">INSIGHTS & THINKING</span>
        <h1 class="cs-hero-title reveal-on-scroll">The 7Needle Blog</h1>
        <p class="cs-hero-desc reveal-on-scroll">Practical advice, deep-dives into emerging tech, and architectural insights written by our engineering and digital consulting teams.</p>
        
        <div class="cs-hero-stats reveal-on-scroll">
            <div class="cs-stat-pill">
                <span class="number">8+</span> Articles Published
            </div>
            <div class="cs-stat-pill">
                <span class="number">5+</span> Contributors
            </div>
        </div>
    </div>
</section>

<!-- ===== BLOG CONTENT WRAPPER ===== -->
<section class="blog-main-section" style="padding: 60px 0 100px; position: relative;">
    <div class="container">
        
        <!-- ===== SEARCH & FILTER BAR ===== -->
        <div class="blog-controls-wrapper reveal-on-scroll">
            <div class="blog-search-container">
                <svg class="search-icon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" id="blogSearchInput" placeholder="Search articles by title or keyword..." aria-label="Search articles">
            </div>
            
            <div class="blog-tabs-container">
                <div class="blog-tab active" data-category="all">All</div>
                <div class="blog-tab" data-category="AI">AI</div>
                <div class="blog-tab" data-category="Cloud">Cloud</div>
                <div class="blog-tab" data-category="Strategy">Strategy</div>
                <div class="blog-tab" data-category="Development">Development</div>
                <div class="blog-tab" data-category="Design">Design</div>
            </div>
        </div>

        <!-- ===== ARTICLES GRID ===== -->
        <div class="articles-grid" id="blogGrid" style="margin-top: 24px;">
            
            <!-- Card 0: AI (Previously Featured) -->
            <article class="article-card reveal-on-scroll" data-category="AI" data-search-terms="What We've Learned Running GenAI in Production for a Year sarah chen token latency llm routing cost fallback models">
                <div class="article-cover">
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&h=400&fit=crop" alt="What We've Learned Running GenAI in Production for a Year" loading="lazy">
                    <span class="article-tag">AI</span>
                </div>
                <div class="article-body">
                    <h4><a href="#">What We've Learned Running GenAI in Production for a Year</a></h4>
                    <p style="font-size: 14px; color: var(--text-gray); margin-bottom: 20px; line-height: 1.5;">A candid review of token latency, LLM routing strategies, fallback models, database vector performance, and the real costs of serving AI-assisted workflows at scale for enterprise clients.</p>
                    <div class="article-meta">
                        <div class="author">
                            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=100&h=100&fit=crop&crop=face" alt="Sarah Chen">
                            <span>Sarah Chen</span>
                        </div>
                        <span>&middot;</span>
                        <span>Jun 12, 2026</span>
                    </div>
                    <div class="article-meta" style="margin-top: 10px; font-size: 12px; justify-content: flex-end;">
                        <div class="reading-time">
                            <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            5 min read
                        </div>
                    </div>
                </div>
            </article>
            
            <!-- Card 1: Cloud -->
            <article class="article-card reveal-on-scroll" data-category="Cloud" data-search-terms="Why We Ditched Our Single Cloud Provider And What We Learned marcus rivera multi-cloud reliability sync challenges latency">
                <div class="article-cover">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600&h=400&fit=crop" alt="Why We Ditched Our Single Cloud Provider" loading="lazy">
                    <span class="article-tag">Cloud</span>
                </div>
                <div class="article-body">
                    <h4><a href="#">Why We Ditched Our Single Cloud Provider (And What We Learned)</a></h4>
                    <p style="font-size: 14px; color: var(--text-gray); margin-bottom: 20px; line-height: 1.5;">How migrating to a multi-cloud system improved reliability, but introduced latency and complex data sync challenges we didn't expect.</p>
                    <div class="article-meta">
                        <div class="author">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=face" alt="Marcus Rivera">
                            <span>Marcus Rivera</span>
                        </div>
                        <span>&middot;</span>
                        <span>Jun 8, 2026</span>
                    </div>
                    <div class="article-meta" style="margin-top: 10px; font-size: 12px; justify-content: flex-end;">
                        <div class="reading-time">
                            <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            7 min read
                        </div>
                    </div>
                </div>
            </article>

            <!-- Card 2: Strategy -->
            <article class="article-card reveal-on-scroll" data-category="Strategy" data-search-terms="Digital Transformation A Realistic Guide for Mid-Sized Companies james okonkwo legacy infrastructure software audits">
                <div class="article-cover">
                    <img src="https://images.unsplash.com/photo-1553877522-43269d4ea984?w=600&h=400&fit=crop" alt="Digital Transformation Guide" loading="lazy">
                    <span class="article-tag">Strategy</span>
                </div>
                <div class="article-body">
                    <h4><a href="#">Digital Transformation: A Realistic Guide for Mid-Sized Companies</a></h4>
                    <p style="font-size: 14px; color: var(--text-gray); margin-bottom: 20px; line-height: 1.5;">Ditch the consulting speak. Here is a practical roadmap to auditing legacy infrastructure and planning incremental software upgrades.</p>
                    <div class="article-meta">
                        <div class="author">
                            <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&h=100&fit=crop&crop=face" alt="James Okonkwo">
                            <span>James Okonkwo</span>
                        </div>
                        <span>&middot;</span>
                        <span>Jun 3, 2026</span>
                    </div>
                    <div class="article-meta" style="margin-top: 10px; font-size: 12px; justify-content: flex-end;">
                        <div class="reading-time">
                            <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            6 min read
                        </div>
                    </div>
                </div>
            </article>

            <!-- Card 3: Development -->
            <article class="article-card reveal-on-scroll" data-category="Development" data-search-terms="Laravel 11 in Action Best Practices for High-Traffic Applications nadeesha karalage queues caches database query tuning">
                <div class="article-cover">
                    <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=600&h=400&fit=crop" alt="Laravel 11 in Action" loading="lazy">
                    <span class="article-tag">Development</span>
                </div>
                <div class="article-body">
                    <h4><a href="#">Laravel 11 in Action: Best Practices for High-Traffic Applications</a></h4>
                    <p style="font-size: 14px; color: var(--text-gray); margin-bottom: 20px; line-height: 1.5;">An in-depth look at queue tuning, redis cache optimization, database query profiling, and deploying PHP 8.4 workloads in production.</p>
                    <div class="article-meta">
                        <div class="author">
                            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=100&h=100&fit=crop&crop=face" alt="Nadeesha Karalage">
                            <span>Nadeesha Karalage</span>
                        </div>
                        <span>&middot;</span>
                        <span>May 28, 2026</span>
                    </div>
                    <div class="article-meta" style="margin-top: 10px; font-size: 12px; justify-content: flex-end;">
                        <div class="reading-time">
                            <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            8 min read
                        </div>
                    </div>
                </div>
            </article>

            <!-- Card 4: Design -->
            <article class="article-card reveal-on-scroll" data-category="Design" data-search-terms="Aesthetic Simplicity Designing Dashboards That Users Actually Love emily watson enterprise ui ux layout design system">
                <div class="article-cover">
                    <img src="https://images.unsplash.com/photo-1581291518633-83b4ebd1d83e?w=600&h=400&fit=crop" alt="Designing Dashboards" loading="lazy">
                    <span class="article-tag">Design</span>
                </div>
                <div class="article-body">
                    <h4><a href="#">Aesthetic Simplicity: Designing Dashboards That Users Actually Love</a></h4>
                    <p style="font-size: 14px; color: var(--text-gray); margin-bottom: 20px; line-height: 1.5;">Why complex enterprise dashboards fail and how to use progressive disclosure and clean styling systems to keep your users focused.</p>
                    <div class="article-meta">
                        <div class="author">
                            <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?w=100&h=100&fit=crop&crop=face" alt="Emily Watson">
                            <span>Emily Watson</span>
                        </div>
                        <span>&middot;</span>
                        <span>May 15, 2026</span>
                    </div>
                    <div class="article-meta" style="margin-top: 10px; font-size: 12px; justify-content: flex-end;">
                        <div class="reading-time">
                            <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            5 min read
                        </div>
                    </div>
                </div>
            </article>

            <!-- Card 5: AI -->
            <article class="article-card reveal-on-scroll" data-category="AI" data-search-terms="Building Autonomous Agents Beyond Simple LLM Chatbots marcus rivera state machine tool use vector memory self correction">
                <div class="article-cover">
                    <img src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=600&h=400&fit=crop" alt="Autonomous Agents" loading="lazy">
                    <span class="article-tag">AI</span>
                </div>
                <div class="article-body">
                    <h4><a href="#">Building Autonomous Agents: Beyond Simple LLM Chatbots</a></h4>
                    <p style="font-size: 14px; color: var(--text-gray); margin-bottom: 20px; line-height: 1.5;">How to design state-machine agents with tool usage capabilities, memory vectors, and self-correction loops for automated operations.</p>
                    <div class="article-meta">
                        <div class="author">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=face" alt="Marcus Rivera">
                            <span>Marcus Rivera</span>
                        </div>
                        <span>&middot;</span>
                        <span>May 3, 2026</span>
                    </div>
                    <div class="article-meta" style="margin-top: 10px; font-size: 12px; justify-content: flex-end;">
                        <div class="reading-time">
                            <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            10 min read
                        </div>
                    </div>
                </div>
            </article>

            <!-- Card 6: Development -->
            <article class="article-card reveal-on-scroll" data-category="Development" data-search-terms="Speeding Up Database Queries A Practical Postgres Tuning Guide sarah chen explain analyze index configurations caches">
                <div class="article-cover">
                    <img src="https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=600&h=400&fit=crop" alt="Postgres Tuning" loading="lazy">
                    <span class="article-tag">Development</span>
                </div>
                <div class="article-body">
                    <h4><a href="#">Speeding Up Database Queries: A Practical Postgres Tuning Guide</a></h4>
                    <p style="font-size: 14px; color: var(--text-gray); margin-bottom: 20px; line-height: 1.5;">A real-world breakdown of using explain analyze, optimizing indexes, configuring autovacuum, and caching complex join queries.</p>
                    <div class="article-meta">
                        <div class="author">
                            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=100&h=100&fit=crop&crop=face" alt="Sarah Chen">
                            <span>Sarah Chen</span>
                        </div>
                        <span>&middot;</span>
                        <span>Apr 20, 2026</span>
                    </div>
                    <div class="article-meta" style="margin-top: 10px; font-size: 12px; justify-content: flex-end;">
                        <div class="reading-time">
                            <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            7 min read
                        </div>
                    </div>
                </div>
            </article>

            <!-- Card 7: Cloud -->
            <article class="article-card reveal-on-scroll" data-category="Cloud" data-search-terms="Serverless vs Kubernetes Choosing the Right Scaling Path nadeesha karalage orchestrator cold start compare">
                <div class="article-cover">
                    <img src="https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=600&h=400&fit=crop" alt="Serverless vs Kubernetes" loading="lazy">
                    <span class="article-tag">Cloud</span>
                </div>
                <div class="article-body">
                    <h4><a href="#">Serverless vs Kubernetes: Choosing the Right Scaling Path</a></h4>
                    <p style="font-size: 14px; color: var(--text-gray); margin-bottom: 20px; line-height: 1.5;">When should you go serverless and when do you need full orchestrator control? A cost, complexity, and cold-start comparison.</p>
                    <div class="article-meta">
                        <div class="author">
                            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=100&h=100&fit=crop&crop=face" alt="Nadeesha Karalage">
                            <span>Nadeesha Karalage</span>
                        </div>
                        <span>&middot;</span>
                        <span>Apr 10, 2026</span>
                    </div>
                    <div class="article-meta" style="margin-top: 10px; font-size: 12px; justify-content: flex-end;">
                        <div class="reading-time">
                            <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            6 min read
                        </div>
                    </div>
                </div>
            </article>
        </div>

        <!-- ===== NO RESULTS STATE ===== -->
        <div id="noResultsState" class="no-results-card" style="display: none; text-align: center; padding: 60px 24px; border: 1px dashed var(--border-light); border-radius: var(--radius); margin-top: 48px;">
            <svg width="48" height="48" fill="none" stroke="var(--text-light-gray)" stroke-width="1.5" viewBox="0 0 24 24" style="margin-bottom: 16px; display: inline-block;"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            <h3 style="font-size: 20px; font-weight: 700; color: var(--text-dark); margin-bottom: 8px;">No Articles Found</h3>
            <p style="color: var(--text-gray); font-size: 15px;">We couldn't find any articles matching your search query or selected category. Try checking your spelling or selecting a different filter.</p>
            <button id="resetFiltersBtn" class="btn-primary" style="margin-top: 20px; padding: 10px 24px; font-size: 13px;">Clear Filters</button>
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

    // ===== LIVE SEARCH & CATEGORY FILTERING =====
    const searchInput = document.getElementById('blogSearchInput');
    const tabButtons = document.querySelectorAll('.blog-tab');
    const blogGrid = document.getElementById('blogGrid');
    const blogCards = document.querySelectorAll('#blogGrid .article-card');
    const noResultsState = document.getElementById('noResultsState');
    const resetFiltersBtn = document.getElementById('resetFiltersBtn');

    let currentCategory = 'all';
    let searchQuery = '';

    function filterArticles() {
        let visibleCount = 0;
        const normalizedSearch = searchQuery.toLowerCase().trim();

        // Filter Grid Cards
        blogCards.forEach(card => {
            const cardCategory = card.getAttribute('data-category');
            const cardSearchTerms = card.getAttribute('data-search-terms').toLowerCase();
            const matchesCategory = (currentCategory === 'all' || cardCategory === currentCategory);
            const matchesSearch = (normalizedSearch === '' || cardSearchTerms.includes(normalizedSearch));

            if (matchesCategory && matchesSearch) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        // Show/Hide Grid or No Results
        if (visibleCount === 0) {
            noResultsState.style.display = 'block';
            blogGrid.style.display = 'none';
        } else {
            noResultsState.style.display = 'none';
            blogGrid.style.display = 'grid';
        }
    }

    // Tab clicks
    tabButtons.forEach(tab => {
        tab.addEventListener('click', function() {
            tabButtons.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            currentCategory = tab.getAttribute('data-category');
            filterArticles();
        });
    });

    // Search typing
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            searchQuery = e.target.value;
            filterArticles();
        });
    }

    // Reset buttons
    if (resetFiltersBtn) {
        resetFiltersBtn.addEventListener('click', function() {
            if (searchInput) searchInput.value = '';
            searchQuery = '';
            
            tabButtons.forEach(t => t.classList.remove('active'));
            const allTab = Array.from(tabButtons).find(t => t.getAttribute('data-category') === 'all');
            if (allTab) allTab.classList.add('active');
            currentCategory = 'all';
            
            filterArticles();
        });
    }

})();
</script>

</body>
</html>
