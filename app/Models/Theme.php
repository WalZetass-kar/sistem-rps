<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Theme extends Model {
    protected $fillable = ['primary_color','secondary_color','font_family','logo','favicon','hero_image','footer_text','dark_mode'];
    protected $casts = ['dark_mode'=>'boolean'];
    public static function current(): self {
        return static::firstOrCreate([], ['primary_color'=>'#1e40af','secondary_color'=>'#f97316','font_family'=>'Segoe UI']);
    }
}
