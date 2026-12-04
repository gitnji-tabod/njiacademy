@extends('layouts.app')

@section('title', $screenTitle . ' | NJI Academy')
@section('body-class', 'min-h-screen bg-slate-50 text-slate-900 antialiased')

@section('content')
    <div class="student-portal min-h-screen lg:flex">
        @include('pages.student.partials.sidebar')

        <div id="student-sidebar-overlay" class="fixed inset-0 z-40 hidden bg-slate-950/40 backdrop-blur-sm lg:hidden" aria-hidden="true"></div>

        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/95 backdrop-blur">
                <div class="mx-auto flex h-[4.5rem] max-w-[1500px] items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                    <div class="flex min-w-0 items-center gap-3">
                        <button
                            type="button"
                            data-sidebar-toggle
                            aria-label="Open student navigation"
                            aria-expanded="false"
                            aria-controls="student-sidebar"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-600 transition hover:bg-slate-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 lg:hidden"
                        >
                            <i data-lucide="menu" class="h-5 w-5"></i>
                        </button>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-slate-900 sm:text-base">{{ $screenTitle }}</p>
                            <p class="hidden truncate text-xs text-slate-500 sm:block">{{ $screenSubtitle }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 sm:gap-4">
                        <a href="{{ route('student.screen', ['screen' => 'catalogue']) }}" class="hidden items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-800 sm:inline-flex">
                            <i data-lucide="search" class="h-4 w-4"></i>
                            <span>Explore courses</span>
                        </a>
                        <div class="hidden h-8 w-px bg-slate-200 sm:block"></div>
                        <div class="flex items-center gap-2.5">
                            <div class="hidden text-right sm:block">
                                <p class="max-w-40 truncate text-sm font-semibold text-slate-800">{{ $student->name }}</p>
                                <p class="text-[11px] text-slate-500">Independent learner</p>
                            </div>
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-800" aria-label="Student account">
                                {{ str($student->name)->explode(' ')->map(fn ($part) => str($part)->substr(0, 1))->take(2)->implode('') }}
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main id="main-content" class="mx-auto min-h-[calc(100vh-4.5rem)] max-w-[1500px] px-4 pb-24 pt-6 sm:px-6 sm:pt-8 lg:px-8 lg:pb-8">
                @yield('student-content')
                <footer class="mt-12 border-t border-slate-200 py-6 text-center text-xs leading-5 text-slate-500">
                    <p>© {{ now()->year }} NJI Academy. Learn with confidence.</p>
                    <p class="mt-1">NJI Academy provides exam preparation resources; it does not award HND qualifications.</p>
                </footer>
            </main>
        </div>
    </div>

    <nav aria-label="Mobile navigation" class="fixed inset-x-0 bottom-0 z-30 grid grid-cols-4 border-t border-slate-200 bg-white/95 px-2 pb-[env(safe-area-inset-bottom)] pt-2 shadow-[0_-8px_24px_rgba(15,23,42,0.06)] backdrop-blur lg:hidden">
        @foreach ([
            ['dashboard', 'Home', 'layout-dashboard'],
            ['learning', 'Learning', 'book-open'],
            ['exams', 'Practice', 'clipboard-check'],
            ['profile', 'Account', 'user-round'],
        ] as [$destination, $label, $icon])
            <a href="{{ $destination === 'dashboard' ? route('student.dashboard') : route('student.screen', ['screen' => $destination]) }}"
                @class([
                    'flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-[10px] font-semibold transition',
                    'text-blue-700' => $screen === $destination,
                    'text-slate-500 hover:text-blue-700' => $screen !== $destination,
                ])
                @if ($screen === $destination) aria-current="page" @endif>
                <i data-lucide="{{ $icon }}" class="h-5 w-5"></i>
                {{ $label }}
            </a>
        @endforeach
    </nav>
@endsection

