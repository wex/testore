<?php

namespace App\Livewire;

use App\Models\Invoice;
use App\Models\Order as ModelsOrder;
use Livewire\Component;

class Payment extends Component
{
    public Invoice $invoice;
    public ModelsOrder $order;

    public function render()
    {
        return view('livewire.payment');
    }
}
