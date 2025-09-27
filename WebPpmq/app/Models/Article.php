<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'publisher_slug', 'title', 'slug', 'excerpt', 'body',
        'thumbnail', 'status', 'published_at', 'topic_id', 'topic_name',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    // Relasi
    public function user()   { return $this->belongsTo(User::class); }
    public function likes()  { return $this->hasMany(ArticleLike::class); }
    public function shares() { return $this->hasMany(ArticleShare::class); }
    public function topic()  { return $this->belongsTo(Topic::class, 'topic_name', 'name');}
    public function getTopicLabelAttribute() { return $this->topic_name ?: optional($this->topic)->name; }

// Scope untuk memfilter artikel milik user tertentu
    public function scopeForMe($query)
    {
    $user = Auth::user();  
    if ($user) {
        return $query->where('user_id', $user->id);  
    }
        return $query;
    }
}
