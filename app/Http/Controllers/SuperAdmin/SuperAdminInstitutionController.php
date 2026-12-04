<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Institution;
use App\Models\InstitutionEnrolment;
use App\Models\Partnership;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SuperAdminInstitutionController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['pending', 'active', 'suspended', 'inactive'])],
            'licence' => ['nullable', Rule::in(['active', 'expired', 'pending', 'none'])],
        ]);

        $institutions = Institution::query()
            ->with('activeLicence')
            ->withCount([
                'memberships as active_members_count' => fn (Builder $query) => $query->where('status', 'active'),
                'courses',
                'enrolments as active_enrolments_count' => fn (Builder $query) => $query->where('status', 'active'),
            ])
            ->when($filters['q'] ?? null, function (Builder $query, string $searchTerm): void {
                $query->where(fn (Builder $query) => $query
                    ->where('name', 'like', '%'.$searchTerm.'%')
                    ->orWhere('contact_email', 'like', '%'.$searchTerm.'%')
                    ->orWhere('registration_number', 'like', '%'.$searchTerm.'%'));
            })
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filters['licence'] ?? null, function (Builder $query, string $licenceStatus): void {
                match ($licenceStatus) {
                    'active' => $query->whereHas('licences', fn (Builder $licence) => $this->constrainActiveLicence($licence)),
                    'expired' => $query->whereHas('licences', fn (Builder $licence) => $licence
                        ->where(function (Builder $licence) {
                            $licence->where('status', 'expired')
                                ->orWhere(fn (Builder $active) => $active
                                    ->where('status', 'active')
                                    ->whereNotNull('ends_on')
                                    ->whereDate('ends_on', '<', today()));
                        })),
                    'pending' => $query->whereHas('licences', fn (Builder $licence) => $licence->where('status', 'pending')),
                    'none' => $query->whereDoesntHave('licences'),
                };
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('pages.super-admin.institutions.index', [
            'institutions' => $institutions,
            'filters' => $filters,
        ]);
    }

    public function show(Institution $institution): View
    {
        $institution->load(['creator:id,name,email', 'approver:id,name', 'activeLicence']);
        $licences = $institution->licences()
            ->with('creator:id,name')
            ->latest()
            ->limit(10)
            ->get();
        $memberships = $institution->memberships()
            ->with(['user:id,name,email,account_status', 'user.profile:id,user_id,phone'])
            ->latest()
            ->paginate(15, ['*'], 'members_page');
        $courseOfferings = $institution->courseOfferings()
            ->with('course:id,code,name,status')
            ->withCount([
                'studentEnrolments as active_enrolments_count' => fn (Builder $query) => $query->where('status', 'active'),
                'tutorAssignments',
            ])
            ->orderBy('offering_code')
            ->paginate(10, ['*'], 'offerings_page');
        $enrolments = InstitutionEnrolment::query()
            ->with(['student:id,name,email', 'programme:id,name', 'specialty:id,name', 'level:id,name'])
            ->where('institution_id', $institution->getKey())
            ->latest()
            ->limit(8)
            ->get();
        $partnerships = Partnership::query()
            ->withCount('programmes')
            ->where('institution_id', $institution->getKey())
            ->latest()
            ->limit(6)
            ->get();
        $activity = AuditLog::query()
            ->with('actor:id,name')
            ->where('institution_id', $institution->getKey())
            ->latest('occurred_at')
            ->limit(15)
            ->get();

        return view('pages.super-admin.institutions.show', [
            'institution' => $institution,
            'licences' => $licences,
            'memberships' => $memberships,
            'courseOfferings' => $courseOfferings,
            'enrolments' => $enrolments,
            'partnerships' => $partnerships,
            'activity' => $activity,
        ]);
    }

    private function constrainActiveLicence(Builder $licence): void
    {
        $licence
            ->where('status', 'active')
            ->where(fn (Builder $query) => $query->whereNull('starts_on')->orWhereDate('starts_on', '<=', today()))
            ->where(fn (Builder $query) => $query->whereNull('ends_on')->orWhereDate('ends_on', '>=', today()));
    }
}
