@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 20px;">
        <h2 style="margin: 0 0 8px; font-size: 26px;">Create User</h2>
        <p class="text-muted" style="margin: 0;">Add a new member and assign plan, goal, and coach.</p>
    </div>

    <form method="POST" action="{{ route('admin.users.store') }}">
        <div class="card">
            @include('admin.users._form')
        </div>
    </form>
@endsection
