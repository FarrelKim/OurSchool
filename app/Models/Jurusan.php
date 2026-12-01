<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    protected $table = 'jurusans';

    protected $fillable = [
        'jurusan',
        'keterangan',
        'tahun',
        'kurikulum',
        'sekolah_id',
        'akreditasi',
    ];

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class);
    }

    public function siswas()
    {
        return $this->hasMany(Siswa::class);
    }
}