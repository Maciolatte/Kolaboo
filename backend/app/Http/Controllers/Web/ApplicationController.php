<?php

namespace App\Http\Controllers\Web;

use App\Enums\ApplicationStatus;
use App\Enums\MemberStatus;
use App\Enums\ProjectStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Application\StoreApplicationRequest;
use App\Models\Project;
use App\Models\ProjectApplication;
use App\Services\ProjectMembershipService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $applications = $request->user()
            ->applications()
            ->with(['project.category', 'projectRole.role'])
            ->latest()
            ->paginate(15);

        return view('applications.index', compact('applications'));
    }

    public function store(StoreApplicationRequest $request, Project $project): RedirectResponse
    {
        $user = $request->user();

        if ($project->status !== ProjectStatus::Open) {
            return back()->with('error', 'Proyek ini sedang tidak menerima lamaran.');
        }

        if ($project->isOwnedBy($user) || $project->hasMember($user)) {
            return back()->with('error', 'Kamu sudah menjadi bagian dari proyek ini.');
        }

        $projectRole = $project->roles()
            ->where('status', 'open')
            ->find($request->validated('project_role_id'));

        if (! $projectRole) {
            return back()->with('error', 'Peran yang dipilih tidak tersedia.');
        }

        $existing = $project->applications()->where('applicant_id', $user->id)->first();

        if ($existing?->status->isPending()) {
            return back()->with('error', 'Lamaranmu masih menunggu review.');
        }

        ProjectApplication::updateOrCreate(
            ['project_id' => $project->id, 'applicant_id' => $user->id],
            [
                'project_role_id' => $projectRole->id,
                'message' => $request->validated('message'),
                'status' => ApplicationStatus::Pending,
                'reviewed_by' => null,
                'reviewed_at' => null,
            ],
        );

        return back()->with('status', 'Lamaran berhasil dikirim.');
    }

    public function withdraw(Request $request, ProjectApplication $application): RedirectResponse
    {
        $this->authorize('withdraw', $application);

        if (! $application->status->isPending()) {
            return back()->with('error', 'Lamaran ini sudah diproses.');
        }

        $application->update(['status' => ApplicationStatus::Withdrawn]);

        return back()->with('status', 'Lamaran dibatalkan.');
    }

    public function accept(Request $request, ProjectApplication $application, ProjectMembershipService $membership): RedirectResponse
    {
        $this->authorize('decide', $application);

        $project = $application->project;

        if (! $application->status->isPending()) {
            return back()->with('error', 'Lamaran ini sudah diproses.');
        }

        $projectRole = $application->projectRole;

        if ($projectRole) {
            $filled = $projectRole->members()->where('status', MemberStatus::Active->value)->count();

            if ($filled >= $projectRole->capacity) {
                return back()->with('error', 'Slot peran ini sudah penuh.');
            }
        }

        DB::transaction(function () use ($application, $request, $project, $projectRole, $membership): void {
            $application->update([
                'status' => ApplicationStatus::Accepted,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            $membership->add($application->applicant, $project, $projectRole);
        });

        return back()->with('status', 'Lamaran diterima dan anggota ditambahkan ke tim.');
    }

    public function reject(Request $request, ProjectApplication $application): RedirectResponse
    {
        $this->authorize('decide', $application);

        if (! $application->status->isPending()) {
            return back()->with('error', 'Lamaran ini sudah diproses.');
        }

        $application->update([
            'status' => ApplicationStatus::Rejected,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('status', 'Lamaran ditolak.');
    }
}
