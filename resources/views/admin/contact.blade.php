@extends('layouts.admin')

@section('title', 'Contact Us Settings')

@section('content')
    <div class="dashboard-header">
        <h1>Contact Us Settings</h1>
        <p>Manage contact hero copy, office details, map URL, form intro, and success message</p>
    </div>

    <form method="POST" action="{{ route('admin.contact.save') }}" class="customizer-card">
        @csrf
        <div class="customizer-card-header"><h3>Contact Page Content</h3></div>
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
            <div class="form-group"><label>Info Card Title</label><input name="info_title" value="{{ $settings['info_title'] }}" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" value="{{ $settings['email'] }}" required></div>
        </div>
        <div class="form-group"><label>Info Card Description</label><textarea name="info_desc" rows="2" required>{{ $settings['info_desc'] }}</textarea></div>
        <div class="form-group"><label>Office Address</label><input name="address" value="{{ $settings['address'] }}" required></div>
        <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px;">
            <div class="form-group"><label>Phone</label><input name="phone" value="{{ $settings['phone'] }}" required></div>
            <div class="form-group"><label>Weekday Hours</label><input name="weekday_hours" value="{{ $settings['weekday_hours'] }}" required></div>
            <div class="form-group"><label>Weekend Hours</label><input name="weekend_hours" value="{{ $settings['weekend_hours'] }}" required></div>
        </div>
        <div class="form-group"><label>Google Maps Embed URL</label><textarea name="map_url" rows="3" required>{{ $settings['map_url'] }}</textarea></div>
        <div class="form-group"><label>Form Title</label><input name="form_title" value="{{ $settings['form_title'] }}" required></div>
        <div class="form-group"><label>Form Description</label><textarea name="form_desc" rows="2" required>{{ $settings['form_desc'] }}</textarea></div>
        <button type="submit" class="btn-primary-premium">Save Contact Settings</button>
    </form>
@endsection
