<?php

namespace App\Livewire;

use App\Store;
use Livewire\Attributes\On;
use Livewire\Component;

class Cart extends Component
{
    #[On('cart.updated')]
    public function render()
    {
        return view('livewire.cart', [
            'cart' => Store::cart(),
        ]);
    }
}
