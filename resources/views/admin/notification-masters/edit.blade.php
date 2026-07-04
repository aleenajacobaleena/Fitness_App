@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 20px;">
        <h2 style="margin: 0 0 8px; font-size: 26px;">Edit Notification Template</h2>
        <p class="text-muted" style="margin: 0;">Update notification template details.</p>
    </div>

    @if ($errors->any())
        <div class="card" style="margin-bottom: 16px; border-color: #FF7A7A;">
            <strong>Validation Errors:</strong>
            <ul style="margin: 8px 0 0 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <form method="POST" action="{{ route('admin.notification-masters.update', $notificationMaster) }}" style="display: flex; flex-direction: column; gap: 16px;">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
                <div style="grid-column: span 2;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Title <span style="color: #FF3B3B;">*</span></label>
                    <input 
                        type="text" 
                        name="title" 
                        value="{{ old('title', $notificationMaster->title) }}"
                        required
                        style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;"
                    >
                    @error('title')
                        <span style="color: #FF7A7A; font-size: 12px; margin-top: 4px;">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Type <span style="color: #FF3B3B;">*</span></label>
                    <select 
                        name="type_id"
                        required
                        style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;"
                    >
                        <option value="">Select type</option>
                        @foreach($types as $t)
                            <option value="{{ $t->id }}" @selected(old('type_id', $notificationMaster->type_id) == $t->id)>{{ $t->name }} ({{ str_replace('_', ' ', ucfirst($t->category)) }})</option>
                        @endforeach
                    </select>
                    @error('type_id')
                        <span style="color: #FF7A7A; font-size: 12px; margin-top: 4px;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Message <span style="color: #FF3B3B;">*</span></label>
                <textarea 
                    name="message" 
                    required
                    style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF; min-height: 100px;"
                >{{ old('message', $notificationMaster->message) }}</textarea>
                @error('message')
                    <span style="color: #FF7A7A; font-size: 12px; margin-top: 4px;">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Dynamic Placeholders</label>
                <p class="text-muted" style="margin: 0;">Use placeholders like {name}, {date}, {progress}, {coach}, or {quote} in the title and message.</p>
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Description</label>
                <textarea 
                    name="description" 
                    style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF; min-height: 80px;"
                >{{ old('description', $notificationMaster->description) }}</textarea>
                @error('description')
                    <span style="color: #FF7A7A; font-size: 12px; margin-top: 4px;">{{ $message }}</span>
                @enderror
            </div>

            <input type="hidden" name="is_active" value="0">

<div style="display: flex; align-items: center; gap: 6px;">
    <input 
        type="checkbox" 
        name="is_active" 
        id="is_active" 
        value="1"
        @checked(old('is_active', $notificationMaster->is_active))
        style="width:16px; height:16px; cursor:pointer; margin:0;"
    >
    <label for="is_active" style="margin:0; cursor:pointer;">
        Active
    </label>
</div>

            <div style="display: flex; gap: 8px;">
                <button 
                    type="submit" 
                    style="padding: 10px 20px; background: #FF3B3B; color: #FFFFFF; border: none; border-radius: 6px; cursor: pointer;"
                >
                    Update Template
                </button>
                <a 
                    href="{{ route('admin.notification-masters.index') }}" 
                    style="padding: 10px 20px; background: #2B2B2B; color: #FFFFFF; border: none; border-radius: 6px; text-decoration: none;"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
