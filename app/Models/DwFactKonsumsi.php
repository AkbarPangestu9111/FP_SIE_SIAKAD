<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DwFactKonsumsi extends Model {
    protected $connection = 'dw';
    protected $table = 'dw_fact_konsumsi';
    protected $primaryKey = 'fact_id';
    public $timestamps = false;
}