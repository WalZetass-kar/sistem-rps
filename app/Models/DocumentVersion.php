<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DocumentVersion extends Model {
    protected $fillable = ['rps_id','user_id','versi','label','snapshot_data','catatan_perubahan'];
    protected $casts = ['snapshot_data'=>'array'];
    public function rps() { return $this->belongsTo(Rps::class); }
    public function user() { return $this->belongsTo(User::class); }
}
