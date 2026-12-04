<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SuperAdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['active', 'pending', 'suspended', 'deactivated'])],
            'role' => ['nullable', 'string', Rule::exists('roles', 'key')],
            'registered_from' => ['nullable', 'date'],
            'registered_to' => ['nullable', 'date', 'after_or_equal:registered_from'],
        ]);

        $users = User::query()
            ->select(['id', 'name', 'email', 'account_status', 'created_at', 'activated_at', 'suspended_at'])
            ->with([
                'profile:id,user_id,phone',
                'platformRoleAssignments' => fn (Relation $query) => $this->constrainCurrentAssignments($query),
                'platformRoleAssignments.role:id,key,name,scope',
                'institutionRoleAssignments' => fn (Relation $query) => $this->constrainCurrentAssignments($query),
                'institutionRoleAssignments.role:id,key,name,scope',
                'institutionRoleAssignments.institution:id,name',
            ])
            ->when($filters['q'] ?? null, function (Builder $query, string $searchTerm): void {
                $query->where(fn (Builder $query) => $query
                    ->where('name', 'like', '%'.$searchTerm.'%')
                    ->orWhere('email', 'like', '%'.$searchTerm.'%'));
            })
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('account_status', $status))
            ->when($filters['role'] ?? null, function (Builder $query, string $role): void {
                $query->where(fn (Builder $query) => $query
                    ->whereHas('platformRoleAssignments', fn (Builder $assignments) => $assignments
                        ->whereNull('revoked_at')
                        ->whereHas('role', fn (Builder $roleQuery) => $roleQuery->where('key', $role)))
                    ->orWhereHas('institutionRoleAssignments', fn (Builder $assignments) => $assignments
                        ->whereNull('revoked_at')
                        ->whereHas('role', fn (Builder $roleQuery) => $roleQuery->where('key', $role))));
            })
            ->when($filters['registered_from'] ?? null, fn (Builder $query, string $date) => $query->whereDate('created_at', '>=', $date))
            ->when($filters['registered_to'] ?? null, fn (Builder $query, string $date) => $query->whereDate('created_at', '<=', $date))
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('pages.super-admin.users.index', [
            'users' => $users,
            'filters' => $filters,
            'roles' => Role::query()->orderBy('scope')->orderBy('name')->get(['key', 'name', 'scope']),
        ]);
    }

    public function show(User $user): View
    {
        $user->load([
            'profile',
            'studentProfile',
            'tutorProfile',
            'institutionMemberships.institution',
            'institutionRoleAssignments' => fn (Relation $query) => $this->constrainCurrentAssignments($query),
            'institutionRoleAssignments.role',
            'institutionRoleAssignments.institution',
            'platformRoleAssignments' => fn (Relation $query) => $this->constrainCurrentAssignments($query),
            'platformRoleAssignments.role',
            'orders' => fn (Relation $query) => $query->latest()->limit(10),
        ]);

        $activity = AuditLog::query()
            ->with('actor:id,name')
            ->where(function (Builder $query) use ($user): void {
                $query->where('actor_user_id', $user->getKey())
                    ->orWhere(function (Builder $query) use ($user): void {
                        $query->where('subject_type', User::class)
                            ->where('subject_id', $user->getKey());
                    });
            })
            ->latest('occurred_at')
            ->limit(15)
            ->get();

        return view('pages.super-admin.users.show', [
            'user' => $user,
            'activity' => $activity,
        ]);
    }

    private function constrainCurrentAssignments(Relation $assignments): void
    {
        $assignments
            ->whereNull('revoked_at')
            ->where(fn (Relation|Builder $query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn (Relation|Builder $query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()));
    }
}
