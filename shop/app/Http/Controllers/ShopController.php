<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->when($request->category, fn ($q, $id) => $q->where('category_id', $id))
            ->when($request->search, fn ($q, $text) => $q->where('name', 'like', "%$text%"))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('shop.index', [
            'products' => $products,
            'categories' => Category::all(),
        ]);
    }

    public function show(Product $product)
    {
        return view('shop.show', compact('product'));
    }
}
