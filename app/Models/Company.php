<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'contact_number',
        'logo',
        'cover_image',
        'description',
        'address',
        'website',
        'is_active'
    ];

    public function offers()
    {
        return $this->hasMany(Offer::class);
    }

    public function admins()
    {
        return $this->belongsToMany(Admin::class, 'admin_company');
    }

    public function branches()
    {
        return $this->hasMany(Branch::class);
    }
}
