<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\PaymentService;
use App\Services\SubscriptionService;
use App\Models\Payment;
use App\Models\SubscriptionPlan;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PaymentController extends Controller
{
    protected $paymentService;
    protected $subscriptionService;

    public function __construct(
        PaymentService $paymentService,
        SubscriptionService $subscriptionService
    ) {
        $this->paymentService = $paymentService;
        $this->subscriptionService = $subscriptionService;
    }

    public function makePayment(Request $request)
    {
        $data = $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id',
            'method' => 'required|in:upi,card,net_banking',
        ]);

        try {
            DB::beginTransaction();

            $payment = $this->paymentService->createPayment(
                $request->user(),
                $data
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Payment created',
                'data' => $payment
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

  
public function updatePaymentStatus(Request $request)
{
    $data = $request->validate([
        'payment_id' => 'required|exists:payments,id',
        'status' => 'required|in:success,failed,pending,refunded'
    ]);

    $payment = Payment::findOrFail($data['payment_id']);

    try {
        DB::beginTransaction();

        if ($data['status'] === 'success') {
            $result = $this->subscriptionService->activate($payment);
        } elseif ($data['status'] === 'failed') {
            $this->subscriptionService->fail($payment);
        } elseif ($data['status'] === 'refunded') {
            $this->subscriptionService->refund($payment);
        } else {
            $payment->update(['status' => 'pending']);
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Status updated',
            'data' => $result ?? null
        ]);

    } catch (\Exception $e) {
        DB::rollBack();

        return response()->json([
            'success' => false,
            'message' => 'Update failed',
            'error' => $e->getMessage()
        ], 500);
    }
}

    public function myPayments(Request $request)
    {
        $payments = Payment::where('user_id', $request->user()->id)
            ->with('plan:id,name,price,duration_in_days')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $payments
        ]);
    }
}