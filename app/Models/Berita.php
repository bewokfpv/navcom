<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $table = 'berita';
    protected $primaryKey = 'id_berita';
    public $timestamps = false;

    protected $fillable = [
        'judul',
        'isi',
        'tanggal_publikasi',
        'id_admin'
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    public function karyawan()
    {
        return $this->belongsToMany(
            Karyawan::class,
            'karyawan_berita',
            'id_berita',
            'id_karyawan'
        );
    }
}
