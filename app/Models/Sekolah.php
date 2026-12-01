<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sekolah extends Model
{
    protected $table = 'sekolahs';

    protected $fillable = [
        'npsn',
        'nama',
        'alamat',
        'desa_id',
        'rw',
        'rt',
        'no_telp',
        'no_fax',
        'lat',
        'long',
        'image',
        'email',
        'website',
        'kepala_sekolah',
        'jenjang',
        'status',
        'link_ppdb',
        'akreditasi',
        'is_favorite',
    ];

    protected $casts = [
        'is_favorite' => 'boolean',
    ];

    /**
     * Check if school needs jurusan (only SMK needs jurusan)
     */
    public function needsJurusan()
    {
        return strtoupper($this->jenjang) === 'SMK';
    }

    public function desa()
    {
        return $this->belongsTo(Desa::class);
    }

    public function ekstrakurikulers()
    {
        return $this->hasMany(Ekstrakurikuler::class);
    }

    public function gurus()
    {
        return $this->hasMany(Guru::class);
    }

    public function fasilitas()
    {
        return $this->hasMany(Fasilitas::class);
    }

        public function prestasis()
    {
        return $this->hasMany(Prestasi::class);
    }

    public function galeris()
    {
        return $this->hasMany(Galeri::class);
    }

    public function siswas()
    {
        return $this->hasManyThrough(Siswa::class, Jurusan::class);
    }

    public function jurusans()
    {
        return $this->hasMany(Jurusan::class);
    }
}
