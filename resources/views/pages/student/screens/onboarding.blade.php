<div class="mx-auto max-w-4xl">
    <p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-700">A simple way to begin</p>
    <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Your HND study journey</h1>
    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-500">Use these steps to get oriented. Account, package, and course changes are only shown here when backed by saved platform records.</p>

    <section class="mt-7 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
        <ol class="space-y-5">
            @foreach ([
                ['1', 'Create your learner account', 'Your account is active and ready to use.', 'check'],
                ['2', 'Explore the published HND catalogue', 'Review available subjects before deciding what fits your goals.', 'search'],
                ['3', 'Choose a preparation package', 'Package checkout is not connected yet. No payment is requested on this screen.', 'package'],
                ['4', 'Access your learning materials', 'Courses with active access appear in My learning.', 'book-open-check'],
                ['5', 'Study, practise, and review', 'Use published lessons and assessments as they become available.', 'chart-no-axes-column-increasing'],
            ] as [$step, $title, $description, $icon])
                <li class="relative flex gap-4">
                    @if (! $loop->last)
                        <span class="absolute bottom-[-1.25rem] left-4 top-9 w-px bg-slate-200"></span>
                    @endif
                    <span class="relative z-10 flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $step === '1' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-50 text-blue-700' }}">
                        <i data-lucide="{{ $icon }}" class="h-4 w-4"></i>
                    </span>
                    <div class="pb-1">
                        <h2 class="text-sm font-bold text-slate-900">{{ $title }}</h2>
                        <p class="mt-1 text-xs leading-5 text-slate-500">{{ $description }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
        <div class="mt-7 flex flex-wrap gap-3 border-t border-slate-100 pt-6">
            <a href="{{ route('student.screen', ['screen' => 'catalogue']) }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-blue-700 px-4 text-xs font-bold text-white hover:bg-blue-800">Explore courses<i data-lucide="arrow-right" class="h-4 w-4"></i></a>
            <a href="{{ route('student.screen', ['screen' => 'profile']) }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-slate-200 px-4 text-xs font-bold text-slate-700 hover:bg-slate-50">Review your account</a>
        </div>
    </section>

    <section class="mt-5 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.14em] text-blue-700">Find a study focus</p>
            <h2 class="mt-2 text-base font-bold text-slate-900">Explore by HND specialty and level</h2>
            <p class="mt-1 text-xs leading-5 text-slate-500">This selection filters the catalogue only. It does not update your profile, enrol you, or start a payment.</p>
        </div>
        @if ($specialties->isNotEmpty() && $levels->isNotEmpty())
            <form action="{{ route('student.screen', ['screen' => 'catalogue']) }}" method="GET" class="mt-5 grid gap-3 sm:grid-cols-[1fr_1fr_auto]">
                <label class="text-xs font-semibold text-slate-700">
                    HND specialty
                    <select name="specialty" required class="mt-2 min-h-11 w-full rounded-xl border border-slate-200 bg-white px-3 text-xs outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                        <option value="">Choose a specialty</option>
                        @foreach ($specialties as $specialty)
                            <option value="{{ $specialty->id }}">{{ $specialty->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="text-xs font-semibold text-slate-700">
                    HND level
                    <select name="level" required class="mt-2 min-h-11 w-full rounded-xl border border-slate-200 bg-white px-3 text-xs outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                        <option value="">Choose a level</option>
                        @foreach ($levels as $level)
                            <option value="{{ $level->id }}">{{ $level->name }}</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="min-h-11 self-end rounded-xl bg-blue-700 px-4 text-xs font-bold text-white transition hover:bg-blue-800">View matching courses</button>
            </form>
        @else
            <p class="mt-5 rounded-xl bg-slate-50 p-4 text-xs leading-5 text-slate-500">Published specialty and level options will appear here when the course catalogue is ready.</p>
        @endif
    </section>

    <p class="mt-4 text-center text-[11px] leading-5 text-slate-500">NJI Academy provides exam preparation resources; it does not enrol you with an institution or issue an HND qualification.</p>
</div>
