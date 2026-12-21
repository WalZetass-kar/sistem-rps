<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class NotificationRps extends Model {
    protected $table = 'notifications_rps';
    protected $fillable = ['user_id','judul','pesan','tipe','url','is_read'];
    protected $casts = ['is_read'=>'boolean'];
    public function user() { return $this->belongsTo(User::class); }
    public static function kirim(int $userId, string $judul, string $pesan, string $tipe='info', ?string $url=null): self {
        return static::create(compact('user_id','judul','pesan','tipe','url')+['user_id'=>$userId]);
    }
}
