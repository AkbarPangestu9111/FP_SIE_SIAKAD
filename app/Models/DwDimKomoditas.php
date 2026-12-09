<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DwDimKomoditas extends Model {
    protected $connection = 'dw';
    protected $table = 'dw_dim_komoditas';
    protected $primaryKey = 'komoditas_id';
    public $timestamps = false;
}