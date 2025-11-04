<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesanKontak extends Model
{
    protected $table = 'pesan_kontak';
    protected $primaryKey = 'id_pesan';
    public $timestamps = false;

    protected $fillable = [
        'nama_pengirim',
        'email_pengirim',
        'isi_pesan',
        'tanggal_kirim',
        'status_pesan'
    ];
}
