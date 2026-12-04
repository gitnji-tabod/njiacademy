@extends('layouts.super-admin')

@section('super-admin-content')
    <section class="space-y-6">
        <div>
            <a href="{{ route('super-admin.dashboard') }}" class="text-xs font-semibold text-slate-500 hover:text-blue-700">Platform overview</a>
            <p class="mt-4 text-xs font-bold uppercase tracking-[0.16em] text-blue-700">Institution management</p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Institution applications</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Review submitted applications and inspect the applicant’s institutional information before approval.</p>
        </div>

        <form method="GET" action="{{ route('super-admin.applications.index') }}" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-[1fr_16rem_auto]">
            <label class="text-xs font-semibold text-slate-600">Search
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100" placeholder="Institution, contact email, or applicant" class="mt-1.5 min-h-10 w-full rounded-xl border-slate-200 text-xs focus:border-blue-400 focus:ring-blue-100">
            </label>
            <label class="text-xs font-semibold text-slate-600">Application status
                <select name="status" class="mt-1.5 min-h-10 w-full rounded-xl border-slate-200 text-xs focus:border-blue-400 focus:ring-blue-100">
                    <option value="">All statuses</option>
                    @foreach (['draft', 'submitted', 'approved', 'rejected', 'information_requested'] as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                    @endforeach
                </select>
            </label>
            <div class="flex items-end gap-2">
                <button class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl bg-blue-800 px-4 text-xs font-bold text-white hover:bg-blue-900"><i data-lucide="search" class="h-4 w-4"></i>Filter</button>
                <a href="{{ route('super-admin.applications.index') }}" class="inline-flex min-h-10 items-center justify-center rounded-xl border border-slate-200 px-3 text-xs font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
            </div>
        </form>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[780px] text-left text-xs">
                    <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Institution</th><th class="px-5 py-3">Applicant</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Submitted</th><th class="px-5 py-3">Reviewed by</th><th class="px-5 py-3"><span class="sr-only">Details</span></th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($applications as $application)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4"><a href="{{ route('super-admin.applications.show', $application) }}" class="font-semibold text-slate-900 hover:text-blue-800">{{ $application->institution_name }}</a><p class="mt-1 text-[10px] text-slate-500">{{ $application->contact_email }}</p></td>
                                <td class="px-5 py-4"><p class="font-semibold text-slate-800">{{ $application->applicant?->name ?? 'Applicant unavailable' }}</p><p class="mt-1 text-[10px] text-slate-500">{{ $application->applicant?->email }}</p></td>
                                <td class="px-5 py-4"><span @class(['rounded-full px-2.5 py-1 text-[10px] font-bold capitalize', 'bg-amber-50 text-amber-800' => $application->status === 'submitted', 'bg-emerald-50 text-emerald-700' => $application->status === 'approved', 'bg-red-50 text-red-700' => $application->status === 'rejected', 'bg-blue-50 text-blue-800' => $application->status === 'information_requested', 'bg-slate-100 text-slate-600' => $application->status === 'draft'])>{{ str_replace('_', ' ', $application->status) }}</span></td>
                                <td class="px-5 py-4 text-slate-600">{{ $application->submitted_at?->format('M j, Y · g:i A') ?? 'Not submitted' }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $application->reviewer?->name ?? '—' }}</td>
                                <td class="px-5 py-4 text-right"><a href="{{ route('super-admin.applications.show', $application) }}" class="font-semibold text-blue-800 hover:underline">Review</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-12 text-center text-sm text-slate-500">No institution applications match these filters.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 px-5 py-4">{{ $applications->links() }}</div>
        </section>
    </section>
@endsection
