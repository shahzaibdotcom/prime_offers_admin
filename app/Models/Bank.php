<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'primary_color', 'logo'];

    public function cards()
    {
        return $this->hasMany(Card::class);
    }
}
