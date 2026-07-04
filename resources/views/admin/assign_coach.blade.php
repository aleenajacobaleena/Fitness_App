@extends('layouts.app')

@section('content')
<div style="margin-bottom: 20px;">
    <h2 style="margin: 0 0 8px; font-size: 26px;">Assign Coach</h2>
    <p class="text-muted" style="margin: 0;">Assign a coach to a client.</p>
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

@if(session('success'))
    <div class="card" style="margin-bottom: 16px; border-color: #7CFFB2;">
        {{ session('success') }}
    </div>
@endif

<div class="card">

<form method="POST" action="{{ route('admin.assign-coach.store') }}"
      style="display: flex; flex-direction: column; gap: 16px;">
    @csrf

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">

        {{-- CLIENT --}}
        <div>
            <label>Client <span style="color:red">*</span></label>
            <select name="user_id" required class="form-control">
                <option value="">Select Client</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- COACH --}}
        <div>
            <label>Coach <span style="color:red">*</span></label>
            <select name="coach_id" required class="form-control">
                <option value="">Select Coach</option>
                @foreach($coaches as $coach)
                    <option value="{{ $coach->id }}" @selected(old('coach_id') == $coach->id)>
                        {{ $coach->name }}
                    </option>
                @endforeach
            </select>
        </div>

    </div>

    <div style="display: flex; gap: 10px;">
        <button type="submit" class="btn btn-primary">
            Assign Coach
        </button>

        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
            Cancel
        </a>
    </div>

</form>

</div>

<!-- Coaches List Section -->
<div style="margin-top: 32px;">
    <h2 style="margin: 0 0 16px; font-size: 20px;">Coaches</h2>
    
    <div class="card">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border-color);">
                    <th style="text-align: left; padding: 12px; color: var(--text-secondary); font-size: 12px; text-transform: uppercase;">Name</th>
                    <th style="text-align: left; padding: 12px; color: var(--text-secondary); font-size: 12px; text-transform: uppercase;">Email</th>
                    <th style="text-align: left; padding: 12px; color: var(--text-secondary); font-size: 12px; text-transform: uppercase;">Status</th>
                    <th style="text-align: left; padding: 12px; color: var(--text-secondary); font-size: 12px; text-transform: uppercase;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($coaches as $coach)
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 12px; color: var(--text-primary);">{{ $coach->name }}</td>
                        <td style="padding: 12px; color: var(--text-primary);">{{ $coach->email }}</td>
                        <td style="padding: 12px;">
                            <span style="padding: 4px 12px; border-radius: 4px; font-size: 12px; font-weight: 600; {{ $coach->is_active ? 'background: rgba(124, 255, 178, 0.1); color: #7CFFB2;' : 'background: rgba(255, 59, 59, 0.1); color: #FF3B3B;' }}">
                                {{ $coach->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td style="padding: 12px; display: flex; gap: 8px;">
                            <a href="{{ route('admin.coaches.show', $coach->id) }}" class="btn btn-sm btn-primary" style="padding: 6px 12px; font-size: 12px;">
                                Show
                            </a>
                            <form method="POST" action="{{ route('admin.coaches.destroy', $coach->id) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this coach?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" style="padding: 6px 12px; font-size: 12px; background: rgba(255, 59, 59, 0.9); border: none; cursor: pointer;">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding: 20px; text-align: center; color: var(--text-secondary);">
                            No coaches found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection