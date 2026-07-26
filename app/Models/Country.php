<?php

namespace App\Models;

use App\Support\StoredUpload;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'iso_code',
        'flag',
        'is_active',
    ];

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function getFlagUrlAttribute()
    {
        if (!$this->flag) {
            return null;
        }
        
        return StoredUpload::publicUrl($this->flag);
    }
}
