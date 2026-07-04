@csrf
@method('PUT')

<!-- =========================
    READ ONLY USER DETAILS
========================= -->

<div class="grid" style="margin-bottom: 16px;">

    <div class="card">
        <label>Name</label>
        <p style="margin-top:8px; color:#888;">{{ $user->name }}</p>
    </div>

    <div class="card">
        <label>Email</label>
        <p style="margin-top:8px; color:#888;">{{ $user->email }}</p>
    </div>

</div>

<div class="grid" style="margin-bottom: 16px;">

    <div class="card">
        <label>Role</label>
        <p style="margin-top:8px; color:#888;">
            {{ $roles[$user->role_id] ?? '-' }}
        </p>
    </div>

    <div class="card">
        <label>Membership Tier</label>
        <p style="margin-top:8px; color:#888;">
            {{ $user->membership_tier }}
        </p>
    </div>

</div>

<div class="grid" style="margin-bottom: 16px;">

    <div class="card">
        <label>Join Date</label>
        <p style="margin-top:8px; color:#888;">
            {{ $user->join_date }}
        </p>
    </div>

    <div class="card">
        <label>Plan</label>
        <p style="margin-top:8px; color:#888;">
            {{ $user->plan?->name }}
        </p>
    </div>

    <div class="card">
        <label>Goal</label>
        <p style="margin-top:8px; color:#888;">
            {{ $user->goal?->name }}
        </p>
    </div>

</div>

<!-- =========================
    EDITABLE: COACH
========================= -->

<div class="card" style="margin-bottom: 16px;">
    <label>Coach</label>

    <select name="coach_id"
        style="width:100%; margin-top:8px; padding:10px;
               border-radius:8px; border:1px solid #2B2B2B;
               background:#0D0D0D; color:#FFFFFF;">

        <option value="">Select Coach</option>

        @foreach($coaches as $coach)
            <option value="{{ $coach->user_id }}"
                {{ old('coach_id', $user->coach_id) == $coach->user_id ? 'selected' : '' }}>
                {{ $coach->name }}
            </option>
        @endforeach
    </select>

    @error('coach_id')
        <p style="color:#ff7f7f;">{{ $message }}</p>
    @enderror
</div>

<!-- =========================
    EDITABLE: ACTIVE STATUS
========================= -->

<div class="card" style="padding: 10px; margin-bottom: 16px;">
    <label style="display:flex; align-items:center; gap:8px;">

        <input type="hidden" name="is_active" value="0">

        <input type="checkbox"
            name="is_active"
            value="1"
            {{ old('is_active', $user->is_active) ? 'checked' : '' }}
            style="width:16px; height:16px;">

        Active User
    </label>
</div>

<!-- =========================
    BUTTONS
========================= -->

<div style="display:flex; gap:12px;">
    <button type="submit"
        style="border:none; background:#FF3B3B; color:#FFF;
               padding:10px 16px; border-radius:8px;">
        Save Changes
    </button>

    <a href="{{ route('admin.users.index') }}"
        style="text-decoration:none; color:#FFF;
               border:1px solid #2B2B2B;
               padding:10px 16px; border-radius:8px;">
        Cancel
    </a>
</div>