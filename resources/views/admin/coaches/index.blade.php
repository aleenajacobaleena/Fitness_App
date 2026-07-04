@extends('layouts.app')

@section('content')
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
        <div>
            <h2 style="margin: 0 0 8px; font-size: 26px;">Coaches Master</h2>
            <p class="text-muted" style="margin: 0;">Manage fitness coaches and trainers.</p>
        </div>
        
    </div>

    @if(session('success'))
        <div class="card" style="margin-bottom: 16px; border-color: #FF3B3B;">{{ session('success') }}</div>
    @endif

    <!-- Search Bar -->
    <div class="card" style="margin-bottom: 16px;">
        <form method="GET" action="{{ route('admin.coaches.index') }}" style="display: flex; gap: 8px;">
            <input 
                type="text" 
                name="search" 
                value="{{ $search ?? '' }}" 
                placeholder="Search by name or email..."
                style="flex: 1; padding: 10px 12px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;"
            >
            <button type="submit" style="padding: 10px 20px; background: #FF3B3B; color: #FFFFFF; border: none; border-radius: 6px; cursor: pointer;">Search</button>
            @if($search)
                <a href="{{ route('admin.coaches.index') }}" style="padding: 10px 20px; background: #2B2B2B; color: #FFFFFF; border: none; border-radius: 6px; text-decoration: none;">Clear</a>
            @endif
        </form>
    </div>

    <div class="card">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; color: #FFFFFF;">
                <thead>
                    <tr style="text-align: left; border-bottom: 1px solid #2B2B2B;">
                        <th style="padding: 12px;">Name</th>
                        <th style="padding: 12px;">Email</th>
                        <th style="padding: 12px;">Phone</th>
                        <th style="padding: 12px;">Specialities</th>
                        <th style="padding: 12px;">Status</th>
                        <th style="padding: 12px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($coaches as $coach)
                        <tr style="border-bottom: 1px solid #2B2B2B;">
                            <td style="padding: 12px;">{{ $coach->name }}</td>
                            <td style="padding: 12px;">{{ $coach->email }}</td>
                            <td style="padding: 12px;">{{ $coach->phone ?? '-' }}</td>
<td style="padding: 12px; max-width: 200px;">
    {{ !empty($coach->specialities) 
        ? implode(', ', (array) $coach->specialities) 
        : '-' }}
</td>                            <td style="padding: 12px;">
                                <span style="display: inline-block; padding: 4px 10px; border-radius: 999px; background: {{ $coach->is_active ? '#14532d' : '#7f1d1d' }};">
                                    {{ $coach->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td style="padding: 12px; display: flex; gap: 8px;">
                                <a href="{{ route('admin.coaches.edit', $coach) }}" style="color: #FFFFFF;">Edit</a>
                                <form method="POST" action="{{ route('admin.coaches.destroy', $coach) }}" onsubmit="return confirm('Delete this coach?');" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="border: none; background: transparent; color: #FF7A7A; cursor: pointer; padding: 0;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 16px; text-align: center;" class="text-muted">No coaches found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">
            {{ $coaches->links() }}
        </div>
    </div>
@endsection
