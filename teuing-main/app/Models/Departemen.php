<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departemen extends Model
{
    use HasFactory;

    protected $table = 'departemen';  // nama tabel
    protected $primaryKey = 'id';     // ubah ke 'id' (bukan kodedepartemen)
    public $timestamps = false;       // nonaktifkan timestamps kalau tidak ada kolom created_at / updated_at

    protected $fillable = [
        'nama_departemen'
    ];
}
