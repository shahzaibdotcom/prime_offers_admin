<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    use HasFactory;

    protected $fillable = ['bank_id', 'name', 'image', 'bin_ranges', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
        'bin_ranges' => 'array',
    ];

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }

    public function offers()
    {
        return $this->belongsToMany(Offer::class, 'offer_cards')
            ->withPivot('discount_type', 'discount_value')
            ->withTimestamps();
    }
}
