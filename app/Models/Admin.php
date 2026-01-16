<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'profile_picture',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function companies()
    {
        return $this->belongsToMany(Company::class, 'admin_company');
    }

    /**
     * Check if admin has a specific permission.
     */
    public function hasPermission(string $permissionSlug): bool
    {
        if (!$this->role)
            return false;

        // Super admin bypass
        if ($this->role->slug === 'super-admin')
            return true;

        if (!$this->relationLoaded('role')) {
            $this->load(['role.permissions']);
        }

        return $this->role->permissions->contains('slug', $permissionSlug);
    }

    /**
     * Check if admin is a Super Admin.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role && $this->role->slug === 'super-admin';
    }
}
