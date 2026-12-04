<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-700">HND exam preparation</p>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Explore the catalogue</h1>
        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Browse published preparation courses. Viewing a course does not enrol you or start a payment.</p>
    </div>
    <span class="inline-flex items-center gap-2 self-start rounded-full border border-slate-200 bg-white px-3 py-2 text-[11px] font-semibold text-slate-600 sm:self-auto">
        <i data-lucide="badge-info" class="h-4 w-4 text-blue-700"></i>Course access is shown separately
    </span>
</div>

<form action="{{ route('student.screen', ['screen' => 'catalogue']) }}" method="GET" class="mt-7 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_190px_190px_150px_auto]">
    <label class="relative">
        <span class="sr-only">Search courses</span>
        <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
        <input name="search" value="{{ request('search') }}" type="search" placeholder="Search by course name or code" class="min-h-11 w-full rounded-xl border border-slate-200 bg-slate-50 pl-9 pr-3 text-xs outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100">
    </label>
    <label>
        <span class="sr-only">Filter by HND specialty</span>
        <select name="specialty" class="min-h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs text-slate-700 outline-none focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100">
            <option value="">All specialties</option>
            @foreach ($specialties as $specialty)
                <option value="{{ $specialty->id }}" @selected((string) request('specialty') === (string) $specialty->id)>{{ $specialty->name }}</option>
            @endforeach
        </select>
    </label>
    <label>
        <span class="sr-only">Filter by HND level</span>
        <select name="level" class="min-h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs text-slate-700 outline-none focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100">
            <option value="">All levels</option>
            @foreach ($levels as $level)
                <option value="{{ $level->id }}" @selected((string) request('level') === (string) $level->id)>{{ $level->name }}</option>
            @endforeach
        </select>
    </label>
    <label>
        <span class="sr-only">Filter by department</span>
        <select name="department" class="min-h-11 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs text-slate-700 outline-none focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100">
            <option value="">All departments</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}" @selected((string) request('department') === (string) $department->id)>{{ $department->name }}</option>
            @endforeach
        </select>
    </label>
    <button type="submit" class="min-h-11 rounded-xl bg-blue-700 px-5 text-xs font-bold text-white transition hover:bg-blue-800">Apply filters</button>
</form>

<div class="mt-6 flex items-center justify-between">
    <h2 class="text-sm font-bold text-slate-900">Published courses</h2>
    <span class="text-xs text-slate-500">{{ $catalogueCourses->count() }} found</span>
</div>

@if ($catalogueCourses->isNotEmpty())
    <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($catalogueCourses as $course)
            @php($isEnrolled = $courses->contains(fn ($ownedCourse) => $ownedCourse->is($course)))
            @php($courseCard = $courseCards->first(fn ($card) => $card['course']->is($course)))
            @include('pages.student.partials.course-card', [
                'course' => $course,
                'isEnrolled' => $isEnrolled,
                'lessonCount' => $courseCard['total_lessons'] ?? (int) ($catalogueLessonCounts[$course->id] ?? 0),
                'progressPercent' => $courseCard['progress_percent'] ?? 0,
            ])
        @endforeach
    </div>
@else
    <div class="mt-4">
        @include('pages.student.partials.empty-state', [
            'icon' => 'search-x',
            'title' => request()->filled('search') || request()->filled('department') || request()->filled('specialty') || request()->filled('level') ? 'No matching courses found' : 'The course catalogue is being prepared',
            'description' => request()->filled('search') || request()->filled('department') || request()->filled('specialty') || request()->filled('level')
                ? 'Try another search phrase or clear your filters. Only published courses are shown.'
                : 'Published HND preparation courses will appear here when the catalogue is ready. This portal does not use sample courses as real offerings.',
            'actionLabel' => request()->filled('search') || request()->filled('department') || request()->filled('specialty') || request()->filled('level') ? 'View all courses' : null,
            'actionUrl' => request()->filled('search') || request()->filled('department') || request()->filled('specialty') || request()->filled('level') ? route('student.screen', ['screen' => 'catalogue']) : null,
        ])
    </div>
@endif
