@extends('layouts.app')

@section('content')
<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
    <div>
        <h2 style="margin:0 0 8px; font-size:26px;">Notification Types</h2>
        <p class="text-muted" style="margin:0;">Manage alert, training, motivation, reminder, and community notification types.</p>
    </div>

    <a href="{{ route('admin.notification-types.create') }}"
       style="text-decoration:none; background:#FF3B3B; color:#FFFFFF; padding:10px 14px; border-radius:8px;">
        Add Type
    </a>
</div>

@if(session('success'))
    <div class="card" style="margin-bottom:16px; border-color:#14532d;">{{ session('success') }}</div>
@endif

<div class="card" style="margin-bottom:16px;">
    <form method="GET" action="{{ route('admin.notification-types.index') }}" style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
        <input
            type="text"
            name="search"
            value="{{ $search ?? '' }}"
            placeholder="Search type..."
            style="flex:1; min-width:200px; padding:10px 12px; border-radius:6px; border:1px solid #2B2B2B; background:#1A1A1A; color:#FFFFFF;"
        >

        <select
            name="category"
            style="padding:10px 12px; border-radius:6px; border:1px solid #2B2B2B; background:#1A1A1A; color:#FFFFFF;"
        >
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected($category == $cat)>{{ str_replace('_', ' ', ucfirst($cat)) }}</option>
            @endforeach
        </select>

        <button type="submit" style="padding:10px 20px; background:#FF3B3B; color:#FFFFFF; border:none; border-radius:6px; cursor:pointer;">
            Filter
        </button>

        @if($search || $category)
            <a href="{{ route('admin.notification-types.index') }}"
               style="padding:10px 20px; background:#2B2B2B; color:#FFFFFF; border-radius:6px; text-decoration:none;">
                Clear
            </a>
        @endif
    </form>
</div>

<div class="card">
    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; color:#FFFFFF;">
            <thead>
                <tr style="text-align:left; border-bottom:1px solid #2B2B2B;">
                    <th style="padding:12px;">Name</th>
                    <th style="padding:12px;">Category</th>
                    <th style="padding:12px;">Status</th>
                    <th style="padding:12px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($types as $type)
                    <tr style="border-bottom:1px solid #2B2B2B;">
                        <td style="padding:12px;">{{ $type->name }}</td>
                        <td style="padding:12px;">{{ str_replace('_', ' ', ucfirst($type->category)) }}</td>
                        <td style="padding:12px;">
                            <span style="display:inline-block; padding:4px 10px; border-radius:999px; background:{{ $type->is_active ? '#14532d' : '#7f1d1d' }};">
                                {{ $type->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td style="padding:12px; display:flex; gap:8px; flex-wrap:wrap;">
                            <a href="{{ route('admin.notification-types.edit', $type) }}" style="color:#FFFFFF;">Edit</a>
                            <form method="POST" action="{{ route('admin.notification-types.destroy', $type) }}" onsubmit="return confirm('Delete this type? Used types will be inactivated instead.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="border:none; background:transparent; color:#FF7A7A; cursor:pointer; padding:0;">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding:16px; text-align:center;" class="text-muted">No notification types found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:16px;">
        {{ $types->links() }}
    </div>
</div>
@endsection
