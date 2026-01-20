<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Kuesioner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{

    // Menampilkan daftar admin //
    public function index()
    {
        // Mengambil semua user dengan urutan terbaru
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    // Menampilkan form tambah user //
    public function create()
    {
        // Mengambil daftar divisi unik dari tabel kuesioner //
        $divisiList = Kuesioner::select('kategori')
            ->distinct()
            ->whereNotNull('kategori')
            ->pluck('kategori');

        return view('admin.users.create', compact('divisiList'));
    }

    // Simpan admin baru //
    public function store(Request $request)
    {
        // Validasi inputan //
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'no_telp' => ['nullable', 'string', 'max:20'],
            'role' => ['required', 'in:super_admin,admin_kategori'],
            'divisi' => ['nullable', 'string', 'required_if:role,admin_kategori'],
        ], [
            'divisi.required_if' => 'Divisi wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Simpan data admin baru //
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'no_telp' => $request->no_telp,
            'role' => $request->role,
            'divisi' => $request->role === 'super_admin' ? null : $request->divisi,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Admin baru berhasil ditambahkan!');
    }

    // Tampilkan form edit admin //
    public function edit($id)
    {
        $divisiList = Kuesioner::select('kategori')
            ->distinct()
            ->whereNotNull('kategori')
            ->pluck('kategori');

        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user', 'divisiList'));
    }

    // Update data admin //
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Validasi inputan //
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'no_telp' => ['nullable', 'string', 'max:20'],
            'role' => ['required', 'in:super_admin,admin_kategori'],
            'divisi' => ['nullable', 'string', 'required_if:role,admin_kategori'],
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->no_telp = $request->no_telp;
        $user->role = $request->role;
        $user->divisi = $request->role === 'super_admin' ? null : $request->divisi;

        // Hanya update password jika user mengisi kolom password
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Data admin berhasil diperbarui.');
    }


    // Hapus admin //
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Mencegah admin menghapus dirinya sendiri saat sedang login
        if (Auth::id() == $user->id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun anda sendiri saat sedang login.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Akun admin berhasil dihapus.');
    }
}
