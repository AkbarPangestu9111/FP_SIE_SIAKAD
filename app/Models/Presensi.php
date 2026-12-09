<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Kunci utama tabel ini komposit (nim, semester_ke); model hanya dipakai untuk membaca data.
 */
class Presensi extends Model
{
    protected $table = 'presensi';
    protected $primaryKey = 'nim';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
}
