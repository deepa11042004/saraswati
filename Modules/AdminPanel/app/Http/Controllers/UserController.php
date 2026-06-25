<?php

namespace Modules\AdminPanel\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\AdminPanel\Services\UserService;

class UserController extends Controller
{
    public function __construct(private UserService $userService) {}

    public function index(Request $request)
    {
        $users = $this->userService->list($request);
        return view('adminpanel::users.index', compact('users'));
    }

    public function create()
    {
        return view('adminpanel::users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|string|min:8|confirmed',
            'role'      => 'required|in:admin,staff,doctor',
            'phone'     => 'nullable|string|max:50',
            'is_active' => 'boolean',
        ]);

        $this->userService->create($validated);
        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        return view('adminpanel::users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('adminpanel::users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email,' . $user->id,
            'password'  => 'nullable|string|min:8|confirmed',
            'role'      => 'required|in:admin,staff,doctor',
            'phone'     => 'nullable|string|max:50',
            'is_active' => 'boolean',
        ]);

        $this->userService->update($user, $validated);
        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $this->userService->delete($user);
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
