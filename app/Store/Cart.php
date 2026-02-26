<?php

namespace App\Store;

use App\Models\Order;
use App\Models\Product;
use App\Models\Order\Row;
use App\Store;
use Illuminate\Support\Facades\Session;

abstract class Cart
{
    protected function __construct() {}
    protected function __clone() {}

    /**
     * @var Row[]
     */
    public $items = [];

    public function __destruct()
    {
        Session::put('cart', $this);
    }

    public static function get(): static
    {
        $instance = Session::get('cart', null);

        if ($instance === null) {

            $instance = static::create();
            Session::put('cart', $instance);

        }

        return $instance;
    }

    public static function create(): static
    {
        return new static;
    }

    public static function destroy(): void
    {
        Session::forget('cart');
    }


    public function getKey(Product $product): string
    {
        return "{$product->sku}";
    }

    public function getKeyQuantity(string $key): int
    {
        return $this->items[$key]?->quantity ?? 0;
    }

    public function setKeyQuantity(string $key, int $quantity): string
    {
        $this->items[$key]->quantity = max(0, $quantity);

        $this->update();

        return $key;
    }

    public function getProduct(string $key): ?Product
    {
        $sku = $this->items[$key]->sku ?? null;

        return Product::query()->where('sku', $sku)->first();
    }

    public function getProductQuantity(Product $product): int
    {
        $key = $this->getKey($product);

        return $this->items[$key]?->quantity ?? 0;
    }

    public function setProductQuantity(Product $product, int $quantity): string
    {
        $divider = max(1, config('store.price_divider', 100));
        $key = $this->getKey($product);

        if (!isset($this->items[$key])) {
            $this->items[$key] = new Row([
                'sku' => $product->sku,
                'title' => $product->title,
                'unit_price' => $product->getPrice() * $divider,
                'unit_tax' => $product->getTax() * $divider,
                'vat' => $product->getVat(),
                'unit_discount' => 0,
                'discount' => 0,
            ]);
        }

        $this->items[$key]->quantity = max(0, $quantity);

        $this->update();

        return $key;
    }

    public function addProduct(Product $product, int $quantity = 1): string
    {
        $existingQuantity = $this->getProductQuantity($product);

        return $this->setProductQuantity($product, $quantity + $existingQuantity);
    }

    public function removeProduct(Product $product): void
    {
        $key = $this->getKey($product);

        unset($this->items[$key]);
    }

    public function clear(): void
    {
        $this->items = [];
    }

    public function getProductCount(): int
    {
        return array_sum(
            array_map(
                fn(Row $row) => $row->quantity,
                $this->items
            )
        );
    }

    public function getRowCount(): int
    {
        return count($this->items);
    }

    public function getTotal($withVat = null): int|float
    {
        if (is_null($withVat)) {
            $withVat = !config('store.show_net_prices', false);
        }

        return array_sum(
            array_map(
                fn(Row $row) => $row->getTotal($withVat),
                $this->items
            )
        );
    }

    public function getTax(): int|float
    {
        return $this->getTotal(true) - $this->getTotal(false);
    }

    public function isEmpty()
    {
        return $this->getProductCount() === 0;
    }

    public function update()
    {
        foreach ($this->items as $key => $row) {
            if ($row->quantity <= 0) {
                unset($this->items[$key]);
            }
        }

        Store::cartUpdated();
        $this->onUpdate();
    }

    public function toOrder()
    {
        $order = new Order();

        $rows = collect($this->items)->map(function (Row $item) {
            return new Row($item->toArray());
        });

        $order->setRelation('rows', $rows);

        return $order;
    }

    public function onUpdate(): void
    {

    }
}
