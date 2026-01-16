<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeSection extends Model
{
    protected $fillable = ['title', 'type', 'order', 'is_active'];

    public function tiles()
    {
        return $this->hasMany(HomeTile::class)->orderBy('order');
    }
}
