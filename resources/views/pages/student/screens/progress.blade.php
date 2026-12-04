<div>
    <p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-700">Learning analytics</p>
    <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">My progress</h1>
    <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">A simple view of the learning activity and quiz attempts saved to your account.</p>
    <a href="{{ route('student.screen', ['screen' => 'results']) }}" class="mt-3 inline-flex min-h-9 items-center gap-1 text-xs font-bold text-blue-700 hover:text-blue-900">Review assessment results<i data-lucide="arrow-right" class="h-4 w-4"></i></a>
</div>

<section class="mt-7 grid grid-cols-2 gap-3 xl:grid-cols-4">
    @foreach ([
        ['Overall progress', $averageProgress . '%', 'chart-no-axes-column-increasing', 'Based on recorded lesson activity'],
        ['Lessons completed', $completedLessons, 'circle-check', 'Across your active courses'],
        ['Quizzes passed', $passedQuizzes, 'badge-check', 'Recorded course assessments'],
        ['Courses with access', $courses->count(), 'book-open-check', 'Active entitlements'],
    ] as [$label, $value, $icon, $caption])
        <article class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-700"><i data-lucide="{{ $icon }}" class="h-4 w-4"></i></span>
            <p class="mt-4 text-2xl font-bold text-slate-900">{{ $value }}</p>
            <p class="mt-1 text-xs font-semibold text-slate-700">{{ $label }}</p>
            <p class="mt-1 text-[10px] text-slate-500">{{ $caption }}</p>
        </article>
    @endforeach
</section>

<div class="mt-6 grid gap-5 xl:grid-cols-2">
    <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
        <div class="flex items-center justify-between gap-3">
            <div><h2 class="text-sm font-bold text-slate-900">Course progress</h2><p class="mt-1 text-[11px] text-slate-500">Based on saved lesson progress records.</p></div>
            <i data-lucide="chart-no-axes-combined" class="h-5 w-5 text-blue-700"></i>
        </div>
        @if ($courseCards->isNotEmpty())
            <div class="mt-5 space-y-5">
                @foreach ($courseCards as $courseCard)
                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <p class="truncate text-xs font-semibold text-slate-800">{{ $courseCard['course']->name }}</p>
                            <span class="shrink-0 text-[10px] font-bold text-slate-600">{{ $courseCard['progress_percent'] }}%</span>
                        </div>
                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-blue-600" style="width: {{ $courseCard['progress_percent'] }}%"></div>
                        </div>
                        <p class="mt-1.5 text-[10px] text-slate-500">{{ $courseCard['completed_lessons'] }} of {{ $courseCard['total_lessons'] }} published lessons completed</p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="mt-5 rounded-xl bg-slate-50 p-4 text-xs leading-5 text-slate-500">Course progress appears when an active course and saved lesson activity are available.</p>
        @endif
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
        <div class="flex items-center justify-between">
            <div><h2 class="text-sm font-bold text-slate-900">Quiz performance</h2><p class="mt-1 text-[11px] text-slate-500">Results from submitted course assessments.</p></div>
            <i data-lucide="target" class="h-5 w-5 text-blue-700"></i>
        </div>
        @if ($quizAttempts->whereNotNull('submitted_at')->isNotEmpty())
            <div class="mt-5 space-y-3">
                @foreach ($quizAttempts->whereNotNull('submitted_at')->take(5) as $attempt)
                    <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full {{ $attempt->passed ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}"><i data-lucide="{{ $attempt->passed ? 'check' : 'rotate-ccw' }}" class="h-4 w-4"></i></span>
                        <div class="min-w-0 flex-1"><p class="truncate text-xs font-bold text-slate-800">{{ $attempt->quiz?->title ?? 'Lesson quiz' }}</p><p class="mt-1 text-[10px] text-slate-500">{{ $attempt->submitted_at->format('M j, Y') }}</p></div>
                        <span class="text-sm font-bold text-slate-800">{{ $attempt->score_percent ?? 0 }}%</span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="mt-5 rounded-xl bg-slate-50 p-4 text-xs leading-5 text-slate-500">Submitted quiz scores will appear here. Preview quizzes are not counted as course assessments.</p>
        @endif
    </section>
</div>
