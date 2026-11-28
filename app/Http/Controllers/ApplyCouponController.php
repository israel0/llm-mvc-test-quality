<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApplyCouponController extends Controller
{
    public function __invoke(Request $request, Order $order)
    {
        $request->validate([
            'code' => ['required', 'string'],
        ]);

        // Authorization: only the order owner can apply a coupon
        if ($order->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }

        // Cannot modify a paid order
        if ($order->status === 'paid') {
            abort(422, 'Order already paid');
        }

        $coupon = Coupon::where('code', $request->code)->first();

        if (! $coupon) {
            abort(404, 'Coupon not found');
        }

        if (! $coupon->is_active) {
            abort(422, 'Coupon is inactive');
        }

        if ($coupon->expires_at && $coupon->expires_at->isPast()) {
            abort(422, 'Coupon expired');
        }

        // Coupon already applied to this order
        if ($order->coupon_id === $coupon->id) {
            abort(422, 'Coupon already applied');
        }

        $discount = round($order->subtotal * ($coupon->percentage / 100), 2);
        $newTotal = max(0, $order->subtotal - $discount);

        DB::transaction(function () use ($order, $coupon, $discount, $newTotal) {
            $order->update([
                'coupon_id' => $coupon->id,
                'discount_amount' => $discount,
                'total' => $newTotal,
            ]);
        });

        return response()->json([
            'order_id' => $order->id,
            'discount_amount' => $discount,
            'new_total' => $newTotal,
        ]);
    }
}