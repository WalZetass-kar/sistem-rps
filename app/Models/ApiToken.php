<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ApiToken extends Model {
    public const ABILITY_OPTIONS = ['rps:read', 'stats:read'];

    protected $fillable = ['user_id','nama','token','token_hint','abilities','expires_at','last_used_at'];
    protected $casts = ['abilities'=>'array','expires_at'=>'datetime','last_used_at'=>'datetime'];
    protected $hidden = ['token'];
    public function user() { return $this->belongsTo(User::class); }
    public static function generate(int $userId, string $nama, array $abilities=[]): self {
        $plainTextToken = bin2hex(random_bytes(32));

        $token = static::create([
            'user_id' => $userId,
            'nama' => $nama,
            'token' => hash('sha256', $plainTextToken),
            'token_hint' => static::makeTokenHint($plainTextToken),
            'abilities' => $abilities,
        ]);

        $token->plain_text_token = $plainTextToken;

        return $token;
    }
    public function isValid(): bool {
        return !$this->expires_at || $this->expires_at->isFuture();
    }
    public function can(string $ability): bool {
        return empty($this->abilities) || in_array($ability, $this->abilities) || in_array('*', $this->abilities);
    }

    public static function findByPlainTextToken(string $plainTextToken): ?self
    {
        return static::where('token', hash('sha256', $plainTextToken))->first();
    }

    public static function makeTokenHint(string $plainTextToken): string
    {
        return substr($plainTextToken, 0, 6) . '...' . substr($plainTextToken, -4);
    }
}
