@extends('layouts.admin')

@section('title', 'Header & Footer Settings')

@section('content')
    <div class="dashboard-header">
        <h1>Header & Footer Settings</h1>
        <p>Edit dynamic header and footer sections, logo assets, navigation links, and social links</p>
    </div>

    @if(session('success'))
        <div style="margin-bottom: 20px; padding: 12px 18px; border-radius: 6px; background: rgba(12, 183, 160, 0.1); border: 1px solid rgba(12, 183, 160, 0.2); color: #0cb7a0; font-size: 14px;">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.header-footer.save') }}" enctype="multipart/form-data">
        @csrf

        <!-- ===== HEADER SETTINGS CARD ===== -->
        <div class="customizer-card" style="margin-bottom: 30px;">
            <div class="customizer-card-header">
                <h3>Header Settings</h3>
            </div>

            <!-- Logo Asset -->
            <div class="form-group" style="margin-bottom: 24px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">Header Logo Image <span style="color: var(--primary-blue); font-size: 12px; font-weight: 400;">— Recommended: PNG with transparent background</span></label>
                <input type="file" id="header_logo" name="header_logo" accept="image/*" 
                    onchange="previewImageLocal(this, 'header_logo_preview', 'header_logo_label')"
                    style="width: 100%; padding: 8px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-size: 13px;">
                <div class="admin-img-preview-box" style="display: flex; align-items: center; gap: 16px; margin-top: 12px; padding: 12px; border: 1px solid var(--border-light); border-radius: 6px; background: rgba(255,255,255,0.01);">
                    <img id="header_logo_preview" src="{{ $headerSettings['logo_url'] ?? asset('logo/logo.png') }}" style="max-height: 40px; width: auto; object-fit: contain; background: #0b0c10; padding: 4px; border-radius: 4px; border: 1px solid var(--border-light);">
                    <div style="flex-grow: 1;">
                        <span id="header_logo_label" class="admin-img-preview-title" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-dark);">
                            {{ empty($headerSettings['logo_url']) ? 'Default Asset (Applied)' : 'Custom Asset (Applied)' }}
                        </span>
                        <span class="admin-img-preview-subtitle" style="display: block; font-size: 11px; color: var(--text-gray); margin-top: 2px;">Header Logo Preview</span>
                    </div>
                </div>
            </div>

            <!-- Navigation Links Customization -->
            <h4 style="margin: 24px 0 12px; color: var(--primary-blue); font-size: 14px; font-weight: 600; border-bottom: 1px solid var(--border-light); padding-bottom: 6px;">Navigation Links Text</h4>
            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; margin-bottom: 24px;">
                <div class="form-group">
                    <label>Home Link</label>
                    <input name="nav_home" value="{{ $headerSettings['nav_home'] ?? 'Home' }}" required>
                </div>
                <div class="form-group">
                    <label>Case Studies Link</label>
                    <input name="nav_case_studies" value="{{ $headerSettings['nav_case_studies'] ?? 'Case Studies' }}" required>
                </div>
                <div class="form-group">
                    <label>About Link</label>
                    <input name="nav_about" value="{{ $headerSettings['nav_about'] ?? 'About' }}" required>
                </div>
                <div class="form-group">
                    <label>Services Link</label>
                    <input name="nav_services" value="{{ $headerSettings['nav_services'] ?? 'Services' }}" required>
                </div>
                <div class="form-group">
                    <label>Careers Link</label>
                    <input name="nav_careers" value="{{ $headerSettings['nav_careers'] ?? 'Careers' }}" required>
                </div>
                <div class="form-group">
                    <label>News Link</label>
                    <input name="nav_news" value="{{ $headerSettings['nav_news'] ?? 'News' }}" required>
                </div>
            </div>
            <div class="form-group" style="margin-bottom: 24px;">
                <label>Contact Us Link</label>
                <input name="nav_contact" value="{{ $headerSettings['nav_contact'] ?? 'Contact Us' }}" required>
            </div>

            <!-- Social Media URLs -->
            <h4 style="margin: 24px 0 12px; color: var(--primary-blue); font-size: 14px; font-weight: 600; border-bottom: 1px solid var(--border-light); padding-bottom: 6px;">Header Social Media URLs</h4>
            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px;">
                <div class="form-group">
                    <label>Facebook Profile URL</label>
                    <input name="header_facebook_url" value="{{ $headerSettings['facebook_url'] ?? '#' }}" required>
                </div>
                <div class="form-group">
                    <label>LinkedIn Company URL</label>
                    <input name="header_linkedin_url" value="{{ $headerSettings['linkedin_url'] ?? '#' }}" required>
                </div>
            </div>
        </div>

        <!-- ===== FOOTER SETTINGS CARD ===== -->
        <div class="customizer-card" style="margin-bottom: 30px;">
            <div class="customizer-card-header">
                <h3>Footer Settings</h3>
            </div>

            <!-- Logo Asset -->
            <div class="form-group" style="margin-bottom: 24px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">Footer Logo Image <span style="color: var(--primary-blue); font-size: 12px; font-weight: 400;">— Recommended: White PNG logo</span></label>
                <input type="file" id="footer_logo" name="footer_logo" accept="image/*" 
                    onchange="previewImageLocal(this, 'footer_logo_preview', 'footer_logo_label')"
                    style="width: 100%; padding: 8px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-size: 13px;">
                <div class="admin-img-preview-box" style="display: flex; align-items: center; gap: 16px; margin-top: 12px; padding: 12px; border: 1px solid var(--border-light); border-radius: 6px; background: rgba(255,255,255,0.01);">
                    <img id="footer_logo_preview" src="{{ $footerSettings['logo_url'] ?? asset('logo/logo.png') }}" style="max-height: 40px; width: auto; object-fit: contain; background: #0b0c10; padding: 4px; border-radius: 4px; border: 1px solid var(--border-light); filter: brightness(0) invert(1);">
                    <div style="flex-grow: 1;">
                        <span id="footer_logo_label" class="admin-img-preview-title" style="display: block; font-size: 13px; font-weight: 600; color: var(--text-dark);">
                            {{ empty($footerSettings['logo_url']) ? 'Default Asset (Applied)' : 'Custom Asset (Applied)' }}
                        </span>
                        <span class="admin-img-preview-subtitle" style="display: block; font-size: 11px; color: var(--text-gray); margin-top: 2px;">Footer Logo Preview</span>
                    </div>
                </div>
            </div>

            <!-- Footer Description -->
            <div class="form-group" style="margin-bottom: 24px;">
                <label>Footer Description / About text</label>
                <textarea name="footer_about_text" rows="3" required>{{ $footerSettings['about_text'] ?? "We're a team of consultants, engineers, and designers who help businesses make better decisions with technology. No buzzwords. No fluff. Just practical expertise from people who've been in the trenches." }}</textarea>
            </div>

            <!-- Footer Text Sections -->
            <h4 style="margin: 24px 0 12px; color: var(--primary-blue); font-size: 14px; font-weight: 600; border-bottom: 1px solid var(--border-light); padding-bottom: 6px;">Footer Text Sections</h4>
            <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; margin-bottom: 18px;">
                <div class="form-group">
                    <label>Company Column Heading</label>
                    <input name="footer_company_heading" value="{{ $footerSettings['company_heading'] ?? 'Company' }}" required>
                </div>
                <div class="form-group">
                    <label>Services Column Heading</label>
                    <input name="footer_services_heading" value="{{ $footerSettings['services_heading'] ?? 'Services' }}" required>
                </div>
                <div class="form-group">
                    <label>Connect Column Heading</label>
                    <input name="footer_connect_heading" value="{{ $footerSettings['connect_heading'] ?? 'Connect' }}" required>
                </div>
            </div>
            <div style="margin-bottom: 18px; padding: 12px 14px; border: 1px solid rgba(12, 183, 160, 0.18); border-radius: 6px; background: rgba(12, 183, 160, 0.06); color: var(--text-gray); font-size: 13px; line-height: 1.5;">
                Footer service links are pulled automatically from the Services page service cards. Edit them under the Services panel.
            </div>
            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; margin-bottom: 24px;">
                <div class="form-group">
                    <label>Footer Email Text</label>
                    <input name="footer_email" value="{{ $footerSettings['email'] ?? 'info@7needle.com' }}" required>
                </div>
                <div class="form-group">
                    <label>Footer Phone Text</label>
                    <input name="footer_phone" value="{{ $footerSettings['phone'] ?? '+94 77 306 7773' }}" required>
                </div>
            </div>

            <!-- Social Media URLs -->
            <h4 style="margin: 24px 0 12px; color: var(--primary-blue); font-size: 14px; font-weight: 600; border-bottom: 1px solid var(--border-light); padding-bottom: 6px;">Footer Social Media URLs</h4>
            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px;">
                <div class="form-group">
                    <label>Facebook Profile URL</label>
                    <input name="footer_facebook_url" value="{{ $footerSettings['facebook_url'] ?? '#' }}" required>
                </div>
                <div class="form-group">
                    <label>LinkedIn Company URL</label>
                    <input name="footer_linkedin_url" value="{{ $footerSettings['linkedin_url'] ?? '#' }}" required>
                </div>
            </div>
        </div>

        <button type="submit" class="btn-primary-premium" style="width: 100%; padding: 14px; font-size: 14px;">Save Layout Settings</button>
    </form>

    <script>
    function previewImageLocal(input, previewId, labelId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewEl = document.getElementById(previewId);
                const labelEl = document.getElementById(labelId);
                if (previewEl) previewEl.src = e.target.result;
                if (labelEl) labelEl.textContent = 'Temporary Asset Selected (' + input.files[0].name + ')';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    </script>
@endsection
