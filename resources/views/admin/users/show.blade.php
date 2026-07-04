@extends('layouts.app')

@section('content')
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
        <div>
            <h2 style="margin: 0 0 8px; font-size: 26px;">User Details</h2>
            <p class="text-muted" style="margin: 0;">Membership and master assignments overview.</p>
        </div>
        <a href="{{ route('admin.users.edit', $user) }}" style="text-decoration: none; background: #FF3B3B; color: #FFFFFF; padding: 10px 14px; border-radius: 8px;">
            Edit User
        </a>
    </div>

    <div class="grid">
        <div class="card"><strong>Name:</strong><br>{{ $user->name }}</div>
        <div class="card"><strong>Email:</strong><br>{{ $user->email }}</div>
        <div class="card"><strong>Membership Tier:</strong><br>{{ $user->membership_tier }}</div>
        <div class="card"><strong>Status:</strong><br>{{ $user->is_active ? 'Active' : 'Inactive' }}</div>
        <div class="card"><strong>Join Date:</strong><br>{{ $user->join_date?->format('d M Y') ?? '-' }}</div>
        <div class="card"><strong>Membership Start:</strong><br>{{ $latestPayment?->membership_start_date?->format('d M Y') ?? $user->membership_start_date?->format('d M Y') ?? '-' }}</div>
        <div class="card"><strong>Membership End:</strong><br>{{ $latestPayment?->membership_end_date?->format('d M Y') ?? $user->membership_end_date?->format('d M Y') ?? '-' }}</div>
        <div class="card"><strong>Plan:</strong><br>{{ $user->plan?->name ?? '-' }}</div>
        <div class="card"><strong>Goal:</strong><br>{{ $user->goal?->name ?? '-' }}</div>
        <div class="card"><strong>Coach:</strong><br>{{ $user->coach?->name ?? '-' }}</div>
    </div>
@endsection
