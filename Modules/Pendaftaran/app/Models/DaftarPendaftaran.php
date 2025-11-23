<?php

namespace Modules\Pendaftaran\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Daftar_Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'daftar_pendaftaran'; // <-- WAJIB ADA

    protected $fillable = [
        'nama',
        'asal_sekolah',
        'prodi_tujuan'
    ];
}

