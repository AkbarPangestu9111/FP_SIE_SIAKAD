<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StagingKonsumsi extends Model {
    protected $connection = 'dw'; 
    protected $table = 'staging_konsumsi';
    public $timestamps = false; // Karena kita pakai imported_at manual di DB

    protected $fillable = [
        'batch_id', 'tahun', 'kode_wilayah', 'provinsi', 'kabupaten', 
        'kelompok', 'komoditas', 'nilai_raw', 'nilai_clean', 'status'
    ];
}