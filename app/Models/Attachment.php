<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
class Attachment extends Model {
    protected $fillable = ['rps_id','user_id','nama_file','path_file','mime_type','ukuran','kategori'];
    public function rps() { return $this->belongsTo(Rps::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function getUrlAttribute(): string { return Storage::url($this->path_file); }
    public function getUkuranFormatAttribute(): string {
        $b = $this->ukuran;
        if ($b < 1024) return $b.' B';
        if ($b < 1048576) return round($b/1024,1).' KB';
        return round($b/1048576,1).' MB';
    }
}
