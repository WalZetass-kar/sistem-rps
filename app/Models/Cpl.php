<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cpl extends Model
{
    protected $table = 'cpl';
    protected $fillable = ['kode_cpl', 'deskripsi', 'prodi_id', 'kurikulum_id'];

    public function prodi() { return $this->belongsTo(ProgramStudi::class, 'prodi_id'); }
    public function kurikulum() { return $this->belongsTo(Kurikulum::class, 'kurikulum_id'); }
    public function cpmk() { return $this->hasMany(Cpmk::class, 'cpl_id'); }
    public function rps() { return $this->belongsToMany(Rps::class, 'rps_cpl'); }
}
