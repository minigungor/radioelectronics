<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        $total = 0;

        foreach($cart as $item) {

            $total += $item['price'] * $item['quantity'];

        }

        return view('cart.index', compact(
            'cart',
            'total'
        ));
    }

    public function add(Product $product)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$product->id])) {

            $cart[$product->id]['quantity']++;

        } else {

            $cart[$product->id] = [
                'id' => $product->id,
                'title' => $product->title,
                'price' => $product->price,
                'image' => $product->image,
                'quantity' => 1
            ];

        }

        session()->put('cart', $cart);

        return redirect()
            ->back()
            ->with('success', 'Product added to cart');
    }

    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$product->id])) {

            unset($cart[$product->id]);

            session()->put('cart', $cart);

        }

        return redirect()
            ->back()
            ->with('success', 'Product removed');
    }

    public function update(Request $request, Product $product)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$product->id])) {

            $cart[$product->id]['quantity'] =
                $request->quantity;

            session()->put('cart', $cart);

        }

        return redirect()
            ->route('cart.index');
    }
}