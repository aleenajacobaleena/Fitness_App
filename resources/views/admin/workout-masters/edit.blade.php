@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 20px;">
        <h2 style="margin: 0 0 8px; font-size: 26px;">Edit Exercise</h2>
        <p class="text-muted" style="margin: 0;">Update exercise details.</p>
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
        <form method="POST" action="{{ route('admin.workout-masters.update', $workoutMaster) }}" style="display: flex; flex-direction: column; gap: 16px;">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Exercise Name <span style="color: #FF3B3B;">*</span></label>
                    <input 
                        type="text" 
                        name="name" 
                        value="{{ old('name', $workoutMaster->name) }}"
                        required
                        style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;"
                    >
                    @error('name')
                        <span style="color: #FF7A7A; font-size: 12px; margin-top: 4px;">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Category <span style="color: #FF3B3B;">*</span></label>
                   <select 
    name="category"
    required
    style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;"
>
    <option value="">Select category</option>
    @foreach($categories as $id => $name)
        <option value="{{ $id }}"
            @selected(old('category', $workoutMaster->category_id) == $id)>
            {{ $name }}
        </option>
    @endforeach
</select>

@error('category')
    <span style="color: #FF7A7A;">{{ $message }}</span>
@enderror
                </div>

                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Default Reps</label>
                    <input 
                        type="number" 
                        name="default_reps" 
                        min="0"
                        value="{{ old('default_reps', $workoutMaster->default_reps) }}"
                        style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;"
                    >
                    @error('default_reps')
                        <span style="color: #FF7A7A; font-size: 12px; margin-top: 4px;">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Default Sets</label>
                    <input 
                        type="number" 
                        name="default_sets" 
                        min="0"
                        value="{{ old('default_sets', $workoutMaster->default_sets) }}"
                        style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;"
                    >
                    @error('default_sets')
                        <span style="color: #FF7A7A; font-size: 12px; margin-top: 4px;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Description</label>
                <textarea 
                    name="description" 
                    style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF; min-height: 100px;"
                >{{ old('description', $workoutMaster->description) }}</textarea>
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
        @checked(old('is_active', $workoutMaster->is_active))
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
                    Update Exercise
                </button>
                <a 
                    href="{{ route('admin.workout-masters.index') }}" 
                    style="padding: 10px 20px; background: #2B2B2B; color: #FFFFFF; border: none; border-radius: 6px; text-decoration: none;"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
