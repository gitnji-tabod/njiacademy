@extends('layouts.app')

@section('title', 'Manager workspace | NJI Academy')
@section('body-class', 'min-h-screen bg-slate-50 text-slate-900 antialiased')

@section('content')
    <div class="min-h-screen lg:flex">
        @include('pages.manager.partials.sidebar')

        <button id="manager-sidebar-overlay" type="button" class="fixed inset-0 z-40 hidden bg-slate-950/40 backdrop-blur-sm lg:hidden" aria-label="Close manager navigation"></button>

        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/95 backdrop-blur">
                <div class="mx-auto flex h-[4.5rem] max-w-[1500px] items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                    <div class="flex min-w-0 items-center gap-3">
                        <button
                            type="button"
                            data-sidebar-toggle
                            aria-label="Open manager navigation"
                            aria-expanded="false"
                            aria-controls="manager-sidebar"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-600 transition hover:bg-slate-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 lg:hidden"
                        >
                            <i data-lucide="menu" class="h-5 w-5"></i>
                        </button>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-slate-900 sm:text-base">NJI Academy · Manager</p>
                            <p class="hidden truncate text-xs text-slate-500 sm:block">Academic content and exam-preparation catalogue</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 sm:gap-4">
                        @if (auth()->user()->hasPlatformPermission('content.review'))
                            <a href="{{ route('manager.content.index') }}#review-queue" class="inline-flex min-h-10 items-center gap-2 rounded-xl border border-blue-100 bg-blue-50 px-3 text-xs font-semibold text-blue-800 transition hover:bg-blue-100">
                                <i data-lucide="bell" class="h-4 w-4"></i>
                                <span class="hidden sm:inline">Review queue</span>
                            </a>
                        @endif
                        <div class="hidden h-8 w-px bg-slate-200 sm:block"></div>
                        <details class="group relative">
                            <summary class="flex min-h-10 cursor-pointer list-none items-center gap-2.5 rounded-xl px-2 py-1 hover:bg-slate-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-700">
                                <span class="hidden max-w-40 text-right sm:block">
                                    <span class="block truncate text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</span>
                                    <span class="block text-[11px] text-slate-500">Content manager</span>
                                </span>
                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-800">
                                    {{ str(auth()->user()->name)->explode(' ')->map(fn ($part) => str($part)->substr(0, 1))->take(2)->implode('') }}
                                </span>
                                <i data-lucide="chevron-down" class="hidden h-4 w-4 text-slate-400 sm:block"></i>
                            </summary>
                            <div class="absolute right-0 top-full z-50 mt-2 w-64 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl">
                                <a href="{{ route('manager.profile') }}" class="flex rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">My profile</a>
                                <div class="my-1 border-t border-slate-100"></div>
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
            </header>

            <main id="main-content" class="mx-auto min-h-[calc(100vh-4.5rem)] max-w-[1500px] px-4 pb-24 pt-6 sm:px-6 sm:pt-8 lg:px-8 lg:pb-8">
                @if (session('status'))
                    <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                        {{ session('status') }}
                    </div>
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

                @yield('manager-content')
                <footer class="mt-12 border-t border-slate-200 py-6 text-center text-xs leading-5 text-slate-500">
                    <p>© {{ now()->year }} NJI Academy · Academic content and catalogue management</p>
                    <p class="mt-1">Institution-owned materials remain subject to their ownership and licensing terms.</p>
                </footer>
            </main>
        </div>
    </div>

    <nav aria-label="Manager mobile navigation" class="fixed inset-x-0 bottom-0 z-30 grid grid-cols-4 border-t border-slate-200 bg-white/95 px-2 pb-[env(safe-area-inset-bottom)] pt-2 shadow-[0_-8px_24px_rgba(15,23,42,0.06)] backdrop-blur lg:hidden">
        <a href="{{ route('manager.dashboard') }}" class="flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-[10px] font-semibold text-slate-600 hover:text-blue-700"><i data-lucide="layout-dashboard" class="h-5 w-5"></i>Overview</a>
        @if (auth()->user()->hasPlatformPermission('academics.manage'))
            <a href="{{ route('manager.academics.index') }}" class="flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-[10px] font-semibold text-slate-600 hover:text-blue-700"><i data-lucide="book-open" class="h-5 w-5"></i>Academics</a>
        @endif
        @if (auth()->user()->hasPlatformPermission('content.manage'))
            <a href="{{ route('manager.content.index') }}" class="flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-[10px] font-semibold text-slate-600 hover:text-blue-700"><i data-lucide="file-check-2" class="h-5 w-5"></i>Content</a>
        @endif
        @if (auth()->user()->hasPlatformPermission('products.manage'))
            <a href="{{ route('manager.products.index') }}" class="flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-[10px] font-semibold text-slate-600 hover:text-blue-700"><i data-lucide="package" class="h-5 w-5"></i>Products</a>
        @endif
    </nav>
@endsection
