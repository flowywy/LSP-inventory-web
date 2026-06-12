<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model Category
 * Representasi dari tabel 'categories' di database db_atk.
 * Mengatur properti tabel dan relasi data kustom.
 */
class Category extends Model
{
    // Mengatur nama tabel secara eksplisit karena nama tabel di database menggunakan jamak ('categories')
    protected $table = 'categories'; 

    // Beritahu Laravel kalau primary key-nya category_id, bukan id (Overriding default Laravel convention)
    protected $primaryKey = 'category_id';

    // Kolom-kolom yang boleh diisi secara massal (Mass Assignment) melalui method seperti Category::create() atau $category->update()
    // Ini berfungsi sebagai layer keamanan (White-listing fields) agar database terlindung dari kerentanan Mass Assignment Vulnerability
    protected $fillable = [
        'category_name',
        'category_desc'
    ];

    /**
     * Mendefinisikan Relasi One-to-Many (Satu Kategori memiliki Banyak Produk).
     * Menghubungkan model Category dengan model Product.
     */
    public function products()
    {
        // hasMany(NamaModelTujuan, Foreign_Key_Di_Tabel_Tujuan, Local_Key_Di_Tabel_Ini)
        return $this->hasMany(Product::class, 'category_id', 'category_id');
    }
}