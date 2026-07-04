@extends('layouts.app')

@section('content')
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
        <div>
            <h2 style="margin: 0 0 8px; font-size: 26px;">Coach Details</h2>
            <p class="text-muted" style="margin: 0;">Overview for the selected coach.</p>
        </div>
        
    </div>

    <div class="grid">
        <div class="card"><strong>Name:</strong><br>{{ $user->name }}</div>
        <div class="card"><strong>Email:</strong><br>{{ $user->email }}</div>
        <div class="card"><strong>Status:</strong><br>{{ $user->is_active ? 'Active' : 'Inactive' }}</div>
        <div class="card"><strong>Join Date:</strong><br>{{ $user->join_date?->format('d M Y') ?? '-' }}</div>
    </div>
@endsection
