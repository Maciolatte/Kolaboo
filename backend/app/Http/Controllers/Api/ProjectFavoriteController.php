<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectFavoriteController extends Controller
{
    public function toggle(Request $request, Project $project): JsonResponse
    {
        $result = $request->user()->favoriteProjects()->toggle($project->id);

        return response()->json([
            'favorited' => count($result['attached']) > 0,
        ]);
    }
}
