<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewComment extends Model
{
    protected $table = 'review_comments';
    protected $fillable = ['rps_id', 'user_id', 'section', 'komentar', 'status'];

    public function rps() { return $this->belongsTo(Rps::class); }
    public function user() { return $this->belongsTo(User::class); }
}
