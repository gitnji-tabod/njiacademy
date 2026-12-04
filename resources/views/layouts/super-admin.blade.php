@extends('layouts.app')

@section('title', 'Super Admin | NJI Academy')
@section('body-class', 'min-h-screen bg-slate-50 text-slate-900 antialiased')

@section('content')
    @php($admin = auth()->user())
    @php($searchTerm = $searchTerm ?? request()->query('q', ''))
    @php($attentionCount = $attentionCount ?? 0)
    <div class="min-h-screen lg:flex">
        @include('pages.super-admin.partials.sidebar')

        <button id="super-admin-sidebar-overlay" type="button" class="fixed inset-0 z-40 hidden bg-slate-950/40 backdrop-blur-sm lg:hidden" aria-label="Close Super Admin navigation"></button>

        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/95 backdrop-blur">
                <div class="mx-auto flex h-[4.5rem] max-w-[1600px] items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
                    <div class="flex min-w-0 items-center gap-3">
                        <button
                            type="button"
                            data-sidebar-toggle
                            aria-label="Open Super Admin navigation"
                            aria-expanded="false"
                            aria-controls="super-admin-sidebar"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-600 transition hover:bg-slate-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 lg:hidden"
                        >
                            <i data-lucide="menu" class="h-5 w-5"></i>
                        </button>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-slate-900 sm:text-base">NJI Academy · Super Admin</p>
                            <p class="hidden truncate text-xs text-slate-500 sm:block">Platform operations and business oversight</p>
                        </div>
                    </div>

                    <div class="flex min-w-0 items-center gap-2 sm:gap-4">
                        <form action="{{ route('super-admin.dashboard') }}" method="GET" role="search" class="relative hidden w-full max-w-sm sm:block">
                            <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                            <label for="super-admin-global-search" class="sr-only">Search users and institutions</label>
                            <input id="super-admin-global-search" type="search" name="q" value="{{ $searchTerm }}" maxlength="100" placeholder="Search users and institutions" class="min-h-10 w-full rounded-xl border border-slate-200 bg-slate-50 pl-9 pr-3 text-xs outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100">
                        </form>

                        <a href="{{ route('super-admin.dashboard') }}#pending-actions" class="relative inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 text-slate-600 transition hover:bg-slate-50" aria-label="View pending actions">
                            <i data-lucide="bell" class="h-4 w-4"></i>
                            @if ($attentionCount > 0)
                                <span class="absolute -right-1 -top-1 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-blue-700 px-1 text-[9px] font-bold text-white">{{ $attentionCount > 99 ? '99+' : $attentionCount }}</span>
                            @endif
                        </a>

                        <details class="group relative">
                            <summary class="flex min-h-10 cursor-pointer list-none items-center gap-2 rounded-xl px-1.5 py-1 hover:bg-slate-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-700 sm:px-2">
                                <span class="hidden max-w-40 text-right sm:block">
                                    <span class="block truncate text-sm font-semibold text-slate-800">{{ $admin->name }}</span>
                                    <span class="block text-[11px] text-slate-500">Super administrator</span>
                                </span>
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-800">
                                    {{ str($admin->name)->explode(' ')->map(fn ($part) => str($part)->substr(0, 1))->take(2)->implode('') }}
                                </span>
                                <i data-lucide="chevron-down" class="hidden h-4 w-4 text-slate-400 sm:block"></i>
                            </summary>
                            <div class="absolute right-0 top-full z-50 mt-2 w-64 rounded-2xl border border-slate-200 bg-white p-3 shadow-xl">
                                <p class="truncate text-sm font-semibold text-slate-800">{{ $admin->name }}</p>
                                <p class="mt-1 truncate text-xs text-slate-500">{{ $admin->email }}</p>
                                <div class="my-3 border-t border-slate-100"></div>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="flex min-h-10 w-full items-center gap-2 rounded-xl px-3 text-left text-sm font-semibold text-slate-600 hover:bg-red-50 hover:text-red-700">
                                        <i data-lucide="log-out" class="h-4 w-4"></i>Sign out
                                    </button>
                                </form>
                            </div>
                        </details>
                    </div>
                </div>
                <form action="{{ route('super-admin.dashboard') }}" method="GET" role="search" class="px-4 pb-3 sm:hidden">
                    <label for="super-admin-mobile-search" class="sr-only">Search users and institutions</label>
                    <div class="relative">
                        <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                        <input id="super-admin-mobile-search" type="search" name="q" value="{{ $searchTerm }}" maxlength="100" placeholder="Search users and institutions" class="min-h-10 w-full rounded-xl border border-slate-200 bg-slate-50 pl-9 pr-3 text-xs outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100">
                    </div>
                </form>
            </header>

            <main id="main-content" class="mx-auto min-h-[calc(100vh-4.5rem)] max-w-[1600px] px-4 pb-24 pt-6 sm:px-6 sm:pt-8 lg:px-8 lg:pb-8">
                @if (session('status'))
                    <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <p class="font-semibold">Please correct the highlighted information.</p>
                        <ul class="mt-2 list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('super-admin-content')
                <footer class="mt-12 border-t border-slate-200 py-6 text-center text-xs leading-5 text-slate-500">
                    <p>© {{ now()->year }} NJI Academy · Platform administration</p>
                    <p class="mt-1">Administrative changes must follow platform permissions, ownership, and audit requirements.</p>
                </footer>
            </main>
        </div>
    </div>

    <nav aria-label="Super Admin mobile navigation" class="fixed inset-x-0 bottom-0 z-30 grid grid-cols-4 border-t border-slate-200 bg-white/95 px-2 pb-[env(safe-area-inset-bottom)] pt-2 shadow-[0_-8px_24px_rgba(15,23,42,0.06)] backdrop-blur lg:hidden">
        <a href="{{ route('super-admin.dashboard') }}#overview" class="flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-[10px] font-semibold text-slate-600 hover:text-blue-700"><i data-lucide="layout-dashboard" class="h-5 w-5"></i>Overview</a>
        <a href="{{ route('super-admin.dashboard') }}#product-overview" class="flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-[10px] font-semibold text-slate-600 hover:text-blue-700"><i data-lucide="boxes" class="h-5 w-5"></i>Products</a>
        <a href="{{ route('super-admin.dashboard') }}#financial-overview" class="flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-[10px] font-semibold text-slate-600 hover:text-blue-700"><i data-lucide="chart-no-axes-combined" class="h-5 w-5"></i>Finance</a>
        <a href="{{ route('super-admin.dashboard') }}#pending-actions" class="flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-[10px] font-semibold text-slate-600 hover:text-blue-700"><i data-lucide="list-checks" class="h-5 w-5"></i>Actions</a>
    </nav>
@endsection
