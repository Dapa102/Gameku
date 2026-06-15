<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = [
        'title', 'slug', 'description', 'instructions', 'category_id',
        'thumbnail', 'audio_url', 'folder', 'play_count', 'is_active', 'created_by'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'play_count' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scores()
    {
        return $this->hasMany(GameScore::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function playHistories()
    {
        return $this->hasMany(PlayHistory::class);
    }

    public function averageRating()
    {
        return $this->ratings()->avg('rating');
    }

    public function isFavoritedBy($userId)
    {
        return $this->favorites()->where('user_id', $userId)->exists();
    }

    public function userRating($userId)
    {
        return $this->ratings()->where('user_id', $userId)->value('rating');
    }

    public function topScores($limit = 10)
    {
        return $this->scores()
            ->select('user_id', 'score', 'played_at', 'metadata')
            ->with('user:id,name')
            ->orderByDesc('score')
            ->take($limit)
            ->get();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
