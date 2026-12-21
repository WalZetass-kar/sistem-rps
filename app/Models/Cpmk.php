<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cpmk extends Model
{
    protected $table = 'cpmk';
    protected $fillable = ['kode_cpmk', 'deskripsi', 'mata_kuliah_id', 'cpl_id'];

    public function mataKuliah() { return $this->belongsTo(MataKuliah::class, 'mata_kuliah_id'); }
    public function cpl() { return $this->belongsTo(Cpl::class, 'cpl_id'); }
    public function subCpmk() { return $this->hasMany(SubCpmk::class, 'cpmk_id'); }
    public function rps() { return $this->belongsToMany(Rps::class, 'rps_cpmk'); }
}
