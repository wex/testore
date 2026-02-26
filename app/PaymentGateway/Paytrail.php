<?php

namespace App\PaymentGateway;

use App\Models\Invoice;
use App\PaymentGateway;
use DateTimeImmutable;
use Illuminate\Support\Facades\Http;

class Paytrail implements PaymentGateway
{
    public const ENDPOINT = 'https://services.paytrail.com/payments';
    private string $id;
    private string $secret;

    public function __construct()
    {
        $this->id = (string) config('payment.paytrail.merchant_id');
        $this->secret = (string) config('payment.paytrail.merchant_secret');
    }

    protected function calculateSignature(array $headers, ?array $payload = null)
    {
        $includedKeys = array_filter(array_keys($headers), function ($key) {
            return preg_match('/^checkout-/', $key);
        });

        sort($includedKeys, SORT_STRING);

        $hmacPayload = array_map(
            function ($key) use ($headers) {
                return join(':', [$key, $headers[$key]]);
            },
            $includedKeys
        );

        if (is_array($payload)) {
            array_push($hmacPayload, json_encode($payload));
        } else {
            array_push($hmacPayload, '');
        }

        return hash_hmac('sha256', join("\n", $hmacPayload), $this->secret);
    }

    public function startPayment(Invoice $invoice)
    {
        $order = $invoice->order;

        // @todo we need a per invoice generated nonce which is unique, not guessable and is used on server side logging
        // @todo this is also needed to make stamp in payload unique, since one payment can only be processed once
        $nonce = microtime(true);

        $headers = [
            'checkout-account' => $this->id,
            'checkout-algorithm' => 'sha256',
            'checkout-method' => 'POST',
            'checkout-nonce' => $nonce,
            'checkout-timestamp' => new DateTimeImmutable($invoice->created_at)->format('c'),
            'platform-name' => 'testore',
        ];

        $payload = [
            'stamp'     => "{$invoice->id}/{$nonce}",
            'reference' => $invoice->id,
            'amount'    => intval(round($invoice->price * 100)),
            'currency'  => 'EUR',
            'language'  => 'FI',
            'customer'  => [
                'email' => $order->email,
            ],
            'redirectUrls' => [
                'success' => route('payment.callback', ['gateway' => 'paytrail', 'status' => 'success']),
                'cancel' => route('payment.callback', ['gateway' => 'paytrail', 'status' => 'cancel']),
            ],
            'callbackUrls' => [
                'success' => route('payment.callback', ['gateway' => 'paytrail', 'status' => 'success']),
                'cancel' => route('payment.callback', ['gateway' => 'paytrail', 'status' => 'cancel']),
            ],
            'callbackDelay' => 60,
        ];

        $headers['signature'] = $this->calculateSignature($headers, $payload);

        $response = Http::withHeaders($headers)->post(static::ENDPOINT, $payload);

        if ($response->created()) {

            $result = $response->json();

            $invoice->process($result['transactionId']);

            return $result['href'];

        }

        $invoice->fail($response->body());

        throw new \RuntimeException($response->body());

   }

   public function verifyPayment(string $action)
   {
        $signature = $this->calculateSignature(request()->query());

        if ($signature !== request()->query('signature')) {
            throw new \RuntimeException("Invalid signature");
        }

        $invoice = Invoice::where('id', request()->query('checkout-reference'))->firstOrFail();
        $txId = request()->query('checkout-transaction-id');
        $status = request()->query('checkout-status');

        if ($action === 'success') {

            if ($status === 'ok') {

                $invoice->pay($txId);

                return $invoice;

            } else if ($status === 'fail') {

                $invoice->fail($txId);

                return $invoice;

            } else {

                throw new \RuntimeException("@todo: implement status={$status}");

            }

        } else {

            $invoice->fail($txId);

            return $invoice;

        }
   }
}
