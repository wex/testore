<?php

namespace App\PaymentGateway;

use App\Models\Invoice;
use App\PaymentGateway;
use DateTimeImmutable;
use Illuminate\Support\Facades\Http;

class Svea implements PaymentGateway
{
    public const ENDPOINT = 'https://test1.maksuturva.fi/';
    private string $sellerid;
    private string $secret;

    public function __construct()
    {
        $this->sellerid = (string) config('payment.svea.sellerid');
        $this->secret = (string) config('payment.svea.secret');
    }

    protected function getReference($value)
    {
        $base = sprintf("%s", 2000 + $value);
        $multipliers = [7, 3, 1];
        $length = strlen($base);
        $total = 0;
        for ($i = $length - 1; $i >= 0; --$i) {
            $total += $base[$i] * $multipliers[($length - 1 - $i) % 3];
        }

        $result = $base;
        $result .= (10 - $total % 10) % 10;

        return $result;
    }

    public function startPayment(Invoice $invoice)
    {
        $order = $invoice->order;

        $headers = [
            'Authorization' => "Basic " . base64_encode($this->sellerid . ":" . $this->secret),
        ];

        $payload = [
            'pmt_action' => 'NEW_PAYMENT_EXTENDED',
            'pmt_version' => '0004',
            'pmt_charsethttp' => 'UTF-8',
            'pmt_sellerid' => $this->sellerid,
            'pmt_keygeneration' => '001',
            'pmt_id' => $invoice->id,
            'pmt_orderid' => $order->id,
            'pmt_reference' => $this->getReference($invoice->reference),
            'pmt_amount' => number_format($invoice->price, 2, ',', ''),
            'pmt_sellercosts' => "0,00",
            'pmt_currency' => 'EUR',
            'pmt_okreturn' => route('payment.callback', ['gateway' => 'svea', 'status' => 'success']),
            'pmt_errorreturn' => route('payment.callback', ['gateway' => 'svea', 'status' => 'cancel']),
            'pmt_cancelreturn' => route('payment.callback', ['gateway' => 'svea', 'status' => 'cancel']),
            'pmt_buyeremail' => $order->email,
            'pmt_buyerphone' => $order->phone,
            'pmt_buyertype' => 'PERSON_CUSTOMER',
            'pmt_buyername' => "{$order->firstname} {$order->lastname}",
            'pmt_buyeraddress' => $order->shipping_street,
            'pmt_buyerpostalcode' => $order->shipping_zip,
            'pmt_buyercity' => $order->shipping_city,
            'pmt_buyercountry' => 'FI',
            'pmt_deliveryname' => "{$order->firstname} {$order->lastname}",
            'pmt_deliveryaddress' => $order->shipping_street,
            'pmt_deliverypostalcode' => $order->shipping_zip,
            'pmt_deliverycity' => $order->shipping_city,
            'pmt_deliverycountry' => 'FI',
            'pmt_rows' => count($order->rows),

            'pmt_delayedpayreturn' => route('payment.callback', ['gateway' => 'svea', 'status' => 'cancel']),
            'pmt_escrow' => 'N',
            'pmt_escrowchangeallowed' => 'N',
        ];

        foreach ($order->rows as $index => $t) {
            $i = $index + 1;
            $payload = array_merge($payload, [
                "pmt_row_name{$i}" => $t->title,
                "pmt_row_desc{$i}" => '-',
                "pmt_row_quantity{$i}" => $t->quantity,
                "pmt_row_deliverydate{$i}" => date('d.m.Y'),
                "pmt_row_price_gross{$i}" => number_format($t->getUnitTotal(true), 2, ',', ''),
                "pmt_row_vat{$i}" => number_format($t->vat, 2, ',', ''),
                "pmt_row_discountpercentage{$i}" => "0,00",
                "pmt_row_type{$i}" => '1',
                "pmt_row_articlenr{$i}" => $t->sku,
            ]);
        }

        $response = Http::asForm()->withHeaders($headers)->post(static::ENDPOINT . 'NewPaymentExtended.pmt', $payload);

        if ($response->ok()) {

            $result = simplexml_load_string($response->body());
            $invoice->process((string) $result->pmt_id);

            return (string) $result->pmt_paymenturl;

        }

        $invoice->fail($response->body());

        throw new \RuntimeException($response->body());

   }

   public function verifyPayment(string $action)
   {
        $invoice = Invoice::where('id', request()->query('pmt_id'))->firstOrFail();
        $txId = request()->query('pmt_id');
        $status = request()->query('pmt_action');

        if ($action === 'success') {

            $isValid = true;

            // @todo security checks belowe SHOULD BE better.
            if ($status !== 'NEW_PAYMENT_EXTENDED') {
                $isValid = false;
            }
            if (intval(request()->query('pmt_reference')) <> $this->getReference($invoice->reference)) {
                $isValid = false;
            }

            if ($isValid) {

                $invoice->pay($txId);

                return $invoice;

            } else {

                $invoice->fail($txId);

                return $invoice;

            }

        } else {

            $invoice->fail($txId);

            return $invoice;

        }
   }
}
