<?php

namespace App\Livewire\Cart;

use App\Models\Product;
use App\Store;
use Livewire\Attributes\On;
use Livewire\Component;

class Undo extends Component
{
    public $opened = false;

    protected $product;
    protected $quantity;

    #[On('cart.removed')]
    public function open(Product $product, $quantity)
    {
        $this->opened = true;
        $this->product = $product;
        $this->quantity = $quantity;
    }

    public function undo(Product $product, int $quantity = 1)
    {
        $cart = Store::cart();
        $cart->setProductQuantity($product, $quantity);

        $this->opened = false;

        $this->dispatch('cart.updated');
    }

    public function render()
    {
        return view('livewire.cart.undo', [
            'product' => $this->product,
            'quantity' => $this->quantity,
        ]);
    }
}
