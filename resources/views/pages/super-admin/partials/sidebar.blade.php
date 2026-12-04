<aside id="super-admin-sidebar" aria-hidden="true" inert class="fixed inset-y-0 left-0 z-50 flex w-[min(19rem,88vw)] -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:w-64 lg:translate-x-0">
    <div class="flex h-[4.5rem] shrink-0 items-center justify-between border-b border-slate-100 px-5">
        <a href="{{ route('super-admin.dashboard') }}" class="inline-flex items-center gap-3" aria-label="NJI Academy Super Admin home">
            <img src="{{ asset('images/nji-academy-logo.svg') }}" alt="NJI Academy" class="h-10 w-auto">
            <span class="border-l border-slate-200 pl-3 text-[10px] font-bold uppercase tracking-[0.16em] text-slate-500">Super Admin</span>
        </a>
        <button type="button" data-sidebar-toggle class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-700 lg:hidden" aria-label="Close Super Admin navigation" aria-expanded="false" aria-controls="super-admin-sidebar">
            <i data-lucide="x" class="h-5 w-5"></i>
        </button>
    </div>

    <div class="flex-1 overflow-y-auto px-3 py-5">
        <p class="px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Overview</p>
        <nav class="mt-3 space-y-1" aria-label="Super Admin overview">
            <a href="{{ route('super-admin.dashboard') }}#overview" class="group flex min-h-11 items-center gap-3 rounded-xl bg-blue-50 px-3 text-[13px] font-semibold text-blue-800 ring-1 ring-inset ring-blue-100">
                <i data-lucide="layout-dashboard" class="h-[18px] w-[18px] text-blue-700"></i><span>Platform dashboard</span>
            </a>
        </nav>

        <p class="mt-7 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Business overview</p>
        <nav class="mt-3 space-y-1" aria-label="Business overview">
            <a href="{{ route('super-admin.dashboard') }}#product-overview" class="group flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-semibold text-slate-600 transition hover:bg-slate-50">
                <i data-lucide="boxes" class="h-[18px] w-[18px] text-slate-400"></i><span>Products</span>
            </a>
            <a href="{{ route('super-admin.dashboard') }}#financial-overview" class="group flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-semibold text-slate-600 transition hover:bg-slate-50">
                <i data-lucide="chart-no-axes-combined" class="h-[18px] w-[18px] text-slate-400"></i><span>Financial overview</span>
            </a>
            <a href="{{ route('super-admin.dashboard') }}#activity" class="group flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-semibold text-slate-600 transition hover:bg-slate-50">
                <i data-lucide="activity" class="h-[18px] w-[18px] text-slate-400"></i><span>Platform activity</span>
            </a>
            <a href="{{ route('super-admin.dashboard') }}#pending-actions" class="group flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-semibold text-slate-600 transition hover:bg-slate-50">
                <i data-lucide="list-checks" class="h-[18px] w-[18px] text-slate-400"></i><span>Pending actions</span>
            </a>
        </nav>

        @if (auth()->user()->hasPlatformRole('super_admin'))
            <p class="mt-7 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">User management</p>
            <nav class="mt-3 space-y-1" aria-label="User management">
                <a href="{{ route('super-admin.users.index') }}" @class(['group flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-semibold transition', 'bg-blue-50 text-blue-800 ring-1 ring-inset ring-blue-100' => request()->routeIs('super-admin.users.*'), 'text-slate-600 hover:bg-slate-50' => ! request()->routeIs('super-admin.users.*')])>
                    <i data-lucide="users-round" class="h-[18px] w-[18px] text-slate-400"></i><span>All users</span>
                </a>
                <a href="{{ route('super-admin.roles.index') }}" @class(['group flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-semibold transition', 'bg-blue-50 text-blue-800 ring-1 ring-inset ring-blue-100' => request()->routeIs('super-admin.roles.*'), 'text-slate-600 hover:bg-slate-50' => ! request()->routeIs('super-admin.roles.*')])>
                    <i data-lucide="shield-check" class="h-[18px] w-[18px] text-slate-400"></i><span>Roles & permissions</span>
                </a>
            </nav>
        @endif

        @if (auth()->user()->hasPlatformPermission('institutions.view'))
            <p class="mt-7 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Institution management</p>
            <nav class="mt-3 space-y-1" aria-label="Institution management">
                <a href="{{ route('super-admin.institutions.index') }}" @class(['group flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-semibold transition', 'bg-blue-50 text-blue-800 ring-1 ring-inset ring-blue-100' => request()->routeIs('super-admin.institutions.*'), 'text-slate-600 hover:bg-slate-50' => ! request()->routeIs('super-admin.institutions.*')])>
                    <i data-lucide="building-2" class="h-[18px] w-[18px] text-slate-400"></i><span>Institutions</span>
                </a>
                @if (auth()->user()->hasPlatformPermission('institutions.review'))
                    <a href="{{ route('super-admin.applications.index') }}" @class(['group flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-semibold transition', 'bg-blue-50 text-blue-800 ring-1 ring-inset ring-blue-100' => request()->routeIs('super-admin.applications.*'), 'text-slate-600 hover:bg-slate-50' => ! request()->routeIs('super-admin.applications.*')])>
                        <i data-lucide="clipboard-check" class="h-[18px] w-[18px] text-slate-400"></i><span>Applications</span>
                    </a>
                @endif
            </nav>
        @endif
    </div>

    <div class="shrink-0 border-t border-slate-100 p-4">
        <div class="rounded-2xl bg-blue-50 p-4">
            <div class="flex items-center gap-2 text-xs font-bold text-blue-950">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-white text-blue-700"><i data-lucide="shield-check" class="h-4 w-4"></i></span>
                Protected workspace
            </div>
            <p class="mt-2 text-[11px] leading-5 text-blue-900/70">Access is restricted to active Super Admin accounts.</p>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="mt-3">
            @csrf
            <button type="submit" class="flex min-h-10 w-full items-center gap-3 rounded-xl px-3 text-xs font-semibold text-slate-500 transition hover:bg-red-50 hover:text-red-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-red-600">
                <i data-lucide="log-out" class="h-4 w-4"></i>Sign out
            </button>
        </form>
    </div>
</aside>
