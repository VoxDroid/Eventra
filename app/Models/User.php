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

    public function canImpersonate(): bool
    {
        return $this->hasRole('super_admin') && $this->isActive();
    }

    public function canBeImpersonated(): bool
    {
        return !$this->hasRole('super_admin');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('avatars')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif']);
    }

    public function getAvatarUrl(): string
    {
        $mediaUrl = $this->getFirstMediaUrl('avatars', 'thumb');
        if ($mediaUrl !== '') {
            return $mediaUrl;
        }

        $trimmed = \trim((string) $this->name);
        if ($trimmed === '') {
            $initials = 'EV';
        } else {
            $parts = \preg_split('/\s+/u', $trimmed) ?: [];
            if (\count($parts) >= 2) {
                $initials = \mb_strtoupper(\mb_substr($parts[0], 0, 1, 'UTF-8').\mb_substr($parts[1], 0, 1, 'UTF-8'), 'UTF-8');
            } else {
                $initials = \mb_strtoupper(\mb_substr($trimmed, 0, 2, 'UTF-8'), 'UTF-8');
            }
        }
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 80 80">'
            .'<rect width="80" height="80" fill="#141518"/>'
            .'<rect x="3" y="3" width="74" height="74" fill="none" stroke="#C2410C" stroke-width="3"/>'
            .'<text x="40" y="48" text-anchor="middle" fill="#F7F6F2" font-family="monospace" font-size="26" font-weight="700">'
            .\htmlspecialchars($initials, ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
            .'</text></svg>';

        return 'data:image/svg+xml;base64,'.\base64_encode($svg);
    }

    /** @return HasMany<Event, $this> */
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
