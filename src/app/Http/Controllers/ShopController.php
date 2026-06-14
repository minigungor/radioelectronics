<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if($request->search) {

            $query->where('title', 'like', '%' . $request->search . '%');

        }

        if($request->category) {

            $query->where('category_id', $request->category);

        }

        $products = $query
            ->latest()
            ->paginate(12);

        $categories = Category::all();

        return view('shop.index', compact(
            'products',
            'categories'
        ));
    }

    public function show(Product $product)
    {
        $product->load('reviews.user');

        $relatedProducts = Product::where(
                'category_id',
                $product->category_id
            )
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('shop.show', compact(
            'product',
            'relatedProducts'
        ));
    }
}