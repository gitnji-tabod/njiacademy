@extends('layouts.super-admin')

@section('super-admin-content')
    <section class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <a href="{{ route('super-admin.dashboard') }}" class="text-xs font-semibold text-slate-500 hover:text-blue-700">Platform overview</a>
                <p class="mt-4 text-xs font-bold uppercase tracking-[0.16em] text-blue-700">User management</p>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">All users</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Review one account identity across platform roles, institution memberships, and learner or tutor profiles.</p>
            </div>
            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs leading-5 text-amber-900 sm:max-w-sm">
                User creation and account-status changes are not enabled: this application has no platform invitation or account-administration service yet.
            </div>
        </div>

        <form method="GET" action="{{ route('super-admin.users.index') }}" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-2 xl:grid-cols-5">
            <label class="text-xs font-semibold text-slate-600 xl:col-span-2">Search
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100" placeholder="Name or email" class="mt-1.5 min-h-10 w-full rounded-xl border-slate-200 text-xs focus:border-blue-400 focus:ring-blue-100">
            </label>
            <label class="text-xs font-semibold text-slate-600">Role
                <select name="role" class="mt-1.5 min-h-10 w-full rounded-xl border-slate-200 text-xs focus:border-blue-400 focus:ring-blue-100">
                    <option value="">All roles</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->key }}" @selected(($filters['role'] ?? '') === $role->key)>{{ $role->name }} · {{ ucfirst($role->scope) }}</option>
                    @endforeach
                </select>
            </label>
            <label class="text-xs font-semibold text-slate-600">Account status
                <select name="status" class="mt-1.5 min-h-10 w-full rounded-xl border-slate-200 text-xs focus:border-blue-400 focus:ring-blue-100">
                    <option value="">All statuses</option>
                    @foreach (['active', 'pending', 'suspended', 'deactivated'] as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </label>
            <div class="flex items-end gap-2">
                <button class="inline-flex min-h-10 flex-1 items-center justify-center gap-2 rounded-xl bg-blue-800 px-4 text-xs font-bold text-white hover:bg-blue-900"><i data-lucide="search" class="h-4 w-4"></i>Filter</button>
                <a href="{{ route('super-admin.users.index') }}" class="inline-flex min-h-10 items-center justify-center rounded-xl border border-slate-200 px-3 text-xs font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
            </div>
            <label class="text-xs font-semibold text-slate-600">Registered from
                <input type="date" name="registered_from" value="{{ $filters['registered_from'] ?? '' }}" class="mt-1.5 min-h-10 w-full rounded-xl border-slate-200 text-xs focus:border-blue-400 focus:ring-blue-100">
            </label>
            <label class="text-xs font-semibold text-slate-600">Registered to
                <input type="date" name="registered_to" value="{{ $filters['registered_to'] ?? '' }}" class="mt-1.5 min-h-10 w-full rounded-xl border-slate-200 text-xs focus:border-blue-400 focus:ring-blue-100">
            </label>
        </form>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                <div><h2 class="text-sm font-bold text-slate-900">Account directory</h2><p class="mt-1 text-xs text-slate-500">{{ number_format($users->total()) }} matching accounts</p></div>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-[10px] font-semibold text-slate-600">Passwords and authentication tokens are never displayed</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[820px] text-left text-xs">
                    <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wide text-slate-500">
                        <tr><th class="px-5 py-3">User</th><th class="px-5 py-3">Phone</th><th class="px-5 py-3">Roles</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Registered</th><th class="px-5 py-3"><span class="sr-only">Details</span></th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($users as $user)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4"><a href="{{ route('super-admin.users.show', $user) }}" class="font-semibold text-slate-900 hover:text-blue-800">{{ $user->name }}</a><p class="mt-1 text-[11px] text-slate-500">{{ $user->email }}</p></td>
                                <td class="px-5 py-4 text-slate-600">{{ $user->profile?->phone ?? '—' }}</td>
                                <td class="max-w-sm px-5 py-4">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach ($user->platformRoleAssignments as $assignment)
                                            <span class="rounded-full bg-blue-50 px-2 py-1 text-[10px] font-semibold text-blue-800">{{ $assignment->role->name }}</span>
                                        @endforeach
                                        @foreach ($user->institutionRoleAssignments as $assignment)
                                            <span class="rounded-full bg-violet-50 px-2 py-1 text-[10px] font-semibold text-violet-800">{{ $assignment->role->name }} · {{ $assignment->institution?->name }}</span>
                                        @endforeach
                                        @if ($user->platformRoleAssignments->isEmpty() && $user->institutionRoleAssignments->isEmpty())
                                            <span class="text-[11px] text-slate-400">No active role assignment</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-4"><span @class(['rounded-full px-2.5 py-1 text-[10px] font-bold capitalize', 'bg-emerald-50 text-emerald-700' => $user->account_status === 'active', 'bg-amber-50 text-amber-800' => $user->account_status === 'pending', 'bg-red-50 text-red-700' => in_array($user->account_status, ['suspended', 'deactivated'], true), 'bg-slate-100 text-slate-600' => ! in_array($user->account_status, ['active', 'pending', 'suspended', 'deactivated'], true)])>{{ str_replace('_', ' ', $user->account_status) }}</span></td>
                                <td class="px-5 py-4 text-slate-500">{{ $user->created_at?->format('M j, Y') ?? '—' }}</td>
                                <td class="px-5 py-4 text-right"><a href="{{ route('super-admin.users.show', $user) }}" class="font-semibold text-blue-800 hover:underline">View</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-12 text-center text-sm text-slate-500">No user accounts match these filters.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 px-5 py-4">{{ $users->links() }}</div>
        </section>
    </section>
@endsection
