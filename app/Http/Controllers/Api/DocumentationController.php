<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class DocumentationController extends Controller
{
    public function index()
    {
        return response()->json([
            'title' => 'Fitness App API',
            'version' => '1.0.0',
            'base_url' => config('app.url') . '/api',
            'auth' => [
                'type' => 'Bearer token via Sanctum',
                'login' => '/api/login',
                'register' => '/api/register',
                'password_reset' => '/api/password/forgot',
            ],
            'endpoints' => [
                'GET /api/products' => 'List active products',
                'POST /api/products' => 'Create a product (admin only)',
                'GET /api/cart' => 'Get current cart',
                'POST /api/cart' => 'Add item to cart',
                'POST /api/orders' => 'Create an order',
                'GET /api/bookings' => 'List bookings',
                'POST /api/bookings' => 'Create a booking',
            ],
        ]);
    }
}
