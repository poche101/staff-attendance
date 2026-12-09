<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index', [
            'users'       => User::orderBy('name')->get(),
            'departments' => Member::whereNotNull('department')->where('department', '!=', '')->distinct()->orderBy('department')->pluck('department'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:120',
            'username'   => 'required|string|max:60|unique:users,username',
            'password'   => 'required|string|min:8',
            'role'       => ['required', Rule::in(['admin', 'organiser'])],
            'department' => 'nullable|string|max:150',
        ]);

        User::create($data + ['email' => $data['username'] . '@attendance.local']);

        return back()->with('success', 'User added.');
    }

    public function destroy(Request $request, User $user)
    {
        abort_if($user->id === $request->user()->id, 403, 'You cannot delete yourself.');
        $user->delete();
        return back()->with('success', 'User deleted.');
    }
}
