<?php

namespace App\Http\Controllers\Web;

use App\Enums\ProfileVisibility;
use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdateExperienceRequest;
use App\Http\Requests\Profile\UpdateInterestsRequest;
use App\Http\Requests\Profile\UpdatePortfolioRequest;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Http\Requests\Profile\UpdateSkillsRequest;
use App\Models\Interest;
use App\Models\Profile;
use App\Models\Role;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $profile = $this->profile($request)->load([
            'skills',
            'interests',
            'experiences.role',
            'experiences.skills',
            'portfolios.role',
        ]);

        return view('profile.show', compact('profile'));
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $profile = $this->profile($request);
        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            if ($profile->avatar_path) {
                Storage::disk('public')->delete($profile->avatar_path);
            }

            $data['avatar_path'] = $request->file('avatar')->store('avatars', 'public');
        }

        unset($data['avatar']);

        $profile->update($data);

        return redirect()->route('profile.show')->with('status', 'Profil berhasil diperbarui.');
    }

    public function editSkills(Request $request): View
    {
        $profile = $this->profile($request)->load('skills');
        $skills = Skill::orderBy('category')->orderBy('name')->get();

        return view('profile.skills', compact('profile', 'skills'));
    }

    public function updateSkills(UpdateSkillsRequest $request): RedirectResponse
    {
        $sync = [];

        foreach ($request->validated('skills', []) as $row) {
            if ((int) $row['level'] > 0) {
                $sync[$row['id']] = ['level' => $row['level']];
            }
        }

        $this->profile($request)->skills()->sync($sync);

        return redirect()->route('profile.interests.edit')->with('status', 'Skill berhasil disimpan.');
    }

    public function editInterests(Request $request): View
    {
        $profile = $this->profile($request)->load('interests');
        $interests = Interest::orderBy('name')->get();

        return view('profile.interests', compact('profile', 'interests'));
    }

    public function updateInterests(UpdateInterestsRequest $request): RedirectResponse
    {
        $this->profile($request)->interests()->sync($request->validated('interests', []));

        return redirect()->route('profile.experiences.edit')->with('status', 'Minat berhasil disimpan.');
    }

    public function editExperiences(Request $request): View
    {
        $profile = $this->profile($request)->load('experiences.skills');
        $roles = Role::orderBy('name')->get();
        $skills = Skill::orderBy('name')->get();

        return view('profile.experiences', compact('profile', 'roles', 'skills'));
    }

    public function updateExperiences(UpdateExperienceRequest $request): RedirectResponse
    {
        $profile = $this->profile($request);
        $rows = $request->validated('experiences', []);

        DB::transaction(function () use ($profile, $rows): void {
            $profile->experiences()->delete();

            foreach ($rows as $row) {
                $experience = $profile->experiences()->create([
                    'title' => $row['title'],
                    'role_id' => $row['role_id'] ?? null,
                    'year' => $row['year'] ?? null,
                    'description' => $row['description'] ?? null,
                ]);

                $experience->skills()->sync($row['skills'] ?? []);
            }
        });

        return redirect()->route('profile.portfolios.edit')->with('status', 'Pengalaman berhasil disimpan.');
    }

    public function editPortfolios(Request $request): View
    {
        $profile = $this->profile($request)->load('portfolios');
        $roles = Role::orderBy('name')->get();

        return view('profile.portfolios', compact('profile', 'roles'));
    }

    public function updatePortfolios(UpdatePortfolioRequest $request): RedirectResponse
    {
        $profile = $this->profile($request);
        $rows = $request->validated('portfolios', []);

        DB::transaction(function () use ($profile, $rows): void {
            $profile->portfolios()->delete();

            foreach ($rows as $row) {
                $profile->portfolios()->create([
                    'title' => $row['title'],
                    'url' => $row['url'] ?? null,
                    'role_id' => $row['role_id'] ?? null,
                    'description' => $row['description'] ?? null,
                ]);
            }
        });

        return redirect()->route('profile.show')->with('status', 'Portofolio berhasil disimpan.');
    }

    public function public(User $user): View
    {
        $profile = $user->profile;

        if (! $profile) {
            abort(404);
        }

        if ($profile->visibility !== ProfileVisibility::Public && auth()->id() !== $user->id) {
            abort(404);
        }

        $profile->load([
            'skills',
            'interests',
            'experiences.role',
            'experiences.skills',
            'portfolios.role',
        ]);

        return view('profile.public', compact('profile', 'user'));
    }

    private function profile(Request $request): Profile
    {
        $user = $request->user();

        return $user->profile ?? $user->profile()->create([
            'display_name' => $user->name,
            'visibility' => ProfileVisibility::Public,
        ]);
    }
}
