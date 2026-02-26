<?php

namespace App\Livewire\Category;

use Livewire\Component;

class Product extends Component
{
    public \App\Models\Category $category;
    public \App\Models\Product $product;

    public function render()
    {
        return view('livewire.category.product');
    }
}
