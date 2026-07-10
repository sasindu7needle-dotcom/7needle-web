@extends('layouts.admin')

@section('title', 'Careers Settings')

@section('content')
    <div class="dashboard-header">
        <h1>Careers Settings</h1>
        <p>Configure open positions, description packages, locations, and packages offered</p>
    </div>
    <div class="customizer-card">
        <div class="customizer-card-header">
            <h3>Careers Job Listings</h3>
        </div>
        <div class="customizer-placeholder-box">
            <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75"/>
            </svg>
            <p style="font-weight: 600; color: var(--text-dark);">Careers Customizer coming soon</p>
            <p style="color: var(--text-gray); font-size: 13px; margin-top: 8px;">You will be able to post new roles, archive old roles, and configure specific salaries and tech requirements.</p>
        </div>
    </div>
@endsection
