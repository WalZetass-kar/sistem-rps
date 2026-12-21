<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PlagiarismReport extends Model {
    protected $fillable = ['rps_id','checked_by','similarity_score','detail_hasil','status'];
    protected $casts = ['detail_hasil'=>'array','similarity_score'=>'float'];
    public function rps() { return $this->belongsTo(Rps::class); }
    public function checker() { return $this->belongsTo(User::class,'checked_by'); }
}
