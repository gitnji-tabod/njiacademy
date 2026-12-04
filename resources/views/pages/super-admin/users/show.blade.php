@extends('layouts.super-admin')

@section('super-admin-content')
    <section class="space-y-6">
        <div>
            <a href="{{ route('super-admin.users.index') }}" class="text-xs font-semibold text-slate-500 hover:text-blue-700">← All users</a>
            <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
                <div><p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-700">User profile</p><h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $user->name }}</h1><p class="mt-2 text-sm text-slate-500">{{ $user->email }}</p></div>
                <span @class(['rounded-full px-3 py-1.5 text-xs font-bold capitalize', 'bg-emerald-50 text-emerald-700' => $user->account_status === 'active', 'bg-amber-50 text-amber-800' => $user->account_status === 'pending', 'bg-red-50 text-red-700' => in_array($user->account_status, ['suspended', 'deactivated'], true), 'bg-slate-100 text-slate-600' => ! in_array($user->account_status, ['active', 'pending', 'suspended', 'deactivated'], true)])>{{ str_replace('_', ' ', $user->account_status) }}</span>
            </div>
        </div>

        <div class="grid gap-5 xl:grid-cols-[0.8fr_1.2fr]">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-bold text-slate-900">Personal information</h2>
                <dl class="mt-4 space-y-4 text-xs">
                    <div><dt class="text-slate-500">Email</dt><dd class="mt-1 font-semibold text-slate-800">{{ $user->email }}</dd></div>
                    <div><dt class="text-slate-500">Phone</dt><dd class="mt-1 font-semibold text-slate-800">{{ $user->profile?->phone ?? 'Not provided' }}</dd></div>
                    <div><dt class="text-slate-500">Registered</dt><dd class="mt-1 font-semibold text-slate-800">{{ $user->created_at?->format('F j, Y · g:i A') ?? 'Unavailable' }}</dd></div>
                    <div><dt class="text-slate-500">Activated</dt><dd class="mt-1 font-semibold text-slate-800">{{ $user->activated_at?->format('F j, Y') ?? 'Not recorded' }}</dd></div>
                    @if ($user->suspended_at)
                        <div><dt class="text-slate-500">Suspended</dt><dd class="mt-1 font-semibold text-red-700">{{ $user->suspended_at->format('F j, Y') }}</dd></div>
                    @endif
                </dl>
                <p class="mt-5 rounded-xl bg-amber-50 p-3 text-[11px] leading-5 text-amber-900">Account edits and activation controls are not available until a dedicated platform account-management workflow is implemented.</p>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-bold text-slate-900">Platform role assignments</h2>
                <div class="mt-4 space-y-2">
                    @forelse ($user->platformRoleAssignments as $assignment)
                        <article class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 p-3">
                            <div><p class="text-xs font-semibold text-slate-800">{{ $assignment->role?->name ?? 'Unknown role' }}</p><p class="mt-1 text-[10px] text-slate-500">{{ $assignment->role?->key }} · Platform scope</p></div>
                            <span class="text-[10px] font-semibold text-slate-500">Current assignment</span>
                        </article>
                    @empty
                        <p class="rounded-xl bg-slate-50 p-4 text-xs text-slate-500">No platform roles assigned.</p>
                    @endforelse
                </div>

                <h2 class="mt-6 border-t border-slate-100 pt-5 text-sm font-bold text-slate-900">Institution memberships and roles</h2>
                <div class="mt-4 space-y-2">
                    @forelse ($user->institutionMemberships as $membership)
                        <article class="rounded-xl border border-slate-100 p-3">
                            <div class="flex items-center justify-between gap-3"><p class="text-xs font-semibold text-slate-800">{{ $membership->institution?->name ?? 'Institution unavailable' }}</p><span class="text-[10px] font-semibold capitalize text-slate-500">{{ $membership->status }}</span></div>
                            <div class="mt-2 flex flex-wrap gap-1">
                                @foreach ($user->institutionRoleAssignments->where('institution_id', $membership->institution_id) as $assignment)
                                    <span class="rounded-full bg-violet-50 px-2 py-1 text-[10px] font-semibold text-violet-800">{{ $assignment->role?->name ?? 'Unknown role' }}</span>
                                @endforeach
                                @if ($user->institutionRoleAssignments->where('institution_id', $membership->institution_id)->isEmpty())
                                    <span class="text-[10px] text-slate-400">No role assignment</span>
                                @endif
                            </div>
                        </article>
                    @empty
                        <p class="rounded-xl bg-slate-50 p-4 text-xs text-slate-500">No institution memberships.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="grid gap-5 xl:grid-cols-3">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-bold text-slate-900">Learning profiles</h2>
                <div class="mt-4 space-y-3 text-xs">
                    <p class="flex justify-between gap-3"><span class="text-slate-500">Student profile</span><span class="font-semibold text-slate-800">{{ $user->studentProfile ? 'Present' : 'Not set up' }}</span></p>
                    @if ($user->studentProfile)
                        <p class="flex justify-between gap-3"><span class="text-slate-500">Education level</span><span class="font-semibold text-slate-800">{{ $user->studentProfile->education_level ?? 'Not provided' }}</span></p>
                    @endif
                    <p class="flex justify-between gap-3"><span class="text-slate-500">Tutor profile</span><span class="font-semibold text-slate-800">{{ $user->tutorProfile ? 'Present' : 'Not set up' }}</span></p>
                    @if ($user->tutorProfile)
                        <p class="text-slate-600">{{ $user->tutorProfile->headline ?? 'No professional headline' }}</p>
                        <p class="text-slate-500">{{ $user->tutorProfile->is_available ? 'Available' : 'Unavailable' }} · {{ $user->tutorProfile->verified_at ? 'Verified' : 'Not verified' }}</p>
                    @endif
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-bold text-slate-900">Recent orders</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($user->orders as $order)
                        <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                            <div><p class="text-xs font-semibold text-slate-800">{{ $order->reference }}</p><p class="mt-1 text-[10px] text-slate-500">{{ $order->created_at?->format('M j, Y') }}</p></div>
                            <div class="text-right"><p class="text-xs font-bold text-slate-800">{{ number_format($order->total_amount) }} {{ $order->currency }}</p><p class="mt-1 text-[10px] capitalize text-slate-500">{{ $order->status }}</p></div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">No orders recorded for this account.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-bold text-slate-900">Recent account activity</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($activity as $event)
                        <div class="border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                            <p class="text-xs font-semibold text-slate-800">{{ str_replace('.', ' · ', $event->event_key) }}</p>
                            <p class="mt-1 text-[10px] text-slate-500">{{ $event->occurred_at?->format('M j, Y · g:i A') }} · {{ $event->actor?->name ?? 'System' }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">No audit activity is recorded for this account.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </section>
@endsection
