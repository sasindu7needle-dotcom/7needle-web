@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="dashboard-header">
        <h1>Home Page Settings</h1>
        <p>Manage the visual layout, hero sections, and configurations on the primary welcome page</p>
    </div>
    <div class="customizer-card">
        <div class="customizer-card-header">
            <h3>Edit Homepage Copy & Media</h3>
        </div>
        <form id="homepageSettingsForm" onsubmit="saveHomepageSettingsForm(event)" enctype="multipart/form-data">
            @csrf
            
            <h4 style="margin: 20px 0 10px; color: var(--primary-blue); font-size: 15px; border-bottom: 1px solid var(--border-light); padding-bottom: 6px;">Hero Section</h4>
            
            <div class="form-group" style="margin-bottom: 20px;">
                <label for="hero_title" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">Hero Title (Supports HTML)</label>
                <textarea id="hero_title" name="hero_title" rows="3" style="width: 100%; padding: 12px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-family: inherit; font-size: 14px;" required>{{ $homepageSettings['hero_title'] ?? 'Big Ideas, Delivered in<br><span class="highlight">Bite-Sized Brilliance</span>' }}</textarea>
                <small style="color: var(--text-light-gray); font-size: 12px; margin-top: 4px; display: block;">Use inline tags like &lt;span class="highlight"&gt;Text&lt;/span&gt; for glowing green highlight text, or &lt;br&gt; for line breaks.</small>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label for="hero_desc" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">Hero Subtitle / Description</label>
                <textarea id="hero_desc" name="hero_desc" rows="3" style="width: 100%; padding: 12px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-family: inherit; font-size: 14px;" required>{{ $homepageSettings['hero_desc'] ?? 'We design, build, and market digital experiences that move the needle - websites, content, and campaigns that actually convert.' }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div class="form-group">
                    <label for="hero_btn_text" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">Hero Button Text</label>
                    <input type="text" id="hero_btn_text" name="hero_btn_text" value="{{ $homepageSettings['hero_btn_text'] ?? 'Schedule A Consultation' }}" style="width: 100%; padding: 12px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-size: 14px;" required>
                </div>
                <div class="form-group">
                    <label for="hero_btn_link" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">Hero Button Link</label>
                    <input type="text" id="hero_btn_link" name="hero_btn_link" value="{{ $homepageSettings['hero_btn_link'] ?? '/contact' }}" style="width: 100%; padding: 12px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-size: 14px;" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div class="form-group">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">Hero Image Main (Team Collaboration) <span style="color: var(--primary-blue); font-size: 12px; font-weight: 400;">— Recommended: 600 x 600 px</span></label>
                    <input type="file" id="hero_img_main" name="hero_img_main" accept="image/*" 
                        onchange="previewImage(this, 'hero_img_main_preview', 'hero_img_main_label', 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=600&h=600&fit=crop')" 
                        data-is-custom="{{ !empty($homepageSettings['hero_img_main']) ? 'true' : 'false' }}"
                        data-saved-src="{{ $homepageSettings['hero_img_main'] ?? '' }}"
                        style="width: 100%; padding: 8px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-size: 13px;">
                    <input type="hidden" name="remove_hero_img_main" id="remove_hero_img_main" value="0">
                    <div class="admin-img-preview-box">
                        <img id="hero_img_main_preview" src="{{ isset($homepageSettings['hero_img_main']) ? asset($homepageSettings['hero_img_main']) : 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=600&h=600&fit=crop' }}" class="admin-img-preview-img">
                        <div style="flex-grow: 1; min-width: 140px;">
                            <span id="hero_img_main_label" class="admin-img-preview-title">
                                {{ empty($homepageSettings['hero_img_main']) ? 'Default Image (Applied)' : 'Current Image (Applied)' }}
                            </span>
                            <span class="admin-img-preview-subtitle">Preview</span>
                        </div>
                        <button type="button" class="btn-remove-image" id="btn_remove_hero_img_main" onclick="removeImageField('hero_img_main', 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=600&h=600&fit=crop')" style="display: {{ empty($homepageSettings['hero_img_main']) ? 'none' : 'inline-flex' }};" title="Remove Image">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
                    </div>
                </div>
                <div class="form-group">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">Hero Image Small (Business Meeting) <span style="color: var(--primary-blue); font-size: 12px; font-weight: 400;">— Recommended: 400 x 400 px</span></label>
                    <input type="file" id="hero_img_small" name="hero_img_small" accept="image/*" 
                        onchange="previewImage(this, 'hero_img_small_preview', 'hero_img_small_label', 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=400&h=400&fit=crop')" 
                        data-is-custom="{{ !empty($homepageSettings['hero_img_small']) ? 'true' : 'false' }}"
                        data-saved-src="{{ $homepageSettings['hero_img_small'] ?? '' }}"
                        style="width: 100%; padding: 8px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-size: 13px;">
                    <input type="hidden" name="remove_hero_img_small" id="remove_hero_img_small" value="0">
                    <div class="admin-img-preview-box">
                        <img id="hero_img_small_preview" src="{{ isset($homepageSettings['hero_img_small']) ? asset($homepageSettings['hero_img_small']) : 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=400&h=400&fit=crop' }}" class="admin-img-preview-img">
                        <div style="flex-grow: 1; min-width: 140px;">
                            <span id="hero_img_small_label" class="admin-img-preview-title">
                                {{ empty($homepageSettings['hero_img_small']) ? 'Default Image (Applied)' : 'Current Image (Applied)' }}
                            </span>
                            <span class="admin-img-preview-subtitle">Preview</span>
                        </div>
                        <button type="button" class="btn-remove-image" id="btn_remove_hero_img_small" onclick="removeImageField('hero_img_small', 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=400&h=400&fit=crop')" style="display: {{ empty($homepageSettings['hero_img_small']) ? 'none' : 'inline-flex' }};" title="Remove Image">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
                    </div>
                </div>
            </div>

            <h4 style="margin: 30px 0 10px; color: var(--primary-blue); font-size: 15px; border-bottom: 1px solid var(--border-light); padding-bottom: 6px;">Client Logos Section</h4>

            <div class="form-group" style="margin-bottom: 20px;">
                <label for="client_logos_title" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">Logos Slider Section Title</label>
                <input type="text" id="client_logos_title" name="client_logos_title" value="{{ $homepageSettings['client_logos_title'] ?? 'TRUSTED BY LEADING BRANDS WORLDWIDE' }}" style="width: 100%; padding: 12px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-size: 14px;" required>
            </div>

            <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">Active Brand Logos</label>
            <div id="client-logos-container" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 16px; margin-bottom: 20px;">
                @if(!empty($homepageSettings['client_logos']) && is_array($homepageSettings['client_logos']))
                    @foreach($homepageSettings['client_logos'] as $index => $logo)
                        <div class="logo-item-card" style="background: rgba(255,255,255,0.02); border: 1px solid var(--border-light); padding: 16px; border-radius: 8px; position: relative; text-align: center;">
                            <input type="hidden" name="existing_client_logos[]" value="{{ $logo }}">
                            <div style="background: rgba(255,255,255,0.05); padding: 10px; border-radius: 4px; border: 1px solid rgba(255,255,255,0.05); display: inline-flex; justify-content: center; align-items: center; min-height: 40px; width: 100%;">
                                <img src="{{ asset($logo) }}" style="max-height: 24px; max-width: 100%; object-fit: contain;">
                            </div>
                            <button type="button" onclick="this.closest('.logo-item-card').remove(); checkLogoListEmpty();" style="margin-top: 10px; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: var(--danger-color); font-size: 11px; font-weight: 600; padding: 6px 8px; border-radius: 4px; cursor: pointer; transition: all var(--transition); width: 100%;">
                                Remove Logo
                            </button>
                        </div>
                    @endforeach
                @else
                    <div id="no-logos-notice" style="grid-column: 1 / -1; padding: 20px; text-align: center; color: var(--text-light-gray); border: 1px dashed var(--border-light); border-radius: 8px;">
                        No custom logos uploaded yet. Using default website vector SVGs.
                    </div>
                @endif
            </div>

            <button type="button" onclick="addNewLogoInputRow()" class="status-select" style="margin-bottom: 24px; border-color: var(--primary-blue); color: var(--primary-blue); display: inline-flex; align-items: center; gap: 8px; background: transparent; padding: 8px 16px;">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Add Client Logo
            </button>

            <h4 style="margin: 30px 0 10px; color: var(--primary-blue); font-size: 15px; border-bottom: 1px solid var(--border-light); padding-bottom: 6px;">About Us Section</h4>

            <div class="form-group" style="margin-bottom: 20px;">
                <label for="about_title" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">About Title</label>
                <input type="text" id="about_title" name="about_title" value="{{ $homepageSettings['about_title'] ?? 'Who We Are and Why It Matters' }}" style="width: 100%; padding: 12px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-size: 14px;" required>
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label for="about_desc" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">About Description</label>
                <textarea id="about_desc" name="about_desc" rows="4" style="width: 100%; padding: 12px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-family: inherit; font-size: 14px;" required>{{ $homepageSettings['about_desc'] ?? "We started 7Needle because we believed most consulting firms were selling fancy slides instead of real change. 3 years and 500+ clients later, that belief hasn't changed. We're a team of 50+ consultants who actually enjoy rolling up our sleeves and getting things done — no egos, no jargon, just results." }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div class="form-group">
                    <label for="about_badge_number" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">About Badge Metric Value</label>
                    <input type="text" id="about_badge_number" name="about_badge_number" value="{{ $homepageSettings['about_badge_number'] ?? '3+' }}" style="width: 100%; padding: 12px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-size: 14px;" required>
                </div>
                <div class="form-group">
                    <label for="about_badge_label" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">About Badge Metric Title</label>
                    <input type="text" id="about_badge_label" name="about_badge_label" value="{{ $homepageSettings['about_badge_label'] ?? 'Years of Excellence' }}" style="width: 100%; padding: 12px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-size: 14px;" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px;">
                <div class="form-group">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">About Image Left <span style="color: var(--primary-blue); font-size: 12px; font-weight: 400;">— Recommended: 500 x 700 px</span></label>
                    <input type="file" id="about_img_left" name="about_img_left" accept="image/*" 
                        onchange="previewImage(this, 'about_img_left_preview', 'about_img_left_label', 'https://images.unsplash.com/photo-1553877522-43269d4ea984?w=500&h=700&fit=crop')" 
                        data-is-custom="{{ !empty($homepageSettings['about_img_left']) ? 'true' : 'false' }}"
                        data-saved-src="{{ $homepageSettings['about_img_left'] ?? '' }}"
                        style="width: 100%; padding: 8px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-size: 13px;">
                    <input type="hidden" name="remove_about_img_left" id="remove_about_img_left" value="0">
                    <div class="admin-img-preview-box">
                        <img id="about_img_left_preview" src="{{ isset($homepageSettings['about_img_left']) ? asset($homepageSettings['about_img_left']) : 'https://images.unsplash.com/photo-1553877522-43269d4ea984?w=500&h=700&fit=crop' }}" class="admin-img-preview-img">
                        <div style="flex-grow: 1; min-width: 140px;">
                            <span id="about_img_left_label" class="admin-img-preview-title">
                                {{ empty($homepageSettings['about_img_left']) ? 'Default Image (Applied)' : 'Current Image (Applied)' }}
                            </span>
                            <span class="admin-img-preview-subtitle">Preview</span>
                        </div>
                        <button type="button" class="btn-remove-image" id="btn_remove_about_img_left" onclick="removeImageField('about_img_left', 'https://images.unsplash.com/photo-1553877522-43269d4ea984?w=500&h=700&fit=crop')" style="display: {{ empty($homepageSettings['about_img_left']) ? 'none' : 'inline-flex' }};" title="Remove Image">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
                    </div>
                </div>
                <div class="form-group">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">About Image Right <span style="color: var(--primary-blue); font-size: 12px; font-weight: 400;">— Recommended: 500 x 700 px</span></label>
                    <input type="file" id="about_img_right" name="about_img_right" accept="image/*" 
                        onchange="previewImage(this, 'about_img_right_preview', 'about_img_right_label', 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=500&h=700&fit=crop')" 
                        data-is-custom="{{ !empty($homepageSettings['about_img_right']) ? 'true' : 'false' }}"
                        data-saved-src="{{ $homepageSettings['about_img_right'] ?? '' }}"
                        style="width: 100%; padding: 8px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-size: 13px;">
                    <input type="hidden" name="remove_about_img_right" id="remove_about_img_right" value="0">
                    <div class="admin-img-preview-box">
                        <img id="about_img_right_preview" src="{{ isset($homepageSettings['about_img_right']) ? asset($homepageSettings['about_img_right']) : 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=500&h=700&fit=crop' }}" class="admin-img-preview-img">
                        <div style="flex-grow: 1; min-width: 140px;">
                            <span id="about_img_right_label" class="admin-img-preview-title">
                                {{ empty($homepageSettings['about_img_right']) ? 'Default Image (Applied)' : 'Current Image (Applied)' }}
                            </span>
                            <span class="admin-img-preview-subtitle">Preview</span>
                        </div>
                        <button type="button" class="btn-remove-image" id="btn_remove_about_img_right" onclick="removeImageField('about_img_right', 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=500&h=700&fit=crop')" style="display: {{ empty($homepageSettings['about_img_right']) ? 'none' : 'inline-flex' }};" title="Remove Image">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
                    </div>
                </div>
            </div>

            <div style="border-top: 1px solid var(--border-light); padding-top: 24px; margin-top: 24px;">
                <button type="submit" class="tab-btn active" style="font-size: 14px; font-weight: 600; padding: 12px 24px;">
                    Save Homepage Settings
                </button>
            </div>
        </form>
    </div>

    <!-- READ-ONLY HOMEPAGE SECTIONS NOTICE -->
    <div class="customizer-card" style="margin-top: 40px; border-color: rgba(12, 183, 160, 0.05);">
        <div class="customizer-card-header">
            <h3>Site-wide Customizer Bridges</h3>
            <p style="color: var(--text-gray); font-size: 13px; margin-top: 4px;">The following sections on the welcome page pull database content dynamically from other customizer screens.</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
            
            <!-- Card 1: Case Studies -->
            <div style="background: rgba(255,255,255,0.01); border: 1px solid var(--border-light); padding: 20px; border-radius: var(--radius-sm); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <h4 style="color: #ffffff; font-size: 14px; font-weight: 700; margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
                        <span style="width: 6px; height: 6px; border-radius: 50%; background: var(--primary-blue);"></span>
                        Case Studies Section
                    </h4>
                    <p style="color: var(--text-light-gray); font-size: 12px; line-height: 1.5; margin-bottom: 16px;">Displays structured customer success stories, summaries, and tags on the welcome page.</p>
                </div>
                <a href="{{ route('admin.case-studies') }}" class="status-select" style="width: 100%; border-color: rgba(12, 183, 160, 0.2); color: var(--primary-blue); font-size: 12px; font-weight: 600; text-align: center; text-decoration: none; display: block; box-sizing: border-box;">
                    Go to Case Studies Settings &rarr;
                </a>
            </div>

            <!-- Card 2: Services Section -->
            <div style="background: rgba(255,255,255,0.01); border: 1px solid var(--border-light); padding: 20px; border-radius: var(--radius-sm); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <h4 style="color: #ffffff; font-size: 14px; font-weight: 700; margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
                        <span style="width: 6px; height: 6px; border-radius: 50%; background: var(--primary-blue);"></span>
                        Services Section
                    </h4>
                    <p style="color: var(--text-light-gray); font-size: 12px; line-height: 1.5; margin-bottom: 16px;">Displays the standard 10 capability service catalog cards (AI development, website development, etc.).</p>
                </div>
                <a href="{{ route('admin.services') }}" class="status-select" style="width: 100%; border-color: rgba(12, 183, 160, 0.2); color: var(--primary-blue); font-size: 12px; font-weight: 600; text-align: center; text-decoration: none; display: block; box-sizing: border-box;">
                    Go to Services Settings &rarr;
                </a>
            </div>

            <!-- Card 3: News Section -->
            <div style="background: rgba(255,255,255,0.01); border: 1px solid var(--border-light); padding: 20px; border-radius: var(--radius-sm); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <h4 style="color: #ffffff; font-size: 14px; font-weight: 700; margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
                        <span style="width: 6px; height: 6px; border-radius: 50%; background: var(--primary-blue);"></span>
                        From Our News Section
                    </h4>
                    <p style="color: var(--text-light-gray); font-size: 12px; line-height: 1.5; margin-bottom: 16px;">Renders recent news articles and insight posts dynamically. New items must be managed under the News panel.</p>
                </div>
                <a href="{{ route('admin.news') }}" class="status-select" style="width: 100%; border-color: rgba(12, 183, 160, 0.2); color: var(--primary-blue); font-size: 12px; font-weight: 600; text-align: center; text-decoration: none; display: block; box-sizing: border-box;">
                    Go to News Settings &rarr;
                </a>
            </div>

            <!-- Card 4: Careers hiring Section -->
            <div style="background: rgba(255,255,255,0.01); border: 1px solid var(--border-light); padding: 20px; border-radius: var(--radius-sm); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <h4 style="color: #ffffff; font-size: 14px; font-weight: 700; margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
                        <span style="width: 6px; height: 6px; border-radius: 50%; background: var(--primary-blue);"></span>
                        Careers Hiring Section
                    </h4>
                    <p style="color: var(--text-light-gray); font-size: 12px; line-height: 1.5; margin-bottom: 16px;">Lists live job opportunities, salary packages, tech tags, and details. Changes update instantly.</p>
                </div>
                <a href="{{ route('admin.careers') }}" class="status-select" style="width: 100%; border-color: rgba(12, 183, 160, 0.2); color: var(--primary-blue); font-size: 12px; font-weight: 600; text-align: center; text-decoration: none; display: block; box-sizing: border-box;">
                    Go to Careers Settings &rarr;
                </a>
            </div>

            <!-- Card 5: Contact Us Section -->
            <div style="background: rgba(255,255,255,0.01); border: 1px solid var(--border-light); padding: 20px; border-radius: var(--radius-sm); display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <h4 style="color: #ffffff; font-size: 14px; font-weight: 700; margin-bottom: 6px; display: flex; align-items: center; gap: 8px;">
                        <span style="width: 6px; height: 6px; border-radius: 50%; background: var(--primary-blue);"></span>
                        Contact Us Section
                    </h4>
                    <p style="color: var(--text-light-gray); font-size: 12px; line-height: 1.5; margin-bottom: 16px;">Displays the global address details, hotlines, emails, and route maps link on the welcome footer.</p>
                </div>
                <a href="{{ route('admin.contact') }}" class="status-select" style="width: 100%; border-color: rgba(12, 183, 160, 0.2); color: var(--primary-blue); font-size: 12px; font-weight: 600; text-align: center; text-decoration: none; display: block; box-sizing: border-box;">
                    Go to Contact Settings &rarr;
                </a>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function previewImage(input, previewId, labelId, defaultSrc) {
            const preview = document.getElementById(previewId);
            const container = document.getElementById(previewId + '-container');
            const label = labelId ? document.getElementById(labelId) : null;
            const fieldName = input.id;
            const removeInput = document.getElementById('remove_' + fieldName);
            const removeBtn = document.getElementById('btn_remove_' + fieldName);
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    if (container) {
                        container.style.display = 'inline-flex';
                    }
                    if (label) {
                        label.textContent = 'New Image (Not Saved)';
                        label.style.color = 'var(--primary-blue)';
                    }
                    if (removeInput) {
                        removeInput.value = '0';
                    }
                    if (removeBtn) {
                        removeBtn.style.display = 'inline-flex';
                    }
                }
                reader.readAsDataURL(input.files[0]);
            } else {
                if (removeInput && removeInput.value === '1') {
                    preview.src = defaultSrc;
                    if (container) {
                        container.style.display = 'none';
                    }
                    if (label) {
                        label.textContent = 'Default Image (Applied)';
                        label.style.color = 'var(--text-gray)';
                    }
                    if (removeBtn) {
                        removeBtn.style.display = 'none';
                    }
                } else {
                    const isCustom = input.getAttribute('data-is-custom') === 'true';
                    const savedSrc = input.getAttribute('data-saved-src');
                    preview.src = isCustom && savedSrc ? savedSrc : defaultSrc;
                    if (container) {
                        container.style.display = (isCustom && savedSrc) ? 'inline-flex' : 'none';
                    }
                    if (label) {
                        label.textContent = isCustom && savedSrc ? 'Current Image (Applied)' : 'Default Image (Applied)';
                        label.style.color = 'var(--text-gray)';
                    }
                    if (removeBtn) {
                        removeBtn.style.display = isCustom && savedSrc ? 'inline-flex' : 'none';
                    }
                }
            }
        }

        function removeImageField(fieldName, defaultSrc) {
            const fileInput = document.getElementById(fieldName);
            const removeInput = document.getElementById('remove_' + fieldName);
            
            if (removeInput) {
                removeInput.value = '1';
            }
            if (fileInput) {
                fileInput.value = '';
                previewImage(fileInput, fieldName + '_preview', fieldName + '_label', defaultSrc);
            }
        }

        function saveHomepageSettingsForm(evt) {
            evt.preventDefault();
            
            const form = document.getElementById('homepageSettingsForm');
            const formData = new FormData(form);
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch('/api/admin/homepage/settings', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    showToast('Error: ' + data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('An error occurred while saving the homepage settings.', 'error');
            });
        }

        function addNewLogoInputRow() {
            // Create a temporary hidden file input
            const fileInput = document.createElement('input');
            fileInput.type = 'file';
            fileInput.name = 'new_client_logos[]';
            fileInput.accept = 'image/*';
            fileInput.style.display = 'none';

            // Set up change handler
            fileInput.onchange = function() {
                if (fileInput.files && fileInput.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        // Hide empty notice if visible
                        const notice = document.getElementById('no-logos-notice');
                        if (notice) notice.style.display = 'none';

                        const container = document.getElementById('client-logos-container');
                        const cardId = 'new-logo-card-' + Date.now();

                        const card = document.createElement('div');
                        card.id = cardId;
                        card.className = 'logo-item-card';
                        card.style.cssText = 'background: rgba(12, 183, 160, 0.03); border: 1px dashed var(--primary-blue); padding: 16px; border-radius: 8px; position: relative; text-align: center;';

                        // Card HTML content
                        card.innerHTML = `
                            <div style="background: rgba(255,255,255,0.05); padding: 10px; border-radius: 4px; border: 1px solid rgba(255,255,255,0.05); display: inline-flex; justify-content: center; align-items: center; min-height: 40px; width: 100%;">
                                <img src="${e.target.result}" style="max-height: 24px; max-width: 100%; object-fit: contain;">
                            </div>
                            <div style="font-size: 10px; color: var(--primary-blue); margin-top: 4px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">New Logo (Not Saved)</div>
                            <button type="button" onclick="document.getElementById('${cardId}').remove(); checkLogoListEmpty();" style="margin-top: 8px; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: var(--danger-color); font-size: 11px; font-weight: 600; padding: 6px 8px; border-radius: 4px; cursor: pointer; transition: all var(--transition); width: 100%;">
                                Remove Logo
                            </button>
                        `;

                        // Append the file input inside the card so it gets submitted with the form safely
                        card.appendChild(fileInput);

                        container.appendChild(card);
                    };
                    reader.readAsDataURL(fileInput.files[0]);
                }
            };

            // Trigger the browser's file upload box
            fileInput.click();
        }

        function checkLogoListEmpty() {
            const activeLogos = document.querySelectorAll('#client-logos-container .logo-item-card').length;
            if (activeLogos === 0) {
                const notice = document.getElementById('no-logos-notice');
                if (notice) notice.style.display = 'block';
            }
        }
    </script>
@endsection
