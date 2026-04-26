<?php
// app/Models/Barang.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Barang extends Model
{
    use HasFactory;

    // Nama tabel (opsional karena Laravel otomatis pakai plural)
    protected $table = 'barangs';

    // Kolom yang bisa diisi (mass assignable)
    protected $fillable = [
        'kode',
        'nama',
        'stok'
    ];

    // Kolom yang tidak boleh ditampilkan (untuk keamanan)
    protected $hidden = [];

    // Casting tipe data
    protected $casts = [
        'stok' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi ke Peminjaman
     * Satu barang bisa dipinjam berkali-kali
     */
    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class, 'barang_id');
    }

    /**
     * Cek apakah barang sedang dipinjam
     */
    public function isBeingBorrowed()
    {
        return $this->peminjamans()
            ->where('status', 'dipinjam')
            ->exists();
    }

    /**
     * Mendapatkan total stok tersedia
     */
    public function getStokTersediaAttribute()
    {
        $dipinjam = $this->peminjamans()
            ->where('status', 'dipinjam')
            ->sum('jumlah');

        return $this->stok - $dipinjam;
    }
}
