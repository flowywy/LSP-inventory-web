<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman form edit profil pengguna yang sedang login.
     */
    public function edit()
    {
        // Mengambil data user yang sedang terautentikasi (login) menggunakan Auth::user() untuk dikirim ke view
        return view('profile.edit', ['user' => Auth::user()]);
    }

    /**
     * Memperbarui data profil pengguna (username dan email).
     */
    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        // Mengambil instance model User dari pengguna yang saat ini sedang login
        $user = Auth::user();

        // 1. Validasi input request untuk username dan email
        $request->validate([
            // Menggunakan Rule::unique dengan method ignore() agar sistem tidak menganggap username/email milik user itu sendiri sebagai duplikat saat disimpan kembali
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($user->user_id, 'user_id')],
            'email'    => ['required', 'string', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->user_id, 'user_id')],
        ]);

        // 2. Memperbarui field username dan email pada record user tersebut di database
        $user->update(['username' => $request->username, 'email' => $request->email]);

        // 3. Mengalihkan kembali ke halaman form edit profil dengan membawa session flash message sukses
        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Menampilkan halaman form ubah password pengguna.
     */
    public function password()
    {
        // Mengambil data user aktif untuk kebutuhan verifikasi atau tampilan di halaman ubah password
        return view('profile.password', ['user' => Auth::user()]);
    }

    /**
     * Memperbarui password pengguna setelah melewati verifikasi validasi dan kecocokan password lama.
     */
    public function updatePassword(Request $request)
    {
        /** @var \App\Models\User $user */
        // Mengambil instance model User dari pengguna yang sedang aktif
        $user = Auth::user();

        // 1. Validasi input form: password baru wajib diisi, minimal 8 karakter,
        // dan parameter 'confirmed' mewajibkan adanya input bernama 'password_confirmation' yang nilainya harus sama persis
        $request->validate([
            'current_password' => ['required', 'string'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // 2. Verifikasi Keamanan: Memeriksa apakah input 'current_password' (plain text) 
        // COCOK dengan password lama yang sudah terenkripsi (Bcrypt hash) di dalam database menggunakan Hash::check
        if (!Hash::check($request->current_password, $user->password)) {
            // Jika tidak cocok, kembalikan user ke halaman form dengan error spesifik pada field current_password serta mempertahankan inputan lainnya (withInput)
            return back()
                ->withErrors(['current_password' => 'Password lama tidak sesuai.'])
                ->withInput();
        }

        // 3. Eksekusi Update: Mengubah password lama dengan password baru.
        // WAJIB menggunakan Hash::make untuk mengamankan password dalam bentuk hash satu arah (One-way Hashing) sebelum disimpan ke database
        $user->update(['password' => Hash::make($request->password)]);

        // 4. Redirect kembali ke halaman password dengan membawa flash session sukses
        return redirect()->route('profile.password')->with('success', 'Password berhasil diubah.');
    }
}