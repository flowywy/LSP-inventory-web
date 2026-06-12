<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Menampilkan daftar semua kategori barang.
     * Mengambil data dari database dan diurutkan secara Ascending (A-Z).
     */
    public function index()
    {
        // Mengambil semua data kategori dari model Category, diurutkan berdasarkan 'category_name' secara alfabetis
        $categories = Category::orderBy('category_name', 'asc')->get();
        
        // Mengirimkan data categories ke dalam view 'master_data.categories' menggunakan compact
        return view('master_data.categories', compact('categories'));
    }

    /**
     * Mengalihkan halaman pembuatan kategori.
     * (Biasanya digunakan jika form tambah menggunakan modal di halaman index).
     */
    public function create()
    {
        return redirect()->route('master-data.kategori-barang.index');
    }

    /**
     * Menyimpan data kategori baru ke dalam database.
     * Melalui proses validasi input terlebih dahulu.
     */
    public function store(Request $request)
    {
        // 1. Validasi inputan form dari user
        $request->validate([
            'category_name' => ['required', 'string', 'max:100', 'unique:categories,category_name'],
            'category_desc' => ['nullable', 'string'],
        ], [
            // Kustomisasi pesan error dalam Bahasa Indonesia
            'category_name.required' => 'Nama kategori wajib diisi.',
            'category_name.unique'   => 'Nama kategori sudah digunakan.',
            'category_name.max'      => 'Nama kategori maksimal 100 karakter.',
        ]);

        // 2. Insert data baru ke dalam tabel 'categories' menggunakan teknik Mass Assignment
        Category::create([
            'category_name' => $request->category_name,
            'category_desc' => $request->category_desc,
        ]);

        // 3. Redirect kembali ke halaman index dengan membawa session flash message (sukses)
        return redirect()
            ->route('master-data.kategori-barang.index')
            ->with('success', 'Kategori barang berhasil ditambahkan.');
    }

    /**
     * Mengalihkan halaman detail kategori jika akses spesifik tidak digunakan.
     */
    public function show(Category $kategori_barang)
    {
        return redirect()->route('master-data.kategori-barang.index');
    }

    /**
     * Mengalihkan halaman edit kategori.
     * (Biasanya digunakan jika form edit menggunakan modal di halaman index).
     */
    public function edit(Category $kategori_barang)
    {
        return redirect()->route('master-data.kategori-barang.index');
    }

    /**
     * Memperbarui data kategori yang sudah ada di database berdasarkan data input baru.
     */
    public function update(Request $request, Category $kategori_barang)
    {
        // 1. Validasi inputan form
        $request->validate([
            'category_name' => [
                'required', 'string', 'max:100',
                // Rule unique dengan pengecualian ID milik data yang sedang di-update agar tidak bentrok dengan dirinya sendiri
                Rule::unique('categories', 'category_name')->ignore($kategori_barang->category_id, 'category_id')
            ],
            'category_desc' => ['nullable', 'string'],
        ], [
            // Kustomisasi pesan error
            'category_name.required' => 'Nama kategori wajib diisi.',
            'category_name.unique'   => 'Nama kategori sudah digunakan.',
            'category_name.max'      => 'Nama kategori maksimal 100 karakter.',
        ]);

        // 2. Memperbarui data di database menggunakan data request yang sudah tervalidasi
        $kategori_barang->update([
            'category_name' => $request->category_name,
            'category_desc' => $request->category_desc,
        ]);

        // 3. Redirect kembali ke halaman index dengan membawa session flash message (sukses)
        return redirect()
            ->route('master-data.kategori-barang.index')
            ->with('success', 'Kategori barang berhasil diperbarui.');
    }

    /**
     * Menghapus data kategori dari database dengan proteksi relasi data (Integrity Constraint).
     */
    public function destroy(Category $kategori_barang)
    {
        // 1. Validasi kecocokan relasi: Cek apakah kategori ini masih digunakan oleh data di tabel produk
        if ($kategori_barang->products()->exists()) {
            // Jika masih digunakan, batalkan penghapusan dan kirim pesan error (mencegah error data/foreign key constraint)
            return redirect()
                ->route('master-data.kategori-barang.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh data produk.');
        }

        // 2. Eksekusi penghapusan data dari tabel jika lolos pengecekan relasi
        $kategori_barang->delete();

        // 3. Redirect kembali ke halaman index dengan membawa session flash message (sukses)
        return redirect()
            ->route('master-data.kategori-barang.index')
            ->with('success', 'Kategori barang berhasil dihapus.');
    }
}