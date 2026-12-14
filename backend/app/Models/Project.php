<?php

namespace App\Models;

use App\Enums\MemberStatus;
use App\Enums\ProjectStatus;
use App\Enums\WorkMode;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'owner_id', 'category_id', 'title', 'slug', 'description', 'status',
    'work_mode', 'duration', 'capacity', 'start_date', 'end_date',
])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'status' => ProjectStatus::class,
            'work_mode' => WorkMode::class,
            'start_date' => 'date',
            'end_date' => 'date',
            'capacity' => 'integer',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProjectCategory::class, 'category_id');
    }

    public function roles(): HasMany
    {
        return $this->hasMany(ProjectRole::class)->orderBy('sort_order');
    }

    public function openRoles(): HasMany
    {
        return $this->roles()->where('status', 'open');
    }

    public function members(): HasMany
    {
        return $this->hasMany(ProjectMember::class);
    }

    public function activeMembers(): HasMany
    {
        return $this->members()->where('status', MemberStatus::Active->value);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(ProjectApplication::class);
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(ProjectInvitation::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(ProjectFavorite::class);
    }

    public function isOwnedBy(User $user): bool
    {
        return $this->owner_id === $user->id;
    }

    public function hasMember(User $user): bool
    {
        if ($this->isOwnedBy($user)) {
            return true;
        }

        return $this->activeMembers()->where('user_id', $user->id)->exists();
    }

    public function totalCapacity(): int
    {
        return (int) $this->roles()->sum('capacity');
    }

    public function filledPositions(): int
    {
        return $this->activeMembers()->count();
    }

    public function scopeAcceptingMembers(Builder $query): Builder
    {
        return $query->where('status', ProjectStatus::Open->value);
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->whereIn('status', [
            ProjectStatus::Open->value,
            ProjectStatus::InProgress->value,
            ProjectStatus::Completed->value,
        ]);
    }
}
