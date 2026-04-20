<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class SuperAdminAuthController extends Controller
{
    /**
     * ================= LOGIN SUPER ADMIN =================
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {

            $user = Auth::user();

            // Validasi role
            if ($user->role !== 'super_admin') {
                Auth::logout();
                return back()->withErrors([
                    'login' => 'Akun ini bukan Super Admin'
                ]);
            }

            // Validasi status
            if ($user->status !== true) {
                Auth::logout();
                return back()->withErrors([
                    'login' => 'Akun Super Admin tidak aktif'
                ]);
            }

            $request->session()->regenerate();
            return redirect()->route('superadmin.dashboard');
        }

        return back()->withErrors([
            'login' => 'Username atau password salah'
        ]);
    }

    /**
     * ================= LOGOUT SUPER ADMIN =================
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('superadmin.login');
    }

    /**
     * ================= PROFILE SUPER ADMIN =================
     */

    // Tampilkan halaman profile
    public function showProfile()
    {
        $user = Auth::user();
        return view('pages.SuperAdmin.profileuser', compact('user'));
    }

    // Update profile
    public function updateProfile(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // ================= VALIDASI =================
        $request->validate([
            'username'     => 'required|string|max:255|unique:users,username,' . $user->id,
            'email'        => 'required|email|unique:users,email,' . $user->id,
            'nama_layanan' => 'nullable|string|max:255',
            'password'     => 'nullable|min:6|confirmed',
            'photo'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // ================= UPDATE DATA =================
        $user->username = $request->username;
        $user->email = $request->email;
        $user->nama_layanan = $request->nama_layanan;

        // ================= UPDATE PASSWORD (OPSIONAL) =================
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // ================= UPDATE FOTO =================
        if ($request->hasFile('photo')) {

            // Pastikan folder ada
            if (!Storage::disk('public')->exists('profile')) {
                Storage::disk('public')->makeDirectory('profile');
            }

            // Hapus foto lama jika ada
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }

            // Simpan foto baru
            $path = $request->file('photo')->store('profile', 'public');
            $user->foto = $path;
        }

        // ================= SIMPAN =================
        $user->save();

        return back()->with('success', 'Profil Super Admin berhasil diperbarui');
    }

    /**
     * ================= ADMIN LAUNDRY MANAGEMENT =================
     */

    // Tampilkan semua admin laundry
    public function index()
    {
        $admins = User::where('role', 'admin_laundry')->get();
        return view('pages.SuperAdmin.AdminLaundry', compact('admins'));
    }

    // Update status admin laundry
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $admin = User::findOrFail($id);
        $admin->status = $request->status === 'aktif';
        $admin->save();

        return back()->with('success', 'Status berhasil diperbarui');
    }
}
