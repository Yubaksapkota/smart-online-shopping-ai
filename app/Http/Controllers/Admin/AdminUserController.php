<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('orders');

        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%'.$request->search.'%')
                ->orWhere('email', 'like', '%'.$request->search.'%');
        }

        if ($request->has('role') && $request->role) {
            $role = $request->role == 'admin' ? 1 : 0;
            $query->where('is_admin', $role);
        }

        $users = $query->latest()->get();

        return view('admin.users.index', compact('users'));
    }

    public function show($id)
    {
        $user = User::with(['orders', 'cartItems'])->findOrFail($id);

        return view('admin.users.show', compact('user'));
    }

    public function toggleAdmin($id)
    {
        $user = User::findOrFail($id);
        $user->is_admin = ! $user->is_admin;
        $user->save();

        return redirect()->back()->with('success', 'User admin status updated.');
    }
}
