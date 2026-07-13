@extends('layouts.admin')

@section('title', 'About Us Settings')

@section('content')
    <div class="dashboard-header">
        <h1>About Us Settings</h1>
        <p>Edit the About page hero, philosophy section, and CTA copy</p>
    </div>

    <form method="POST" action="{{ route('admin.about.save') }}" enctype="multipart/form-data" class="customizer-card">
        @csrf
        <div class="customizer-card-header"><h3>About Page Content</h3></div>
        <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px;">
            <div class="form-group"><label>Hero Label</label><input name="hero_label" value="{{ $settings['hero_label'] }}" required></div>
            <div class="form-group"><label>Hero Title</label><input name="hero_title" value="{{ $settings['hero_title'] }}" required></div>
        </div>
        <div class="form-group"><label>Hero Description</label><textarea name="hero_desc" rows="3" required>{{ $settings['hero_desc'] }}</textarea></div>
        <div style="display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px;">
            <div class="form-group"><label>Stat 1 Number</label><input name="stat_one_number" value="{{ $settings['stat_one_number'] }}" required></div>
            <div class="form-group"><label>Stat 1 Label</label><input name="stat_one_label" value="{{ $settings['stat_one_label'] }}" required></div>
            <div class="form-group"><label>Stat 2 Number</label><input name="stat_two_number" value="{{ $settings['stat_two_number'] }}" required></div>
            <div class="form-group"><label>Stat 2 Label</label><input name="stat_two_label" value="{{ $settings['stat_two_label'] }}" required></div>
        </div>
        <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px;">
            <div class="form-group"><label>Philosophy Label</label><input name="philosophy_label" value="{{ $settings['philosophy_label'] }}" required></div>
            <div class="form-group"><label>Philosophy Title</label><input name="philosophy_title" value="{{ $settings['philosophy_title'] }}" required></div>
        </div>
        <div class="form-group"><label>Philosophy Paragraph 1</label><textarea name="philosophy_body_one" rows="3" required>{{ $settings['philosophy_body_one'] }}</textarea></div>
        <div class="form-group"><label>Philosophy Paragraph 2</label><textarea name="philosophy_body_two" rows="3" required>{{ $settings['philosophy_body_two'] }}</textarea></div>

        <h4 style="margin: 30px 0 10px; color: var(--primary-blue); font-size: 15px; border-bottom: 1px solid var(--border-light); padding-bottom: 6px;">Philosophy Images</h4>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <!-- Left Image -->
            <div class="form-group">
                <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">Philosophy Image Left (Team meeting) <span style="color: var(--primary-blue); font-size: 12px; font-weight: 400;">— Recommended: 500 x 700 px</span></label>
                <input type="file" id="about_img_left" name="about_img_left" accept="image/*" 
                    onchange="previewImage(this, 'about_img_left_preview', 'about_img_left_label', 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=500&h=700&fit=crop')" 
                    data-is-custom="{{ !empty($settings['about_img_left']) ? 'true' : 'false' }}"
                    data-saved-src="{{ $settings['about_img_left'] ?? '' }}"
                    style="width: 100%; padding: 8px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-size: 13px;">
                <input type="hidden" name="remove_about_img_left" id="remove_about_img_left" value="0">
                <div class="admin-img-preview-box">
                    <img id="about_img_left_preview" src="{{ isset($settings['about_img_left']) ? asset($settings['about_img_left']) : 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=500&h=700&fit=crop' }}" class="admin-img-preview-img">
                    <div style="flex-grow: 1; min-width: 140px;">
                        <span id="about_img_left_label" class="admin-img-preview-title">
                            {{ empty($settings['about_img_left']) ? 'Default Image (Applied)' : 'Current Image (Applied)' }}
                        </span>
                        <span class="admin-img-preview-subtitle">Preview</span>
                    </div>
                    <button type="button" class="btn-remove-image" id="btn_remove_about_img_left" onclick="removeImageField('about_img_left', 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=500&h=700&fit=crop')" style="display: {{ empty($settings['about_img_left']) ? 'none' : 'inline-flex' }};" title="Remove Image">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    </button>
                </div>
            </div>
            <!-- Right Image -->
            <div class="form-group">
                <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">Philosophy Image Right (Workspace discussion) <span style="color: var(--primary-blue); font-size: 12px; font-weight: 400;">— Recommended: 500 x 700 px</span></label>
                <input type="file" id="about_img_right" name="about_img_right" accept="image/*" 
                    onchange="previewImage(this, 'about_img_right_preview', 'about_img_right_label', 'https://images.unsplash.com/photo-1600880292089-90a7e086ee0c?w=500&h=700&fit=crop')" 
                    data-is-custom="{{ !empty($settings['about_img_right']) ? 'true' : 'false' }}"
                    data-saved-src="{{ $settings['about_img_right'] ?? '' }}"
                    style="width: 100%; padding: 8px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-size: 13px;">
                <input type="hidden" name="remove_about_img_right" id="remove_about_img_right" value="0">
                <div class="admin-img-preview-box">
                    <img id="about_img_right_preview" src="{{ isset($settings['about_img_right']) ? asset($settings['about_img_right']) : 'https://images.unsplash.com/photo-1600880292089-90a7e086ee0c?w=500&h=700&fit=crop' }}" class="admin-img-preview-img">
                    <div style="flex-grow: 1; min-width: 140px;">
                        <span id="about_img_right_label" class="admin-img-preview-title">
                            {{ empty($settings['about_img_right']) ? 'Default Image (Applied)' : 'Current Image (Applied)' }}
                        </span>
                        <span class="admin-img-preview-subtitle">Preview</span>
                    </div>
                    <button type="button" class="btn-remove-image" id="btn_remove_about_img_right" onclick="removeImageField('about_img_right', 'https://images.unsplash.com/photo-1600880292089-90a7e086ee0c?w=500&h=700&fit=crop')" style="display: {{ empty($settings['about_img_right']) ? 'none' : 'inline-flex' }};" title="Remove Image">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    </button>
                </div>
            </div>
        </div>

        <h4 style="margin: 30px 0 10px; color: var(--primary-blue); font-size: 15px; border-bottom: 1px solid var(--border-light); padding-bottom: 6px;">Core Values Section</h4>
        <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px;">
            <div class="form-group"><label>Values Section Label</label><input name="values_label" value="{{ $settings['values_label'] }}" required></div>
            <div class="form-group"><label>Values Section Title</label><input name="values_title" value="{{ $settings['values_title'] }}" required></div>
        </div>
        <div class="form-group"><label>Values Section Description</label><textarea name="values_desc" rows="2" required>{{ $settings['values_desc'] }}</textarea></div>
        
        <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">Core Value Items</label>
        <div id="values-container" style="display: flex; flex-direction: column; gap: 16px; margin-bottom: 16px;">
            @if(!empty($settings['values']) && is_array($settings['values']))
                @foreach($settings['values'] as $index => $value)
                    <div class="value-item-card" data-index="{{ $index }}" style="border: 1px solid var(--border-light); padding: 16px; border-radius: 8px; position: relative; background: rgba(255,255,255,0.01);">
                        <button type="button" onclick="this.closest('.value-item-card').remove();" style="position: absolute; top: 12px; right: 12px; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: var(--danger-color); font-size: 11px; font-weight: 600; padding: 6px 12px; border-radius: 4px; cursor: pointer; transition: all var(--transition); z-index: 10;">
                            Remove Value
                        </button>
                        <div style="display: flex; flex-direction: column; gap: 12px; margin-top: 12px;">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label>Value Title</label>
                                <input type="text" name="values[{{ $index }}][title]" value="{{ $value['title'] }}" required>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label>Value Description</label>
                                <input type="text" name="values[{{ $index }}][desc]" value="{{ $value['desc'] }}" required>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label>Value Icon</label>
                                <div class="custom-select-wrapper" style="width: 100%;">
                                    <input type="hidden" name="values[{{ $index }}][icon]" value="{{ $value['icon'] ?? 'bolt' }}">
                                    <button type="button" class="custom-select-trigger" onclick="toggleCustomSelect(this)">
                                        <span class="custom-select-label">
                                            @if(($value['icon'] ?? '') == 'dollar') Dollar (Integrity)
                                            @elseif(($value['icon'] ?? '') == 'bolt') Lightning Bolt (Innovation)
                                            @elseif(($value['icon'] ?? '') == 'users') Users (Collaboration)
                                            @elseif(($value['icon'] ?? '') == 'shield') Shield Check (Precision)
                                            @elseif(($value['icon'] ?? '') == 'lightbulb') Lightbulb (Creativity)
                                            @elseif(($value['icon'] ?? '') == 'trending-up') Trending Up (Growth)
                                            @elseif(($value['icon'] ?? '') == 'heart') Heart (Customer First)
                                            @elseif(($value['icon'] ?? '') == 'globe') Globe (Global Reach)
                                            @elseif(($value['icon'] ?? '') == 'star') Star (Quality)
                                            @elseif(($value['icon'] ?? '') == 'lock') Lock (Security)
                                            @else Lightning Bolt (Innovation)
                                            @endif
                                        </span>
                                        <svg class="custom-select-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"></path>
                                        </svg>
                                    </button>
                                    <div class="custom-select-options">
                                        <div class="custom-select-option {{ ($value['icon'] ?? '') == 'dollar' ? 'selected' : '' }}" data-value="dollar" onclick="selectCustomOption(this)">Dollar (Integrity)</div>
                                        <div class="custom-select-option {{ ($value['icon'] ?? '') == 'bolt' || empty($value['icon']) ? 'selected' : '' }}" data-value="bolt" onclick="selectCustomOption(this)">Lightning Bolt (Innovation)</div>
                                        <div class="custom-select-option {{ ($value['icon'] ?? '') == 'users' ? 'selected' : '' }}" data-value="users" onclick="selectCustomOption(this)">Users (Collaboration)</div>
                                        <div class="custom-select-option {{ ($value['icon'] ?? '') == 'shield' ? 'selected' : '' }}" data-value="shield" onclick="selectCustomOption(this)">Shield Check (Precision)</div>
                                        <div class="custom-select-option {{ ($value['icon'] ?? '') == 'lightbulb' ? 'selected' : '' }}" data-value="lightbulb" onclick="selectCustomOption(this)">Lightbulb (Creativity)</div>
                                        <div class="custom-select-option {{ ($value['icon'] ?? '') == 'trending-up' ? 'selected' : '' }}" data-value="trending-up" onclick="selectCustomOption(this)">Trending Up (Growth)</div>
                                        <div class="custom-select-option {{ ($value['icon'] ?? '') == 'heart' ? 'selected' : '' }}" data-value="heart" onclick="selectCustomOption(this)">Heart (Customer First)</div>
                                        <div class="custom-select-option {{ ($value['icon'] ?? '') == 'globe' ? 'selected' : '' }}" data-value="globe" onclick="selectCustomOption(this)">Globe (Global Reach)</div>
                                        <div class="custom-select-option {{ ($value['icon'] ?? '') == 'star' ? 'selected' : '' }}" data-value="star" onclick="selectCustomOption(this)">Star (Quality)</div>
                                        <div class="custom-select-option {{ ($value['icon'] ?? '') == 'lock' ? 'selected' : '' }}" data-value="lock" onclick="selectCustomOption(this)">Lock (Security)</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
        
        <button type="button" onclick="addNewValueRow()" class="status-select" style="margin-bottom: 24px; border-color: var(--primary-blue); color: var(--primary-blue); display: inline-flex; align-items: center; gap: 8px; background: transparent; padding: 8px 16px;">
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Add Core Value
        </button>

        <h4 style="margin: 30px 0 10px; color: var(--primary-blue); font-size: 15px; border-bottom: 1px solid var(--border-light); padding-bottom: 6px;">Leadership Team Section</h4>
        <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px;">
            <div class="form-group"><label>Team Section Label</label><input name="team_label" value="{{ $settings['team_label'] }}" required></div>
            <div class="form-group"><label>Team Section Title</label><input name="team_title" value="{{ $settings['team_title'] }}" required></div>
        </div>
        <div class="form-group"><label>Team Section Description</label><textarea name="team_desc" rows="2" required>{{ $settings['team_desc'] }}</textarea></div>

        <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">Team Members</label>
        <div id="team-container" style="display: flex; flex-direction: column; gap: 20px; margin-bottom: 16px;">
            @if(!empty($settings['team']) && is_array($settings['team']))
                @foreach($settings['team'] as $index => $member)
                    <div class="team-member-card" data-index="{{ $index }}" style="border: 1px solid var(--border-light); padding: 16px; border-radius: 8px; position: relative; background: rgba(255,255,255,0.01);">
                        <button type="button" onclick="this.closest('.team-member-card').remove();" style="position: absolute; top: 12px; right: 12px; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: var(--danger-color); font-size: 11px; font-weight: 600; padding: 6px 12px; border-radius: 4px; cursor: pointer; transition: all var(--transition); z-index: 10;">
                            Remove Member
                        </button>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 18px; margin-top: 12px; margin-bottom: 12px;">
                            <div class="form-group"><label>Name</label><input name="team[{{ $index }}][name]" value="{{ $member['name'] }}" required></div>
                            <div class="form-group"><label>Role</label><input name="team[{{ $index }}][role]" value="{{ $member['role'] }}" required></div>
                            <div class="form-group"><label>LinkedIn Profile URL</label><input name="team[{{ $index }}][linkedin]" value="{{ $member['linkedin'] ?? '' }}" placeholder="https://linkedin.com/in/username"></div>
                        </div>
                        <div class="form-group"><label>Bio / Description</label><textarea name="team[{{ $index }}][desc]" rows="2" required>{{ $member['desc'] }}</textarea></div>
                        
                        <div class="form-group" style="margin-top: 12px; margin-bottom: 0;">
                            <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">Photo <span style="color: var(--primary-blue); font-size: 12px; font-weight: 400;">— Recommended: 400 x 400 px</span></label>
                            <input type="file" id="member_img_{{ $index }}" name="team_photos[{{ $index }}]" accept="image/*" 
                                onchange="previewImage(this, 'member_img_{{ $index }}_preview', 'member_img_{{ $index }}_label', 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&h=400&fit=crop&crop=face')" 
                                data-is-custom="{{ !empty($member['img']) ? 'true' : 'false' }}"
                                data-saved-src="{{ $member['img'] ?? '' }}"
                                style="width: 100%; padding: 8px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-size: 13px;">
                            <input type="hidden" name="team[{{ $index }}][saved_img]" value="{{ $member['img'] ?? '' }}">
                            <input type="hidden" id="remove_member_img_{{ $index }}" name="team[{{ $index }}][remove_img]" value="0">
                            
                            <div class="admin-img-preview-box" style="margin-top: 10px;">
                                <img id="member_img_{{ $index }}_preview" src="{{ !empty($member['img']) ? asset($member['img']) : 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&h=400&fit=crop&crop=face' }}" class="admin-img-preview-img">
                                <div style="flex-grow: 1; min-width: 140px;">
                                    <span id="member_img_{{ $index }}_label" class="admin-img-preview-title">
                                        {{ empty($member['img']) ? 'Default Image (Applied)' : 'Current Image (Applied)' }}
                                    </span>
                                    <span class="admin-img-preview-subtitle">Preview</span>
                                </div>
                                <button type="button" class="btn-remove-image" id="btn_remove_member_img_{{ $index }}" onclick="removeImageField('member_img_{{ $index }}', 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&h=400&fit=crop&crop=face')" style="display: {{ empty($member['img']) ? 'none' : 'inline-flex' }};" title="Remove Image">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        <button type="button" onclick="addNewTeamRow()" class="status-select" style="margin-bottom: 24px; border-color: var(--primary-blue); color: var(--primary-blue); display: inline-flex; align-items: center; gap: 8px; background: transparent; padding: 8px 16px;">
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Add Team Member
        </button>

        <h4 style="margin: 30px 0 10px; color: var(--primary-blue); font-size: 15px; border-bottom: 1px solid var(--border-light); padding-bottom: 6px;">Call To Action Section</h4>
        <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px;">
            <div class="form-group"><label>CTA Title</label><input name="cta_title" value="{{ $settings['cta_title'] }}" required></div>
            <div class="form-group"><label>CTA Button Text</label><input name="cta_button_text" value="{{ $settings['cta_button_text'] }}" required></div>
        </div>
        <div class="form-group"><label>CTA Description</label><textarea name="cta_desc" rows="3" required>{{ $settings['cta_desc'] }}</textarea></div>
        <div class="form-group"><label>CTA Button Link</label><input name="cta_button_link" value="{{ $settings['cta_button_link'] }}" required></div>
        <button type="submit" class="btn-primary-premium">Save About Settings</button>
    </form>
