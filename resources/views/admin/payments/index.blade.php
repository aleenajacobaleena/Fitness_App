@extends('layouts.app')

@section('content')
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
        <div>
            <h2 style="margin: 0 0 8px; font-size: 26px;">Payments Management</h2>
            <p class="text-muted" style="margin: 0;">Track and manage user payments and membership.</p>
        </div>
       
    </div>

    @if(session('success'))
        <div class="card" style="margin-bottom: 16px; border-color: #FF3B3B;">{{ session('success') }}</div>
    @endif

    <!-- Search Bar -->
    <div class="card" style="margin-bottom: 16px;">
        <form method="GET" action="{{ route('admin.payments.index') }}" style="display: flex; gap: 8px; align-items: center;">
            <input 
                type="text" 
                name="search" 
                value="{{ $search ?? '' }}" 
                placeholder="Search by user name or email..."
                style="flex: 1; padding: 10px 12px; border-radius: 6px; border: 1px solid #2B2B2B; background: #1A1A1A; color: #FFFFFF;"
            >
            <button 
                type="submit" 
                style="padding: 10px 20px; background: #FF3B3B; color: #FFFFFF; border: none; border-radius: 6px; cursor: pointer;"
            >
                Search
            </button>
            @if($search)
                <a 
                    href="{{ route('admin.payments.index') }}" 
                    style="padding: 10px 20px; background: #2B2B2B; color: #FFFFFF; border: none; border-radius: 6px; text-decoration: none; cursor: pointer;"
                >
                    Clear
                </a>
            @endif
        </form>
    </div>

    <div class="card">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; color: #FFFFFF;">
                <thead>
                    <tr style="text-align: left; border-bottom: 1px solid #2B2B2B;">
                        <th style="padding: 12px;">User</th>
                        <th style="padding: 12px;">Amount</th>
                        <th style="padding: 12px;">Plan</th>
                        <th style="padding: 12px;">Method</th>
                        <th style="padding: 12px;">Status</th>
                        <th style="padding: 12px;">Date</th>
                        <th style="padding: 12px;">End Date</th>
                        <th style="padding: 12px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr style="border-bottom: 1px solid #2B2B2B;">
                            <td style="padding: 12px;">
                                <div>{{ $payment->user->name }}</div>
                                <small class="text-muted">{{ $payment->user->email }}</small>
                            </td>
                            <td style="padding: 12px;">₹{{ number_format($payment->amount, 2) }}</td>
                            <td style="padding: 12px;">{{ $payment->plan?->name ?? '-' }}</td>
                            <td style="padding: 12px;">{{ ucfirst(str_replace('_', ' ', $payment->method ?? '-')) }}</td>
                            <td style="padding: 12px;">
    @php
        $endDate = $payment->displayMembershipEndDate();
        $isExpired = $endDate && $endDate->isPast();
    @endphp

    @if($isExpired)
        <span style="display: inline-block; padding: 4px 10px; border-radius: 999px; background: #7f1d1d;">
            Expired
        </span>
    @else
        <span style="display: inline-block; padding: 4px 10px; border-radius: 999px; 
            background: {{ $payment->status === 'success' ? '#14532d' : ($payment->status === 'failed' ? '#7f1d1d' : '#664400') }};">
            {{ ucfirst($payment->status) }}
        </span>
    @endif
</td>
                            <td style="padding: 12px;">{{ $payment->date->format('d M Y H:i') }}</td>
                            <td style="padding: 12px;">
                                {{ $payment->displayMembershipEndDate()?->format('d M Y') ?? '-' }}
                            </td>
                            <td style="padding: 12px; display: flex; gap: 8px; flex-wrap: wrap;">
                                <a href="{{ route('admin.payments.show', $payment) }}" style="color: #FFFFFF;">View</a>
                                <form method="POST" action="{{ route('admin.payments.destroy', $payment) }}" onsubmit="return confirm('Delete this payment?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="border: none; background: transparent; color: #FF7A7A; cursor: pointer; padding: 0;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="padding: 16px; text-align: center;" class="text-muted">No payments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">
            {{ $payments->links() }}
        </div>
    </div>
@endsection
