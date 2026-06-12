<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk (master data barang).
     * Mengambil data produk beserta kategori terkait dan data pencarian untuk dropdown form modal.
     */
    public function index()
    {
        // Mengambil semua data produk dengan teknik Eager Loading ('with') untuk mencegah N+1 Query Problem
        $products   = Product::with('category')->orderBy('product_name', 'asc')->get();
        
        // Mengambil semua data kategori untuk mengisi pilihan (dropdown) pada form tambah/edit di View
        $categories = Category::orderBy('category_name', 'asc')->get();
        
        // Melemparkan data produk dan kategori ke view master data barang
        return view('master_data.products', compact('products', 'categories'));
    }

    /**
     * Mengalihkan halaman input.
     * Dialihkan langsung karena form tambah biasanya menyatu di halaman index menggunakan Modal Bootstrap.
     */
    public function create()
    {
        return redirect()->route('master-data.daftar-barang.index');
    }

    /**
     * Menyimpan data produk baru ke dalam database.
     */
    public function store(Request $request)
    {
        // 1. Proses Validasi Input Request dari Form
        $request->validate([
            'product_code' => ['required', 'string', 'max:10', 'unique:products,product_code'],
            'product_name' => ['required', 'string', 'max:255'],
            'category_id'  => ['required', 'exists:categories,category_id'], // Memastikan ID kategori benar-benar ada di DB
            'unit'         => ['required', 'string', 'max:10'],
            'stock'        => ['nullable', 'integer', 'min:0'],
            'min_stock'    => ['required', 'integer', 'min:0'],
            'description'  => ['nullable', 'string'],
        ], [
            // Kustomisasi pesan error validasi dalam Bahasa Indonesia
            'product_code.required' => 'Kode barang wajib diisi.',
            'product_code.unique'   => 'Kode barang sudah digunakan.',
            'product_code.max'      => 'Kode barang maksimal 10 karakter.',
            'product_name.required' => 'Nama barang wajib diisi.',
            'category_id.required'  => 'Kategori barang wajib dipilih.',
            'category_id.exists'    => 'Kategori yang dipilih tidak valid.',
            'unit.required'         => 'Satuan barang wajib diisi.',
            'min_stock.required'    => 'Stok minimum wajib diisi.',
            'min_stock.integer'     => 'Stok minimum harus berupa angka.',
            'min_stock.min'         => 'Stok minimum tidak boleh kurang dari 0.',
        ]);

        // 2. Eksekusi penyimpanan data ke tabel 'products' menggunakan Mass Assignment
        Product::create([
            'product_code' => $request->product_code,
            'product_name' => $request->product_name,
            'category_id'  => $request->category_id,
            'unit'         => $request->unit,
            // Menggunakan Null Coalescing Operator (??), jika input stok kosong/null maka otomatis diisi 0
            'stock'        => $request->stock ?? 0,
            'min_stock'    => $request->min_stock,
            // Memetakan nama input form 'description' ke nama kolom database yaitu 'product_desc'
            'product_desc' => $request->description,
        ]);

        // 3. Redirect ke halaman utama dengan flash session pemberitahuan sukses
        return redirect()
            ->route('master-data.daftar-barang.index')
            ->with('success', 'Data barang berhasil ditambahkan.');
    }

    /**
     * Mengalihkan halaman detail produk individual.
     */
    public function show(Product $daftar_barang)
    {
        return redirect()->route('master-data.daftar-barang.index');
    }

    /**
     * Mengalihkan halaman edit produk individual.
     */
    public function edit(Product $daftar_barang)
    {
        return redirect()->route('master-data.daftar-barang.index');
    }

    /**
     * Memperbarui data produk yang sudah ada di database.
     */
    public function update(Request $request, Product $daftar_barang)
    {
        // 1. Proses Validasi Input Data
        $request->validate([
            'product_code' => [
                'required', 'string', 'max:10',
                // Mengabaikan (ignore) pengecekan unique untuk ID produk yang sedang di-update saat ini
                Rule::unique('products', 'product_code')->ignore($daftar_barang->product_id, 'product_id')
            ],
            'product_name' => ['required', 'string', 'max:255'],
            'category_id'  => ['required', 'exists:categories,category_id'],
            'unit'         => ['required', 'string', 'max:10'],
            'min_stock'    => ['required', 'integer', 'min:0'],
            'description'  => ['nullable', 'string'],
        ], [
            // Kustomisasi pesan error validasi
            'product_code.required' => 'Kode barang wajib diisi.',
            'product_code.unique'   => 'Kode barang sudah digunakan.',
            'product_name.required' => 'Nama barang wajib diisi.',
            'category_id.required'  => 'Kategori barang wajib dipilih.',
            'unit.required'         => 'Satuan barang wajib diisi.',
            'min_stock.required'    => 'Stok minimum wajib diisi.',
        ]);

        // 2. Memperbarui record produk terpilih di database
        $daftar_barang->update([
            'product_code' => $request->product_code,
            'product_name' => $request->product_name,
            'category_id'  => $request->category_id,
            'unit'         => $request->unit,
            'min_stock'    => $request->min_stock,
            'product_desc' => $request->description,
        ]);

        // 3. Redirect ke halaman utama dengan flash session pemberitahuan sukses
        return redirect()
            ->route('master-data.daftar-barang.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    /**
     * Menghapus data produk dari database berdasarkan kecocokan Integritas Data.
     */
    public function destroy(Product $daftar_barang)
    {
        // 1. Cek relasi: Memastikan barang tidak bisa dihapus jika masih memiliki record di riwayat transaksi stok
        if ($daftar_barang->stockTransactions()->exists()) {
            // Mencegah error database (Foreign Key Constraint Violation) dengan membatalkan proses hapus
            return redirect()
                ->route('master-data.daftar-barang.index')
                ->with('error', 'Data barang tidak dapat dihapus karena memiliki riwayat transaksi stok.');
        }

        // 2. Eksekusi penghapusan jika tidak ada relasi yang mengikat
        $daftar_barang->delete();

        // 3. Redirect ke halaman utama dengan flash session pemberitahuan sukses
        return redirect()
            ->route('master-data.daftar-barang.index')
            ->with('success', 'Data barang berhasil dihapus.');
    }
}