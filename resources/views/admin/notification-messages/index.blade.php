@extends('layouts.app')

@section('content')
<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
    <div>
        <h2 style="margin:0 0 8px; font-size:26px;">Notification Messages</h2>
        <p class="text-muted" style="margin:0;">Create community messages and send them to users, coaches, or both.</p>
    </div>

    <a href="{{ route('admin.notification-messages.create') }}"
       style="text-decoration:none; background:#FF3B3B; color:#FFFFFF; padding:10px 14px; border-radius:8px;">
        Create Message
    </a>
</div>

@if(session('success'))
    <div class="card" style="margin-bottom:16px; border-color:#14532d;">{{ session('success') }}</div>
@endif

<div class="card" style="margin-bottom:16px;">
    <form method="GET" action="{{ route('admin.notification-messages.index') }}" style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
        <input
            type="text"
            name="search"
            value="{{ $search ?? '' }}"
            placeholder="Search message..."
            style="flex:1; min-width:200px; padding:10px 12px; border-radius:6px; border:1px solid #2B2B2B; background:#1A1A1A; color:#FFFFFF;"
        >

        <button type="submit" style="padding:10px 20px; background:#FF3B3B; color:#FFFFFF; border:none; border-radius:6px; cursor:pointer;">
            Filter
        </button>

        @if($search)
            <a href="{{ route('admin.notification-messages.index') }}"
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
                    <th style="padding:12px;">Title</th>
                    <th style="padding:12px;">Message</th>
                    <th style="padding:12px;">Recipients</th>
                    <th style="padding:12px;">Status</th>
                    <th style="padding:12px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($messages as $message)
                    <tr style="border-bottom:1px solid #2B2B2B;">
                        <td style="padding:12px;">{{ $message->title }}</td>
                        <td style="padding:12px;">
                            <div style="max-width:280px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                {{ $message->message }}
                            </div>
                        </td>
                        <td style="padding:12px;">{{ $message->recipients_count }}</td>
                        <td style="padding:12px;">
                            <span style="display:inline-block; padding:4px 10px; border-radius:999px; background:{{ $message->is_active ? '#14532d' : '#7f1d1d' }};">
                                {{ $message->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td style="padding:12px;">
                            <div style="display:flex; gap:10px; align-items:center;">
                                <a href="{{ route('admin.notification-messages.edit', $message) }}" style="color:#FFFFFF; text-decoration:none;">
                                    Edit
                                </a>
                            <form method="POST" action="{{ route('admin.notification-messages.destroy', $message) }}" onsubmit="return confirm('Delete this message?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="border:none; background:transparent; color:#FF7A7A; cursor:pointer; padding:0;">
                                    Delete
                                </button>
                            </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:16px; text-align:center;" class="text-muted">No messages found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:16px;">
        {{ $messages->links() }}
    </div>
</div>
@endsection
