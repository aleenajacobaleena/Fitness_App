@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 20px;">
        <h2 style="margin: 0 0 8px; font-size: 26px;">Delete Coach</h2>
        <p class="text-muted" style="margin: 0;">Confirm deletion of this coach account.</p>
    </div>

    <div class="card">
        <p>Are you sure you want to delete <strong>{{ $user->name }}</strong> ({{ $user->email }})?</p>

        <form method="POST" action="{{ route('admin.trainers.destroy', $user) }}" onsubmit="return true;">
            @csrf
            @method('DELETE')
            <div style="display:flex; gap:12px; margin-top:12px;">
                <button type="submit" style="border:none; background:#FF3B3B; color:#FFF; padding:8px 12px; border-radius:8px;">Yes, delete</button>
                <a href="{{ route('admin.trainers.index') }}" style="text-decoration:none; color:#FFF; border:1px solid #2B2B2B; padding:8px 12px; border-radius:8px;">Cancel</a>
            </div>
        </form>
    </div>
@endsection
