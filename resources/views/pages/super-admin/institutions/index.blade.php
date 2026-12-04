@extends('layouts.super-admin')

@section('super-admin-content')
    <section class="space-y-6">
        <div>
            <a href="{{ route('super-admin.dashboard') }}" class="text-xs font-semibold text-slate-500 hover:text-blue-700">Platform overview</a>
            <p class="mt-4 text-xs font-bold uppercase tracking-[0.16em] text-blue-700">Institution management</p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Institutions</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Review institution status, current licence coverage, active memberships, and learning activity.</p>
        </div>

        <form method="GET" action="{{ route('super-admin.institutions.index') }}" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-2 xl:grid-cols-4">
            <label class="text-xs font-semibold text-slate-600 xl:col-span-2">Search
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100" placeholder="Institution, registration number, or email" class="mt-1.5 min-h-10 w-full rounded-xl border-slate-200 text-xs focus:border-blue-400 focus:ring-blue-100">
            </label>
            <label class="text-xs font-semibold text-slate-600">Institution status
                <select name="status" class="mt-1.5 min-h-10 w-full rounded-xl border-slate-200 text-xs focus:border-blue-400 focus:ring-blue-100">
                    <option value="">All statuses</option>
                    @foreach (['pending', 'active', 'suspended', 'inactive'] as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </label>
            <label class="text-xs font-semibold text-slate-600">Licence status
                <select name="licence" class="mt-1.5 min-h-10 w-full rounded-xl border-slate-200 text-xs focus:border-blue-400 focus:ring-blue-100">
                    <option value="">Any licence</option>
                    @foreach (['active' => 'Current active', 'expired' => 'Expired', 'pending' => 'Pending', 'none' => 'No licence'] as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['licence'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <div class="flex items-end gap-2 sm:col-span-2 xl:col-span-4">
                <button class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl bg-blue-800 px-4 text-xs font-bold text-white hover:bg-blue-900"><i data-lucide="search" class="h-4 w-4"></i>Apply filters</button>
                <a href="{{ route('super-admin.institutions.index') }}" class="inline-flex min-h-10 items-center justify-center rounded-xl border border-slate-200 px-3 text-xs font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
                <span class="ml-auto text-xs text-slate-500">{{ number_format($institutions->total()) }} institutions</span>
            </div>
        </form>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left text-xs">
                    <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wide text-slate-500">
                        <tr><th class="px-5 py-3">Institution</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Licence</th><th class="px-5 py-3">Members</th><th class="px-5 py-3">Courses</th><th class="px-5 py-3">Active learners</th><th class="px-5 py-3"><span class="sr-only">Details</span></th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($institutions as $institution)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4"><a href="{{ route('super-admin.institutions.show', $institution) }}" class="font-semibold text-slate-900 hover:text-blue-800">{{ $institution->name }}</a><p class="mt-1 text-[10px] text-slate-500">{{ $institution->registration_number ?: $institution->contact_email }}</p></td>
                                <td class="px-5 py-4"><span @class(['rounded-full px-2.5 py-1 text-[10px] font-bold capitalize', 'bg-emerald-50 text-emerald-700' => $institution->status === 'active', 'bg-amber-50 text-amber-800' => $institution->status === 'pending', 'bg-red-50 text-red-700' => $institution->status === 'suspended', 'bg-slate-100 text-slate-600' => ! in_array($institution->status, ['active', 'pending', 'suspended'], true)])>{{ $institution->status }}</span></td>
                                <td class="px-5 py-4">
                                    @if ($institution->activeLicence)
                                        <p class="font-semibold text-emerald-700">Current</p><p class="mt-1 text-[10px] text-slate-500">{{ number_format($institution->activeLicence->seat_limit) }} seats</p>
                                    @else
                                        <span class="text-slate-500">No current active licence</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 font-semibold text-slate-700">{{ number_format($institution->active_members_count) }}</td>
                                <td class="px-5 py-4 font-semibold text-slate-700">{{ number_format($institution->courses_count) }}</td>
                                <td class="px-5 py-4 font-semibold text-slate-700">{{ number_format($institution->active_enrolments_count) }}</td>
                                <td class="px-5 py-4 text-right"><a href="{{ route('super-admin.institutions.show', $institution) }}" class="font-semibold text-blue-800 hover:underline">Details</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-5 py-12 text-center text-sm text-slate-500">No institutions match these filters.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 px-5 py-4">{{ $institutions->links() }}</div>
        </section>
    </section>
@endsection
