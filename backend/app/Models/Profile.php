<?php

namespace App\Models;

use App\Enums\ProfileVisibility;
use Database\Factories\ProfileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'user_id', 'display_name', 'headline', 'bio', 'location', 'avatar_path',
    'portfolio_url', 'linkedin_url', 'github_url', 'figma_url', 'website_url',
    'whatsapp', 'instagram', 'visibility',
])]
class Profile extends Model
{
    /** @use HasFactory<ProfileFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'visibility' => ProfileVisibility::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class)->withPivot('level')->withTimestamps();
    }

    public function interests(): BelongsToMany
    {
        return $this->belongsToMany(Interest::class, 'profile_interest')->withTimestamps();
    }

    public function experiences(): HasMany
    {
        return $this->hasMany(Experience::class);
    }

    public function portfolios(): HasMany
    {
        return $this->hasMany(Portfolio::class);
    }

    public function avatarUrl(): ?string
    {
        return $this->avatar_path ? Storage::disk('public')->url($this->avatar_path) : null;
    }

    public function skillLevel(int $skillId): int
    {
        $skill = $this->skills->firstWhere('id', $skillId);

        return $skill ? (int) $skill->pivot->level : 0;
    }
}
