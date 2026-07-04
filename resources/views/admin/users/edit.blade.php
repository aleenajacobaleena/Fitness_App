@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 20px;">
        <h2 style="margin: 0 0 8px; font-size: 26px;">Edit User</h2>
        <p class="text-muted" style="margin: 0;">Update profile, membership dates, and master assignments.</p>
    </div>

    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')

        <div class="card">
            @include('admin.users._form')
        </div>
    </form>
@endsection