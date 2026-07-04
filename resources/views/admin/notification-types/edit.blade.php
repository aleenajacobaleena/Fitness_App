@extends('layouts.app')

@section('content')
<div style="margin-bottom:20px;">
    <h2 style="margin:0 0 8px; font-size:26px;">Edit Notification Type</h2>
    <p class="text-muted" style="margin:0;">Update type name, category, or active status.</p>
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
    <form method="POST" action="{{ route('admin.notification-types.update', $notificationType) }}" style="display:flex; flex-direction:column; gap:16px;">
        @csrf
        @method('PUT')

        <div>
            <label style="display:block; margin-bottom:8px; font-weight:500;">Name <span style="color:#FF3B3B;">*</span></label>
            <input type="text" name="name" value="{{ old('name', $notificationType->name) }}" required
                   style="width:100%; padding:10px; border-radius:6px; border:1px solid #2B2B2B; background:#1A1A1A; color:#FFFFFF;">
        </div>

        <div>
            <label style="display:block; margin-bottom:8px; font-weight:500;">Category <span style="color:#FF3B3B;">*</span></label>
            <select name="category" required
                    style="width:100%; padding:10px; border-radius:6px; border:1px solid #2B2B2B; background:#1A1A1A; color:#FFFFFF;">
                <option value="">Select category</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" @selected(old('category', $notificationType->category) == $cat)>{{ str_replace('_', ' ', ucfirst($cat)) }}</option>
                @endforeach
            </select>
        </div>

        <input type="hidden" name="is_active" value="0">

        <div style="display:flex; align-items:center; gap:10px;">
            <input type="checkbox" name="is_active" id="is_active" value="1" @checked(old('is_active', $notificationType->is_active))
                   style="width:18px; height:18px; accent-color:#FF3B3B; cursor:pointer;">
            <label for="is_active">Active</label>
        </div>

        <div style="display:flex; gap:10px;">
            <button type="submit" style="background:#FF3B3B; color:#fff; padding:10px 20px; border:none; border-radius:6px;">
                Update Type
            </button>
            <a href="{{ route('admin.notification-types.index') }}"
               style="background:#2B2B2B; color:#fff; padding:10px 20px; border-radius:6px; text-decoration:none;">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
