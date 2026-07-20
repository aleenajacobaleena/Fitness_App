<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'coupon_code' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $cartItems = CartItem::with('product')->where('user_id', $request->user()->id)->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['status' => false, 'message' => 'Cart is empty'], 422);
        }

        $subtotal = 0;
        foreach ($cartItems as $item) {
            if ($item->product->stock_quantity < $item->quantity) {
                return response()->json(['status' => false, 'message' => 'Insufficient stock for ' . $item->product->name], 422);
            }

            $subtotal += $item->product->price * $item->quantity;
        }

        $discountTotal = 0;
        $couponCode = null;
        if ($request->filled('coupon_code')) {
            $coupon = Coupon::where('code', $request->coupon_code)->where('is_active', true)->first();
            if ($coupon && (! $coupon->expires_at || $coupon->expires_at->isFuture())) {
                $couponCode = $coupon->code;
                if ($coupon->type === 'percent') {
                    $discountTotal = round($subtotal * ($coupon->value / 100), 2);
                } else {
                    $discountTotal = min($coupon->value, $subtotal);
                }
            }
        }

        $total = max($subtotal - $discountTotal, 0);

        $order = Order::create([
            'user_id' => $request->user()->id,
            'status' => 'pending',
            'payment_status' => 'pending',
            'subtotal' => $subtotal,
            'discount_total' => $discountTotal,
            'total' => $total,
            'coupon_code' => $couponCode,
            'payment_reference' => Str::uuid(),
            'notes' => $request->notes,
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'unit_price' => $item->product->price,
                'total' => round($item->product->price * $item->quantity, 2),
            ]);

            $item->product->decrement('stock_quantity', $item->quantity);
        }

        CartItem::where('user_id', $request->user()->id)->delete();

        return response()->json(['status' => true, 'message' => 'Order created', 'data' => $order->load('items')], 201);
    }

    public function index(Request $request)
    {
        $orders = Order::with('items.product')->where('user_id', $request->user()->id)->latest()->get();

        return response()->json(['status' => true, 'data' => $orders]);
    }
}
