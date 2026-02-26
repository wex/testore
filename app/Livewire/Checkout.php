<?php

namespace App\Livewire;

use App\Store;
use App\Models\Order;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Checkout extends Component
{
    #[Validate]
    public string $email = '';
    #[Validate]
    public string $phone = '';
    #[Validate]
    public string $firstname = '';
    #[Validate]
    public string $lastname = '';
    #[Validate]
    public string $shipping_street = '';
    #[Validate]
    public string $shipping_street2 = '';
    #[Validate]
    public string $shipping_zip = '';
    #[Validate]
    public string $shipping_city = '';
    #[Validate]
    public string $shipping_country = '';
    #[Validate]
    public bool $terms_accepted = false;

    #[Validate]
    public string $payment_method = '';

    public bool $newsletter = false;

    protected bool $isValid = false;

    protected function rules()
    {
        return Order::rules();
    }

    public function updated($property)
    {
        $this->isValid = false;

        try {
            $this->validate();
        } catch (\Exception $e) {
            return;
        }

        $this->isValid = true;
    }

    public function submit()
    {
        $this->validate();

        $order = Store::cart()->toOrder();

        foreach (Order::rules() as $field => $rules) {
            $order->$field = $this->$field;
        }

        if ($order->save()) {

            $order->rows()->saveMany($order->rows);
            $invoice = $order->createInvoice();

            // @todo redirect does not work - gievs arror about livewire
            return $this->redirect(route(
                'payment.start', [
                    'orderUuid' => $order->id,
                    'invoiceUuid' => $invoice->id,
                ]
            ));

        } else {

            // @todo throw livewire alert

        }
    }

    #[On('cart.updated')]
    public function render()
    {
        return view('livewire.checkout', [
            'cart' => Store::cart(),
        ]);
    }
}
