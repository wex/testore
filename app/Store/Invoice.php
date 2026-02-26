<?php

namespace App\Store;

use App\Models\Order;
use App\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

abstract class Invoice extends Model
{
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'order_id',
        'price',
        'payment_status',
        'payment_method',
        'event_log',
    ];

    public static function booted()
    {
        static::creating(function ($invoice) {
            $invoice->id = Str::uuid()->toString();
        });
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function pay($reference)
    {
        $this->order->payment_status = $this->payment_status = PaymentStatus::PAID;
        $this->order->event_log = $this->event_log = "Invoice has been paid with reference: {$reference}";

        $this->save();
        $this->order->save();
    }

    public function process($reference)
    {
        $this->order->payment_status = $this->payment_status = PaymentStatus::PROCESSING;
        $this->order->event_log = $this->event_log = "Invoice is being processed with reference: {$reference}";

        $this->save();
        $this->order->save();
    }

    public function fail($reason)
    {
        $this->order->payment_status = $this->payment_status = PaymentStatus::ERROR;
        $this->order->event_log = $this->event_log = "Invoice payment failed: {$reason}";

        $this->save();
        $this->order->save();
    }
}
