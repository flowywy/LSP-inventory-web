<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama Dashboard.
     * Memproses semua data statistik, produk stok kritis, aktivitas terbaru,
     * serta data rekapitulasi transaksi bulanan untuk grafik.
     */
    public function index()
    {
        // --- 1. AGREGASI DATA UNTUK KARTU INFORMASI (WIDGET) ---
        
        // Menghitung total seluruh jenis produk yang terdaftar
        $totalProducts  = Product::count();
        
        // Menghitung total kuantitas stok dari seluruh produk yang ada
        $totalStock     = Product::sum('stock');
        
        // Menghitung total akumulasi produk masuk berdasarkan jenis transaksi 'masuk'
        $totalStockIn   = StockTransaction::where('type', 'masuk')->sum('quantity');
        
        // Menghitung total akumulasi produk keluar berdasarkan jenis transaksi 'keluar'
        $totalStockOut  = StockTransaction::where('type', 'keluar')->sum('quantity');
        
        // Menghitung jumlah produk yang stoknya sudah di bawah batasan minimal (kurang dari 10)
        $lowStockCount  = Product::where('stock', '<', 10)->count();

        // --- 2. QUERY DAFTAR PRODUK (DENGAN EAGER LOADING) ---

        // Mengambil maksimal 5 produk dengan stok terendah (< 10) beserta data kategorinya (Eager Loading)
        $lowStockProducts = Product::with('category')
            ->where('stock', '<', 10)
            ->orderBy('stock', 'asc')
            ->limit(5)
            ->get();

        // Mengambil data produk dengan stok paling minimal (diurutkan secara terkecil)
        $topMinProducts = Product::with('category')
            ->where('stock', '<', 10)
            ->orderBy('stock', 'asc')
            ->limit(5)
            ->get();

        // Mengambil maksimal 5 produk dengan stok melimpah (>= 10) diurutkan dari yang paling banyak
        $topMaxProducts = Product::with('category')
            ->where('stock', '>=', 10)
            ->orderBy('stock', 'desc')
            ->limit(5)
            ->get();

        // --- 3. QUERY AKTIVITAS TRANSAKSI TERBARU ---

        // Mengambil 5 riwayat transaksi stok terakhir, mengikutkan relasi produk, kategori, dan user pembuatnya
        $latestTransactions = StockTransaction::with(['product.category', 'user'])
            ->latest('transaction_date')
            ->limit(5)
            ->get();

        // --- 4. QUERY AGREGASI BULANAN UNTUK GRAFIK (RAW SQL) ---

        // Melakukan query kustom untuk mengelompokkan jumlah barang masuk dan keluar per tanggal di bulan saat ini
        $monthlyTransactions = StockTransaction::select(
            DB::raw('DATE(transaction_date) as date'),
            // Conditional aggregation: Menghitung sum quantity hanya jika tipenya cocok
            DB::raw("SUM(CASE WHEN type = 'masuk' THEN quantity ELSE 0 END) as total_in"),
            DB::raw("SUM(CASE WHEN type = 'keluar' THEN quantity ELSE 0 END) as total_out")
        )
            // Membatasi data hanya pada bulan dan tahun berjalan saat ini
            ->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->groupBy(DB::raw('DATE(transaction_date)'))
            ->orderBy('date')
            ->get();

        // --- 5. EKSTRAKSI DATA & FORMATTING UNTUK CHART (COLLECTION METHOD) ---

        // Mengambil kolom 'date' lalu memformat tampilannya menjadi format tanggal pendek (contoh: "06 Jun")
        $chartLabels = $monthlyTransactions->pluck('date')->map(fn($d) => date('d M', strtotime($d)))->values();
        
        // Mengambil kolom 'total_in' untuk data grafik masuk dan memastikan tipenya berupa Integer
        $chartIn     = $monthlyTransactions->pluck('total_in')->map(fn($v) => (int) $v)->values();
        
        // Mengambil kolom 'total_out' untuk data grafik keluar dan memastikan tipenya berupa Integer
        $chartOut    = $monthlyTransactions->pluck('total_out')->map(fn($v) => (int) $v)->values();

        // --- 6. RETURN VIEW ---
        
        // Mengirimkan seluruh variabel yang sudah diproses ke view dashboard menggunakan compact
        return view('dashboard.index', compact(
            'totalProducts', 'totalStock', 'totalStockIn', 'totalStockOut',
            'lowStockCount', 'lowStockProducts', 'topMinProducts', 'topMaxProducts',
            'latestTransactions', 'chartLabels', 'chartIn', 'chartOut'
        ));
    }
}