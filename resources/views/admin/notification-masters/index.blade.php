@extends('layouts.app')

@section('content')
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
        <div>
            <h2 style="margin: 0 0 8px; font-size: 26px;">Notification Templates</h2>
            <p class="text-muted" style="margin: 0;">Manage notification templates for users.</p>
        </div>
        <a href="{{ route('admin.notification-masters.create') }}" style="text-decoration: none; background: #FF3B3B; color: #FFFFFF; padding: 10px 14px; border-radius: 8px;">
            Add Template
        </a>
    </div>

    @if(session('success'))
        <div class="card" style="margin-bottom: 16px; border-color: #FF3B3B;">{{ session('success') }}</div>
    @endif

    <!-- Filter Bar -->
    <div class="card" style="margin-bottom: 16px;">
        <form method="GET" action="{{ route('admin.notification-masters.index') }}" style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
            <input 
                type="text" 
                name="search" 
                value="{{ $search ?? '' }}" 
                placeholder="Search by title or message..."
                style="flex: 1; min-width: 200px; padding: 10px 12px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;"
            >
            <select 
                name="category"
                style="padding: 10px 12px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;"
            >
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" @selected($category == $cat)>{{ str_replace('_', ' ', ucfirst($cat)) }}</option>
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
                    href="{{ route('admin.notification-masters.index') }}" 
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
                        <th style="padding: 12px;">Title</th>
                        <th style="padding: 12px;">Message</th>
                        <th style="padding: 12px;">Type</th>
                        <th style="padding: 12px;">Status</th>
                        <th style="padding: 12px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notifications as $notification)
                        <tr style="border-bottom: 1px solid #2B2B2B;">
                            <td style="padding: 12px;">{{ $notification->title }}</td>
                            <td style="padding: 12px;">
                                <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    {{ $notification->message }}
                                </div>
                            </td>
                            <td style="padding: 12px;">
                                <span style="display: inline-block; padding: 2px 8px; border-radius: 4px; background: #2B2B2B; font-size: 12px;">
                                    {{ $notification->notificationType?->name ?? $notification->type }}
                                </span>
                                <div class="text-muted" style="font-size: 12px; margin-top: 4px;">{{ str_replace('_', ' ', ucfirst($notification->category ?? '')) }}</div>
                            </td>
                            <td style="padding: 12px;">
                                <span style="display: inline-block; padding: 4px 10px; border-radius: 999px; background: {{ $notification->is_active ? '#14532d' : '#7f1d1d' }};">
                                    {{ $notification->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td style="padding: 12px; display: flex; gap: 8px; flex-wrap: wrap;">
                                <a href="{{ route('admin.notification-masters.edit', $notification) }}" style="color: #FFFFFF;">Edit</a>
                                <form method="POST" action="{{ route('admin.notification-masters.destroy', $notification) }}" onsubmit="return confirm('Delete this template? Already used templates will be inactivated instead.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="border: none; background: transparent; color: #FF7A7A; cursor: pointer; padding: 0;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 16px; text-align: center;" class="text-muted">No templates found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">
            {{ $notifications->links() }}
        </div>
    </div>
@endsection
