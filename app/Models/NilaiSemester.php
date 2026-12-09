<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Kunci utama tabel ini komposit (nim, semester_ke); model hanya dipakai untuk membaca data.
 */
class NilaiSemester extends Model
{
    protected $table = 'nilai_semester';
    protected $primaryKey = 'nim';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }
}
