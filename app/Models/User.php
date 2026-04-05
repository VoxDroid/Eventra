<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Models;

use BezhanSalleh\FilamentShield\Traits\HasPanelShield;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Lab404\Impersonate\Models\Impersonate;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property int $id
 * @property string $name
 * @property string $username
 * @property string $email
 * @property string $password
 * @property string $status
 * @property string|null $avatar
 * @property string|null $bio
 * @property string|null $phone_number
 * @property Carbon|null $email_verified_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class User extends Authenticatable implements FilamentUser, HasAvatar, HasMedia, MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasPanelShield, HasRoles, Impersonate, InteractsWithMedia, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'avatar',
        'bio',
        'status',
        'phone_number',
    ];

    protected static function booted(): void
    {
        // No automatic stripping to allow literal storage; sanitization happens at render time via Blade.
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function canAccessPanel(Panel $panel): bool
    {
        if ($this->isBanned() || $this->isRestricted() || !$this->isActive()) {
            return false;
        }

        return $this->hasRoleSafely(config('filament-shield.super_admin.name', 'super_admin'))
            || $this->hasRoleSafely(config('filament-shield.panel_user.name', 'panel_user'))
            || $this->hasRoleSafely('admin')
            || $this->hasRoleSafely('moderator')
            || $this->can('AccessDatabaseManager');
    }

    private function hasRoleSafely(string $roleName): bool
    {
        $guardName = $this->getDefaultGuardName();

        if (!Role::query()->where('name', $roleName)->where('guard_name', $guardName)->exists()) {
            return false;
        }

        return $this->hasRole($roleName);
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->getFirstMediaUrl('avatars') ?: null;
    }

    public function getAvatarUrl(): string
    {
        return $this->getFirstMediaUrl('avatars', 'thumb')
            ?: 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&color=7F9CF5&background=EBF4FF';
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class)
            ->withPivot('role')
            ->withTimestamps();
    }

    public function resolveOrganizationIdForEventSubmission(): ?int
    {
        $orderedOrganizations = $this->organizations()
            ->orderByRaw("case organization_user.role when 'owner' then 0 when 'admin' then 1 else 2 end")
            ->orderBy('organizations.id');

        $activeOrganizationId = (clone $orderedOrganizations)
            ->where('organizations.status', 'active')
            ->value('organizations.id');

        if ($activeOrganizationId !== null) {
            return (int) $activeOrganizationId;
        }

        $organizationId = $orderedOrganizations->value('organizations.id');

        return $organizationId === null ? null : (int) $organizationId;
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(Reaction::class);
    }

    public function attendance(): HasMany
    {
        return $this->hasMany(Attendee::class);
    }

    public function isBanned(): bool
    {
        return $this->status === 'banned';
    }

    public function isRestricted(): bool
    {
        return $this->status === 'restricted';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeBanned($query)
    {
        return $query->where('status', 'banned');
    }

    public function scopeRestricted($query)
    {
        return $query->where('status', 'restricted');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    #[\Override]
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
