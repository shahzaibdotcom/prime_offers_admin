<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        // 'category_id', // Removed in favor of M:N relationship
        'title',
        'description',
        'discount_type',
        'discount_value',
        'terms_conditions',
        'valid_from',
        'valid_until',
        'location_id',
        'is_featured',
        'is_active',
    ];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    protected $casts = [
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'discount_value' => 'decimal:2',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'offer_categories');
    }

    public function cards()
    {
        return $this->belongsToMany(Card::class, 'offer_cards')
            ->withPivot('discount_type', 'discount_value')
            ->withTimestamps();
    }

    public function branches()
    {
        return $this->belongsToMany(Branch::class, 'offer_branches')
            ->withPivot('discount_type', 'discount_value')
            ->withTimestamps();
    }

    public function scopeActive(Builder $query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('valid_until')
                    ->orWhere('valid_until', '>=', now());
            });
    }

    public function scopeForCards(Builder $query, array $cardIds)
    {
        return $query->whereHas('cards', function ($q) use ($cardIds) {
            $q->whereIn('cards.id', $cardIds);
        });
    }

    public function scopeFeatured(Builder $query)
    {
        return $query->where('is_featured', true);
    }
}
