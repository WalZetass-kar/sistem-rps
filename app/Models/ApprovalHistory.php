<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ApprovalHistory extends Model {
    protected $fillable = ['rps_id','user_id','approval_step_id','aksi','catatan'];
    public function rps() { return $this->belongsTo(Rps::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function step() { return $this->belongsTo(ApprovalStep::class,'approval_step_id'); }
}
