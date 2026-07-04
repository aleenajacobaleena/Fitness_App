@extends('layouts.app')

@section('content')
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
        <div>
            <h2 style="margin: 0 0 8px; font-size: 26px;">Exercise Master</h2>
            <p class="text-muted" style="margin: 0;">Manage all available exercises for workouts.</p>
        </div>
        <a href="{{ route('admin.workout-masters.create') }}" style="text-decoration: none; background: #FF3B3B; color: #FFFFFF; padding: 10px 14px; border-radius: 8px;">
            Add Exercise
        </a>
    </div>

    @if(session('success'))
        <div class="card" style="margin-bottom: 16px; border-color: #FF3B3B;">{{ session('success') }}</div>
    @endif

    <!-- Filter Bar -->
    <div class="card" style="margin-bottom: 16px;">
        <form method="GET" action="{{ route('admin.workout-masters.index') }}" style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
            <input 
                type="text" 
                name="search" 
                value="{{ $search ?? '' }}" 
                placeholder="Search by exercise name..."
                style="flex: 1; min-width: 200px; padding: 10px 12px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;"
            >
            <select name="category">
    <option value="">All Categories</option>
    @foreach($categories as $id => $name)
        <option value="{{ $id }}" @selected($category == $id)>
            {{ $name }}
        </option>
    @endforeach
</select>
            <button 
                type="submit" 
                style="padding: 10px 20px; background: #FF3B3B; color: #FFFFFF; border: none; border-radius: 6px; cursor: pointer;"
            >
                Filter
            </button>
            @if($search || $category)
                <a 
                    href="{{ route('admin.workout-masters.index') }}" 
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
                        <th style="padding: 12px;">Category</th>
                        <th style="padding: 12px;">Default Reps</th>
                        <th style="padding: 12px;">Default Sets</th>
                        <th style="padding: 12px;">Status</th>
                        <th style="padding: 12px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($workouts as $workout)
                        <tr style="border-bottom: 1px solid #2B2B2B;">
                            <td style="padding: 12px;">{{ $workout->name }}</td>
                           <td>{{ $workout->category->name ?? '-' }}</td> <td style="padding: 12px;">{{ $workout->default_reps ?? '-' }}</td>
                            <td style="padding: 12px;">{{ $workout->default_sets ?? '-' }}</td>
                            <td style="padding: 12px;">
                                <span style="display: inline-block; padding: 4px 10px; border-radius: 999px; background: {{ $workout->is_active ? '#14532d' : '#7f1d1d' }};">
                                    {{ $workout->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td style="padding: 12px; display: flex; gap: 8px; flex-wrap: wrap;">
                                <a href="{{ route('admin.workout-masters.edit', $workout) }}" style="color: #FFFFFF;">Edit</a>
                                <form method="POST" action="{{ route('admin.workout-masters.destroy', $workout) }}" onsubmit="return confirm('Delete this exercise?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="border: none; background: transparent; color: #FF7A7A; cursor: pointer; padding: 0;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 16px; text-align: center;" class="text-muted">No exercises found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">
            {{ $workouts->links() }}
        </div>
    </div>
@endsection
