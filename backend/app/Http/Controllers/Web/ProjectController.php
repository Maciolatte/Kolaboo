<?php

namespace App\Http\Controllers\Web;

use App\Enums\ProjectStatus;
use App\Enums\WorkMode;
use App\Http\Controllers\Controller;
use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Role;
use App\Services\Matching\TeamMatchingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $projects = Project::query()
            ->visible()
            ->with(['category', 'owner.profile', 'openRoles.role'])
            ->withCount('activeMembers')
            ->when($request->filled('q'), function ($query) use ($request): void {
                $search = $request->string('q')->toString();
                $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', '%'.$search.'%')
                        ->orWhere('description', 'like', '%'.$search.'%');
                });
            })
            ->when($request->filled('category'), function ($query) use ($request): void {
                $query->whereHas('category', fn ($query) => $query->where('slug', $request->string('category')->toString()));
            })
            ->when($request->filled('work_mode'), fn ($query) => $query->where('work_mode', $request->string('work_mode')->toString()))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('projects.index', [
            'projects' => $projects,
            'categories' => ProjectCategory::orderBy('name')->get(),
            'workModes' => WorkMode::cases(),
        ]);
    }

    public function show(Request $request, Project $project): View
    {
        $project->load([
            'owner.profile',
            'category',
            'roles.role',
            'roles.skills',
            'activeMembers.user.profile',
            'activeMembers.projectRole',
        ]);

        $visibleStatuses = [ProjectStatus::Open, ProjectStatus::InProgress, ProjectStatus::Completed];

        if (! in_array($project->status, $visibleStatuses, true) && Gate::denies('view', $project)) {
            abort(404);
        }

        $isFavorited = $request->user()->favoriteProjects()->whereKey($project->id)->exists();

        $matches = $project->isOwnedBy($request->user())
            ? app(TeamMatchingService::class)->match($project->loadMissing('roles'), 3)
            : null;

        return view('projects.show', compact('project', 'isFavorited', 'matches'));
    }

    public function create(): View
    {
        return view('projects.create', [
            'categories' => ProjectCategory::orderBy('name')->get(),
            'workModes' => WorkMode::cases(),
            'roles' => Role::with('skills')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $project = DB::transaction(function () use ($data, $request): Project {
            $project = Project::create([
                'owner_id' => $request->user()->id,
                'category_id' => $data['category_id'] ?? null,
                'title' => $data['title'],
                'slug' => $this->uniqueSlug($data['title']),
                'description' => $data['description'],
                'status' => ProjectStatus::Open,
                'work_mode' => $data['work_mode'],
                'duration' => $data['duration'] ?? null,
                'capacity' => count($data['roles']) + 1,
            ]);

            foreach (array_values($data['roles']) as $index => $roleId) {
                $role = Role::with('skills')->findOrFail($roleId);

                $projectRole = $project->roles()->create([
                    'role_id' => $role->id,
                    'capacity' => 1,
                    'status' => 'open',
                    'sort_order' => $index,
                ]);

                $skillSync = [];

                foreach ($role->skills as $skill) {
                    $skillSync[$skill->id] = [
                        'weight' => $skill->pivot->weight,
                        'required_level' => $skill->pivot->required_level,
                    ];
                }

                $projectRole->skills()->sync($skillSync);
            }

            return $project;
        });

        return redirect()->route('projects.show', $project)->with('status', 'Proyek berhasil dibuat.');
    }

    public function favorites(Request $request): View
    {
        $projects = $request->user()
            ->favoriteProjects()
            ->visible()
            ->with(['category', 'owner.profile', 'openRoles.role'])
            ->withCount('activeMembers')
            ->latest('project_favorites.created_at')
            ->paginate(12);

        return view('projects.favorites', compact('projects'));
    }

    public function toggleFavorite(Request $request, Project $project): RedirectResponse
    {
        $result = $request->user()->favoriteProjects()->toggle($project->id);
        $added = count($result['attached']) > 0;

        return back()->with('status', $added ? 'Proyek ditambahkan ke favorit.' : 'Proyek dihapus dari favorit.');
    }

    public function manage(Request $request, Project $project): View
    {
        $this->authorize('manage', $project);

        $project->load([
            'category',
            'roles.role',
            'roles.skills',
            'activeMembers.user.profile',
            'activeMembers.projectRole.role',
            'applications.applicant.profile',
            'applications.projectRole.role',
            'invitations.invitee.profile',
            'invitations.projectRole.role',
        ]);

        $openRoles = $project->roles->where('status', 'open')->values();
        $matches = app(TeamMatchingService::class)->match($project, 3);

        return view('projects.manage', compact('project', 'openRoles', 'matches'));
    }

    public function edit(Request $request, Project $project): View
    {
        $this->authorize('update', $project);

        return view('projects.edit', [
            'project' => $project,
            'categories' => ProjectCategory::orderBy('name')->get(),
            'workModes' => WorkMode::cases(),
            'statuses' => ProjectStatus::cases(),
        ]);
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $this->authorize('update', $project);

        $data = $request->validated();

        $project->update([
            'category_id' => $data['category_id'] ?? null,
            'title' => $data['title'],
            'description' => $data['description'],
            'work_mode' => $data['work_mode'],
            'duration' => $data['duration'] ?? null,
            'status' => $data['status'],
        ]);

        return redirect()->route('projects.show', $project)->with('status', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Request $request, Project $project): RedirectResponse
    {
        $this->authorize('delete', $project);

        $project->delete();

        return redirect()->route('projects.index')->with('status', 'Proyek berhasil dihapus.');
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'proyek';
        $slug = $base;
        $suffix = 2;

        while (Project::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
