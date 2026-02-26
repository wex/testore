<?php

namespace App\Livewire;

use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Category extends Component
{
    use WithPagination;

    public \App\Models\Category $category;
    public int $perPage = 10;

    #[Url]
    public string $query = '';

    #[Computed]
    public function products()
    {
        return $this->category->products()
            ->where('title', 'like', '%' . $this->query . '%')
            ->paginate($this->perPage);
    }

    public function search()
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.category');
    }
}
