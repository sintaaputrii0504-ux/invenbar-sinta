<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $users = User::with('roles')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%');
            })
            ->oldest()
            ->paginate()
            ->withQueryString();

        return view('user.index', compact('users'));
    }

    public function create()
    {
        $user = new User();

        return view('user.create', compact('user'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:50|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $validated['password'] = bcrypt($validated['password']);

        $user = User::create($validated);

        $user->assignRole('petugas');

        return redirect()
            ->route('user.index')
            ->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function show(User $user)
    {
        abort(404);
    }

    public function edit(User $user)
    {
        return view('user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {

    $validated = $request->validate([
    'name' => 'required|string|max:100',
    'email' => 'required|email|max:50|unique:users,email,' . $user->id,
    'password' => 'nullable|string|min:8|confirmed',
]);

if ($request->password) {
    $validated['password'] = bcrypt($validated['password']);
} else {
    unset($validated['password']);
}

$user->update($validated);

return redirect()
    ->route('user.index')
    ->with('success', 'Data pengguna berhasil diperbarui.');

    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
return redirect()->route('user.index')
      ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->route('user.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
