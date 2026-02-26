<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Store;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show(string $slug, string $sku)
    {
        $product = Product::where('sku', $sku)->firstOrFail();
        $category = $product->categories()->where('slug', $slug)->firstOrFail();

        Store::category($category);
        Store::product($product);

        return view('product', [
            'product'   => $product,
            'category'  => $category,
        ]);
    }

    public function redirect(string $sku)
    {
        $product = Product::where('sku', $sku)->firstOrFail();
        $category = $product->categories()->firstOrFail();

        return redirect()->route('product', ['slug' => $category->slug, 'sku' => $product->sku, 'uri' => $product->slug]);
    }

    public function buy(Request $request)
    {
        $product = Product::where('sku', $request->get('sku', ''))->firstOrFail();
        $category = $product->categories()->firstOrFail();
        $quantity = $request->get('quantity', 1);

        Cart::get()->addProduct($product, $quantity);

        return redirect()->route('product', ['slug' => $category->slug, 'sku' => $product->sku, 'uri' => $product->slug]);
    }
}
