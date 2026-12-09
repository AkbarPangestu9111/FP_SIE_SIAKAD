<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DwDimWilayah extends Model {
    protected $connection = 'dw';
    protected $table = 'dw_dim_wilayah';
    protected $primaryKey = 'wilayah_id';
    public $timestamps = false;
}