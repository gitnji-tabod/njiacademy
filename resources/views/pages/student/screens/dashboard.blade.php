@php
    $latestLearning = $learningProgress->first(fn ($progress) => $progress->last_accessed_at !== null);
    $weekMaximum = max(1, $weeklyActivity->max('count'));
@endphp

<section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-blue-950 to-blue-800 p-6 text-white shadow-xl shadow-blue-950/10 sm:p-8 lg:p-10">
    <div class="absolute -right-20 -top-28 h-80 w-80 rounded-full border-[42px] border-white/[0.06]"></div>
    <div class="absolute -bottom-36 right-28 h-72 w-72 rounded-full border-[34px] border-white/[0.05]"></div>
    <div class="relative flex flex-col gap-8 md:flex-row md:items-end md:justify-between">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.15em] text-blue-100">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                Your HND exam preparation
            </span>
            <h1 class="mt-5 text-3xl font-bold tracking-tight sm:text-4xl">Welcome back, {{ str($student->name)->explode(' ')->first() }}.</h1>
            <p class="mt-3 max-w-xl text-sm leading-6 text-blue-100/80 sm:text-base">Small, consistent study sessions add up. Pick one useful next step and keep moving towards your exam goals.</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ $latestLearning ? route('student.screen', ['screen' => 'lesson', 'lesson' => $latestLearning->lesson_id]) : route('student.screen', ['screen' => 'learning']) }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-white px-5 text-sm font-bold text-blue-950 shadow-sm transition hover:bg-blue-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                    {{ $latestLearning ? 'Continue your lesson' : 'View my learning' }}
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
                <a href="{{ route('student.screen', ['screen' => 'catalogue']) }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl border border-white/25 px-5 text-sm font-semibold text-white transition hover:bg-white/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                    Explore courses
                </a>
            </div>
        </div>
        <div class="relative hidden min-w-48 rounded-2xl border border-white/15 bg-white/[0.08] p-5 backdrop-blur-sm md:block">
            <p class="text-xs font-medium text-blue-100">Your overall progress</p>
            <p class="mt-2 text-4xl font-bold">{{ $averageProgress }}<span class="text-xl text-blue-200">%</span></p>
            <div class="mt-4 h-2 overflow-hidden rounded-full bg-white/15">
                <div class="h-full rounded-full bg-emerald-300" style="width: {{ $averageProgress }}%"></div>
            </div>
            <p class="mt-3 text-[11px] text-blue-100/75">Based on your recorded lessons</p>
        </div>
    </div>
</section>

<section aria-label="Learning overview" class="mt-6 grid grid-cols-2 gap-3 xl:grid-cols-4">
    @foreach ([
        ['Courses you can access', $courses->count(), 'book-open-check', 'blue'],
        ['Lessons completed', $completedLessons, 'circle-check', 'emerald'],
        ['Recorded quiz passes', $passedQuizzes, 'badge-check', 'violet'],
        ['Overall progress', $averageProgress . '%', 'chart-no-axes-column-increasing', 'amber'],
    ] as [$label, $value, $icon, $tone])
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm shadow-slate-900/[0.02] sm:p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="max-w-32 text-[11px] font-semibold leading-4 text-slate-500 sm:text-xs">{{ $label }}</p>
                <span @class([
                    'flex h-9 w-9 shrink-0 items-center justify-center rounded-xl',
                    'bg-blue-50 text-blue-700' => $tone === 'blue',
                    'bg-emerald-50 text-emerald-700' => $tone === 'emerald',
                    'bg-violet-50 text-violet-700' => $tone === 'violet',
                    'bg-amber-50 text-amber-700' => $tone === 'amber',
                ])><i data-lucide="{{ $icon }}" class="h-[18px] w-[18px]"></i></span>
            </div>
            <p class="mt-4 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $value }}</p>
            <p class="mt-1 text-[10px] text-slate-400">From your account records</p>
        </article>
    @endforeach
</section>

