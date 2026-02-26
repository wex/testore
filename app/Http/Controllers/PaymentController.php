<?php

namespace App\Http\Controllers;

use App\Store;
use App\Models\Invoice;
use App\PaymentGateway\Paytrail;
use App\PaymentGateway\Svea;

class PaymentController extends Controller
{
    public const METHODS = [
        'paytrail' => Paytrail::class,
        'svea' => Svea::class,
    ];

    public function start($orderUuid, $invoiceUuid)
    {
        $invoice = Invoice::where('id', $invoiceUuid)->where('order_id', $orderUuid)->firstOrFail();
        $order = $invoice->order;

        $gateway = app(static::METHODS[$order->payment_method]);

        try {

            $result = $gateway->startPayment($invoice);

            return redirect($result);

        } catch (\Exception $e) {

            throw $e;

            return redirect()->route('payment.thanks', ['orderUuid' => $order->id, 'invoiceUuid' => $invoice->id])->with('error', 'Payment creation failed');

        }
    }

    public function callback(string $gateway, string $status)
    {
        if (!array_key_exists($gateway, static::METHODS)) {
            return abort(400, 'Invalid gateway');
        }

        $gateway = app(static::METHODS[$gateway]);

        try {

            $invoice = $gateway->verifyPayment($status);
            $order = $invoice->order;

            Store::cart()->clear();

            return redirect()->route('payment.thanks', ['orderUuid' => $order->id, 'invoiceUuid' => $invoice->id]);

        } catch (\Exception $e) {

            return abort(400, $e->getMessage());

        }
    }

    public function view($orderUuid, $invoiceUuid)
    {
        $invoice = Invoice::where('id', $invoiceUuid)->where('order_id', $orderUuid)->firstOrFail();
        $order = $invoice->order;

        return view('order', [
            'order' => $order,
            'invoice' => $invoice,
        ]);
    }
}
