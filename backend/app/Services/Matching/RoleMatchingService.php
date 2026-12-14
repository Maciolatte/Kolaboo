<?php

namespace App\Services\Matching;

use App\Models\ProjectRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Collection;

class RoleMatchingService
{
    public function score(User $user, Role $role): array
    {
        $role->loadMissing(['skills', 'interests']);

        return $this->scoreAgainst(
            $user,
            $role,
            $role->skills,
            $role->interests->pluck('id'),
        );
    }

    public function scoreForProjectRole(User $user, ProjectRole $projectRole): array
    {
        $projectRole->loadMissing(['skills', 'role.interests', 'role.skills']);

        $skills = $projectRole->skills->isNotEmpty()
            ? $projectRole->skills
            : $projectRole->role?->skills ?? collect();

        return $this->scoreAgainst(
            $user,
            $projectRole->role,
            $skills,
            $projectRole->role?->interests->pluck('id') ?? collect(),
        );
    }

    public function recommend(User $user, int $limit = 5): Collection
    {
        if (! $user->profile) {
            return collect();
        }

        return Role::with(['skills', 'interests'])
            ->get()
            ->map(fn (Role $role) => $this->score($user, $role))
            ->filter(fn (array $result) => $result['score'] > 0)
            ->sortByDesc('score')
            ->values()
            ->take($limit);
    }

    private function scoreAgainst(User $user, ?Role $role, Collection $requirements, Collection $interestIds): array
    {
        $profile = $user->profile;

        if (! $profile) {
            return [
                'role' => $role,
                'score' => 0.0,
                'breakdown' => ['skill' => 0.0, 'interest' => 0.0, 'experience' => 0.0, 'portfolio' => 0.0],
                'reasons' => ['Profil belum lengkap.'],
            ];
        }

        $profile->loadMissing(['skills', 'interests', 'experiences.skills', 'portfolios']);

        $profileLevels = $profile->skills->mapWithKeys(fn ($skill) => [$skill->id => (int) $skill->pivot->level]);
        $skillScore = $this->skillScore($requirements, $profileLevels);

        $roleInterestIds = $interestIds->map(fn ($id) => (int) $id);
        $profileInterestIds = $profile->interests->pluck('id');
        $interestScore = $roleInterestIds->isEmpty()
            ? 0.0
            : $profileInterestIds->intersect($roleInterestIds)->count() / $roleInterestIds->count();

        $roleId = $role?->id;
        $experienceScore = $this->experienceScore($profile, $roleId, $requirements);
        $portfolioScore = $this->portfolioScore($profile, $roleId);

        $breakdown = [
            'skill' => round($skillScore, 4),
            'interest' => round($interestScore, 4),
            'experience' => round($experienceScore, 4),
            'portfolio' => round($portfolioScore, 4),
        ];

        $score = 0.50 * $skillScore
            + 0.20 * $interestScore
            + 0.20 * $experienceScore
            + 0.10 * $portfolioScore;

        return [
            'role' => $role,
            'score' => round($score, 4),
            'breakdown' => $breakdown,
            'reasons' => $this->reasons($breakdown, $requirements->count(), $roleInterestIds->count()),
        ];
    }

    private function skillScore(Collection $requirements, Collection $profileLevels): float
    {
        if ($requirements->isEmpty()) {
            return 0.0;
        }

        $totalWeight = 0.0;
        $earned = 0.0;

        foreach ($requirements as $requirement) {
            $weight = (float) ($requirement->pivot->weight ?? 1);
            $required = max(1, (int) ($requirement->pivot->required_level ?? 3));
            $level = (int) ($profileLevels[$requirement->id] ?? 0);

            $earned += min($level / $required, 1.0) * $weight;
            $totalWeight += $weight;
        }

        return $totalWeight > 0 ? $earned / $totalWeight : 0.0;
    }

    private function experienceScore($profile, ?int $roleId, Collection $requirements): float
    {
        if ($profile->experiences->isEmpty()) {
            return 0.0;
        }

        $requiredSkillIds = $requirements->pluck('id');

        $relevant = $profile->experiences->filter(function ($experience) use ($roleId, $requiredSkillIds) {
            if ($roleId !== null && (int) $experience->role_id === $roleId) {
                return true;
            }

            return $experience->skills->pluck('id')->intersect($requiredSkillIds)->isNotEmpty();
        })->count();

        return $relevant / $profile->experiences->count();
    }

    private function portfolioScore($profile, ?int $roleId): float
    {
        if ($profile->portfolios->isEmpty()) {
            return 0.0;
        }

        if ($roleId === null) {
            return 0.0;
        }

        $relevant = $profile->portfolios
            ->filter(fn ($portfolio) => (int) $portfolio->role_id === $roleId)
            ->count();

        return $relevant / $profile->portfolios->count();
    }

    private function reasons(array $breakdown, int $skillCount, int $interestCount): array
    {
        $reasons = [];

        if ($skillCount > 0) {
            $reasons[] = 'Kecocokan skill '.round($breakdown['skill'] * 100).'% terhadap kebutuhan peran.';
        }

        if ($interestCount > 0) {
            $reasons[] = 'Minat yang selaras dengan peran sebesar '.round($breakdown['interest'] * 100).'%.';
        }

        if ($breakdown['experience'] > 0) {
            $reasons[] = 'Pengalaman relevan mendukung peran ini.';
        }

        if ($breakdown['portfolio'] > 0) {
            $reasons[] = 'Portofolio terkait peran ini tersedia.';
        }

        return $reasons;
    }
}
