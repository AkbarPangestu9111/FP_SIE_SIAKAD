<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fakultas extends Model
{
    protected $table = 'fakultas';
    protected $primaryKey = 'id_fakultas';
    public $timestamps = false;

    public function programStudi()
    {
        return $this->hasMany(ProgramStudi::class, 'id_fakultas', 'id_fakultas');
    }
}
