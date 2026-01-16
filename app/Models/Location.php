<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = ['name', 'slug', 'is_active'];

    public function offers()
    {
        return $this->hasMany(Offer::class);
    }
}
