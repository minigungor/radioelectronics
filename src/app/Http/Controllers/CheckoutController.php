<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if(count($cart) === 0) {

            return redirect()
                ->route('cart.index');

        }

        $total = 0;

        foreach($cart as $item) {

            $total += $item['price'] * $item['quantity'];

        }

        return view('checkout.index', compact(
            'cart',
            'total'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'delivery_address' => 'required|max:255',
            'phone' => 'required|max:30',
            'payment_method' => 'required'
        ]);

        $cart = session()->get('cart', []);

        if(count($cart) === 0) {

            return redirect()
                ->route('cart.index');

        }

        $total = 0;

        foreach($cart as $item) {

            $total += $item['price'] * $item['quantity'];

        }

        $order = Order::create([
            'user_id' => auth()->id(),
            'total_price' => $total,
            'delivery_address' => $request->delivery_address,
            'phone' => $request->phone,
            'payment_method' => $request->payment_method,
            'status' => 'pending'
        ]);

        foreach($cart as $item) {

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ]);

            $product = Product::find($item['id']);

            if($product) {

                $product->quantity -= $item['quantity'];

                $product->save();

            }

        }

        session()->forget('cart');

        return redirect('/')
            ->with('success', 'Order placed successfully');
    }
}