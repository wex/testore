<?php

namespace App\Livewire\Form;

use Livewire\Attributes\Modelable;
use Livewire\Component;

class Input extends Component
{
    public string $id = '';
    public string $name;
    public string $type = 'text';
    public ?string $label = null;
    public ?string $placeholder = null;
    public string $autocomplete = 'off';
    public bool $readonly = false;

    #[Modelable]
    public mixed $value = '';

    public function mount()
    {
        $this->id = sprintf('input-%s', hash('crc32b', $this->name));
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('form.input');
    }
}
