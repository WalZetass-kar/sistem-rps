<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AiHistory extends Model {
    protected $fillable = ['user_id','rps_id','tipe','prompt','hasil','model'];
    public function user() { return $this->belongsTo(User::class); }
    public function rps() { return $this->belongsTo(Rps::class); }
}
