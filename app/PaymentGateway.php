<?php

namespace App;

use App\Models\Invoice;

interface PaymentGateway
{
    public function __construct();

    public function startPayment(Invoice $invoice);

    public function verifyPayment(string $action);
}
