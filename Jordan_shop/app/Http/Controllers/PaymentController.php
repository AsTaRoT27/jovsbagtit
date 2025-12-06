<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Services\PayPalService;

class PaymentController extends Controller
{
    // PayPal success callback
    public function paypalSuccess(Request $request)
    {
        $orderId = $request->query('order_id');
        $token = $request->query('token');

        $paypal = new PayPalService();
        $result = $paypal->captureOrder($token);

        if ($result['status'] === 'COMPLETED') {
            $order = Order::findOrFail($orderId);
            $order->update([
                'payment_status' => 'Paid',
                'status' => 'Processing',
            ]);

            return redirect()->route('order.thankyou', $order->id)
                             ->with('success', 'Payment successful via PayPal!');
        }

        return redirect()->route('checkout.show')
                         ->with('error', 'PayPal payment failed.');
    }

    // PayPal cancel callback
    public function paypalCancel()
    {
        return redirect()->route('checkout.show')
                         ->with('error', 'PayPal payment cancelled.');
    }
}
