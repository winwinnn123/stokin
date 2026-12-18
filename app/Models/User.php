<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'global_role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function stores()
    {
        return $this->belongsToMany(Store::class, 'store_user')
            ->withPivot('role', 'is_active')
            ->withTimestamps();
    }

    public function isSuperAdmin(): bool
    {
        return $this->global_role === 'superadmin';
    }

    public function currentStore()
    {
        $storeId = session('active_store_id');
        if ($storeId) {
            $store = $this->stores()->where('stores.id', $storeId)->wherePivot('is_active', true)->first();
            if ($store) {
                return $store;
            }
        }
        return $this->stores()->wherePivot('is_active', true)->first();
    }

    public function roleInStore(int $storeId): ?string
    {
        if ($this->isSuperAdmin()) {
            return 'superadmin';
        }

        $relation = $this->stores()->where('stores.id', $storeId)->first();
        return $relation ? $relation->pivot->role : null;
    }

    public function isOwnerOf(int $storeId): bool
    {
        return $this->roleInStore($storeId) === 'owner';
    }

    public function isStaffOf(int $storeId): bool
    {
        return in_array($this->roleInStore($storeId), ['owner', 'staff']);
    }
}
