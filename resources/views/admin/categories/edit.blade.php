@extends('layouts.app')

@section('content')
<div style="margin-bottom:20px;">
    <h2 style="font-size:26px;">Edit Category</h2>
</div>

@if(session('error'))
<div class="card" style="margin-bottom:16px; border-color:#FF7A7A;">
    {{ session('error') }}
</div>
@endif

@if ($errors->any())
<div class="card" style="margin-bottom:16px; border-color:#FF7A7A;">
    <ul style="padding-left:20px;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card">
<form method="POST" action="{{ route('admin.categories.update', $category) }}" style="display:flex; flex-direction:column; gap:16px;">
@csrf
@method('PUT')

<div>
    <label>Category Name *</label>
    <input 
        type="text" 
        name="name" 
        value="{{ old('name', $category->name) }}"
        required
        style="width:100%; padding:10px; background:#1A1A1A; color:#fff; border:1px solid #2B2B2B; border-radius:6px;">
</div>

<input type="hidden" name="active" value="0">

<div style="display:flex; align-items:center; gap:10px;">
    <input 
        type="checkbox" 
        name="active" 
        id="active" 
        value="1"
        @checked(old('active', $category->active))
        {{ $category->workoutMasters()->exists() ? 'disabled' : '' }}
        style="width:18px; height:18px; accent-color:#FF3B3B; cursor:pointer;"
    >
    <label for="active">Active</label>
</div>

@if($category->workoutMasters()->exists())
    <p style="color:#FF7A7A; font-size:13px;">
        This category is used in workouts and cannot be deactivated.
    </p>
@endif

<div style="display:flex; gap:10px;">
    <button type="submit"
        style="background:#FF3B3B; color:#fff; padding:10px 20px; border:none; border-radius:6px;">
        Update Category
    </button>

    <a href="{{ route('admin.categories.index') }}"
       style="background:#2B2B2B; color:#fff; padding:10px 20px; border-radius:6px; text-decoration:none;">
        Cancel
    </a>
</div>

</form>
</div>
@endsection