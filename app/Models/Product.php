<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model Product
 * Representasi dari tabel 'products' di database db_atk.
 * Mengelola data barang, relasi kategori/transaksi, serta logika pengecekan stok kritis.
 */
class Product extends Model
{
    // Beritahu Laravel jika primary key dari tabel ini adalah product_id, bukan 'id'
    protected $primaryKey = 'product_id';

    // Atribut/kolom yang diizinkan untuk diisi secara massal (Mass Assignment) melalui Form Request.
    // Berfungsi sebagai barikade keamanan untuk mencegah eksploitasi data di luar kendali sistem.
    protected $fillable = [
        'category_id',
        'product_code',
        'unit',
        'product_name',
        'stock',
        'min_stock',
        'product_desc',
    ];

    /**
     * Mendefinisikan Relasi Many-to-One (Banyak Produk termasuk dalam Satu Kategori).
     * Menghubungkan model Product kembali ke model induknya yaitu Category.
     */
    public function category()
    {
        // belongsTo(NamaModelInduk, Foreign_Key_Di_Tabel_Ini, Owner_Key_Di_Tabel_Induk)
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    /**
     * Mendefinisikan Relasi One-to-Many (Satu Produk memiliki Banyak Catatan Riwayat Transaksi Stok).
     * Menghubungkan model Product ke tabel log transaksinya.
     */
    public function stockTransactions()
    {
        // hasMany(NamaModelTujuan, Foreign_Key_Di_Tabel_Tujuan, Local_Key_Di_Tabel_Ini)
        return $this->hasMany(StockTransaction::class, 'product_id', 'product_id');
    }

    /**
     * Helper Method / Metode Enkapsulasi Logika Bisnis.
     * Memeriksa secara instan apakah stok produk saat ini sudah menyentuh atau berada di bawah batas minimum.
     * * return bool (Mengembalikan nilai true jika stok kritis, dan false jika stok aman)
     */
    public function isLowStock(): bool
    {
        // Membandingkan nilai properti stock dengan min_stock pada baris data produk yang bersangkutan
        return $this->stock <= $this->min_stock;
    }
}