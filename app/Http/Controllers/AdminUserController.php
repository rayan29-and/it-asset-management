<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    // Menampilkan daftar akun IT Support
    public function index()
    {
        $pengguna = User::where('role', 'it_support')
            ->withCount(['aset', 'kategoriAset'])
            ->orderBy('name')
            ->get();

        return view('admin.pengguna.index', compact('pengguna'));
    }

    // Menampilkan form tambah pengguna
    public function create()
    {
        return view('admin.pengguna.create');
    }

    // Menyimpan akun IT Support baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'it_support',
            'status_akun' => 'aktif',
        ]);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Akun IT Support berhasil ditambahkan.');
    }

    // Menampilkan form edit pengguna
    public function edit($id)
    {
        $pengguna = User::where('role', 'it_support')
            ->findOrFail($id);

        return view('admin.pengguna.edit', compact('pengguna'));
    }

    // Memperbarui data pengguna
    public function update(Request $request, $id)
    {
        $pengguna = User::where('role', 'it_support')
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100',

            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'username')->ignore($pengguna->id),
            ],

            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($pengguna->id),
            ],

            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $pengguna->name = $validated['name'];
        $pengguna->username = $validated['username'];
        $pengguna->email = $validated['email'];

        // Ganti password jika Admin mengisi password baru
        if (!empty($validated['password'])) {
            $pengguna->password = $validated['password'];
        }

        $pengguna->save();

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }


    // Mengubah status akun
    public function toggleStatus($id)
    {
        $pengguna = User::where('role', 'it_support')
            ->findOrFail($id);

        $pengguna->update([
            'status_akun' => $pengguna->status_akun === 'aktif'
                ? 'nonaktif'
                : 'aktif',
        ]);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Status akun berhasil diperbarui.');
    }

    // Menghapus akun IT Support
    public function destroy($id)
    {
        $pengguna = User::where('role', 'it_support')
            ->findOrFail($id);

        $namaPengguna = $pengguna->name;

        $pengguna->delete();

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', "Akun IT Support {$namaPengguna} berhasil dihapus.");
    }

}
