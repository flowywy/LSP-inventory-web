<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryController extends Controller
{
    /**
     * Menampilkan rangkuman inventaris dan daftar produk.
     * Menggunakan Eager Loading untuk efisiensi query dan filter Collection di memori.
     */
    public function index()
    {
        // Mengambil semua data produk beserta relasi kategori dan riwayat transaksinya (Mencegah N+1 Query)
        $products = Product::with(['category', 'stockTransactions'])
            ->orderBy('product_name', 'asc')
            ->get();

        // Menghitung total variasi produk yang ada di dalam Collection
        $totalProducts  = $products->count();
        
        // Menghitung akumulasi total kuantitas barang masuk dari database
        $totalStockIn   = StockTransaction::where('type', 'masuk')->sum('quantity');
        
        // Menghitung akumulasi total kuantitas barang keluar dari database
        $totalStockOut  = StockTransaction::where('type', 'keluar')->sum('quantity');
        
        // Menghitung produk yang stoknya menipis (stok <= min_stock) menggunakan filter Collection (tanpa query ulang ke DB)
        $lowStockCount  = $products->filter(fn($p) => $p->stock <= $p->min_stock && $p->stock > 0)->count();

        // Mengembalikan view inventaris dengan membawa data yang sudah dihitung
        return view('inventory.index', compact(
            'products', 'totalProducts', 'totalStockIn', 'totalStockOut', 'lowStockCount'
        ));
    }

    /**
     * Menyimpan transaksi stok baru (masuk/keluar).
     * Menggunakan Database Transaction untuk menjaga integritas data (ACID).
     */
    public function storeTransaction(Request $request)
    {
        // 1. Validasi input formulir untuk memastikan data aman dan sesuai tipe data tabel
        $request->validate([
            'product_id'       => ['required', 'exists:products,product_id'],
            'type'             => ['required', 'in:masuk,keluar'],
            'quantity'         => ['required', 'integer', 'min:1', 'max:1000000000'],
            'transaction_date' => ['required', 'date'],
            'notes'            => ['nullable', 'string'],
        ], [
            // Kustomisasi pesan kesalahan (Error Message) dalam Bahasa Indonesia
            'product_id.required'       => 'Barang wajib dipilih.',
            'product_id.exists'         => 'Barang tidak valid.',
            'type.required'             => 'Jenis transaksi wajib dipilih.',
            'type.in'                   => 'Jenis transaksi tidak valid.',
            'quantity.required'         => 'Jumlah transaksi wajib diisi.',
            'quantity.integer'          => 'Jumlah transaksi harus berupa angka.',
            'quantity.min'              => 'Jumlah transaksi minimal 1.',
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
            'transaction_date.date'     => 'Tanggal transaksi tidak valid.',
        ]);

        // 2. Memulai DB Transaction untuk memastikan proses berjalan secara 'All or Nothing' (Atomicity)
        DB::transaction(function () use ($request) {
            
            // Mengunci baris data produk yang dipilih (Pessimistic Locking / lockForUpdate) 
            // untuk menghindari manipulasi stok bersamaan oleh user lain di waktu yang sama (Race Condition)
            $product      = Product::lockForUpdate()->findOrFail($request->product_id);
            $quantity     = (int) $request->quantity;
            $currentStock = (int) $product->stock;

            // 3. Validasi Bisnis: Jika barang keluar, pastikan stok gudang mencukupi
            if ($request->type === 'keluar' && $quantity > $currentStock) {
                // Jika stok kurang, lempar exception kembali ke halaman form dengan pesan error khusus
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah barang keluar (' . $quantity . ') tidak boleh melebihi stok tersedia (' . $currentStock . ').',
                ]);
            }

            // 4. Kalkulasi sisa stok akhir setelah transaksi dilakukan
            $stockAfter = $request->type === 'masuk'
                ? $currentStock + $quantity
                : $currentStock - $quantity;

            // 5. Membuat log riwayat transaksi baru di tabel 'stock_transactions'
            StockTransaction::create([
                'product_id'       => $product->product_id,
                'user_id'          => Auth::id(), // Mengambil ID user/petugas yang sedang login
                'type'             => $request->type,
                'quantity'         => $quantity,
                'stock_after'      => $stockAfter,
                'transaction_date' => $request->transaction_date,
                'notes'            => $request->notes,
            ]);

            // 6. Memperbarui kolom stok pada tabel 'products' dengan nilai kalkulasi terbaru
            $product->update(['stock' => $stockAfter]);
        });

        // 7. Proses selesai, siapkan label notifikasi lalu redirect kembali ke index dengan flash session sukses
        $typeLabel = $request->type === 'masuk' ? 'masuk' : 'keluar';
        return redirect()
            ->route('inventory.index')
            ->with('success', 'Transaksi barang ' . $typeLabel . ' berhasil disimpan.');
    }
}