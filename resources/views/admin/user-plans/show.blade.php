@extends('layouts.app')

@section('content')

<div style="margin-bottom:25px;">
    <h2 style="font-size:26px; font-weight:700;">User Daily Plans</h2>
    <p style="color:#888;">Day-wise food & workout schedule</p>
</div>
<div style="margin-bottom:15px;">
    <a href="{{ route('admin.user-plans.index') }}"
       style="
            display:inline-block;
            padding:8px 14px;
            background:#dc2626;
            color:#fff;
            border-radius:6px;
            text-decoration:none;
            font-size:14px;
            font-weight:600;
       "
       onmouseover="this.style.background='#b91c1c'"
       onmouseout="this.style.background='#dc2626'">
        ← Back
    </a>
</div>
<div class="card" style="padding:15px; overflow-x:auto;">

    <table style="width:100%; border-collapse:collapse; color:#fff; min-width:800px;">

        <thead>
            <tr style="border-bottom:1px solid #2b2b2b; text-align:left;">
                <th style="padding:12px;">Day</th>
                <th style="padding:12px;">Food Plan</th>
                <th style="padding:12px;">Workout Plan</th>
                <th style="padding:12px;">Date</th>
                <th style="padding:12px;">Status</th>
            </tr>
        </thead>

        <tbody>

            @forelse($plans as $plan)
            <tr style="border-bottom:1px solid #2b2b2b;">

                <!-- Day -->
                <td style="padding:12px; font-weight:600;">
                    Day {{ $plan->day_number }} ({{ $dayMap[$plan->day_number] ?? '-' }})
                </td>

                

                <!-- Food -->
                <td style="padding:12px;">
                    {{ $plan->foodPlan->name ?? '-' }}
                </td>

                <!-- Workout -->
                <td style="padding:12px;">
                    {{ $plan->workoutPlan->name ?? '-' }}
                </td>

                <!-- Date -->
                <td style="padding:12px;">
                    {{ \Carbon\Carbon::parse($plan->assigned_date)->format('d M Y') }}
                </td>

                <!-- Status -->
                <td style="padding:12px;">
                    @if($plan->completed)
                        <span style="background:#14532d; padding:4px 10px; border-radius:999px; font-size:12px;">
                            Completed
                        </span>
                    @else
                        <span style="background:#7f1d1d; padding:4px 10px; border-radius:999px; font-size:12px;">
                            Pending
                        </span>
                    @endif
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center; padding:20px; color:#888;">
                    No plans found
                </td>
            </tr>
            @endforelse

        </tbody>

    </table>

</div>

@endsection