<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'admin';
    protected $primaryKey = 'id_admin';
    public $timestamps = false;

    protected $fillable = [
        'nama_admin', 'email', 'password', 'role', 'tanggal_dibuat'
    ];

    public function berita()
    {
        return $this->hasMany(Berita::class, 'id_admin', 'id_admin');
    }

    public function produk()
    {
        return $this->hasMany(Produk::class, 'id_admin', 'id_admin');
    }

    public function layanan()
    {
        return $this->hasMany(Layanan::class, 'id_admin', 'id_admin');
    }
}
