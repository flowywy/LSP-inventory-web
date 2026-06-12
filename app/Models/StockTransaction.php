<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model StockTransaction
 * Representasi dari tabel 'stock_transactions' di database db_atk.
 * Berfungsi sebagai log/rekam jejak digital mutasi barang masuk dan keluar.
 */
class StockTransaction extends Model
{
    // Menentukan primary key kustom berupa 'stock_id' (bukan id bawaan default Laravel)
    protected $primaryKey = 'stock_id';

    // Menyusun daftar kolom yang diizinkan untuk pengisian data massal (Mass Assignment Protection)
    protected $fillable = [
        'product_id',
        'user_id',
        'type', // Ingat: isinya harus 'masuk' atau 'keluar' (huruf kecil)
        'quantity',
        'stock_after',
        'transaction_date',
        'notes',
    ];

    // Properti $casts digunakan untuk mengonversi (casting) tipe data kolom database secara otomatis
    // Saat data diambil, 'transaction_date' yang bertipe string/text di MySQL otomatis diubah menjadi objek Carbon/Date PHP
    protected $casts = [
        'transaction_date' => 'date',
    ];

    /**
     * Mendefinisikan Relasi Banyak-ke-Satu (Many-to-One).
     * Menghubungkan log transaksi ini kembali ke data produk spesifik yang bermutasi.
     */
    public function product()
    {
        // belongsTo(NamaModelTujuan, Foreign_Key_Di_Tabel_Ini, Owner_Key_Di_Tabel_Tujuan)
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }

    /**
     * Mendefinisikan Relasi Banyak-ke-Satu (Many-to-One).
     * Menghubungkan log transaksi ini ke data User (Aktor/Petugas) yang melakukan input data.
     */
    public function user()
    {
        // belongsTo(NamaModelTujuan, Foreign_Key_Di_Tabel_Ini, Owner_Key_Di_Tabel_Tujuan)
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}