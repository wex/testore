<?php

namespace App\Livewire\Category;

use App\Store;
use App\Models\Product;
use Livewire\Component;

class Buy extends Component
{
    public Product $product;
    public int $quantity = 1;

    public function render()
    {
        return view('livewire.category.buy');
    }

    public function buy()
    {
        Store::cart()->addProduct($this->product, $this->quantity);
        $this->quantity = 1;

        $this->dispatch('cart.updated');
    }
}
