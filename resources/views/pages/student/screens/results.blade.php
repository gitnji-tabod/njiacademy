<div>
    <p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-700">Your performance</p>
    <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Assessment results</h1>
    <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Only results recorded by a connected course assessment are shown here. Local preview scores are never stored.</p>
</div>

<section class="mt-7 grid grid-cols-2 gap-3 sm:grid-cols-3">
    @foreach ([
        ['Recorded attempts', $quizAttempts->whereNotNull('submitted_at')->count(), 'clipboard-list'],
        ['Recorded passes', $passedQuizzes, 'badge-check'],
        ['Awaiting completion', $activeAttempts, 'hourglass'],
    ] as [$label, $value, $icon])
        <article class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-700"><i data-lucide="{{ $icon }}" class="h-4 w-4"></i></span>
            <p class="mt-4 text-2xl font-bold text-slate-900">{{ $value }}</p>
            <p class="mt-1 text-[11px] text-slate-500">{{ $label }}</p>
        </article>
    @endforeach
</section>

<section class="mt-7 overflow-hidden rounded-2xl border border-slate-200 bg-white">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
        <h2 class="text-sm font-bold text-slate-900">Recent recorded quizzes</h2>
        <a href="{{ route('student.screen', ['screen' => 'progress']) }}" class="text-[11px] font-bold text-blue-700 hover:text-blue-900">View progress</a>
    </div>
    @if ($quizAttempts->isNotEmpty())
        <div class="divide-y divide-slate-100">
            @foreach ($quizAttempts->take(10) as $attempt)
                <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
                    <div class="min-w-0">
                        <p class="truncate text-xs font-bold text-slate-800">{{ $attempt->quiz?->title ?? 'Lesson assessment' }}</p>
                        <p class="mt-1 truncate text-[10px] text-slate-500">{{ $attempt->quiz?->lesson?->courseModule?->course?->name ?? 'Course unavailable' }} · {{ $attempt->submitted_at?->format('M j, Y') ?? 'Not submitted' }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        @if ($attempt->score_percent !== null)
                            <span class="text-xs font-bold text-slate-800">{{ $attempt->score_percent }}%</span>
                        @endif
                        <span class="rounded-full px-2.5 py-1 text-[9px] font-bold {{ $attempt->passed ? 'bg-emerald-50 text-emerald-700' : ($attempt->passed === false ? 'bg-amber-50 text-amber-800' : 'bg-slate-100 text-slate-600') }}">{{ $attempt->passed ? 'Passed' : ($attempt->passed === false ? 'Review needed' : 'In progress') }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="p-5">
            @include('pages.student.partials.empty-state', [
                'icon' => 'clipboard-check',
                'title' => 'No saved assessment results yet',
                'description' => 'Completed course quiz attempts will appear here. The local sample quiz and mock examination do not create or change results.',
                'actionLabel' => 'Try the sample quiz',
                'actionUrl' => route('student.screen', ['screen' => 'quiz']),
            ])
        </div>
    @endif
</section>
