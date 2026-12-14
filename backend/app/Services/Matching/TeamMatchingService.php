<?php

namespace App\Services\Matching;

use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Collection;

class TeamMatchingService
{
    public function __construct(private readonly RoleMatchingService $roleMatching) {}

    public function match(Project $project, int $limit = 5, array $excludeUserIds = []): array
    {
        $project->loadMissing(['roles.role.interests', 'roles.skills', 'activeMembers']);

        $excluded = collect([$project->owner_id])
            ->merge($project->activeMembers->pluck('user_id'))
            ->merge($excludeUserIds)
            ->unique()
            ->values();

        $candidates = User::query()
            ->whereHas('profile')
            ->whereNotIn('id', $excluded)
            ->with(['profile.skills', 'profile.interests', 'profile.experiences.skills', 'profile.portfolios'])
            ->get();

        $selected = collect();
        $slots = [];

        foreach ($project->roles as $projectRole) {
            if ($projectRole->status !== 'open') {
                continue;
            }

            $filled = $project->activeMembers->where('project_role_id', $projectRole->id)->count();
            $remaining = max(0, (int) $projectRole->capacity - $filled);

            for ($i = 0; $i < $remaining; $i++) {
                $ranked = [];

                foreach ($candidates as $candidate) {
                    if ($selected->contains(fn (User $user) => $user->id === $candidate->id)) {
                        continue;
                    }

                    $fit = $this->roleMatching->scoreForProjectRole($candidate, $projectRole);
                    $complementarity = $this->complementarity($candidate, $selected);

                    $teamFit = 0.40 * $fit['score']
                        + 0.30 * $fit['breakdown']['skill']
                        + 0.20 * $complementarity
                        + 0.10 * $fit['breakdown']['portfolio'];

                    $ranked[] = [
                        'user' => $candidate,
                        'score' => round($teamFit, 4),
                        'breakdown' => [
                            'role_fit' => $fit['score'],
                            'coverage' => $fit['breakdown']['skill'],
                            'complementarity' => round($complementarity, 4),
                            'portfolio' => $fit['breakdown']['portfolio'],
                        ],
                        'reasons' => $fit['reasons'],
                    ];
                }

                usort($ranked, fn (array $a, array $b) => $b['score'] <=> $a['score']);

                $best = $ranked[0] ?? null;

                if ($best) {
                    $selected->push($best['user']);
                }

                $slots[] = [
                    'project_role' => $projectRole,
                    'slot' => $filled + $i + 1,
                    'selected' => $best,
                    'candidates' => array_slice($ranked, 0, $limit),
                ];
            }
        }

        return [
            'project' => $project,
            'slots' => $slots,
            'selected' => $selected,
        ];
    }

    private function complementarity(User $candidate, Collection $selected): float
    {
        if ($selected->isEmpty()) {
            return 1.0;
        }

        $candidateSkills = $candidate->profile->skills->pluck('id');
        $teamSkills = $selected->flatMap(fn (User $user) => $user->profile->skills->pluck('id'))->unique();

        $union = $candidateSkills->merge($teamSkills)->unique()->count();

        if ($union === 0) {
            return 1.0;
        }

        $overlap = $candidateSkills->intersect($teamSkills)->count();

        return 1.0 - ($overlap / $union);
    }
}
