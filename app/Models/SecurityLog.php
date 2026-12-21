<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SecurityLog extends Model {
    protected $fillable = ['user_id','event','ip_address','user_agent','detail'];
    protected $casts = ['detail'=>'array'];
    public function user() { return $this->belongsTo(User::class); }
    public static function catat(string $event, ?int $userId=null, array $detail=[]): void {
        static::create(['event'=>$event,'user_id'=>$userId,'ip_address'=>request()->ip(),'user_agent'=>request()->userAgent(),'detail'=>$detail]);
    }
}
