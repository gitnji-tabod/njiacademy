<aside id="manager-sidebar" aria-hidden="true" inert class="fixed inset-y-0 left-0 z-50 flex w-[min(19rem,88vw)] -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:w-64 lg:translate-x-0">
    <div class="flex h-[4.5rem] shrink-0 items-center justify-between border-b border-slate-100 px-5">
        <a href="{{ route('manager.dashboard') }}" class="inline-flex items-center gap-3" aria-label="NJI Academy manager home">
            <img src="{{ asset('images/nji-academy-logo.svg') }}" alt="NJI Academy" class="h-10 w-auto">
            <span class="border-l border-slate-200 pl-3 text-[10px] font-bold uppercase tracking-[0.16em] text-slate-500">Manager</span>
        </a>
        <button type="button" data-sidebar-toggle class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-700 lg:hidden" aria-label="Close manager navigation" aria-expanded="false" aria-controls="manager-sidebar">
            <i data-lucide="x" class="h-5 w-5"></i>
        </button>
    </div>

    <div class="flex-1 overflow-y-auto px-3 py-5">
        <p class="px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Overview</p>
        <nav class="mt-3 space-y-1" aria-label="Manager overview">
            <a href="{{ route('manager.dashboard') }}" @class(['group flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-semibold transition', 'bg-blue-50 text-blue-800 ring-1 ring-inset ring-blue-100' => request()->routeIs('manager.dashboard'), 'text-slate-600 hover:bg-slate-50' => ! request()->routeIs('manager.dashboard')])>
                <i data-lucide="layout-dashboard" class="h-[18px] w-[18px] text-blue-700"></i><span>Dashboard</span>
            </a>
        </nav>

        <p class="mt-7 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Academic management</p>
        <nav class="mt-3 space-y-1" aria-label="Academic management">
            @if (auth()->user()->hasPlatformPermission('academics.manage'))
                <a href="{{ route('manager.academics.index') }}" @class(['group flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-semibold transition', 'bg-blue-50 text-blue-800 ring-1 ring-inset ring-blue-100' => request()->routeIs('manager.academics.*'), 'text-slate-600 hover:bg-slate-50' => ! request()->routeIs('manager.academics.*')])>
                    <i data-lucide="building-2" class="h-[18px] w-[18px] text-slate-400"></i><span>Academic catalogue</span>
                </a>
            @endif
        </nav>

        <p class="mt-7 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Learning content</p>
        <nav class="mt-3 space-y-1" aria-label="Learning content">
            @if (auth()->user()->hasPlatformPermission('content.manage'))
                <a href="{{ route('manager.content.index') }}" @class(['group flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-semibold transition', 'bg-blue-50 text-blue-800 ring-1 ring-inset ring-blue-100' => request()->routeIs('manager.content.*'), 'text-slate-600 hover:bg-slate-50' => ! request()->routeIs('manager.content.*')])>
                    <i data-lucide="file-check-2" class="h-[18px] w-[18px] text-slate-400"></i><span>Content studio</span>
                </a>
            @endif
        </nav>

        <p class="mt-7 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Product management</p>
        <nav class="mt-3 space-y-1" aria-label="Product management">
            @if (auth()->user()->hasPlatformPermission('products.manage'))
                <a href="{{ route('manager.products.index') }}" @class(['group flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-semibold transition', 'bg-blue-50 text-blue-800 ring-1 ring-inset ring-blue-100' => request()->routeIs('manager.products.*'), 'text-slate-600 hover:bg-slate-50' => ! request()->routeIs('manager.products.*')])>
                    <i data-lucide="package" class="h-[18px] w-[18px] text-slate-400"></i><span>Exam prep catalogue</span>
                </a>
            @endif
        </nav>

        <p class="mt-7 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Account</p>
        <nav class="mt-3 space-y-1" aria-label="Manager account">
            <a href="{{ route('manager.profile') }}" class="group flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-semibold text-slate-600 transition hover:bg-slate-50">
                <i data-lucide="user-round" class="h-[18px] w-[18px] text-slate-400"></i><span>My profile</span>
            </a>
        </nav>
    </div>

    <div class="shrink-0 border-t border-slate-100 p-4">
        <div class="rounded-2xl bg-blue-50 p-4">
            <div class="flex items-center gap-2 text-xs font-bold text-blue-950">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-white text-blue-700"><i data-lucide="graduation-cap" class="h-4 w-4"></i></span>
                HND learning catalogue
            </div>
            <p class="mt-2 text-[11px] leading-5 text-blue-900/70">Manage platform learning content and exam-preparation products.</p>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="mt-3">
            @csrf
            <button type="submit" class="flex min-h-10 w-full items-center gap-3 rounded-xl px-3 text-xs font-semibold text-slate-500 transition hover:bg-red-50 hover:text-red-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-red-600">
                <i data-lucide="log-out" class="h-4 w-4"></i>Sign out
            </button>
        </form>
    </div>
</aside>
