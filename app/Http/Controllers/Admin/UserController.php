<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $role = $request->query('role');
        $q = trim((string) $request->query('q', ''));

        $users = User::query()
            ->when(in_array($role, ['mahasiswa', 'konselor', 'admin'], true), fn ($query) => $query->where('role', $role))
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")->orWhere('nim', 'like', "%{$q}%")))
            ->orderByRaw("CASE role WHEN 'admin' THEN 0 WHEN 'konselor' THEN 1 ELSE 2 END")
            ->orderBy('name')
            ->paginate(15)->withQueryString();

        return view('admin.users', ['users' => $users, 'role' => $role, 'q' => $q]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'lowercase', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:mahasiswa,konselor,admin'],
            'password' => ['required', Password::min(8)],
            'specialty' => ['nullable', 'string', 'max:120'],
            'degree' => ['nullable', 'string', 'max:40'],
            'education' => ['nullable', 'string', 'max:160'],
        ]);

        User::create($data + ['is_active' => true]);

        return back()->with('toast', ['type' => 'ok', 'text' => 'Akun '.$data['role'].' dibuat.']);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['sometimes', 'in:mahasiswa,konselor,admin'],
            'is_active' => ['sometimes', 'boolean'],
            'is_verified' => ['sometimes', 'boolean'],
        ]);

        if ($user->id === $request->user()->id) {
            return back()->with('toast', ['type' => 'error', 'text' => 'Kamu tidak bisa mengubah akunmu sendiri dari sini.']);
        }

        $user->update($data);

        return back()->with('toast', ['type' => 'ok', 'text' => 'Akun '.$user->name.' diperbarui.']);
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('toast', ['type' => 'error', 'text' => 'Akunmu sendiri tidak bisa dihapus.']);
        }

        $user->delete();

        return back()->with('toast', ['type' => 'ok', 'text' => 'Akun dihapus.']);
    }
}
