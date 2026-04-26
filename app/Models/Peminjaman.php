<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    // Nama tabel (opsional, kalau default plural sudah sesuai bisa dihapus)
    protected $table = 'peminjamen';

    // Kolom yang bisa diisi (supaya aman saat create/update)
    protected $fillable = [
        'barang_id',
        'user_id',
        'peminjam',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
    ];

    /**
     * Relasi ke model Barang
     * Pastikan foreign key di tabel peminjamen adalah 'barang_id'
     */
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
