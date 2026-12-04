@extends('layouts.super-admin')

@section('super-admin-content')
    <section class="space-y-6">
        <div>
            <a href="{{ route('super-admin.applications.index') }}" class="text-xs font-semibold text-slate-500 hover:text-blue-700">← All applications</a>
            <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
                <div><p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-700">Application review</p><h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $application->institution_name }}</h1><p class="mt-2 text-sm text-slate-500">Submitted {{ $application->submitted_at?->format('F j, Y · g:i A') ?? 'date unavailable' }}</p></div>
                <span @class(['rounded-full px-3 py-1.5 text-xs font-bold capitalize', 'bg-amber-50 text-amber-800' => $application->status === 'submitted', 'bg-emerald-50 text-emerald-700' => $application->status === 'approved', 'bg-red-50 text-red-700' => $application->status === 'rejected', 'bg-blue-50 text-blue-800' => $application->status === 'information_requested', 'bg-slate-100 text-slate-600' => $application->status === 'draft'])>{{ str_replace('_', ' ', $application->status) }}</span>
            </div>
        </div>

        <div class="grid gap-5 xl:grid-cols-[1fr_20rem]">
            <div class="space-y-5">
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-sm font-bold text-slate-900">Institution information</h2>
                    <dl class="mt-4 grid gap-4 text-xs sm:grid-cols-2">
                        <div><dt class="text-slate-500">Legal name</dt><dd class="mt-1 font-semibold text-slate-800">{{ $application->legal_name ?: 'Not provided' }}</dd></div>
                        <div><dt class="text-slate-500">Registration number</dt><dd class="mt-1 font-semibold text-slate-800">{{ $application->registration_number ?: 'Not provided' }}</dd></div>
                        <div><dt class="text-slate-500">Contact email</dt><dd class="mt-1 font-semibold text-slate-800">{{ $application->contact_email }}</dd></div>
                        <div><dt class="text-slate-500">Contact phone</dt><dd class="mt-1 font-semibold text-slate-800">{{ $application->contact_phone ?: 'Not provided' }}</dd></div>
                        <div class="sm:col-span-2"><dt class="text-slate-500">Website</dt><dd class="mt-1 font-semibold text-slate-800">{{ $application->website ?: 'Not provided' }}</dd></div>
                    </dl>
                </section>

                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-sm font-bold text-slate-900">Application notes</h2>
                    <p class="mt-3 whitespace-pre-line text-xs leading-6 text-slate-600">{{ $application->application_notes ?: 'No notes were provided.' }}</p>
                </section>

                @if ($application->review_notes)
                    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <h2 class="text-sm font-bold text-slate-900">Review notes</h2>
                        <p class="mt-3 whitespace-pre-line text-xs leading-6 text-slate-600">{{ $application->review_notes }}</p>
                        <p class="mt-3 text-[10px] text-slate-500">{{ $application->reviewer?->name ?? 'Reviewer unavailable' }} · {{ $application->reviewed_at?->format('M j, Y · g:i A') }}</p>
                    </section>
                @endif
            </div>

            <aside class="space-y-5">
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-sm font-bold text-slate-900">Applicant</h2>
                    <p class="mt-4 text-xs font-semibold text-slate-800">{{ $application->applicant?->name ?? 'Applicant unavailable' }}</p>
                    <p class="mt-1 break-all text-xs text-slate-500">{{ $application->applicant?->email }}</p>
                    @if ($application->institution)
                        <a href="{{ route('super-admin.institutions.show', $application->institution) }}" class="mt-4 inline-flex text-xs font-bold text-blue-800 hover:underline">View institution record</a>
                    @endif
                </section>

                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-sm font-bold text-slate-900">Review action</h2>
                    @if ($application->status === 'submitted' && ! $application->institution_id)
                        <p class="mt-3 text-xs leading-5 text-slate-500">Approval creates the institution, grants the applicant institution administrator access, and records the decision in the audit log.</p>
                        <form method="POST" action="{{ route('super-admin.applications.approve', $application) }}" class="mt-4" onsubmit="return confirm('Approve this application and create the institution?')">
                            @csrf
                            <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-emerald-700 px-4 text-xs font-bold text-white transition hover:bg-emerald-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700"><i data-lucide="check" class="h-4 w-4"></i>Approve application</button>
                        </form>
                    @elseif ($application->status === 'approved' && $application->institution)
                        <p class="mt-3 text-xs leading-5 text-emerald-800">Approved by {{ $application->reviewer?->name ?? 'a platform reviewer' }}. The institution record is available above.</p>
                    @else
                        <p class="mt-3 text-xs leading-5 text-slate-500">No approval action is available for this application state.</p>
                    @endif
                    <p class="mt-4 border-t border-slate-100 pt-3 text-[10px] leading-5 text-slate-500">Reject and request-information actions are not enabled because no corresponding transactional review workflow is available.</p>
                </section>

                <section class="rounded-2xl border border-blue-100 bg-blue-50 p-5">
                    <h2 class="text-xs font-bold text-blue-950">Supporting documents</h2>
                    <p class="mt-2 text-[11px] leading-5 text-blue-900/75">This application record has no supporting-document field or attachment relationship, so no documents are available to preview.</p>
                </section>
            </aside>
        </div>
    </section>
@endsection
