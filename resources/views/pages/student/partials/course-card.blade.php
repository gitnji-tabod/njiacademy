<article data-course-card data-course-name="{{ mb_strtolower($course->name) }}" data-course-department="{{ $course->department?->id ?? '' }}" class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white transition duration-200 hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-lg hover:shadow-blue-950/5">
    <div class="relative flex h-32 items-end overflow-hidden bg-gradient-to-br from-blue-950 via-blue-800 to-sky-600 p-5 text-white sm:h-36">
        <div class="absolute -right-7 -top-10 h-40 w-40 rounded-full border-[22px] border-white/10"></div>
        <div class="absolute right-8 top-7 flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 backdrop-blur">
            <i data-lucide="{{ $course->department?->code === 'IT' ? 'binary' : 'book-open-check' }}" class="h-6 w-6"></i>
        </div>
        <div class="relative">
            <span class="rounded-md bg-white/15 px-2 py-1 text-[10px] font-bold uppercase tracking-[0.12em]">{{ $course->code }}</span>
            <p class="mt-2 text-xs font-medium text-blue-100">{{ $course->department?->name ?? 'HND preparation' }}</p>
        </div>
        @if ($isEnrolled)
            <span class="absolute right-4 top-4 rounded-full bg-emerald-300/15 px-2.5 py-1 text-[9px] font-bold text-emerald-100">Access active</span>
        @endif
    </div>
    <div class="flex flex-1 flex-col p-5">
        <h3 class="text-base font-bold leading-6 text-slate-900">{{ $course->name }}</h3>
        <p class="mt-2 line-clamp-2 min-h-10 text-xs leading-5 text-slate-500">{{ $course->description ?: 'Structured preparation materials to help you build confidence in this subject.' }}</p>

        <div class="mt-5 flex items-center justify-between gap-3 text-[11px] text-slate-500">
            <span class="inline-flex items-center gap-1.5"><i data-lucide="layers-2" class="h-3.5 w-3.5"></i>{{ $lessonCount }} lessons</span>
            @if ($isEnrolled)
                <span class="font-semibold text-blue-700">{{ $progressPercent }}% complete</span>
            @else
                <span class="rounded-full bg-slate-100 px-2.5 py-1 font-semibold text-slate-600">Available to explore</span>
            @endif
        </div>
        @if ($isEnrolled)
            <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-100" role="progressbar" aria-label="Course progress" aria-valuenow="{{ $progressPercent }}" aria-valuemin="0" aria-valuemax="100">
                <div class="h-full rounded-full bg-blue-600 transition-all" style="width: {{ $progressPercent }}%"></div>
            </div>
        @endif

        <a href="{{ route('student.screen', ['screen' => 'course', 'course' => $course->slug]) }}" class="mt-5 inline-flex min-h-10 items-center justify-center gap-2 rounded-xl border border-slate-200 px-4 text-xs font-bold text-slate-700 transition group-hover:border-blue-200 group-hover:text-blue-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">
            {{ $isEnrolled ? 'Continue learning' : 'View course' }}
            <i data-lucide="arrow-right" class="h-4 w-4"></i>
        </a>
    </div>
</article>
