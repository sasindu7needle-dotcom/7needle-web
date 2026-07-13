@extends('layouts.admin')

@section('title', 'News Settings')

@section('content')
    <div class="dashboard-header">
        <h1>News Settings</h1>
        <p>Edit News page hero copy and article cards</p>
    </div>

    <form method="POST" action="{{ route('admin.news.save') }}" class="customizer-card">
        @csrf
        <div class="customizer-card-header"><h3>News Page Content</h3></div>
        <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px;">
            <div class="form-group"><label>Hero Label</label><input name="hero_label" value="{{ $settings['hero_label'] }}" required></div>
            <div class="form-group"><label>Hero Title</label><input name="hero_title" value="{{ $settings['hero_title'] }}" required></div>
        </div>
        <div class="form-group"><label>Hero Description</label><textarea name="hero_desc" rows="3" required>{{ $settings['hero_desc'] }}</textarea></div>

        <div class="form-group" style="margin-top: 20px; padding: 20px; border: 1px dashed var(--border-light); border-radius: 8px; background: rgba(255,255,255,0.01); display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
            <div>
                <h4 style="margin: 0; color: var(--text-dark); font-size: 15px;">Manage News Articles</h4>
                <p style="margin: 4px 0 0; font-size: 13px; color: var(--text-gray);">Add, edit, or delete dynamic news articles in the database.</p>
            </div>
            <a href="{{ route('admin.news.articles') }}" class="tab-btn active" style="text-decoration: none; padding: 8px 16px; border-radius: 4px; font-size: 13px; display: inline-flex; align-items: center;">
                Go to Articles &rarr;
            </a>
        </div>
        <button type="submit" class="btn-primary-premium" style="margin-top: 20px;">Save News Settings</button>
    </form>
@endsection
