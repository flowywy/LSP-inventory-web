<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    /**
     * Menampilkan semua daftar pengguna sistem.
     * Diurutkan berdasarkan username secara alfabetis (A-Z).
     */
    public function index()
    {
        // Mengambil seluruh data user dari database dan diurutkan secara Ascending
        $users = User::orderBy('username', 'asc')->get();
        
        // Mengirimkan data users ke view master data manajemen pengguna
        return view('master_data.users', compact('users'));
    }

    /**
     * Mengalihkan halaman input tambah user.
     * Dialihkan langsung karena form tambah biasanya menyatu di halaman index menggunakan Modal Bootstrap.
     */
    public function create()
    {
        return redirect()->route('master-data.manajemen-pengguna.index');
    }

    /**
     * Menyimpan data pengguna baru ke dalam database.
     */
    public function store(Request $request)
    {
        // 1. Proses validasi data inputan form
        $request->validate([
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'email'    => ['required', 'string', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'], // Validasi panjang password minimal 6 karakter
        ]);

        // 2. Eksekusi pembuatan user baru ke dalam tabel 'users'
        User::create([
            'username' => $request->username,
            'email'    => $request->email,
            // Keamanan: Wajib melakukan enkripsi password menggunakan Bcrypt Hash sebelum masuk ke database
            'password' => Hash::make($request->password),
        ]);

        // 3. Kembali ke halaman index dengan membawa session flash message sukses
        return redirect()
            ->route('master-data.manajemen-pengguna.index')
            ->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    /**
     * Mengalihkan halaman detail pengguna individual.
     */
    public function show(int $id)
    {
        return redirect()->route('master-data.manajemen-pengguna.index');
    }

    /**
     * Mengalihkan halaman form edit pengguna.
     */
    public function edit(int $id)
    {
        return redirect()->route('master-data.manajemen-pengguna.index');
    }

    /**
     * Memperbarui data pengguna yang sudah ada di database.
     */
    public function update(Request $request, int $id)
    {
        // 1. Mencari data user berdasarkan ID pencarian, jika tidak ditemukan langsung melempar error 404
        $user = User::findOrFail($id);

        // 2. Proses validasi input data update
        $request->validate([
            // Rule unique dengan ignore ID user saat ini agar datanya tidak dianggap duplikat oleh sistem
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($user->user_id, 'user_id')],
            'email'    => ['required', 'string', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->user_id, 'user_id')],
            
            // Aturan 'nullable' membuat password baru boleh dikosongkan jika user hanya ingin mengubah username/email
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        // 3. Menyusun data awal yang pasti diubah (username dan email) ke dalam bentuk array
        $data = ['username' => $request->username, 'email' => $request->email];

        // 4. Logika Kondisional Password: Cek apakah field input password diisi oleh user
        if ($request->filled('password')) {
            // Jika diisi, tambahkan key 'password' ke dalam array data dan enkripsi password barunya
            $data['password'] = Hash::make($request->password);
        }

        // 5. Eksekusi update ke database menggunakan array data yang sudah disusun secara dinamis
        $user->update($data);

        // 6. Kembali ke halaman utama dengan flash session sukses
        return redirect()
            ->route('master-data.manajemen-pengguna.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Menghapus data pengguna dari database dengan proteksi keamanan akun aktif.
     */
    public function destroy(int $id)
    {
        // 1. Cari data user yang ingin dihapus, jika tidak ada kirim HTTP 404
        $user = User::findOrFail($id);

        // 2. Validasi Proteksi Diri: Memastikan ID user yang akan dihapus TIDAK SAMA dengan ID user yang sedang login saat ini
        if ((int)$id === (int) Auth::id()) {
            // Jika sama, batalkan penghapusan dan kirim pesan error (mencegah ketidaksengajaan user mengunci akunnya sendiri)
            return redirect()
                ->route('master-data.manajemen-pengguna.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.');
        }

        // 3. Eksekusi penghapusan data user jika lolos validasi keamanan diatas
        $user->delete();

        // 4. Kembali ke halaman utama dengan flash session sukses
        return redirect()
            ->route('master-data.manajemen-pengguna.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}