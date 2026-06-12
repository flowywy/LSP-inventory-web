<?php

namespace App\Models;

// Mengimport class Authenticatable agar model User ini memiliki fitur bawaan untuk sistem Login/Autentikasi Guard Laravel
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model User
 * Representasi dari tabel 'users'. Berperan sebagai entitas pengguna/aktor 
 * yang memegang hak akses untuk mengoperasikan sistem aplikasi inventaris ini.
 */
class User extends Authenticatable
{
    // Trait bawaan Laravel untuk menangani pengiriman notifikasi (misal: email reset password) ke user
    use Notifiable;

    // Mengubah konfigurasi Primary Key default Laravel dari 'id' menjadi 'user_id'
    protected $primaryKey = 'user_id';
    
    // Menegaskan bahwa Primary Key tabel ini bertipe Auto-Incrementing (bernilai naik otomatis)
    public $incrementing = true;
    
    // Menetapkan bahwa tipe data dari Primary Key kustom ini adalah Integer
    protected $keyType = 'int';

    // WAJIB: override agar Laravel Auth tahu nama kolom PK-nya 'user_id' bukan 'id'
    // Method ini mengesampingkan konfigurasi internal Laravel Guard agar proses login mengenali field kustom kita
    public function getAuthIdentifierName()
    {
        return 'user_id';
    }

    // Atribut yang diizinkan untuk diisi secara massal (Mass Assignment Protection) demi keamanan data
    protected $fillable = [
        'username',
        'email',
        'password',
    ];

    // Menyembunyikan atribut sensitif agar tidak ikut tampil/bocor saat model dikonversi menjadi format Array atau JSON (Security Layer)
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Mendefinisikan Relasi One-to-Many (Satu Pengguna/Petugas bisa mencatat Banyak Transaksi Stok).
     * Menghubungkan model User ini ke tabel transaksi terkait.
     */
    public function stockTransactions()
    {
        // hasMany(NamaModelTujuan, Foreign_Key_Di_Tabel_Tujuan, Local_Key_Di_Tabel_Ini)
        return $this->hasMany(StockTransaction::class, 'user_id', 'user_id');
    }
}