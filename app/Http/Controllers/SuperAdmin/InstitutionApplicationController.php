<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\InstitutionApplication;
use App\Services\Institutions\InstitutionApplicationApprovalService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InstitutionApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['draft', 'submitted', 'approved', 'rejected', 'information_requested'])],
        ]);

        $applications = InstitutionApplication::query()
            ->with(['applicant:id,name,email', 'reviewer:id,name'])
            ->when($filters['q'] ?? null, function (Builder $query, string $searchTerm): void {
                $query->where(fn (Builder $query) => $query
                    ->where('institution_name', 'like', '%'.$searchTerm.'%')
                    ->orWhere('contact_email', 'like', '%'.$searchTerm.'%')
                    ->orWhereHas('applicant', fn (Builder $applicant) => $applicant->where('name', 'like', '%'.$searchTerm.'%')));
            })
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->latest('submitted_at')
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('pages.super-admin.applications.index', [
            'applications' => $applications,
            'filters' => $filters,
        ]);
    }

    public function show(InstitutionApplication $application): View
    {
        $application->load(['applicant:id,name,email', 'reviewer:id,name', 'institution:id,name,slug,status']);

        return view('pages.super-admin.applications.show', [
            'application' => $application,
        ]);
    }

    public function approve(
        InstitutionApplication $application,
        Request $request,
        InstitutionApplicationApprovalService $approvalService,
    ): RedirectResponse {
        $approvalService->approve($application, $request->user());

        return redirect()
            ->route('super-admin.applications.show', $application)
            ->with('status', 'Institution application approved and recorded.');
    }
}
