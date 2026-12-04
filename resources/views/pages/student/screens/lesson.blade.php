@if ($selectedLesson === null)
    @include('pages.student.partials.empty-state', [
        'icon' => 'notebook-tabs',
        'title' => 'Open a lesson from your course',
        'description' => 'Choose a course with active access, then select a published lesson from its curriculum.',
        'actionLabel' => 'Go to my learning',
        'actionUrl' => route('student.screen', ['screen' => 'learning']),
    ])
@else
    @php($course = $selectedLesson->courseModule->course)
    <a href="{{ route('student.screen', ['screen' => 'course', 'course' => $course->slug]) }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-blue-700"><i data-lucide="arrow-left" class="h-4 w-4"></i>{{ $course->name }}</a>
    <div class="mt-5 grid gap-5 xl:grid-cols-[minmax(0,1fr)_18rem]">
        <article class="min-w-0 rounded-2xl border border-slate-200 bg-white p-5 sm:p-8">
            <div class="flex flex-wrap items-center gap-2 text-[10px] font-semibold text-slate-500">
                <span>{{ $selectedLesson->courseModule->title }}</span><i data-lucide="chevron-right" class="h-3 w-3"></i><span>{{ $selectedLesson->code }}</span>
            </div>
            <h1 class="mt-4 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $selectedLesson->title }}</h1>
            @if ($selectedLesson->summary)
                <p class="mt-3 text-sm leading-6 text-slate-500">{{ $selectedLesson->summary }}</p>
            @endif

            @if ($selectedLesson->versions->isNotEmpty())
                <div class="mt-8 whitespace-pre-line text-sm leading-7 text-slate-700">{{ $selectedLesson->versions->first()->body }}</div>
            @else
                <div class="mt-8 rounded-xl bg-slate-50 p-5">
                    <p class="text-sm font-bold text-slate-800">Lesson notes are being prepared</p>
                    <p class="mt-2 text-xs leading-5 text-slate-500">This lesson has no published content version yet. Check back later or continue with another lesson.</p>
                </div>
            @endif

            <section class="mt-8 border-t border-slate-100 pt-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Lesson resources</h2>
                        <p class="mt-1 text-[11px] text-slate-500">Only resources published for this lesson are listed.</p>
                    </div>
                </div>
                @if ($selectedLesson->resources->isNotEmpty())
                    <div class="mt-4 space-y-2">
                        @foreach ($selectedLesson->resources as $resource)
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 p-3">
                                <div class="flex min-w-0 items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-red-50 text-red-600"><i data-lucide="file-text" class="h-4 w-4"></i></span>
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-bold text-slate-800">{{ $resource->title }}</p>
                                        <p class="mt-1 truncate text-[10px] text-slate-500">{{ $resource->contentAsset->original_file_name ?? $resource->contentAsset->file_name }}</p>
                                    </div>
                                </div>
                                <span class="shrink-0 rounded-full bg-slate-100 px-2 py-1 text-[9px] font-semibold text-slate-500">Download unavailable</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="mt-4 rounded-xl bg-slate-50 p-4 text-xs text-slate-500">No supplementary resources have been published for this lesson.</p>
                @endif
            </section>

            <div class="mt-8 flex flex-col gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:items-center sm:justify-between">
                <p class="max-w-md text-[11px] leading-5 text-slate-500">Progress is not updated from this preview yet. The lesson quiz below is a local demonstration and will not save a result.</p>
                <a href="{{ route('student.screen', ['screen' => 'quiz']) }}" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 text-xs font-bold text-white transition hover:bg-blue-800">Try the sample quiz<i data-lucide="arrow-right" class="h-4 w-4"></i></a>
            </div>
            <nav aria-label="Lesson navigation" class="mt-5 flex items-center justify-between gap-3">
                @if ($previousLessonId)
                    <a href="{{ route('student.screen', ['screen' => 'lesson', 'lesson' => $previousLessonId]) }}" class="inline-flex min-h-10 items-center gap-2 rounded-xl border border-slate-200 px-3 text-xs font-semibold text-slate-600 hover:bg-slate-50"><i data-lucide="arrow-left" class="h-4 w-4"></i>Previous lesson</a>
                @else
                    <span></span>
                @endif
                @if ($nextLessonId)
                    <a href="{{ route('student.screen', ['screen' => 'lesson', 'lesson' => $nextLessonId]) }}" class="inline-flex min-h-10 items-center gap-2 rounded-xl border border-slate-200 px-3 text-xs font-semibold text-slate-600 hover:bg-slate-50">Next lesson<i data-lucide="arrow-right" class="h-4 w-4"></i></a>
                @endif
            </nav>
        </article>

        <aside class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-blue-700">In this course</p>
            <h2 class="mt-2 text-sm font-bold text-slate-900">{{ $course->name }}</h2>
            <p class="mt-1 text-[11px] text-slate-500">{{ $selectedLesson->courseModule->title }}</p>
            <div class="mt-5 rounded-xl bg-blue-50 p-4">
                <div class="flex items-center gap-2 text-xs font-bold text-blue-900"><i data-lucide="lightbulb" class="h-4 w-4"></i>Study tip</div>
                <p class="mt-2 text-[11px] leading-5 text-blue-800">Pause after each main idea and explain it in your own words before moving on.</p>
            </div>
        </aside>
    </div>
@endif
