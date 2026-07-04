@extends('layouts.app')

@section('content')
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; gap: 16px; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 14px;">
           
            <div>
                <h2 style="margin: 0 0 8px; font-size: 26px;">Coaches Management</h2>
                <p class="text-muted" style="margin: 0;">Manage coach profiles.</p>
            </div>
        </div>

       
    </div>

    @if(session('success'))
        <div class="card" style="margin-bottom: 16px; border-color: #FF3B3B;">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="card" style="margin-bottom: 16px; border-color: #FF7A7A; color: #FFB3B3;">{{ session('error') }}</div>
    @endif

    <div class="card" style="margin-bottom: 16px;">
        <form method="GET" action="{{ route('admin.trainers.index') }}" style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
            <input
                type="text"
                name="search"
                value="{{ $search ?? '' }}"
                placeholder="Search trainers by name or email..."
                style="flex: 1; min-width: 220px; padding: 10px 12px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;"
            >
            <button type="submit" style="padding: 10px 20px; background: #FF3B3B; color: #FFFFFF; border: none; border-radius: 6px; cursor: pointer;">Search</button>
            @if($search)
                <a href="{{ route('admin.trainers.index') }}" style="padding: 10px 20px; background: #2B2B2B; color: #FFFFFF; border: none; border-radius: 6px; text-decoration: none;">Clear</a>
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
                        <th style="padding: 12px;">Joined</th>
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
                            <td style="padding: 12px;">{{ $user->email }}</td>
                            <td style="padding: 12px;">{{ optional($user->created_at)->format('d M Y') ?? '-' }}</td>
                            <td style="padding: 12px;">
                                <span style="display: inline-block; padding: 4px 10px; border-radius: 999px; background: {{ $user->is_active ? '#14532d' : '#7f1d1d' }};">
                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td style="padding: 12px; display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                                <a href="{{ route('admin.trainers.show', $user) }}" style="color: #FFFFFF;">View</a>
                                <form method="POST" action="{{ route('admin.trainers.destroy', $user) }}" onsubmit="return confirm('Delete this coach user?');" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="border: none; background: transparent; color: #FF7A7A; cursor: pointer; padding: 0;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 16px; text-align: center;" class="text-muted">No coaches found.</td>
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
