<?php

namespace App\Store\Order;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;

abstract class Row extends Model
{
    protected $table = 'order_rows';

    protected $fillable = [
        'order_id',
        'sku',
        'title',
        'unit_price',
        'unit_tax',
        'vat',
        'quantity',

        'unit_discount',
        'discount',
    ];

    public function getUnitTotal($withVat = null): int|float
    {
        if (is_null($withVat)) {
            $withVat = !config('store.show_net_prices', false);
        }

        $divider = max(1, config('store.price_divider', 100));

        if (config('store.use_net_prices', false)) {

            if ($withVat) {

                return ($this->unit_price + $this->unit_tax) / $divider;

            } else {

                return $this->unit_price / $divider;

            }

        } else {

            if ($withVat) {

                return $this->unit_price / $divider;

            } else {

                return ($this->unit_price - $this->unit_tax) / $divider;

            }

        }
    }

    public function getUnitTax(): int|float
    {
        return $this->getUnitTotal(true) - $this->getUnitTotal(false);
    }

    public function getTotal($withVat = null): int|float
    {
        return $this->getUnitTotal($withVat) * $this->quantity;
    }

    public function getTax(): int|float
    {
        return $this->getTotal(true) - $this->getTotal(false);
    }

    public function getProduct(): ?Product
    {
        return Product::query()->where('sku', $this->sku)->first();
    }
}
