@extends('layouts.app')

@section('content')
<div style="margin-bottom: 20px;">
    <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 16px;">
        <a href="{{ route('admin.assign-coach') }}" style="text-decoration: none; padding: 8px 12px; border-radius: 6px; background: rgba(255, 59, 59, 0.1); color: var(--accent-red); font-size: 14px; cursor: pointer;">
            ← Back
        </a>
        <h2 style="margin: 0; font-size: 26px;">Coach Details</h2>
    </div>
    <p class="text-muted" style="margin: 0;">View coach information and details.</p>
</div>

<div class="card">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;">
        
        <!-- Basic Info -->
        <div>
            <h3 style="margin: 0 0 16px; font-size: 16px; color: var(--text-primary);">Basic Information</h3>
            
            <div style="display: flex; flex-direction: column; gap: 16px;">
                <div>
                    <label style="display: block; font-size: 12px; color: var(--text-secondary); text-transform: uppercase; margin-bottom: 4px;">Name</label>
                    <p style="margin: 0; color: var(--text-primary); font-size: 14px;">{{ $coach->name }}</p>
                </div>
                
                <div>
                    <label style="display: block; font-size: 12px; color: var(--text-secondary); text-transform: uppercase; margin-bottom: 4px;">Email</label>
                    <p style="margin: 0; color: var(--text-primary); font-size: 14px;">{{ $coach->email }}</p>
                </div>
                
                <div>
                    <label style="display: block; font-size: 12px; color: var(--text-secondary); text-transform: uppercase; margin-bottom: 4px;">Phone</label>
                    <p style="margin: 0; color: var(--text-primary); font-size: 14px;">{{ $coach->phone ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
        
        <!-- Status Info -->
        <div>
            <h3 style="margin: 0 0 16px; font-size: 16px; color: var(--text-primary);">Status Information</h3>
            
            <div style="display: flex; flex-direction: column; gap: 16px;">
                <div>
                    <label style="display: block; font-size: 12px; color: var(--text-secondary); text-transform: uppercase; margin-bottom: 4px;">Status</label>
                    <div style="display: inline-block; padding: 6px 14px; border-radius: 6px; font-size: 12px; font-weight: 600; {{ $coach->is_active ? 'background: rgba(124, 255, 178, 0.1); color: #7CFFB2;' : 'background: rgba(255, 59, 59, 0.1); color: #FF3B3B;' }}">
                        {{ $coach->is_active ? 'Active' : 'Inactive' }}
                    </div>
                </div>
                
                <div>
                    <label style="display: block; font-size: 12px; color: var(--text-secondary); text-transform: uppercase; margin-bottom: 4px;">Join Date</label>
                    <p style="margin: 0; color: var(--text-primary); font-size: 14px;">{{ $coach->created_at->format('M d, Y - h:i A') }}</p>
                </div>
                
                <div>
                    <label style="display: block; font-size: 12px; color: var(--text-secondary); text-transform: uppercase; margin-bottom: 4px;">Last Updated</label>
                    <p style="margin: 0; color: var(--text-primary); font-size: 14px;">{{ $coach->updated_at->format('M d, Y - h:i A') }}</p>
                </div>
            </div>
        </div>
        
    </div>
    
    @if($coach->specialities)
    <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid var(--border-color);">
        <h3 style="margin: 0 0 12px; font-size: 16px; color: var(--text-primary);">Specialities</h3>
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            @foreach($coach->specialities as $speciality)
                <span style="padding: 4px 12px; border-radius: 4px; background: rgba(255, 59, 59, 0.1); color: var(--accent-red); font-size: 12px;">
                    {{ $speciality }}
                </span>
            @endforeach
        </div>
    </div>
    @endif
    
    @if($coach->philosophy_quote)
    <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid var(--border-color);">
        <h3 style="margin: 0 0 12px; font-size: 16px; color: var(--text-primary);">Philosophy</h3>
        <p style="margin: 0; color: var(--text-primary); font-size: 14px; line-height: 1.6; font-style: italic;">
            "{{ $coach->philosophy_quote }}"
        </p>
    </div>
    @endif
    
    <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid var(--border-color); display: flex; gap: 10px;">
        <a href="{{ route('admin.coaches.edit', $coach->id) }}" class="btn btn-primary">
            Edit Coach
        </a>
        
        <form method="POST" action="{{ route('admin.coaches.destroy', $coach->id) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this coach?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                Delete Coach
            </button>
        </form>
        
        <a href="{{ route('admin.assign-coach') }}" class="btn btn-secondary">
            Back to Coaches
        </a>
    </div>
</div>

@endsection
