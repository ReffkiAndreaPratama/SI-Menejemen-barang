<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Helpers\ImageHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('role')->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,staff',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ];

        // Handle foto upload
        if ($request->hasFile('foto_profil')) {
            $filename = ImageHelper::saveResized($request->file('foto_profil'));
            if ($filename) {
                $data['foto_profil'] = $filename;
            }
        }

        User::create($data);

        return redirect()->route('users.index')
            ->with('success', 'User berhasil ditambahkan');
    }

    // ✅ WAJIB ADA KARENA Route::resource
    public function show(User $user)
    {
        return redirect()->route('users.index');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,staff',
            'password' => 'nullable|min:6',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only('name', 'email', 'role');

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Handle foto upload baru
        if ($request->hasFile('foto_profil')) {
            // Hapus foto lama jika ada
            if ($user->foto_profil && file_exists(public_path('foto_profil/' . $user->foto_profil))) {
                unlink(public_path('foto_profil/' . $user->foto_profil));
            }

            $filename = ImageHelper::saveResized($request->file('foto_profil'));
            if ($filename) {
                $data['foto_profil'] = $filename;
            }
        }

        // Handle delete foto
        if ($request->has('delete_foto') && $request->delete_foto == 1) {
            if ($user->foto_profil && file_exists(public_path('foto_profil/' . $user->foto_profil))) {
                unlink(public_path('foto_profil/' . $user->foto_profil));
            }
            $data['foto_profil'] = null;
        }

        $user->update($data);

        return redirect()->route('users.index')
            ->with('success', 'User berhasil diupdate');
    }

    public function destroy(User $user)
{
    // cegah admin hapus dirinya sendiri
    if (auth()->id() === $user->id) {
        return back()->with('error', 'Tidak bisa menghapus akun sendiri');
    }

    // Hapus foto jika ada
    if ($user->foto_profil && file_exists(public_path('foto_profil/' . $user->foto_profil))) {
        unlink(public_path('foto_profil/' . $user->foto_profil));
    }

    $user->delete();

    return redirect()->route('users.index')
        ->with('success', 'User berhasil dihapus');
}


}
