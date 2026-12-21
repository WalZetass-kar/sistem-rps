<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    protected $table = 'mata_kuliah';
    protected $fillable = ['kode_mk', 'nama_mk', 'sks', 'semester', 'prodi_id'];

    public function prodi() { return $this->belongsTo(ProgramStudi::class, 'prodi_id'); }
    public function rps() { return $this->hasMany(Rps::class, 'mata_kuliah_id'); }
}
