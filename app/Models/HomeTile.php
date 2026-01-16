<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeTile extends Model
{
    protected $fillable = ['home_section_id', 'title', 'image_url', 'action_type', 'action_value', 'order', 'is_active'];

    public function section()
    {
        return $this->belongsTo(HomeSection::class, 'home_section_id');
    }
}
