<?php

namespace App\Livewire\Form;

use Livewire\Attributes\Modelable;
use Livewire\Component;

class Checkbox extends Component
{
    public string $id = '';
    public string $name;
    public string $label;
    public bool $checked = false;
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
        return view('form.checkbox');
    }
}
