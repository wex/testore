<?php

namespace App\Livewire;

use Livewire\Component;

class Product extends Component
{
    public \App\Models\Product $product;
    public \App\Models\Category $category;

    public function render()
    {
        return view('livewire.product');
    }
}
