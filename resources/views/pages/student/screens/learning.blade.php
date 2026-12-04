<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-700">Your study space</p>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">My learning</h1>
        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Courses available through your active preparation access.</p>
    </div>
    <a href="{{ route('student.screen', ['screen' => 'catalogue']) }}" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 text-xs font-bold text-white transition hover:bg-blue-800">
        <i data-lucide="plus" class="h-4 w-4"></i>Explore courses
    </a>
</div>

<div class="mt-7 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-4">
    <div class="flex items-center gap-2 text-xs font-semibold text-slate-600">
        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-700"><i data-lucide="book-open-check" class="h-4 w-4"></i></span>
        {{ $courses->count() }} {{ str('course')->plural($courses->count()) }} with active access
    </div>
    <label class="relative block w-full sm:max-w-xs">
        <span class="sr-only">Search my courses</span>
        <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
        <input type="search" data-course-search placeholder="Search my courses" class="min-h-10 w-full rounded-xl border border-slate-200 bg-slate-50 pl-9 pr-3 text-xs outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100">
    </label>
</div>

@if ($courseCards->isNotEmpty())
    <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($courseCards as $courseCard)
            @include('pages.student.partials.course-card', [
                'course' => $courseCard['course'],
                'isEnrolled' => true,
                'lessonCount' => $courseCard['total_lessons'],
                'progressPercent' => $courseCard['progress_percent'],
            ])
        @endforeach
    </div>
    <p data-course-empty-filter class="mt-5 hidden rounded-xl bg-slate-100 p-4 text-center text-sm text-slate-500">No courses match your search.</p>
@else
    <div class="mt-5">
        @include('pages.student.partials.empty-state', [
            'icon' => 'book-open-check',
            'title' => 'No courses with active access yet',
            'description' => 'When you have an active preparation package or course entitlement, it will appear here. You can still explore courses available in the catalogue.',
            'actionLabel' => 'Browse the catalogue',
            'actionUrl' => route('student.screen', ['screen' => 'catalogue']),
        ])
    </div>
@endif
