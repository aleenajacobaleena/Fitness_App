@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 20px;">
        <h2 style="margin: 0 0 8px; font-size: 26px;">Edit Coach</h2>
        <p class="text-muted" style="margin: 0;">Update coach details.</p>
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
        <form method="POST" action="{{ route('admin.coaches.update', $coach) }}" style="display: flex; flex-direction: column; gap: 16px;">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Name <span style="color: #FF3B3B;">*</span></label>
                    <input 
                        type="text" 
                        name="name" 
                        value="{{ old('name', $coach->name) }}"
                        required
                        style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;"
                    >
                </div>

                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Email <span style="color: #FF3B3B;">*</span></label>
                    <input 
                        type="email" 
                        name="email" 
                        value="{{ old('email', $coach->email) }}"
                        required
                        style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;"
                    >
                </div>

                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Phone</label>
                    <input 
                        type="text" 
                        name="phone" 
                        value="{{ old('phone', $coach->phone) }}"
                        style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;"
                    >
                </div>
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Specialities</label>
                <input 
    type="text" 
    name="specialities" 
    value="{{ old('specialities', is_array($coach->specialities) ? implode(', ', $coach->specialities) : $coach->specialities) }}"
    placeholder="e.g., Weight Loss, Muscle Building, Yoga"
    style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;"
>
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Philosophy Quote</label>
                <textarea 
                    name="philosophy_quote" 
                    style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF; min-height: 80px;"
                >{{ old('philosophy_quote', $coach->philosophy_quote) }}</textarea>
            </div>

           
<input type="hidden" name="is_active" value="0">

<div style="display: flex; align-items: center; gap: 6px;">
    <input 
        type="checkbox" 
        name="is_active" 
        id="is_active" 
        value="1"
        @checked(old('is_active', $coach->is_active))
        style="width:16px; height:16px; cursor:pointer; margin:0;"
    >
    <label for="is_active" style="margin:0; cursor:pointer;">
        Active
    </label>
</div>
            <div style="display: flex; gap: 8px;">
                <button type="submit" style="padding: 10px 20px; background: #FF3B3B; color: #FFFFFF; border: none; border-radius: 6px; cursor: pointer;">Update Coach</button>
                <a href="{{ route('admin.coaches.index') }}" style="padding: 10px 20px; background: #2B2B2B; color: #FFFFFF; border: none; border-radius: 6px; text-decoration: none;">Cancel</a>
            </div>
        </form>
    </div>
@endsection
