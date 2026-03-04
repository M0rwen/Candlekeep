<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = User::query();

            return DataTables::eloquent($query)
                ->addColumn('roles', fn (User $user) => implode(', ', $user->roles->pluck('name')->all()))
                ->addColumn('actions', function (User $user) {
                    return view('admin.users.partials.actions', compact('user'))->render();
                })
                ->rawColumns(['actions'])
                ->toJson();
        }

        return view('admin.users.index');
    }

    public function show(User $user)
    {
        $user->load('orders', 'reviews');

        return view('admin.users.show', compact('user'));
    }

    public function updateRole(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', 'in:admin,customer'],
        ]);

        $user->role = $data['role'];
        $user->save();

        return redirect()->back()->with('success', 'User role updated.');
    }

    public function updateStatus(Request $request, User $user)
    {
        $data = $request->validate([
            'status' => ['required', 'in:active,inactive'],
        ]);

        $user->status = $data['status'];
        $user->active = $data['status'] === 'active';
        $user->save();

        return redirect()->back()->with('success', 'User status updated.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->back()->with('success', 'User deleted.');
    }
}

