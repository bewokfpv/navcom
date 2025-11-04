<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Karyawan extends Authenticatable
{
    protected $table = 'karyawans';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'jabatan',
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    // Laravel 12: auto hash kolom password
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function projects()
{
    return $this->belongsToMany(Project::class, 'karyawan_project');
}
}
