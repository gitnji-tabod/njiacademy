@extends('layouts.super-admin')

@section('super-admin-content')
    <section class="space-y-6">
        <div>
            <a href="{{ route('super-admin.institutions.index') }}" class="text-xs font-semibold text-slate-500 hover:text-blue-700">← All institutions</a>
            <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
                <div><p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-700">Institution profile</p><h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $institution->name }}</h1><p class="mt-2 text-sm text-slate-500">{{ $institution->legal_name ?: 'Legal name not provided' }} · {{ $institution->registration_number ?: 'No registration number' }}</p></div>
                <span @class(['rounded-full px-3 py-1.5 text-xs font-bold capitalize', 'bg-emerald-50 text-emerald-700' => $institution->status === 'active', 'bg-amber-50 text-amber-800' => $institution->status === 'pending', 'bg-red-50 text-red-700' => $institution->status === 'suspended', 'bg-slate-100 text-slate-600' => ! in_array($institution->status, ['active', 'pending', 'suspended'], true)])>{{ $institution->status }}</span>
            </div>
        </div>

        <div class="grid gap-5 lg:grid-cols-3">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
                <h2 class="text-sm font-bold text-slate-900">Institution details</h2>
                <dl class="mt-4 grid gap-4 text-xs sm:grid-cols-2">
                    <div><dt class="text-slate-500">Contact email</dt><dd class="mt-1 font-semibold text-slate-800">{{ $institution->contact_email ?: 'Not provided' }}</dd></div>
                    <div><dt class="text-slate-500">Contact phone</dt><dd class="mt-1 font-semibold text-slate-800">{{ $institution->contact_phone ?: 'Not provided' }}</dd></div>
                    <div><dt class="text-slate-500">Website</dt><dd class="mt-1 font-semibold text-slate-800">{{ $institution->website ?: 'Not provided' }}</dd></div>
                    <div><dt class="text-slate-500">Country</dt><dd class="mt-1 font-semibold text-slate-800">{{ $institution->country_code ?: 'Not provided' }}</dd></div>
                    <div><dt class="text-slate-500">Created by</dt><dd class="mt-1 font-semibold text-slate-800">{{ $institution->creator?->name ?? 'Unknown' }}{{ $institution->creator?->email ? ' · '.$institution->creator->email : '' }}</dd></div>
                    <div><dt class="text-slate-500">Approved by</dt><dd class="mt-1 font-semibold text-slate-800">{{ $institution->approver?->name ?? 'Not recorded' }}{{ $institution->approved_at ? ' · '.$institution->approved_at->format('M j, Y') : '' }}</dd></div>
                </dl>
            </section>
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-bold text-slate-900">Current licence</h2>
                @if ($institution->activeLicence)
                    <p class="mt-4 font-mono text-xs font-semibold text-slate-800">{{ $institution->activeLicence->licence_key }}</p>
                    <div class="mt-4 space-y-3 text-xs">
                        <p class="flex justify-between gap-3"><span class="text-slate-500">Seats</span><span class="font-semibold text-slate-800">{{ number_format($institution->activeLicence->seat_limit) }}</span></p>
                        <p class="flex justify-between gap-3"><span class="text-slate-500">Starts</span><span class="font-semibold text-slate-800">{{ $institution->activeLicence->starts_on?->format('M j, Y') ?? 'No start date' }}</span></p>
                        <p class="flex justify-between gap-3"><span class="text-slate-500">Expires</span><span class="font-semibold text-slate-800">{{ $institution->activeLicence->ends_on?->format('M j, Y') ?? 'No expiry date' }}</span></p>
                    </div>
                @else
                    <p class="mt-4 rounded-xl bg-amber-50 p-3 text-xs leading-5 text-amber-900">No active licence is currently in force.</p>
                @endif
                <p class="mt-4 text-[10px] leading-5 text-slate-500">Licence changes are not available here because no audited Super Admin licence-management workflow exists.</p>
            </section>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4"><h2 class="text-sm font-bold text-slate-900">Licence history</h2><p class="mt-1 text-xs text-slate-500">Most recent records, read-only</p></div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[620px] text-left text-xs">
                    <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Licence</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Validity</th><th class="px-5 py-3">Seats</th><th class="px-5 py-3">Created by</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($licences as $licence)
                            <tr><td class="px-5 py-4 font-mono font-semibold text-slate-800">{{ $licence->licence_key }}</td><td class="px-5 py-4 capitalize text-slate-600">{{ $licence->status }}</td><td class="px-5 py-4 text-slate-600">{{ $licence->starts_on?->format('M j, Y') ?? '—' }} – {{ $licence->ends_on?->format('M j, Y') ?? 'No expiry' }}</td><td class="px-5 py-4 text-slate-600">{{ number_format($licence->seat_limit) }}</td><td class="px-5 py-4 text-slate-600">{{ $licence->creator?->name ?? 'Unknown' }}</td></tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">No licence records found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4"><h2 class="text-sm font-bold text-slate-900">Course offerings</h2><p class="mt-1 text-xs text-slate-500">Institution-owned courses and the current academic delivery status</p></div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-left text-xs">
                    <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Offering</th><th class="px-5 py-3">Course</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Learners</th><th class="px-5 py-3">Tutors</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($courseOfferings as $offering)
                            <tr><td class="px-5 py-4 font-semibold text-slate-800">{{ $offering->offering_code }}</td><td class="px-5 py-4">{{ $offering->course?->name ?? 'Course unavailable' }}<p class="mt-1 text-[10px] text-slate-500">{{ $offering->course?->code }}</p></td><td class="px-5 py-4 capitalize text-slate-600">{{ $offering->status }}</td><td class="px-5 py-4 text-slate-600">{{ number_format($offering->active_enrolments_count) }}</td><td class="px-5 py-4 text-slate-600">{{ number_format($offering->tutor_assignments_count) }}</td></tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">No course offerings configured.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 px-5 py-4">{{ $courseOfferings->links() }}</div>
        </section>

        <div class="grid gap-5 xl:grid-cols-2">
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4"><h2 class="text-sm font-bold text-slate-900">Institution members</h2><p class="mt-1 text-xs text-slate-500">Membership state and account status</p></div>
                <div class="divide-y divide-slate-100">
                    @forelse ($memberships as $membership)
                        <div class="flex items-center justify-between gap-3 px-5 py-3">
                            <div class="min-w-0"><p class="truncate text-xs font-semibold text-slate-800">{{ $membership->user?->name ?? 'User unavailable' }}</p><p class="mt-1 truncate text-[10px] text-slate-500">{{ $membership->user?->email }}</p></div>
                            <div class="shrink-0 text-right"><p class="text-[10px] font-semibold capitalize text-slate-700">{{ $membership->status }}</p><p class="mt-1 text-[10px] capitalize text-slate-500">{{ $membership->user?->account_status }}</p></div>
                        </div>
                    @empty
                        <p class="px-5 py-8 text-center text-xs text-slate-500">No members found.</p>
                    @endforelse
                </div>
                <div class="border-t border-slate-100 px-5 py-4">{{ $memberships->links() }}</div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-bold text-slate-900">Recent enrolments</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($enrolments as $enrolment)
                        <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                            <div><p class="text-xs font-semibold text-slate-800">{{ $enrolment->student?->name ?? 'Student unavailable' }}</p><p class="mt-1 text-[10px] text-slate-500">{{ $enrolment->programme?->name ?? 'Programme not set' }} · {{ $enrolment->level?->name ?? 'Level not set' }}</p></div>
                            <span class="text-[10px] font-semibold capitalize text-slate-600">{{ $enrolment->status }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">No enrolments found.</p>
                    @endforelse
                </div>
                <h2 class="mt-6 border-t border-slate-100 pt-5 text-sm font-bold text-slate-900">Partnership programmes</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($partnerships as $partnership)
                        <div class="flex items-center justify-between gap-3"><div><p class="text-xs font-semibold text-slate-800">{{ $partnership->name }}</p><p class="mt-1 text-[10px] text-slate-500">{{ number_format($partnership->programmes_count) }} programmes</p></div><span class="text-[10px] font-semibold capitalize text-slate-600">{{ $partnership->status }}</span></div>
                    @empty
                        <p class="text-xs text-slate-500">No partnership programmes found.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-sm font-bold text-slate-900">Institution audit activity</h2>
            <div class="mt-4 grid gap-3 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($activity as $event)
                    <article class="rounded-xl bg-slate-50 p-3"><p class="text-xs font-semibold text-slate-800">{{ str_replace('.', ' · ', $event->event_key) }}</p><p class="mt-1 text-[10px] text-slate-500">{{ $event->occurred_at?->format('M j, Y · g:i A') }} · {{ $event->actor?->name ?? 'System' }}</p></article>
                @empty
                    <p class="text-xs text-slate-500">No audit activity is recorded for this institution.</p>
                @endforelse
            </div>
        </section>
    </section>
@endsection
