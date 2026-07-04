@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 20px;">
        <h2 style="margin: 0 0 8px; font-size: 26px;">Edit Food Plan</h2>
        <p class="text-muted" style="margin: 0;">Update meal and nutrition details.</p>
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
        <form method="POST" action="{{ route('admin.food-plans.update', $foodPlan) }}" style="display: flex; flex-direction: column; gap: 16px;">
            @csrf
            @method('PUT')

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Plan Name <span style="color: #FF3B3B;">*</span></label>
                <input type="text" name="name" value="{{ old('name', $foodPlan->name) }}" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;">
                @error('name')
                    <span style="color: #FF7A7A; font-size: 12px;">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Food Type <span style="color: #FF3B3B;">*</span></label>
                    <select name="food_type" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;">
                        <option value="">Choose food type</option>
                        @foreach($foodTypes as $type)
                            <option value="{{ $type }}" @selected(old('food_type', $foodPlan->food_type) === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                    @error('food_type')
                        <span style="color: #FF7A7A; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Meal Time</label>
                    <input type="text" name="meal_time" value="{{ old('meal_time', $foodPlan->meal_time) }}" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;">
                    @error('meal_time')
                        <span style="color: #FF7A7A; font-size: 12px;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Food Items <span style="color: #FF3B3B;">*</span></label>
                <textarea name="food_items" required style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF; min-height: 110px;">{{ old('food_items', implode(PHP_EOL, $foodPlan->food_items ?? [])) }}</textarea>
                @error('food_items')
                    <span style="color: #FF7A7A; font-size: 12px;">{{ $message }}</span>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 16px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Calories <span style="color: #FF3B3B;">*</span></label>
                    <input type="number" name="calories" value="{{ old('calories', $foodPlan->calories) }}" required min="0" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;">
                </div>

                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Protein (g) <span style="color: #FF3B3B;">*</span></label>
                    <input type="number" name="protein" value="{{ old('protein', $foodPlan->protein) }}" required min="0" step="0.01" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;">
                </div>

                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Carbs (g) <span style="color: #FF3B3B;">*</span></label>
                    <input type="number" name="carbs" value="{{ old('carbs', $foodPlan->carbs) }}" required min="0" step="0.01" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;">
                </div>

                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Fat (g) <span style="color: #FF3B3B;">*</span></label>
                    <input type="number" name="fat" value="{{ old('fat', $foodPlan->fat) }}" required min="0" step="0.01" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;">
                </div>
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Description</label>
                <textarea name="description" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF; min-height: 100px;">{{ old('description', $foodPlan->description) }}</textarea>
            </div>

            <input type="hidden" name="is_active" value="0">
            <div style="display: flex; align-items: center; gap: 6px;">
                <input type="checkbox" name="is_active" id="is_active" value="1" @checked(old('is_active', $foodPlan->is_active)) style="width:16px; height:16px; cursor:pointer; margin:0;">
                <label for="is_active" style="margin:0; cursor:pointer;">Active</label>
            </div>

            <div style="display: flex; gap: 8px;">
                <button type="submit" style="padding: 10px 20px; background: #FF3B3B; color: #FFFFFF; border: none; border-radius: 6px; cursor: pointer;">Update Food Plan</button>
                <a href="{{ route('admin.food-plans.index') }}" style="padding: 10px 20px; background: #2B2B2B; color: #FFFFFF; border: none; border-radius: 6px; text-decoration: none;">Cancel</a>
            </div>
        </form>
    </div>
@endsection
