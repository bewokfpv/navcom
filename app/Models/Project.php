<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'nama_project',
        'deskripsi',
        'mulai',
        'selesai',
        'status'
    ];

    public function karyawans()
    {
        return $this->belongsToMany(Karyawan::class, 'karyawan_project');
    }
}
