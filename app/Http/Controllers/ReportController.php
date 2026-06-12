<?php

namespace App\Http\Controllers;

use App\Models\StockTransaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Menampilkan halaman laporan transaksi stok barang.
     * Mendukung fitur penyaringan (filtering) dinamis berdasarkan jenis transaksi dan rentang tanggal.
     */
    public function index(Request $request)
    {
        // 1. Menangkap parameter filter yang dikirimkan user melalui Form URL (Query String)
        $type      = $request->type;
        $startDate = $request->start_date;
        $endDate   = $request->end_date;

        // 2. Menyusun query dasar (Base Query) beserta Eager Loading untuk efisiensi performa N+1
        // Menggunakan nested relation 'product.category' untuk menarik data produk sekaligus kategorinya, serta data user pembuatnya
        $query = StockTransaction::with(['product.category', 'user'])
            // Kondisi Dinamis: jika variabel $type memiliki nilai, jalankan query pencarian type
            ->when($type, fn($q) => $q->where('type', $type))

            // Kondisi Dinamis: jika start_date diisi, saring transaksi dari tanggal tersebut (>=)
            ->when($startDate, fn($q) => $q->whereDate('transaction_date', '>=', $startDate))

            // Kondisi Dinamis: jika end_date diisi, saring transaksi hingga tanggal tersebut (<=)
            ->when($endDate,   fn($q) => $q->whereDate('transaction_date', '<=', $endDate))
            
            // Mengurutkan laporan mulai dari tanggal transaksi terbaru, dan ID transaksi terbesar
            ->orderBy('transaction_date', 'desc')
            ->orderBy('stock_id', 'desc');

        // 3. Eksekusi query ke database untuk mendapatkan baris data yang sudah disaring (Menghasilkan Collection)
        $transactions      = $query->get();
        
        // 4. Perhitungan statistik Laporan langsung dari memori Collection (Menghemat query database)
        // Menghitung total baris transaksi yang sesuai filter
        $totalTransactions = $transactions->count();
        
        // Memfilter data Collection lokal untuk tipe 'masuk' lalu menjumlahkan field 'quantity'
        $totalIn           = $transactions->where('type', 'masuk')->sum('quantity');
        
        // Memfilter data Collection lokal untuk tipe 'keluar' lalu menjumlahkan field 'quantity'
        $totalOut          = $transactions->where('type', 'keluar')->sum('quantity');

        // 5. Mengembalikan View laporan dengan membawa data hasil filter beserta inputan awal
        // Menyertakan variabel 'type', 'startDate', dan 'endDate' agar status pilihan filter di form HTML tidak hilang saat halaman memuat ulang
        return view('reports.index', compact(
            'transactions', 'totalTransactions', 'totalIn', 'totalOut',
            'type', 'startDate', 'endDate'
        ));
    }
}