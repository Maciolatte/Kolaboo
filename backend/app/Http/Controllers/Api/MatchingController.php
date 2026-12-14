<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use App\Services\Matching\RoleMatchingService;
use App\Services\Matching\TeamMatchingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MatchingController extends Controller
{
    public function roles(Request $request, RoleMatchingService $service): JsonResponse
    {
        $limit = min(max($request->integer('limit', 5), 1), 10);

        $data = $service->recommend($request->user(), $limit)
            ->map(fn (array $result) => [
                'role' => [
                    'id' => $result['role']->id,
                    'name' => $result['role']->name,
                    'slug' => $result['role']->slug,
                    'description' => $result['role']->description,
                ],
                'score' => $result['score'],
                'breakdown' => $result['breakdown'],
                'reasons' => $result['reasons'],
            ])
            ->values();

        return response()->json(['data' => $data]);
    }

    public function team(Project $project, TeamMatchingService $service): JsonResponse
    {
        abort_unless($project->isOwnedBy(request()->user()), 403);

        $result = $service->match($project, 5);

        $slots = collect($result['slots'])->map(fn (array $slot) => [
            'project_role' => [
                'id' => $slot['project_role']->id,
                'title' => $slot['project_role']->displayTitle(),
                'capacity' => $slot['project_role']->capacity,
            ],
            'slot' => $slot['slot'],
            'selected' => $slot['selected'] ? $this->candidate($slot['selected']) : null,
            'candidates' => collect($slot['candidates'])->map(fn (array $candidate) => $this->candidate($candidate))->values(),
        ]);

        return response()->json([
            'data' => [
                'project' => [
                    'id' => $project->id,
                    'title' => $project->title,
                    'slug' => $project->slug,
                ],
                'slots' => $slots,
            ],
        ]);
    }

    private function candidate(array $candidate): array
    {
        /** @var User $user */
        $user = $candidate['user'];

        return [
            'user' => [
                'id' => $user->id,
                'name' => $user->displayName(),
                'username' => $user->username,
            ],
            'score' => $candidate['score'],
            'breakdown' => $candidate['breakdown'],
            'reasons' => $candidate['reasons'],
        ];
    }
}
