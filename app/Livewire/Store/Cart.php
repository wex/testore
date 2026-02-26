<?php

namespace App\Livewire\Store;

use App\Store;
use App\Models\Product;
use Livewire\Attributes\On;
use Livewire\Component;

class Cart extends Component
{
    public bool $opened = false;

    protected $product = null;

    protected $quantity = null;

    #[On('cart.open')]
    public function open(Product $product, $quantity)
    {
        $this->opened = true;
        $this->product = $product;
        $this->quantity = $quantity;
    }

    public function render()
    {
        return view('livewire.store.cart', [
            'opened' => $this->opened,
            'cart' => Store::cart(),
            'product' => $this->product,
            'quantity' => $this->quantity,
        ]);
    }
}
