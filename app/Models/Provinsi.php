<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provinsi extends Model
{
    protected $table = 'provinsis';

    protected $fillable = ['kode', 'provinsi'];

    public function kabupatens()
    {
        return $this->hasMany(Kabupaten::class);
    }
}
