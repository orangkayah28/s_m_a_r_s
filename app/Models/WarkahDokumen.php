<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarkahDokumen extends Model
{
    protected $table = 'warkah_dokumen';

    protected $fillable = [
        'warkah_id',
        'path'
    ];

    public function warkah()
    {
        return $this->belongsTo(Warkah::class);
    }
}

