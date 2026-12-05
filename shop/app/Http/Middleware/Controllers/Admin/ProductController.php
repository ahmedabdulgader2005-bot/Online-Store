<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|max:255',
            'description' => 'nullable',
            'price' => 'required|numeric|min:0',
            'wholesale_price' => 'required|numeric|min:0',
            'image' => 'nullable|url',
        ];
    }

    public function index()
    {
        return view('admin.products.index', ['products' => Product::with('category')->latest()->get()]);
    }

    public function create()
    {
        return view('admin.products.form', ['product' => new Product, 'categories' => Category::all()]);
    }

    public function store(Request $request)
    {
        Product::create($request->validate($this->rules()));
        return redirect()->route('admin.products.index')->with('ok', 'تمت إضافة المنتج');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', ['product' => $product, 'categories' => Category::all()]);
    }

    public function update(Request $request, Product $product)
    {
        $product->update($request->validate($this->rules()));
        return redirect()->route('admin.products.index')->with('ok', 'تم تعديل المنتج');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('ok', 'تم حذف المنتج');
    }
}
