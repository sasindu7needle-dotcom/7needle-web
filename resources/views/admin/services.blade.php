@extends('layouts.admin')

@section('title', 'Services Settings')

@section('content')
    <div class="dashboard-header">
        <h1>Services Settings</h1>
        <p>Manage the Services page hero, service cards, and CTA copy</p>
    </div>

    <form method="POST" action="{{ route('admin.services.save') }}" class="customizer-card">
        @csrf
        <div class="customizer-card-header"><h3>Services Page Content</h3></div>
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

        <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">Service Cards</label>
        <div id="services-container" style="display: flex; flex-direction: column; gap: 16px; margin-bottom: 16px;">
            @if(!empty($settings['services']) && is_array($settings['services']))
                @foreach($settings['services'] as $index => $service)
                    <div class="service-item-card" data-index="{{ $index }}" style="border: 1px solid var(--border-light); padding: 16px; border-radius: 8px; position: relative; background: rgba(255,255,255,0.01);">
                        <button type="button" onclick="this.closest('.service-item-card').remove();" style="position: absolute; top: 12px; right: 12px; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: var(--danger-color); font-size: 11px; font-weight: 600; padding: 6px 12px; border-radius: 4px; cursor: pointer; transition: all var(--transition); z-index: 10;">
                            Remove Service
                        </button>
                        <div style="display: flex; flex-direction: column; gap: 12px; margin-top: 12px;">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label>Service Title</label>
                                <input type="text" name="services[{{ $index }}][title]" value="{{ $service['title'] ?? '' }}" required>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label>Service Description</label>
                                <textarea name="services[{{ $index }}][description]" rows="2" required style="width: 100%; padding: 8px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-size: 13px;">{{ $service['description'] ?? '' }}</textarea>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label>Service Icon</label>
                                <div class="custom-select-wrapper" style="width: 100%;">
                                    <input type="hidden" name="services[{{ $index }}][icon]" value="{{ $service['icon'] ?? 'monitor' }}">
                                    <button type="button" class="custom-select-trigger" onclick="toggleCustomSelect(this)">
                                        <span class="custom-select-label">
                                            @if(($service['icon'] ?? '') == 'cpu') CPU / Chip (AI Development)
                                            @elseif(($service['icon'] ?? '') == 'box') Cube Box (AR/VR Development)
                                            @elseif(($service['icon'] ?? 'monitor') == 'monitor') Monitor (Website Development)
                                            @elseif(($service['icon'] ?? '') == 'layout') Layout (UX & UI Design)
                                            @elseif(($service['icon'] ?? '') == 'code') Code (Software Development)
                                            @elseif(($service['icon'] ?? '') == 'shopping-cart') Shopping Cart (E-Commerce)
                                            @elseif(($service['icon'] ?? '') == 'search') Search / SEO
                                            @elseif(($service['icon'] ?? '') == 'settings') Settings / Wrench (Maintenance & Support)
                                            @elseif(($service['icon'] ?? '') == 'gamepad') Gamepad (Game Development)
                                            @elseif(($service['icon'] ?? '') == 'briefcase') Briefcase (Solution Consultancy)
                                            @else Monitor (Website Development)
                                            @endif
                                        </span>
                                        <svg class="custom-select-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"></path>
                                        </svg>
                                    </button>
                                    <div class="custom-select-options">
                                        <div class="custom-select-option {{ ($service['icon'] ?? '') == 'cpu' ? 'selected' : '' }}" data-value="cpu" onclick="selectCustomOption(this)">CPU / Chip (AI Development)</div>
                                        <div class="custom-select-option {{ ($service['icon'] ?? '') == 'box' ? 'selected' : '' }}" data-value="box" onclick="selectCustomOption(this)">Cube Box (AR/VR Development)</div>
                                        <div class="custom-select-option {{ ($service['icon'] ?? 'monitor') == 'monitor' ? 'selected' : '' }}" data-value="monitor" onclick="selectCustomOption(this)">Monitor (Website Development)</div>
                                        <div class="custom-select-option {{ ($service['icon'] ?? '') == 'layout' ? 'selected' : '' }}" data-value="layout" onclick="selectCustomOption(this)">Layout (UX & UI Design)</div>
                                        <div class="custom-select-option {{ ($service['icon'] ?? '') == 'code' ? 'selected' : '' }}" data-value="code" onclick="selectCustomOption(this)">Code (Software Development)</div>
                                        <div class="custom-select-option {{ ($service['icon'] ?? '') == 'shopping-cart' ? 'selected' : '' }}" data-value="shopping-cart" onclick="selectCustomOption(this)">Shopping Cart (E-Commerce)</div>
                                        <div class="custom-select-option {{ ($service['icon'] ?? '') == 'search' ? 'selected' : '' }}" data-value="search" onclick="selectCustomOption(this)">Search / SEO</div>
                                        <div class="custom-select-option {{ ($service['icon'] ?? '') == 'settings' ? 'selected' : '' }}" data-value="settings" onclick="selectCustomOption(this)">Settings / Wrench (Maintenance & Support)</div>
                                        <div class="custom-select-option {{ ($service['icon'] ?? '') == 'gamepad' ? 'selected' : '' }}" data-value="gamepad" onclick="selectCustomOption(this)">Gamepad (Game Development)</div>
                                        <div class="custom-select-option {{ ($service['icon'] ?? '') == 'briefcase' ? 'selected' : '' }}" data-value="briefcase" onclick="selectCustomOption(this)">Briefcase (Solution Consultancy)</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        <button type="button" onclick="addNewServiceRow()" class="status-select" style="margin-bottom: 24px; border-color: var(--primary-blue); color: var(--primary-blue); display: inline-flex; align-items: center; gap: 8px; background: transparent; padding: 8px 16px;">
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Add Service Card
        </button>

        <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px;">
            <div class="form-group"><label>CTA Title</label><input name="cta_title" value="{{ $settings['cta_title'] }}" required></div>
            <div class="form-group"><label>CTA Button Text</label><input name="cta_button_text" value="{{ $settings['cta_button_text'] }}" required></div>
        </div>
        <div class="form-group"><label>CTA Description</label><textarea name="cta_desc" rows="3" required>{{ $settings['cta_desc'] }}</textarea></div>
        <div class="form-group"><label>CTA Button Link</label><input name="cta_button_link" value="{{ $settings['cta_button_link'] }}" required></div>
        <button type="submit" class="btn-primary-premium">Save Services Settings</button>
    </form>
