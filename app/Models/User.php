<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'nia', 'password', 'role', 'must_change_password', 'onboarding_completed_at', 'onboarding_step', 'is_documentation_admin', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    public function member()
    {
        return $this->hasOne(Member::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->isSuperadmin()) {
            return true;
        }

        if ($this->roles()->exists()) {
            return $this->roles()->where('is_active', true)
                ->whereHas('permissions', fn ($query) => $query->where('slug', $permission))
                ->exists();
        }

        return match ($this->role) {
            'admin' => in_array($permission, ['dashboard.view', 'members.view', 'members.manage', 'candidates.view', 'candidates.manage', 'cms.manage', 'users.manage'], true),
            'editor' => $permission === 'cms.manage',
            'pembina' => in_array($permission, ['members.view', 'candidates.view', 'activities.view', 'training.view', 'training.evaluate', 'inventory.view'], true),
            'pelatih' => in_array($permission, ['members.view', 'candidates.view', 'activities.view', 'training.view', 'training.manage', 'training.evaluate', 'inventory.view'], true),
            'anggota' => $permission === 'members.view' && (bool) $this->is_documentation_admin,
            default => false,
        };
    }

    public function isAnggota(): bool
    {
        return in_array($this->role, ['anggota', 'pembina', 'pelatih'], true);
    }

    public function isPembina(): bool
    {
        return $this->role === 'pembina';
    }

    public function isPelatih(): bool
    {
        return $this->role === 'pelatih';
    }

    public function isCalon(): bool
    {
        return $this->role === 'calon';
    }

    public function candidateRegistration()
    {
        return $this->hasOne(CandidateRegistration::class);
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['superadmin', 'admin', 'pembina', 'pelatih'], true);
    }

    public function isSuperadmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function contents(): HasMany
    {
        return $this->hasMany(Content::class);
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_documentation_admin' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
