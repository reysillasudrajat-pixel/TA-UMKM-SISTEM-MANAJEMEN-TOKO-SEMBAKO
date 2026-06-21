<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    private function adminOnly()
    {
        if (auth()->user()->role != 'admin') {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk admin.');
        }
    }

    public function index()
    {
        $this->adminOnly();
        $users = User::all();
        return view('user', compact('users'));
    }

    public function store(Request $request)
    {
        $this->adminOnly();

        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'username' => 'required|string|unique:users,username|max:50',
            'password' => 'required|min:6',
            'role'     => 'required|in:admin,kasir',
        ], [
            'name.required'     => 'Nama wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.unique'      => 'Email sudah digunakan.',
            'username.required' => 'Username wajib diisi.',
            'username.unique'   => 'Username sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
            'role.required'     => 'Role wajib dipilih.',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return back()->with('success', 'User berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $this->adminOnly();

        $user = User::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email,' . $id,
            'username' => 'required|string|max:50|unique:users,username,' . $id,
            'role'     => 'required|in:admin,kasir',
        ], [
            'name.required'     => 'Nama wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.unique'      => 'Email sudah digunakan.',
            'username.required' => 'Username wajib diisi.',
            'username.unique'   => 'Username sudah digunakan.',
            'role.required'     => 'Role wajib dipilih.',
        ]);

        $updateData = [
            'name'     => $request->name,
            'email'    => $request->email,
            'username' => $request->username,
            'role'     => $request->role,
        ];

        // Ganti password hanya jika diisi
        if ($request->filled('password_lama') || $request->filled('password')) {
            if (!Hash::check($request->password_lama, $user->getRawOriginal('password'))) {
                return back()->withErrors(['password_lama' => 'Password lama tidak sesuai!']);
            }
            $request->validate(['password' => 'required|min:6'], [
                'password.required' => 'Password baru wajib diisi.',
                'password.min'      => 'Password baru minimal 6 karakter.',
            ]);
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        return back()->with('success', 'Data user berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $this->adminOnly();

        if (auth()->id() == $id) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri!');
        }

        User::destroy($id);

        return back()->with('success', 'User berhasil dihapus!');
    }
}