@endsection

@section('scripts')
    <script>
        let serviceCounter = {{ count($settings['services'] ?? []) }};

        function addNewServiceRow() {
            const container = document.getElementById('services-container');
            const newIndex = serviceCounter++;
            const html = `
                <div class="service-item-card" data-index="${newIndex}" style="border: 1px solid var(--border-light); padding: 16px; border-radius: 8px; position: relative; background: rgba(255,255,255,0.01);">
                    <button type="button" onclick="this.closest('.service-item-card').remove();" style="position: absolute; top: 12px; right: 12px; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: var(--danger-color); font-size: 11px; font-weight: 600; padding: 6px 12px; border-radius: 4px; cursor: pointer; transition: all var(--transition); z-index: 10;">
                        Remove Service
                    </button>
                    <div style="display: flex; flex-direction: column; gap: 12px; margin-top: 12px;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Service Title</label>
                            <input type="text" name="services[\${newIndex}][title]" value="" required>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Service Description</label>
                            <textarea name="services[\${newIndex}][description]" rows="2" required style="width: 100%; padding: 8px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-size: 13px;"></textarea>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Service Icon</label>
                            <div class="custom-select-wrapper" style="width: 100%;">
                                <input type="hidden" name="services[\${newIndex}][icon]" value="monitor">
                                <button type="button" class="custom-select-trigger" onclick="toggleCustomSelect(this)">
                                    <span class="custom-select-label">Monitor (Website Development)</span>
                                    <svg class="custom-select-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"></path>
                                    </svg>
                                </button>
                                <div class="custom-select-options">
                                    <div class="custom-select-option" data-value="cpu" onclick="selectCustomOption(this)">CPU / Chip (AI Development)</div>
                                    <div class="custom-select-option" data-value="box" onclick="selectCustomOption(this)">Cube Box (AR/VR Development)</div>
                                    <div class="custom-select-option selected" data-value="monitor" onclick="selectCustomOption(this)">Monitor (Website Development)</div>
                                    <div class="custom-select-option" data-value="layout" onclick="selectCustomOption(this)">Layout (UX & UI Design)</div>
                                    <div class="custom-select-option" data-value="code" onclick="selectCustomOption(this)">Code (Software Development)</div>
                                    <div class="custom-select-option" data-value="shopping-cart" onclick="selectCustomOption(this)">Shopping Cart (E-Commerce)</div>
                                    <div class="custom-select-option" data-value="search" onclick="selectCustomOption(this)">Search / SEO</div>
                                    <div class="custom-select-option" data-value="settings" onclick="selectCustomOption(this)">Settings / Wrench (Maintenance & Support)</div>
                                    <div class="custom-select-option" data-value="gamepad" onclick="selectCustomOption(this)">Gamepad (Game Development)</div>
                                    <div class="custom-select-option" data-value="briefcase" onclick="selectCustomOption(this)">Briefcase (Solution Consultancy)</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
        }
    </script>
@endsection
