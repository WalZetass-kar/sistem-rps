<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kurikulum extends Model
{
    protected $table = 'kurikulum';
    protected $fillable = ['kode_kurikulum', 'nama_kurikulum', 'tahun', 'prodi_id', 'status'];

    public function prodi() { return $this->belongsTo(ProgramStudi::class, 'prodi_id'); }
    public function cpl() { return $this->hasMany(Cpl::class, 'kurikulum_id'); }
    public function rps() { return $this->hasMany(Rps::class, 'kurikulum_id'); }
}
