@extends('layouts.app')

@section('content')
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
        <div>
            <h2 style="margin: 0 0 8px; font-size: 26px;">Fitness Goals Master</h2>
            <p class="text-muted" style="margin: 0;">Manage available fitness goals for users.</p>
        </div>
        <a href="{{ route('admin.goals.create') }}" style="text-decoration: none; background: #FF3B3B; color: #FFFFFF; padding: 10px 14px; border-radius: 8px;">
            Add Goal
        </a>
    </div>

    @if(session('success'))
        <div class="card" style="margin-bottom: 16px; border-color: #FF3B3B;">{{ session('success') }}</div>
    @endif

    <div class="card" style="margin-bottom: 16px;">
        <form method="GET" action="{{ route('admin.goals.index') }}" style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
            <input type="text" name="search" placeholder="Search by goal name..." value="{{ request('search') }}" style="flex: 1; min-width: 200px; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;">
            <button type="submit" style="padding: 10px 20px; background: #FF3B3B; color: #FFFFFF; border: none; border-radius: 6px; cursor: pointer;">Search</button>
            <a href="{{ route('admin.goals.index') }}" style="padding: 10px 20px; background: #2B2B2B; color: #FFFFFF; border: none; border-radius: 6px; text-decoration: none;">Clear</a>
        </form>
    </div>

    <div class="card">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; color: #FFFFFF;">
                <thead>
                    <tr style="text-align: left; border-bottom: 1px solid #2B2B2B;">
                        <th style="padding: 12px;">Name</th>
                        <th style="padding: 12px;">Description</th>
                        <th style="padding: 12px;">Status</th>
                        <th style="padding: 12px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($goals as $goal)
                        <tr style="border-bottom: 1px solid #2B2B2B;">
                            <td style="padding: 12px;">{{ $goal->name }}</td>
                            <td style="padding: 12px; max-width: 300px;">{{ $goal->description ?? '-' }}</td>
                            <td style="padding: 12px;">
                                <span style="display: inline-block; padding: 4px 10px; border-radius: 999px; background: {{ $goal->is_active ? '#14532d' : '#7f1d1d' }};">
                                    {{ $goal->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td style="padding: 12px; display: flex; gap: 8px;">
                                <a href="{{ route('admin.goals.edit', $goal) }}" style="color: #FFFFFF;">Edit</a>
                                <form method="POST" action="{{ route('admin.goals.destroy', $goal) }}" onsubmit="return confirm('Delete this goal?');" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="border: none; background: transparent; color: #FF7A7A; cursor: pointer; padding: 0;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="padding: 16px; text-align: center;" class="text-muted">No goals found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">
            {{ $goals->links() }}
        </div>
    </div>
@endsection
