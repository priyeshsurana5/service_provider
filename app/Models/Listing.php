<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Listing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'pricing_type',
        'price',
        'city',
        'suburb',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    /**
     * Get the provider (user) who created this listing.
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the category this listing belongs to.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get all images for this listing.
     */
    public function images(): HasMany
    {
        return $this->hasMany(ListingImage::class)->orderBy('sort_order');
    }

    /**
     * Get all enquiries for this listing.
     */
    public function enquiries(): HasMany
    {
        return $this->hasMany(Enquiry::class);
    }

    /**
     * Scope: Only get approved listings.
     */
    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope: Only get listings by a specific provider.
     */
    public function scopeByProvider(Builder $query, int $providerId): Builder
    {
        return $query->where('user_id', $providerId);
    }

    /**
     * Scope: Filter by location.
     */
    public function scopeInLocation(Builder $query, string $city, ?string $suburb = null): Builder
    {
        $query->where('city', $city);
        if ($suburb) {
            $query->where('suburb', $suburb);
        }
        return $query;
    }

    /**
     * Scope: Filter by category.
     */
    public function scopeInCategory(Builder $query, int $categoryId): Builder
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope: Filter by price range.
     */
    public function scopeWithinPriceRange(Builder $query, float $min, float $max): Builder
    {
        return $query->whereBetween('price', [$min, $max]);
    }

    /**
     * Scope: Full-text search on title and description.
     */
    public function scopeFullTextSearch(Builder $query, string $keywords): Builder
    {
        return $query->whereRaw(
            "MATCH(title, description) AGAINST(? IN BOOLEAN MODE)",
            [$keywords]
        );
    }

    /**
     * Scope: Search with OR fallback if fulltext isn't available.
     */
    public function scopeSearch(Builder $query, string $keywords): Builder
    {
        return $query->where(function (Builder $q) use ($keywords) {
            $q->where('title', 'like', "%{$keywords}%")
              ->orWhere('description', 'like', "%{$keywords}%");
        });
    }

    /**
     * Get primary image for the listing.
     */
    public function getPrimaryImage(): ?ListingImage
    {
        return $this->images()->first();
    }
}
