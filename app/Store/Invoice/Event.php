<?php

namespace App\Store\Invoice;

use App\Models\Invoice;
use Illuminate\Database\Eloquent\Model;

abstract class Event extends Model
{
    protected $fillable = [
        'invoice_id',
        'payment_status',
        'event_log',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
