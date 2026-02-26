<?php

namespace App\Livewire\Product;

use App\Store;
use App\Models\Product;
use Livewire\Component;

class Buy extends Component
{
    public Product $product;
    public int $quantity = 1;

    public function render()
    {
        return view('livewire.product.buy');
    }

    public function increment()
    {
        $this->quantity++;
    }

    public function decrement()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function buy()
    {
        Store::cart()->addProduct($this->product, $this->quantity);

        $this->dispatch('cart.open', product: $this->product, quantity: $this->quantity);
        $this->dispatch('cart.updated');
        $this->dispatch('scroll-to-element', elementId: 'cart-notification');

        $this->quantity = 1;
    }
}
