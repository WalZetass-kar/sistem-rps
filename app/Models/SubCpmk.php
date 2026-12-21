<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubCpmk extends Model
{
    protected $table = 'sub_cpmk';
    protected $fillable = ['kode_sub_cpmk', 'deskripsi', 'cpmk_id'];

    public function cpmk() { return $this->belongsTo(Cpmk::class, 'cpmk_id'); }
    public function rps() { return $this->belongsToMany(Rps::class, 'rps_sub_cpmk'); }
}
