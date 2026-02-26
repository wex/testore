<?php

namespace App\Store;

use App\Models\Invoice;
use App\Models\Order\Row;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\PaymentStatus;
use App\ShippingStatus;

abstract class Order extends Model
{
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'email',
        'phone',
        'firstname',
        'lastname',
        'shipping_street',
        'shipping_street2',
        'shipping_zip',
        'shipping_city',
        'shipping_country',

        'payment_status',
        'shipping_status',
        'event_log',

        'payment_method',
        'shipping_method',

        'terms_accepted',
    ];

    public static function booted()
    {
        static::creating(function ($order) {
            $order->id = Str::uuid()->toString();
        });
    }

    public function rows()
    {
        return $this->hasMany(Row::class);
    }

    public function setPaymentStatus(PaymentStatus $status, string $log)
    {
        $this->payment_status = $status;
        $this->event_log = $log;

        $this->save();
    }

    public function setShippingStatus(ShippingStatus $status, string $log)
    {
        $this->shipping_status = $status;
        $this->event_log = $log;

        $this->save();
    }

    public function getTotal($withVat = null): float|int
    {
        $total = 0;

        foreach ($this->rows as $row) {
            $total += $row->getTotal($withVat);
        }

        return $total;
    }

    public function getTax(): float|int
    {
        return $this->getTotal(true) - $this->getTotal(false);
    }

    public function addEvent(string $log, ?PaymentStatus $payment_status = null, ?ShippingStatus $shipping_status = null)
    {
        if (!is_null($shipping_status)) {
            $this->shipping_status = $shipping_status;
        }

        if (!is_null($payment_status)) {
            $this->payment_status = $payment_status;
        }

        $this->event_log = $log;

        $this->save();
    }

    public function isPaid()
    {
        return $this->payment_status === PaymentStatus::PAID->value;
    }

    public function createInvoice()
    {
        return Invoice::create([
            'order_id' => $this->id,
            'price' => $this->getTotal(null),
            'payment_method' => $this->payment_method,
        ]);
    }

    public static function rules()
    {
        return [
            'email' => ['required', 'email'],
            'phone' => ['required'],
            'firstname' => ['required'],
            'lastname' => ['required'],

            'shipping_street' => ['required'],
            'shipping_street2' => ['nullable'],
            'shipping_zip' => ['required'],
            'shipping_city' => ['required'],
            'shipping_country' => ['required'],

            'payment_method' => ['required', 'in:paytrail,svea'],

            'terms_accepted' => ['required', 'boolean', 'accepted'],
        ];
    }
}
