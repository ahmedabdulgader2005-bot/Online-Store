<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', ['categories' => Category::withCount('products')->get()]);
    }

    public function store(Request $request)
    {
        Category::create($request->validate(['name' => 'required|max:100|unique:categories']));
        return back()->with('ok', 'تم إنشاء القسم');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return back()->withErrors('لا يمكن حذف قسم فيه منتجات، احذف منتجاته أو انقلها أولاً');
        }
        $category->delete();
        return back()->with('ok', 'تم حذف القسم');
    }
}
