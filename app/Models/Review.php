<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'name',
        'rating',
        'comment',
        'is_approved',
        'helpful_count',
        'not_helpful_count',
    ];

    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
            'helpful_count' => 'integer',
            'not_helpful_count' => 'integer',
        ];
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function votes()
    {
        return $this->hasMany(ReviewVote::class);
    }

    public function getReviewerNameAttribute(): ?string
    {
        return $this->attributes['name'] ?? null;
    }

    public function hasUserVoted($userId = null, $ipAddress = null)
    {
        $query = $this->votes();
        
        if ($userId) {
            $query->where('user_id', $userId);
        }
        
        if ($ipAddress) {
            $query->where('ip_address', $ipAddress);
        }
        
        return $query->exists();
    }

    public function getUserVote($userId = null, $ipAddress = null)
    {
        $query = $this->votes();
        
        if ($userId) {
            $query->where('user_id', $userId);
        }
        
        if ($ipAddress) {
            $query->where('ip_address', $ipAddress);
        }
        
        return $query->first();
    }
}
