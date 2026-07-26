<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'category_id',
        'country_id',
        'title',
        'slug',
        'domain',
        'price',
        'price_type',
        'delivery_time',
        'featured_image',
        'document_path',
        'document_original_name',
        'is_digital_download',
        'description',
        'requirements',
        'is_featured',
        'status',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_digital_download' => 'boolean',
        'price' => 'decimal:2',
    ];

    /**
     * Whether this listing has a downloadable document attached.
     */
    public function hasDocument(): bool
    {
        return filled($this->document_path)
            && Storage::disk('local')->exists($this->document_path);
    }

    /**
     * Digital product ready for pay-to-download delivery.
     */
    public function isPayToDownload(): bool
    {
        return $this->is_digital_download && $this->hasDocument();
    }

    /**
     * Official brand logo URL via CompanyEnrich (falls back to placeholder in views).
     */
    public function getLogoUrlAttribute(): string
    {
        if ($this->domain) {
            return 'https://api.companyenrich.com/logo/' . ltrim($this->domain, '/');
        }

        return 'https://cdn-icons-png.flaticon.com/512/8172/8172776.png';
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function galleryImages()
    {
        return $this->hasMany(ServiceGalleryImage::class)->orderBy('sort_order');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }

    public function wishlistedBy()
    {
        return $this->hasMany(Wishlist::class);
    }
}
