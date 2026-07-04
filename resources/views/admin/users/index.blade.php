@extends('layouts.app')

@section('content')
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
        <div>
            <h2 style="margin: 0 0 8px; font-size: 26px;">Users Management</h2>
            <p class="text-muted" style="margin: 0;">Manage user profiles, memberships, and assignments.</p>
        </div>
        {{-- <a href="{{ route('admin.users.create') }}" style="text-decoration: none; background: #FF3B3B; color: #FFFFFF; padding: 10px 14px; border-radius: 8px;">
            Add User
        </a> --}}
    </div>

    @if(session('success'))
        <div class="card" style="margin-bottom: 16px; border-color: #FF3B3B;">{{ session('success') }}</div>
    @endif

    <!-- Search Bar -->
    <div class="card" style="margin-bottom: 16px;">
        <form method="GET" action="{{ route('admin.users.index') }}" style="display: flex; gap: 8px; align-items: center;">
            <input 
                type="text" 
                name="search" 
                value="{{ $search ?? '' }}" 
                placeholder="Search by name, membership, plan, goal, coach, or status..."
                style="flex: 1; padding: 10px 12px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;"
            >
            <button 
                type="submit" 
                style="padding: 10px 20px; background: #FF3B3B; color: #FFFFFF; border: none; border-radius: 6px; cursor: pointer;"
            >
                Search
            </button>
            @if($search)
                <a 
                    href="{{ route('admin.users.index') }}" 
                    style="padding: 10px 20px; background: #2B2B2B; color: #FFFFFF; border: none; border-radius: 6px; text-decoration: none; cursor: pointer;"
                >
                    Clear
                </a>
            @endif
        </form>
    </div>

    <div class="card">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; color: #FFFFFF;">
                <thead>
                    <tr style="text-align: left; border-bottom: 1px solid #2B2B2B;">
                        <th style="padding: 12px;">Name</th>
                        <th style="padding: 12px;">Membership</th>
                        <th style="padding: 12px;">Goal</th>
                        <th style="padding: 12px;">Coach</th>
                        <th style="padding: 12px;">Status</th>
                        <th style="padding: 12px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr style="border-bottom: 1px solid #2B2B2B;">
                            <td style="padding: 12px;">
                                <div>{{ $user->name }}</div>
                                <small class="text-muted">{{ $user->email }}</small>
                            </td>
                            <td style="padding: 12px;">{{ $user->membership_tier }}</td>
                            <td style="padding: 12px;">{{ $user->goal?->name ?? '-' }}</td>
                            <td style="padding: 12px;">{{ $user->coach?->name ?? '-' }}</td>
                            <td style="padding: 12px;">
                                <span style="display: inline-block; padding: 4px 10px; border-radius: 999px; background: {{ $user->is_active ? '#14532d' : '#7f1d1d' }};">
                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td style="padding: 12px; display: flex; gap: 8px; flex-wrap: wrap;">
                                <a href="{{ route('admin.users.show', $user) }}" style="color: #FFFFFF;">View</a>
                                <a href="{{ route('admin.users.edit', $user) }}" style="color: #FFFFFF;">Edit</a>
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="border: none; background: transparent; color: #FF7A7A; cursor: pointer; padding: 0;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 16px; text-align: center;" class="text-muted">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">
            {{ $users->links() }}
        </div>
    </div>
@endsection
