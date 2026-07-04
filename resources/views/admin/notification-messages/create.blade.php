@extends('layouts.app')

@section('content')
<div style="margin-bottom:20px;">
    <h2 style="margin:0 0 8px; font-size:26px;">Create Notification Message</h2>
    <p class="text-muted" style="margin:0;">Send a community message immediately to selected recipients.</p>
</div>

@if ($errors->any())
    <div class="card" style="margin-bottom:16px; border-color:#FF7A7A;">
        <strong>Validation Errors:</strong>
        <ul style="margin:8px 0 0 0; padding-left:20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <form method="POST" action="{{ route('admin.notification-messages.store') }}" style="display:flex; flex-direction:column; gap:16px;">
        @csrf

        <div>
            <label style="display:block; margin-bottom:8px; font-weight:500;">Title <span style="color:#FF3B3B;">*</span></label>
            <input type="text" name="title" value="{{ old('title') }}" required
                   style="width:100%; padding:10px; border-radius:6px; border:1px solid #2B2B2B; background:#1A1A1A; color:#FFFFFF;">
        </div>

        <div>
            <label style="display:block; margin-bottom:8px; font-weight:500;">Message <span style="color:#FF3B3B;">*</span></label>
            <textarea name="message" required
                      style="width:100%; padding:10px; border-radius:6px; border:1px solid #2B2B2B; background:#1A1A1A; color:#FFFFFF; min-height:120px;">{{ old('message') }}</textarea>
        </div>

        <div>
            <label style="display:block; margin-bottom:8px; font-weight:500;">Send To <span style="color:#FF3B3B;">*</span></label>
            <select name="send_to" required
                    style="width:100%; padding:10px; border-radius:6px; border:1px solid #2B2B2B; background:#1A1A1A; color:#FFFFFF;">
                <option value="users" @selected(old('send_to') === 'users')>All Users</option>
                <option value="coaches" @selected(old('send_to') === 'coaches')>All Coaches</option>
                <option value="both" @selected(old('send_to', 'both') === 'both')>Both</option>
            </select>
        </div>

        <div style="display:flex; gap:10px;">
            <button type="submit" style="background:#FF3B3B; color:#fff; padding:10px 20px; border:none; border-radius:6px;">
                Send Message
            </button>
            <a href="{{ route('admin.notification-messages.index') }}"
               style="background:#2B2B2B; color:#fff; padding:10px 20px; border-radius:6px; text-decoration:none;">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
