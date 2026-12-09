<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';
    protected $primaryKey = 'nim';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    public function prodi()
    {
        return $this->belongsTo(ProgramStudi::class, 'id_prodi', 'id_prodi');
    }

    public function jalurMasuk()
    {
        return $this->belongsTo(JalurMasuk::class, 'id_jalur_masuk', 'id_jalur_masuk');
    }

    public function dosenWali()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen_wali', 'id_dosen');
    }

    public function pembayaranUkt()
    {
        return $this->hasOne(PembayaranUkt::class, 'nim', 'nim');
    }

    public function nilaiSemester()
    {
        return $this->hasMany(NilaiSemester::class, 'nim', 'nim');
    }
}
