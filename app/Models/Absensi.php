<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $fillable = [
        'karyawan_id',
        'check_in',
        'check_out',
        'tanggal'
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }
}