<div class="mt-8 grid gap-8 xl:grid-cols-[minmax(0,1.65fr)_minmax(17rem,0.8fr)]">
    <section>
        <div class="mb-4 flex items-end justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold tracking-tight text-slate-900">Continue learning</h2>
                <p class="mt-1 text-xs text-slate-500">Your courses and recent activity.</p>
            </div>
            <a href="{{ route('student.screen', ['screen' => 'learning']) }}" class="inline-flex min-h-9 items-center gap-1 text-xs font-bold text-blue-700 hover:text-blue-900">All learning <i data-lucide="arrow-up-right" class="h-4 w-4"></i></a>
        </div>

        @if ($courseCards->isNotEmpty())
            <div class="grid gap-4 md:grid-cols-2">
                @foreach ($courseCards->take(4) as $courseCard)
                    @include('pages.student.partials.course-card', [
                        'course' => $courseCard['course'],
                        'isEnrolled' => true,
                        'lessonCount' => $courseCard['total_lessons'],
                        'progressPercent' => $courseCard['progress_percent'],
                    ])
                @endforeach
            </div>
        @else
            @include('pages.student.partials.empty-state', [
                'icon' => 'book-open-check',
                'title' => 'Your learning space is ready',
                'description' => 'Courses you have access to will appear here. Browse the published HND preparation catalogue to explore what is available.',
                'actionLabel' => 'Browse published courses',
                'actionUrl' => route('student.screen', ['screen' => 'catalogue']),
            ])
        @endif

        <section class="mt-8 rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Study activity</h2>
                    <p class="mt-1 text-xs text-slate-500">Lessons completed this week</p>
                </div>
                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-semibold text-slate-600">This week</span>
            </div>
            @if ($learningProgress->whereNotNull('completed_at')->isNotEmpty())
                <div class="mt-6 grid h-36 grid-cols-7 items-end gap-3">
                    @foreach ($weeklyActivity as $day)
                        <div class="flex h-full flex-col items-center justify-end gap-2">
                            <span class="text-[10px] font-semibold text-slate-500">{{ $day['count'] ?: '' }}</span>
                            <div class="flex h-24 w-full items-end rounded-lg bg-slate-50">
                                <div class="w-full rounded-lg bg-blue-600 transition-all" style="height: {{ $day['count'] > 0 ? max(12, (int) round($day['count'] / $weekMaximum * 100)) : 5 }}%"></div>
                            </div>
                            <span class="text-[10px] text-slate-400">{{ $day['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="mt-5 rounded-xl bg-slate-50 px-4 py-5 text-center text-xs leading-5 text-slate-500">Your completed lesson activity will be charted here as you study.</p>
            @endif
        </section>
    </section>

    <aside class="space-y-5">
        <section class="rounded-2xl border border-slate-200 bg-white p-5">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Your next steps</h2>
                <i data-lucide="list-checks" class="h-5 w-5 text-blue-700"></i>
            </div>
            <ol class="mt-5 space-y-4">
                @foreach ([
                    ['01', 'Explore your course options', 'See published HND preparation subjects.', route('student.screen', ['screen' => 'catalogue'])],
                    ['02', 'Choose a study routine', 'Short sessions can make a real difference.', route('student.screen', ['screen' => 'onboarding'])],
                    ['03', 'Review your progress', 'Your recorded activity lives in one place.', route('student.screen', ['screen' => 'progress'])],
                ] as [$number, $title, $description, $url])
                    <li class="flex gap-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-[10px] font-bold text-blue-700">{{ $number }}</span>
                        <div class="min-w-0">
                            <a href="{{ $url }}" class="text-xs font-bold text-slate-800 hover:text-blue-700">{{ $title }}</a>
                            <p class="mt-1 text-[11px] leading-4 text-slate-500">{{ $description }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>

        <section class="overflow-hidden rounded-2xl border border-blue-100 bg-blue-50/70 p-5">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-white text-blue-700 shadow-sm"><i data-lucide="shield-check" class="h-5 w-5"></i></span>
            <h2 class="mt-4 text-sm font-bold text-slate-900">Independent exam preparation</h2>
            <p class="mt-2 text-xs leading-5 text-slate-600">NJI Academy provides learning resources and practice. HND qualifications are awarded by the relevant examination authorities.</p>
        </section>
    </aside>
</div>
