<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Display a listing of users
     */
    public function index()
    {
        // Gunakan paginate untuk data banyak, urutkan dari terbaru
        $users = User::latest()->paginate(10);
        return view('user.index', compact('users'));
    }

    /**
     * Show form to create new user
     */
    public function create()
    {
        // Ambil semua role kecuali super-admin
        $roles = \Spatie\Permission\Models\Role::where('name', '!=', 'super-admin')->get();
        return view('user.create', compact('roles'));
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request)
    {
        // Validasi dengan pesan custom
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed', // Tambahkan confirmed
        ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 6 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        // Create user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(), // Otomatis aktif jika dibuat admin
        ]);

        // Beri Role (Default ke peminjam jika tidak dipilih)
        $role = $request->input('role', 'peminjam');
        $user->assignRole($role);

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil ditambahkan dengan role ' . strtoupper($role));
    }

    /**
     * Show form to edit user
     */
    public function edit(User $user)
    {
        // Ambil semua role kecuali super-admin
        $roles = \Spatie\Permission\Models\Role::where('name', '!=', 'super-admin')->get();
        return view('user.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, User $user)
    {
        // Validasi
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan oleh user lain',
        ]);

        // Update user
        $user->update($validated);

        // UPDATE ROLE (Hanya jika user yang diedit bukan dirinya sendiri)
        if ($user->id !== Auth::id() && $request->has('role')) {
            $user->syncRoles([$request->role]);
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'User dan Role berhasil diperbarui.');
    }

    /**
     * Remove the specified user
     */
    public function destroy(User $user)
    {
        // Cegah menghapus diri sendiri
        if ($user->id === Auth::id()) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri!');
        }

        // Hapus foto profil jika ada
        if ($user->photo && Storage::disk('public')->exists($user->photo)) {
            Storage::disk('public')->delete($user->photo);
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil dihapus.');
    }

    /**
     * Display user profile
     */
    public function profile()
    {
        $user = Auth::user();
        return view('user.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // Validasi
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'name.required' => 'Nama wajib diisi',
            'name.max' => 'Nama maksimal 255 karakter',
            'photo.image' => 'File harus berupa gambar',
            'photo.mimes' => 'Format gambar harus JPG, JPEG, atau PNG',
            'photo.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        // Update nama
        $user->name = $validated['name'];

        // Update foto profil
        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            // Simpan foto baru
            $file = $request->file('photo');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('profile-photos', $fileName, 'public');
            $user->photo = $path;
        }

        // Simpan perubahan
        try {
            $user->save();
            return redirect()
                ->route('profile.user')
                ->with('success', 'Profil berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal menyimpan perubahan: ' . $e->getMessage());
        }
    }
}
