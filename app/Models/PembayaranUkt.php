<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembayaranUkt extends Model
{
    protected $table = 'pembayaran_ukt';
    protected $primaryKey = 'nim';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
}
