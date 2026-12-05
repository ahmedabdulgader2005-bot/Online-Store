<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()->with('items')->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['phone' => 'required|max:30', 'address' => 'required|max:255']);
        $cart = session('cart', []);
        $user = $request->user();

        if (!$cart) return redirect()->route('home')->withErrors('السلة فارغة');

        DB::transaction(function () use ($cart, $user, $data) {
            $order = $user->orders()->create($data);
            $total = 0;

            foreach (Product::findMany(array_keys($cart)) as $product) {
                $qty = $cart[$product->id];
                $price = $product->priceFor($user);   // سعر الزبون أو الجملة حسب الحساب
                $order->items()->create([
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'quantity' => $qty,
                    'price' => $price,
                ]);
                $total += $price * $qty;
            }
            $order->update(['total' => $total]);
        });

        session()->forget('cart');
        return redirect()->route('orders.index')->with('ok', 'تم إرسال طلبك بنجاح');
    }
}