@endsection

@section('scripts')
    <script>
        let valueCounter = {{ count($settings['values'] ?? []) }};
        let teamCounter = {{ count($settings['team'] ?? []) }};

        function addNewValueRow() {
            const container = document.getElementById('values-container');
            const newIndex = valueCounter++;
            const html = `
                <div class="value-item-card" data-index="${newIndex}" style="border: 1px solid var(--border-light); padding: 16px; border-radius: 8px; position: relative; background: rgba(255,255,255,0.01);">
                    <button type="button" onclick="this.closest('.value-item-card').remove();" style="position: absolute; top: 12px; right: 12px; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: var(--danger-color); font-size: 11px; font-weight: 600; padding: 6px 12px; border-radius: 4px; cursor: pointer; transition: all var(--transition); z-index: 10;">
                        Remove Value
                    </button>
                    <div style="display: flex; flex-direction: column; gap: 12px; margin-top: 12px;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Value Title</label>
                            <input type="text" name="values[${newIndex}][title]" value="" required>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Value Description</label>
                            <input type="text" name="values[${newIndex}][desc]" value="" required>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Value Icon</label>
                            <div class="custom-select-wrapper" style="width: 100%;">
                                <input type="hidden" name="values[${newIndex}][icon]" value="bolt">
                                <button type="button" class="custom-select-trigger" onclick="toggleCustomSelect(this)">
                                    <span class="custom-select-label">Lightning Bolt (Innovation)</span>
                                    <svg class="custom-select-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"></path>
                                    </svg>
                                </button>
                                <div class="custom-select-options">
                                    <div class="custom-select-option" data-value="dollar" onclick="selectCustomOption(this)">Dollar (Integrity)</div>
                                    <div class="custom-select-option selected" data-value="bolt" onclick="selectCustomOption(this)">Lightning Bolt (Innovation)</div>
                                    <div class="custom-select-option" data-value="users" onclick="selectCustomOption(this)">Users (Collaboration)</div>
                                    <div class="custom-select-option" data-value="shield" onclick="selectCustomOption(this)">Shield Check (Precision)</div>
                                    <div class="custom-select-option" data-value="lightbulb" onclick="selectCustomOption(this)">Lightbulb (Creativity)</div>
                                    <div class="custom-select-option" data-value="trending-up" onclick="selectCustomOption(this)">Trending Up (Growth)</div>
                                    <div class="custom-select-option" data-value="heart" onclick="selectCustomOption(this)">Heart (Customer First)</div>
                                    <div class="custom-select-option" data-value="globe" onclick="selectCustomOption(this)">Globe (Global Reach)</div>
                                    <div class="custom-select-option" data-value="star" onclick="selectCustomOption(this)">Star (Quality)</div>
                                    <div class="custom-select-option" data-value="lock" onclick="selectCustomOption(this)">Lock (Security)</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
        }

        function addNewTeamRow() {
            const container = document.getElementById('team-container');
            const newIndex = teamCounter++;
            const html = `
                <div class="team-member-card" data-index="${newIndex}" style="border: 1px solid var(--border-light); padding: 16px; border-radius: 8px; position: relative; background: rgba(255,255,255,0.01);">
                    <button type="button" onclick="this.closest('.team-member-card').remove();" style="position: absolute; top: 12px; right: 12px; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: var(--danger-color); font-size: 11px; font-weight: 600; padding: 6px 12px; border-radius: 4px; cursor: pointer; transition: all var(--transition); z-index: 10;">
                        Remove Member
                    </button>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 18px; margin-top: 12px; margin-bottom: 12px;">
                        <div class="form-group"><label>Name</label><input name="team[${newIndex}][name]" value="" required></div>
                        <div class="form-group"><label>Role</label><input name="team[${newIndex}][role]" value="" required></div>
                        <div class="form-group"><label>LinkedIn Profile URL</label><input name="team[${newIndex}][linkedin]" value="" placeholder="https://linkedin.com/in/username"></div>
                    </div>
                    <div class="form-group"><label>Bio / Description</label><textarea name="team[${newIndex}][desc]" rows="2" required></textarea></div>
                    
                    <div class="form-group" style="margin-top: 12px; margin-bottom: 0;">
                        <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">Photo <span style="color: var(--primary-blue); font-size: 12px; font-weight: 400;">— Recommended: 400 x 400 px</span></label>
                        <input type="file" id="member_img_${newIndex}" name="team_photos[${newIndex}]" accept="image/*" 
                            onchange="previewImage(this, 'member_img_${newIndex}_preview', 'member_img_${newIndex}_label', 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&h=400&fit=crop&crop=face')" 
                            data-is-custom="false"
                            data-saved-src=""
                            style="width: 100%; padding: 8px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-size: 13px;">
                        <input type="hidden" name="team[${newIndex}][saved_img]" value="">
                        <input type="hidden" id="remove_member_img_${newIndex}" name="team[${newIndex}][remove_img]" value="0">
                        
                        <div class="admin-img-preview-box" style="margin-top: 10px;">
                            <img id="member_img_${newIndex}_preview" src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&h=400&fit=crop&crop=face" class="admin-img-preview-img">
                            <div style="flex-grow: 1; min-width: 140px;">
                                <span id="member_img_${newIndex}_label" class="admin-img-preview-title">Default Image (Applied)</span>
                                <span class="admin-img-preview-subtitle">Preview</span>
                            </div>
                            <button type="button" class="btn-remove-image" id="btn_remove_member_img_${newIndex}" onclick="removeImageField('member_img_${newIndex}', 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&h=400&fit=crop&crop=face')" style="display: none;" title="Remove Image">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
        }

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
    </script>
@endsection
