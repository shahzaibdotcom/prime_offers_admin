<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = [
        'company_id',
        'location_id',
        'name',
        'address',
        'phone',
        'is_active',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function offers()
    {
        return $this->belongsToMany(Offer::class, 'offer_branches')
            ->withPivot('discount_type', 'discount_value')
            ->withTimestamps();
    }
}
