<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
{
    $plan = $request->get('plan', 'monthly');
    $discountCode = strtoupper($request->get('discount'));

    $packages = [
        'monthly' => [
            'name' => 'Premium Subscription - 1 Tháng',
            'price' => 59000,
        ],
        'yearly' => [
            'name' => 'Premium Subscription - 1 Năm',
            'price' => 100000,
        ],
    ];

    $discounts = [
        'VIP10' => 10, 
        'VIP20' => 20, 
    ];

    $package = $packages[$plan];
    $discountPercent = $discounts[$discountCode] ?? 0;

    $discountAmount = $package['price'] * ($discountPercent / 100);
    $total = $package['price'] - $discountAmount;

    return view('user.payment', compact(
        'package',
        'plan',
        'discountPercent',
        'total'
    ));
}
public function pay(Request $request)
{
    $method = $request->payment_method;

    if ($method === 'momo' || $method === 'bank') {
        Order::create([
            'user_id' => auth()->id(),
            'method' => $method,
            'status' => 'pending',
        ]);

        return redirect()->route('payment.success');
    }
}

}
