<?php

namespace App\Store\Order;

use Illuminate\Database\Eloquent\Model;

abstract class Event extends Model
{
    protected $table = 'order_events';
}
