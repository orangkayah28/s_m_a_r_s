<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warkah extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_warkah',
        'tahun',
        'status',
        'kegiatan',
        'gedung',
        'lantai',
        'lemari',
        'rak',
        'baris',
        'kolom',
        'pemilik',
        'kecamatan',
        'desa',
        'keterangan',
        'dokumen',
    ];



public function dokumen()
{
    return $this->hasMany(WarkahDokumen::class);
}

public function getLokasiAttribute()
{
    return "{$this->gedung}-{$this->lantai}-{$this->lemari}-{$this->rak}-{$this->baris}-{$this->kolom}";
}

    

}
