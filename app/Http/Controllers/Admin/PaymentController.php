<?php

namespace App\Http\Controllers\Admin;

use App\Models\Payment;
use App\Models\User;
use App\Models\SubscriptionPlan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use App\Http\Controllers\Controller;

class PaymentController extends Controller
{
    public function index(): View
    {
        $search = request('search');
        
        $query = Payment::with(['user', 'plan'])->latest();

        if ($search) {
            $query->whereHas('user', function ($userQuery) use ($search) {
                $userQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $payments = $query->paginate(10);

        return view('admin.payments.index', compact('payments', 'search'));
    }

    public function create(): View
    {
        $users = User::orderBy('name')->get();
        $plans = SubscriptionPlan::orderBy('name')->get();
        $methods = ['upi', 'card', 'net_banking'];
        
        return view('admin.payments.create', compact('users', 'plans', 'methods'));
    }


    public function show(Payment $payment): View
    {
        $payment->load(['user', 'plan']);
        return view('admin.payments.show', compact('payment'));
    }

   

    

    public function destroy(Payment $payment): RedirectResponse
    {
        $payment->delete();

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Payment deleted successfully.');
    }
}
