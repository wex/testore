<?php

namespace App\Livewire\Cart;

use App\Models\Cart;
use Livewire\Component;
use Livewire\Attributes\Computed;

class Row extends Component
{
    public string $index;

    public function render()
    {
        return view('livewire.cart.row', [
            'row' => Cart::get()->items[$this->index],
        ]);
    }

    public function remove($key)
    {
        $product = Cart::get()->getProduct($key);
        $quantity = Cart::get()->getKeyQuantity($key);

        $this->dispatch('scroll-to-element', elementId: 'undo-notification');
        $this->dispatch('cart.removed', product: $product, quantity: $quantity);

        $cart = Cart::get();
        $cart->setKeyQuantity($key, 0);

        $this->skipRender();
        $this->dispatch('cart.updated');
    }

    public function increase($key)
    {
        $cart = Cart::get();
        $quantity = max(1, $cart->getKeyQuantity($key) + 1);
        $cart->setKeyQuantity($key, $quantity);

        $this->dispatch('cart.updated');
    }

    public function decrease($key)
    {
        $product = Cart::get()->getProduct($key);

        $cart = Cart::get();
        $quantity = max(0, $cart->getKeyQuantity($key) - 1);
        $cart->setKeyQuantity($key, $quantity);

        if ($quantity <= 0) {
            $this->skipRender();

            $this->dispatch('scroll-to-element', elementId: 'undo-notification');
            $this->dispatch('cart.removed', product: $product, quantity: 1);
        }

        $this->dispatch('cart.updated');
    }
}
