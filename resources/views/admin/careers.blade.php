@extends('layouts.admin')

@section('title', 'Careers Settings')

@section('content')
    <div class="dashboard-header">
        <h1>Careers Settings</h1>
        <p>Configure careers hero copy, open positions, and application copy</p>
    </div>

    <form method="POST" action="{{ route('admin.careers.save') }}" class="customizer-card">
        @csrf
        <div class="customizer-card-header"><h3>Careers Page Content</h3></div>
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
            <div class="form-group"><label>Jobs Label</label><input name="jobs_label" value="{{ $settings['jobs_label'] }}" required></div>
            <div class="form-group"><label>Jobs Title</label><input name="jobs_title" value="{{ $settings['jobs_title'] }}" required></div>
        </div>
        <div class="form-group"><label>Jobs Description</label><textarea name="jobs_desc" rows="3" required>{{ $settings['jobs_desc'] }}</textarea></div>

        <label style="display: block; font-size: 13px; font-weight: 600; color: var(--text-gray); margin-bottom: 8px;">Open Positions</label>
        <div id="jobs-container" style="display: flex; flex-direction: column; gap: 20px; margin-bottom: 16px;">
            @if(!empty($settings['jobs']) && is_array($settings['jobs']))
                @foreach($settings['jobs'] as $index => $job)
                    <div class="job-item-card" data-index="{{ $index }}" style="border: 1px solid var(--border-light); padding: 16px; border-radius: 8px; position: relative; background: rgba(255,255,255,0.01);">
                        <button type="button" onclick="this.closest('.job-item-card').remove();" style="position: absolute; top: 12px; right: 12px; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: var(--danger-color); font-size: 11px; font-weight: 600; padding: 6px 12px; border-radius: 4px; cursor: pointer; transition: all var(--transition); z-index: 10;">
                            Remove Position
                        </button>
                        <div style="display: flex; flex-direction: column; gap: 12px; margin-top: 12px;">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
                                <div class="form-group" style="margin-bottom: 0;">
                                    <label>Role Identifier (e.g. `ai`, `fullstack` )</label>
                                    <input type="text" name="jobs[{{ $index }}][role]" value="{{ $job['role'] ?? '' }}" required>
                                </div>
                                <div class="form-group" style="margin-bottom: 0;">
                                    <label>Position Title</label>
                                    <input type="text" name="jobs[{{ $index }}][title]" value="{{ $job['title'] ?? '' }}" required>
                                </div>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 18px;">
                                <div class="form-group" style="margin-bottom: 0;">
                                    <label>Job Type (e.g. `Full-time` )</label>
                                    <input type="text" name="jobs[{{ $index }}][type]" value="{{ $job['type'] ?? 'Full-time' }}" required>
                                </div>
                                <div class="form-group" style="margin-bottom: 0;">
                                    <label>Location</label>
                                    <input type="text" name="jobs[{{ $index }}][location]" value="{{ $job['location'] ?? 'Colombo, Sri Lanka' }}" required>
                                </div>
                                <div class="form-group" style="margin-bottom: 0;">
                                    <label>Salary Package</label>
                                    <input type="text" name="jobs[{{ $index }}][salary]" value="{{ $job['salary'] ?? '' }}">
                                </div>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label>Description</label>
                                <textarea name="jobs[{{ $index }}][description]" rows="3" required style="width: 100%; padding: 8px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-size: 13px;">{{ $job['description'] ?? '' }}</textarea>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label>Tech Tags (Comma separated)</label>
                                <input type="text" name="jobs[{{ $index }}][tags]" value="{{ $job['tags'] ?? '' }}">
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        <button type="button" onclick="addNewJobRow()" class="status-select" style="margin-bottom: 24px; border-color: var(--primary-blue); color: var(--primary-blue); display: inline-flex; align-items: center; gap: 8px; background: transparent; padding: 8px 16px;">
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Add Open Position
        </button>

        <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px;">
            <div class="form-group"><label>Application Label</label><input name="application_label" value="{{ $settings['application_label'] }}" required></div>
            <div class="form-group"><label>Application Title</label><input name="application_title" value="{{ $settings['application_title'] }}" required></div>
        </div>
        <div class="form-group"><label>Application Description</label><textarea name="application_desc" rows="3" required>{{ $settings['application_desc'] }}</textarea></div>
        <button type="submit" class="btn-primary-premium">Save Careers Settings</button>
    </form>@endsection

@section('scripts')
    <script>
        let jobCounter = {{ count($settings['jobs'] ?? []) }};

        function addNewJobRow() {
            const container = document.getElementById('jobs-container');
            const newIndex = jobCounter++;
            const html = `
                <div class="job-item-card" data-index="${newIndex}" style="border: 1px solid var(--border-light); padding: 16px; border-radius: 8px; position: relative; background: rgba(255,255,255,0.01);">
                    <button type="button" onclick="this.closest('.job-item-card').remove();" style="position: absolute; top: 12px; right: 12px; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: var(--danger-color); font-size: 11px; font-weight: 600; padding: 6px 12px; border-radius: 4px; cursor: pointer; transition: all var(--transition); z-index: 10;">
                        Remove Position
                    </button>
                    <div style="display: flex; flex-direction: column; gap: 12px; margin-top: 12px;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label>Role Identifier (e.g. \`ai\`, \`fullstack\` )</label>
                                <input type="text" name="jobs[\${newIndex}][role]" value="" required>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label>Position Title</label>
                                <input type="text" name="jobs[\${newIndex}][title]" value="" required>
                            </div>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 18px;">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label>Job Type (e.g. \`Full-time\` )</label>
                                <input type="text" name="jobs[\${newIndex}][type]" value="Full-time" required>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label>Location</label>
                                <input type="text" name="jobs[\${newIndex}][location]" value="Colombo, Sri Lanka" required>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label>Salary Package</label>
                                <input type="text" name="jobs[\${newIndex}][salary]" value="">
                            </div>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Description</label>
                            <textarea name="jobs[\${newIndex}][description]" rows="3" required style="width: 100%; padding: 8px; border-radius: var(--radius-sm); border: 1px solid var(--border-light); background: var(--bg-page); color: var(--text-dark); outline: none; font-size: 13px;"></textarea>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Tech Tags (Comma separated)</label>
                            <input type="text" name="jobs[\${newIndex}][tags]" value="">
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
        }


    </script>
@endsection
