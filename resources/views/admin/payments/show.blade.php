@extends('layouts.app')

@section('content')
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
        <div>
            <h2 style="margin: 0 0 8px; font-size: 26px;">Payment Details</h2>
            <p class="text-muted" style="margin: 0;">View payment information and transaction details.</p>
        </div>
        <a href="{{ route('admin.payments.edit', $payment) }}" style="text-decoration: none; background: #FF3B3B; color: #FFFFFF; padding: 10px 14px; border-radius: 8px;">
            Edit Payment
        </a>
    </div>

    <div class="grid">
        <div class="card"><strong>User:</strong><br>{{ $payment->user->name }} <br><small class="text-muted">{{ $payment->user->email }}</small></div>
        <div class="card"><strong>Amount:</strong><br>₹{{ number_format($payment->amount, 2) }}</div>
        <div class="card"><strong>Plan:</strong><br>{{ $payment->plan?->name ?? '-' }}</div>
        <div class="card"><strong>Method:</strong><br>{{ ucfirst(str_replace('_', ' ', $payment->method ?? '-')) }}</div>
        <div class="card"><strong>Transaction ID:</strong><br>{{ $payment->transaction_id ?? '-' }}</div>
       <div class="card">
    <strong>Status:</strong><br>

    @php
        $endDate = $payment->displayMembershipEndDate();
        $isExpired = $endDate && $endDate->isPast();
    @endphp

    @if($isExpired && $payment->status === 'success')
        <span style="display: inline-block; padding: 4px 10px; border-radius: 999px; background: #7f1d1d;">
            Expired
        </span>
    @else
        <span style="display: inline-block; padding: 4px 10px; border-radius: 999px; 
            background: {{ $payment->status === 'success' ? '#14532d' : ($payment->status === 'failed' ? '#7f1d1d' : '#664400') }};">
            {{ ucfirst($payment->status) }}
        </span>
    @endif
</div>
        <div class="card"><strong>Date & Time:</strong><br>{{ $payment->date->format('d M Y H:i') }}</div>
        <div class="card"><strong>Membership End Date:</strong><br>{{ $payment->displayMembershipEndDate()?->format('d M Y') ?? '-' }}</div>
        @if($payment->description)
            <div class="card"><strong>Description:</strong><br>{{ $payment->description }}</div>
        @endif
    </div>

    <div style="margin-top: 20px; display: flex; gap: 8px;">
        <a 
            href="{{ route('admin.payments.index') }}" 
            style="padding: 10px 20px; background: #2B2B2B; color: #FFFFFF; border: none; border-radius: 6px; text-decoration: none;"
        >
            Back to Payments
        </a>
        <form method="POST" action="{{ route('admin.payments.destroy', $payment) }}" onsubmit="return confirm('Delete this payment?');" style="display: inline;">
            @csrf
            @method('DELETE')
            <button 
                type="submit" 
                style="padding: 10px 20px; background: #FF7A7A; color: #FFFFFF; border: none; border-radius: 6px; cursor: pointer;"
            >
                Delete Payment
            </button>
        </form>
    </div>
@endsection
