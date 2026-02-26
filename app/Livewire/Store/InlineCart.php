<?php

namespace App\Livewire\Store;

use App\Store;
use Livewire\Attributes\On;
use Livewire\Component;

class InlineCart extends Component
{
    #[On('cart.updated')]
    public function render()
    {
        return view('livewire.store.inline-cart', [
            'cart' => Store::cart(),
        ]);
    }
}
