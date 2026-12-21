<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ApiLog extends Model {
    protected $fillable = ['endpoint','method','user_id','ip_address','status_code','request_data','response_data','response_time'];
    protected $casts = ['request_data'=>'array','response_data'=>'array'];
    public function user() { return $this->belongsTo(User::class); }
}
