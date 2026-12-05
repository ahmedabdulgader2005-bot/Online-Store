<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

// السلة محفوظة في الـ session على شكل: [رقم_المنتج => الكمية]
class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $items = [];
        $total = 0;

        foreach (Product::findMany(array_keys($cart)) as $product) {
            $qty = $cart[$product->id];
            $price = $product->priceFor(auth()->user());
            $total += $price * $qty;
            $items[] = (object) ['product' => $product, 'qty' => $qty, 'price' => $price];
        }

        return view('shop.cart', compact('items', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $cart = session('cart', []);
        $cart[$product->id] = ($cart[$product->id] ?? 0) + max(1, (int) $request->input('qty', 1));
        session(['cart' => $cart]);

        return back()->with('ok', 'تمت إضافة المنتج للسلة');
    }

    public function update(Request $request, Product $product)
    {
        $cart = session('cart', []);
        $qty = (int) $request->input('qty');

        if ($qty < 1) unset($cart[$product->id]);
        else $cart[$product->id] = $qty;

        session(['cart' => $cart]);
        return back();
    }

    public function remove(Product $product)
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return back();
    }
}
