@extends('layouts.app')

@section('content')

<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
    <div>
        <h2 style="margin: 0 0 8px; font-size: 26px;">User Assigned Plans</h2>
        <p class="text-muted" style="margin: 0;">Overview per user (food, workout & coach assignments)</p>
    </div>
</div>

{{-- SUCCESS MESSAGE --}}
@if(session('success'))
    <div class="card" style="margin-bottom: 16px; border-color: #FF3B3B;">
        {{ session('success') }}
    </div>
@endif

{{-- 🔍 SEARCH BAR --}}
<div class="card" style="margin-bottom: 16px;">
    <form method="GET" action="" style="display: flex; gap: 8px; align-items: center;">
        
        <input 
            type="text" 
            name="search" 
            value="{{ request('search') }}" 
            placeholder="Search user, coach, food plan, workout plan..."
            style="flex: 1; padding: 10px 12px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;"
        >

        <button 
            type="submit" 
            style="padding: 10px 20px; background: #FF3B3B; color: #FFFFFF; border: none; border-radius: 6px; cursor: pointer;"
        >
            Search
        </button>

        @if(request('search'))
            <a 
                href="{{ url()->current() }}" 
                style="padding: 10px 20px; background: #2B2B2B; color: #FFFFFF; border-radius: 6px; text-decoration: none;"
            >
                Clear
            </a>
        @endif
    </form>
</div>

{{-- TABLE --}}
<div class="card">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; color: #FFFFFF;">
            
            <thead>
                <tr style="text-align: left; border-bottom: 1px solid #2B2B2B;">
                    <th style="padding: 12px;">User</th>
                    <th style="padding: 12px;">Coach</th>
                    <th style="padding: 12px;">Assigned Date</th>
                    <th style="padding: 12px;">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($plans as $plan)
                    <tr style="border-bottom: 1px solid #2B2B2B;">
                        
                        <td style="padding: 12px;">
                            {{ $plan->user->name ?? '-' }}
                        </td>

                        <td style="padding: 12px;">
                            {{ $plan->coach->name ?? '-' }}
                        </td>

                        <td style="padding: 12px;">
                            {{ \Carbon\Carbon::parse($plan->assigned_date)->format('d M Y') }}
                        </td>

                        <td style="padding: 12px;">
                            <a 
                                href="{{ route('admin.user-plans.show', $plan->user_id) }}" 
                                style="color: #FFFFFF;"
                            >
                                View
                            </a>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding: 16px; text-align: center;" class="text-muted">
                            No records found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div style="margin-top: 16px;">
        {{ $plans->appends(request()->query())->links() }}
    </div>
</div>

@endsection