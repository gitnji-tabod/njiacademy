<div>
    <p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-700">Practice with purpose</p>
    <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Mock examination centre</h1>
    <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Timed mock examinations will appear here when an exam has been configured for an accessible course.</p>
</div>

<div class="mt-7 rounded-2xl border border-amber-200 bg-amber-50 p-4 sm:p-5">
    <div class="flex items-start gap-3">
        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white text-amber-700"><i data-lucide="info" class="h-5 w-5"></i></span>
        <div>
            <h2 class="text-xs font-bold text-amber-950">No saved mock examinations are available yet</h2>
            <p class="mt-1 text-xs leading-5 text-amber-900/80">Mock exams are not yet represented in the current platform data. The example below is a local interface preview, not an available or official exam.</p>
        </div>
    </div>
</div>

<section class="mt-5 flex flex-col gap-5 rounded-2xl border border-slate-200 bg-white p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
    <div class="flex gap-4">
        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-blue-700"><i data-lucide="timer" class="h-6 w-6"></i></span>
        <div>
            <span class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Sample interface only</span>
            <h2 class="mt-1 text-sm font-bold text-slate-900">Timed practice walkthrough</h2>
            <p class="mt-1 text-xs text-slate-500">5 sample questions · 5 minutes · result stays in this browser</p>
        </div>
    </div>
    <a href="{{ route('student.screen', ['screen' => 'exam']) }}" class="inline-flex min-h-11 items-center justify-center gap-2 self-start rounded-xl border border-blue-200 bg-blue-50 px-4 text-xs font-bold text-blue-800 transition hover:bg-blue-100 sm:self-auto">Try the local preview<i data-lucide="arrow-right" class="h-4 w-4"></i></a>
</section>

<div class="mt-5 text-right">
    <a href="{{ route('student.screen', ['screen' => 'results']) }}" class="inline-flex min-h-10 items-center gap-2 text-xs font-bold text-blue-700 hover:text-blue-900">View recorded assessment results<i data-lucide="arrow-up-right" class="h-4 w-4"></i></a>
</div>

<div class="mt-6">
    @include('pages.student.partials.empty-state', [
        'icon' => 'clipboard-check',
        'title' => 'Your exam list will appear here',
        'description' => 'When mock examinations are connected to your accessible courses, this space can show question count, duration, attempt status, and a secure start action.',
    ])
</div>
