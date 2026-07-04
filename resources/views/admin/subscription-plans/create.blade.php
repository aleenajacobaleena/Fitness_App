@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 20px;">
        <h2 style="margin: 0 0 8px; font-size: 26px;">Add Subscription Plan</h2>
        <p class="text-muted" style="margin: 0;">Create a new membership plan.</p>
    </div>

    @if ($errors->any())
        <div class="card" style="margin-bottom: 16px; border-color: #FF7A7A;">
            <strong>Errors:</strong>
            <ul style="margin: 8px 0 0 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <form method="POST" action="{{ route('admin.subscription-plans.store') }}" style="display: flex; flex-direction: column; gap: 16px;">
            @csrf

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Plan Name <span style="color: #FF3B3B;">*</span></label>
                <input 
                    type="text" 
                    name="name" 
                    value="{{ old('name') }}"
                    required
                    placeholder="e.g., Basic Monthly, Premium Annual"
                    style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;"
                >
                @error('name')
                    <span style="color: #FF7A7A; font-size: 12px;">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 16px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Price (₹) <span style="color: #FF3B3B;">*</span></label>
                    <input 
                        type="number" 
                        name="price" 
                        value="{{ old('price') }}"
                        required
                        min="0"
                        step="0.01"
                        placeholder="999.99"
                        style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;"
                    >
                    @error('price')
                        <span style="color: #FF7A7A; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Duration (days) <span style="color: #FF3B3B;">*</span></label>
                    <input 
                        type="number" 
                        name="duration_in_days" 
                        value="{{ old('duration_in_days') }}"
                        required
                        min="1"
                        placeholder="30"
                        style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;"
                    >
                    @error('duration_in_days')
                        <span style="color: #FF7A7A; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Description</label>
                <textarea 
                    name="description" 
                    style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF; min-height: 100px;"
                    placeholder="Plan benefits and features..."
                >{{ old('description') }}</textarea>
                @error('description')
                    <span style="color: #FF7A7A; font-size: 12px;">{{ $message }}</span>
                @enderror
            </div>

            <input type="hidden" name="is_active" value="0">

<div style="display: flex; align-items: center; gap: 6px;">
    <input 
        type="checkbox" 
        name="is_active" 
        id="is_active" 
        value="1"
        @checked(old('is_active', 1))
        style="width:16px; height:16px; cursor:pointer; margin:0;"
    >
    <label for="is_active" style="margin:0; cursor:pointer;">
        Active
    </label>
</div>

            <div style="display: flex; gap: 8px;">
                <button type="submit" style="padding: 10px 20px; background: #FF3B3B; color: #FFFFFF; border: none; border-radius: 6px; cursor: pointer;">Create Plan</button>
                <a href="{{ route('admin.subscription-plans.index') }}" style="padding: 10px 20px; background: #2B2B2B; color: #FFFFFF; border: none; border-radius: 6px; text-decoration: none;">Cancel</a>
            </div>
        </form>
    </div>
@endsection
