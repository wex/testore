<?php

namespace App\Http\Controllers;

use App\Store;

class CheckoutController extends Controller
{
    public function show()
    {
        if (Store::cart()->isEmpty()) {
            return redirect()->route('cart');
        }

        return view('checkout');
    }
}
