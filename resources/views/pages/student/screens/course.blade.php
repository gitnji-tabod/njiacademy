@if ($selectedCourse === null)
    @include('pages.student.partials.empty-state', [
        'icon' => 'panel-top',
        'title' => 'Choose a course to see its overview',
        'description' => 'Open a course from My learning or the published catalogue to review its objectives and curriculum.',
        'actionLabel' => 'Browse courses',
        'actionUrl' => route('student.screen', ['screen' => 'catalogue']),
    ])
@else
    <a href="{{ route('student.screen', ['screen' => $selectedCourseIsAccessible ? 'learning' : 'catalogue']) }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-blue-700">
        <i data-lucide="arrow-left" class="h-4 w-4"></i>{{ $selectedCourseIsAccessible ? 'Back to my learning' : 'Back to catalogue' }}
    </a>

    <section class="mt-5 overflow-hidden rounded-3xl border border-slate-200 bg-white">
        <div class="relative overflow-hidden bg-gradient-to-br from-slate-950 via-blue-950 to-blue-700 px-6 py-8 text-white sm:px-9 sm:py-10">
            <div class="absolute -right-16 -top-24 h-72 w-72 rounded-full border-[38px] border-white/[0.07]"></div>
            <div class="relative max-w-3xl">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-md bg-white/15 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.14em]">{{ $selectedCourse->code }}</span>
                    <span class="text-xs text-blue-100">{{ $selectedCourse->department?->name ?? 'HND preparation' }}</span>
                    @if ($selectedCourseIsAccessible)
                        <span class="rounded-full bg-emerald-300/15 px-2.5 py-1 text-[10px] font-bold text-emerald-100">Access active</span>
                    @else
                        <span class="rounded-full bg-white/10 px-2.5 py-1 text-[10px] font-bold text-blue-100">Catalogue preview</span>
                    @endif
                </div>
                <h1 class="mt-5 text-2xl font-bold tracking-tight sm:text-4xl">{{ $selectedCourse->name }}</h1>
                <p class="mt-4 max-w-2xl text-sm leading-6 text-blue-100/85">{{ $selectedCourse->description ?: 'A structured course to support independent HND exam preparation.' }}</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    @if ($selectedCourseIsAccessible)
                        @php($firstLesson = $selectedCourse->modules->flatMap->lessons->first())
                        @if ($firstLesson)
                            <a href="{{ route('student.screen', ['screen' => 'lesson', 'lesson' => $firstLesson->id]) }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-white px-4 text-xs font-bold text-blue-950 transition hover:bg-blue-50">Start learning<i data-lucide="arrow-right" class="h-4 w-4"></i></a>
                        @else
                            <span class="inline-flex min-h-11 items-center rounded-xl border border-white/20 px-4 text-xs font-semibold text-blue-100">Course lessons are being prepared</span>
                        @endif
                    @else
                        <a href="{{ route('student.screen', ['screen' => 'payments']) }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-white/25 px-4 text-xs font-bold text-white transition hover:bg-white/10">Check your access<i data-lucide="arrow-right" class="h-4 w-4"></i></a>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid gap-8 p-5 sm:p-8 lg:grid-cols-[minmax(0,1fr)_18rem]">
            <div>
                <h2 class="text-base font-bold text-slate-900">Course curriculum</h2>
                @if ($selectedCourseIsAccessible && $selectedCourse->modules->isNotEmpty())
                    <div class="mt-4 space-y-3">
                        @foreach ($selectedCourse->modules as $module)
                            <details class="group rounded-xl border border-slate-200 bg-white">
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-4 focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-700">
                                    <span class="flex min-w-0 items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-xs font-bold text-blue-700">{{ str_pad((string) $module->position, 2, '0', STR_PAD_LEFT) }}</span>
                                        <span class="min-w-0">
                                            <span class="block truncate text-xs font-bold text-slate-800">{{ $module->title }}</span>
                                            <span class="mt-1 block text-[10px] text-slate-500">{{ $module->lessons->count() }} {{ str('lesson')->plural($module->lessons->count()) }}</span>
                                        </span>
                                    </span>
                                    <i data-lucide="chevron-down" class="h-4 w-4 shrink-0 text-slate-400 transition group-open:rotate-180"></i>
                                </summary>
                                @if ($module->lessons->isNotEmpty())
                                    <ol class="divide-y divide-slate-100 border-t border-slate-100 px-4">
                                        @foreach ($module->lessons as $lesson)
                                            <li>
                                                <a href="{{ route('student.screen', ['screen' => 'lesson', 'lesson' => $lesson->id]) }}" class="flex min-h-12 items-center justify-between gap-3 py-2 text-xs text-slate-600 transition hover:text-blue-700">
                                                    <span class="flex items-center gap-2"><i data-lucide="play-circle" class="h-4 w-4 text-blue-600"></i>{{ $lesson->title }}</span>
                                                    <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ol>
                                @endif
                            </details>
                        @endforeach
                    </div>
                @elseif (! $selectedCourseIsAccessible)
                    <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4">
                        <p class="text-xs font-bold text-amber-900">Course content requires active access</p>
                        <p class="mt-1 text-xs leading-5 text-amber-800">This preview shows published course information only. Lessons remain protected until an eligible entitlement is active.</p>
                    </div>
                @else
                    <div class="mt-4 rounded-xl bg-slate-50 p-5 text-sm text-slate-500">The curriculum for this course has not been published yet.</div>
                @endif
            </div>

            <aside class="space-y-4">
                <div class="rounded-2xl bg-slate-50 p-5">
                    <h2 class="text-xs font-bold text-slate-900">Course at a glance</h2>
                    <dl class="mt-4 space-y-3 text-xs">
                        <div class="flex justify-between gap-4"><dt class="text-slate-500">Course code</dt><dd class="font-semibold text-slate-800">{{ $selectedCourse->code }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-slate-500">Department</dt><dd class="text-right font-semibold text-slate-800">{{ $selectedCourse->department?->name ?? 'Not specified' }}</dd></div>
                        @if ($selectedCourseIsAccessible)
                            <div class="flex justify-between gap-4"><dt class="text-slate-500">Published modules</dt><dd class="font-semibold text-slate-800">{{ $selectedCourse->modules->count() }}</dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-slate-500">Published lessons</dt><dd class="font-semibold text-slate-800">{{ $selectedCourse->modules->sum(fn ($module) => $module->lessons->count()) }}</dd></div>
                        @else
                            <div class="flex justify-between gap-4"><dt class="text-slate-500">Published modules</dt><dd class="font-semibold text-slate-800">{{ $selectedCourse->modules_count }}</dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-slate-500">Published lessons</dt><dd class="font-semibold text-slate-800">{{ $catalogueLessonCounts[$selectedCourse->id] ?? 0 }}</dd></div>
                        @endif
                    </dl>
                </div>
                <p class="rounded-xl border border-slate-200 bg-white p-4 text-[11px] leading-5 text-slate-500">NJI Academy supports exam preparation and does not issue HND qualifications.</p>
            </aside>
        </div>
    </section>
@endif
