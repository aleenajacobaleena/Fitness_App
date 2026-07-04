@extends('layouts.app')

@section('content')
<div style="margin-bottom:20px;">
    <h2 style="margin:0 0 8px; font-size:26px;">Edit Notification Message</h2>
    <p class="text-muted" style="margin:0;">Update the message details or active status.</p>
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
    <form method="POST" action="{{ route('admin.notification-messages.update', $notificationMessage) }}" style="display:flex; flex-direction:column; gap:16px;">
        @csrf
        @method('PUT')

        <div>
            <label style="display:block; margin-bottom:8px; font-weight:500;">Title <span style="color:#FF3B3B;">*</span></label>
            <input type="text" name="title" value="{{ old('title', $notificationMessage->title) }}" required
                   style="width:100%; padding:10px; border-radius:6px; border:1px solid #2B2B2B; background:#1A1A1A; color:#FFFFFF;">
        </div>

        <div>
            <label style="display:block; margin-bottom:8px; font-weight:500;">Message <span style="color:#FF3B3B;">*</span></label>
            <textarea name="message" required
                      style="width:100%; padding:10px; border-radius:6px; border:1px solid #2B2B2B; background:#1A1A1A; color:#FFFFFF; min-height:120px;">{{ old('message', $notificationMessage->message) }}</textarea>
        </div>
  <div class="card" style="padding: 10px; margin-bottom: 16px;">
    <label style="display:flex; align-items:center; gap:8px;">

        <input type="hidden" name="is_active" value="0">

        <input type="checkbox"
            name="is_active"
            value="1"
            {{ old('is_active', $notificationMessage->is_active) ? 'checked' : '' }}
            style="width:16px; height:16px;">

        Active User
    </label>
</div>
        

        <div style="display:flex; gap:10px;">
            <button type="submit" style="background:#FF3B3B; color:#fff; padding:10px 20px; border:none; border-radius:6px;">
                Update Message
            </button>
            <a href="{{ route('admin.notification-messages.index') }}"
               style="background:#2B2B2B; color:#fff; padding:10px 20px; border-radius:6px; text-decoration:none;">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
