<aside id="student-sidebar" aria-hidden="true" inert class="fixed inset-y-0 left-0 z-50 flex w-[min(19rem,88vw)] -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:w-64 lg:translate-x-0">
    <div class="flex h-[4.5rem] shrink-0 items-center justify-between border-b border-slate-100 px-5">
        <a href="{{ route('student.dashboard') }}" class="inline-flex items-center gap-3" aria-label="NJI Academy student home">
            <img src="{{ asset('images/nji-academy-logo.svg') }}" alt="NJI Academy" class="h-10 w-auto">
            <span class="border-l border-slate-200 pl-3 text-[10px] font-bold uppercase tracking-[0.16em] text-slate-500">Learn</span>
        </a>
        <button type="button" data-sidebar-toggle class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-700 lg:hidden" aria-label="Close student navigation" aria-expanded="false" aria-controls="student-sidebar">
            <i data-lucide="x" class="h-5 w-5"></i>
        </button>
    </div>

    <div class="flex-1 overflow-y-auto px-3 py-5">
        <p class="px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Your learning</p>
        <nav class="mt-3 space-y-1" aria-label="Student navigation">
            @foreach ([
                ['dashboard', 'Dashboard', 'layout-dashboard'],
                ['learning', 'My learning', 'book-open'],
                ['catalogue', 'Browse courses', 'search'],
                ['exams', 'Mock examinations', 'clipboard-check'],
                ['progress', 'My progress', 'chart-no-axes-column-increasing'],
                ['resources', 'Resources', 'library'],
                ['payments', 'Payment history', 'receipt-text'],
            ] as [$destination, $label, $icon])
                <a href="{{ $destination === 'dashboard' ? route('student.dashboard') : route('student.screen', ['screen' => $destination]) }}"
                    @class([
                        'group flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-semibold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700',
                        'bg-blue-50 text-blue-800 ring-1 ring-inset ring-blue-100' => $screen === $destination,
                        'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => $screen !== $destination,
                    ])
                    @if ($screen === $destination) aria-current="page" @endif>
                    <i data-lucide="{{ $icon }}" class="h-[18px] w-[18px] {{ $screen === $destination ? 'text-blue-700' : 'text-slate-400 group-hover:text-slate-600' }}"></i>
                    <span>{{ $label }}</span>
                    @if ($destination === 'learning' && $courses->isNotEmpty())
                        <span class="ml-auto rounded-full bg-white px-2 py-0.5 text-[10px] font-bold text-slate-500">{{ $courses->count() }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        <p class="mt-8 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Account</p>
        <nav class="mt-3 space-y-1" aria-label="Account navigation">
            <a href="{{ route('student.screen', ['screen' => 'profile']) }}"
                @class([
                    'group flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-semibold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700',
                    'bg-blue-50 text-blue-800 ring-1 ring-inset ring-blue-100' => $screen === 'profile',
                    'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => $screen !== 'profile',
                ])
                @if ($screen === 'profile') aria-current="page" @endif>
                <i data-lucide="settings-2" class="h-[18px] w-[18px] {{ $screen === 'profile' ? 'text-blue-700' : 'text-slate-400 group-hover:text-slate-600' }}"></i>
                <span>Profile & settings</span>
            </a>
            <a href="{{ route('student.screen', ['screen' => 'onboarding']) }}" class="group flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-semibold text-slate-600 transition hover:bg-slate-50 hover:text-slate-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">
                <i data-lucide="compass" class="h-[18px] w-[18px] text-slate-400 group-hover:text-slate-600"></i>
                <span>Getting started</span>
            </a>
        </nav>
    </div>

    <div class="shrink-0 border-t border-slate-100 p-4">
        <div class="rounded-2xl bg-slate-50 p-4">
            <div class="flex items-center gap-2 text-xs font-bold text-slate-800">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-amber-100 text-amber-700"><i data-lucide="sparkles" class="h-4 w-4"></i></span>
                One step at a time
            </div>
            <p class="mt-2 text-[11px] leading-5 text-slate-500">Build a steady study routine and make progress at your own pace.</p>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="mt-3">
            @csrf
            <button type="submit" class="flex min-h-10 w-full items-center gap-3 rounded-xl px-3 text-xs font-semibold text-slate-500 transition hover:bg-red-50 hover:text-red-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-red-600">
                <i data-lucide="log-out" class="h-4 w-4"></i>
                Sign out
            </button>
        </form>
    </div>
</aside>
