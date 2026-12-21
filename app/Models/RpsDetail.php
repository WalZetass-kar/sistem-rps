<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RpsDetail extends Model
{
    protected $table = 'rps_details';
    protected $fillable = [
        'rps_id', 'pertemuan_ke', 'kemampuan_akhir', 'materi',
        'metode', 'waktu', 'pengalaman_belajar', 'indikator', 'kriteria', 'bobot',
    ];

    public function rps() { return $this->belongsTo(Rps::class); }
}
