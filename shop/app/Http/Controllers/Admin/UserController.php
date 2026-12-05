<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index', ['users' => User::where('role', '!=', 'admin')->get()]);
    }

    // تحويل حساب بين زبون <-> مسوّق
    public function update(Request $request, User $user)
    {
        $data = $request->validate(['role' => 'required|in:customer,marketer']);
        $user->update($data);
        return back()->with('ok', 'تم تغيير نوع الحساب');
    }
}
