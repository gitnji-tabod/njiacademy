@extends('layouts.app')

@section('body-class', 'bg-slate-50 text-slate-800')

@section('content')
    <div class="flex min-h-screen">
        @yield('sidebar')

        <main class="min-w-0 flex-1">
            <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b bg-white px-5 lg:px-8">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleSidebar()" class="rounded-lg p-2 hover:bg-slate-100 lg:hidden" aria-label="Toggle navigation">
                        <i data-lucide="menu"></i>
                    </button>
                    <div>
                        <h2 class="text-lg font-bold">@yield('dashboard-title')</h2>
                        <p class="text-xs text-slate-400">@yield('dashboard-subtitle')</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <button type="button" class="relative p-2 text-slate-500" aria-label="Notifications">
                        <i data-lucide="bell"></i>
                        <span class="absolute right-1 top-1 h-2 w-2 rounded-full bg-red-500"></span>
                    </button>
                    <div class="flex items-center gap-3">
                        <div class="hidden text-right sm:block">
                            <p class="text-sm font-semibold">@yield('profile-name')</p>
                            <p class="text-xs text-slate-400">@yield('profile-role')</p>
                        </div>
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100 font-bold text-green-800">
                            @yield('profile-initials')
                        </div>
                    </div>
                </div>
            </header>

            <div class="mx-auto max-w-7xl p-5 lg:p-8">
                @yield('dashboard-content')
                <footer class="py-8 text-center text-xs text-slate-400">
                    © 2026 NJI ACADEMY · Learn · Build · Grow
                </footer>
            </div>
        </main>
    </div>
@endsection

@push('styles')
    <style>
        .nav-link,
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 10px;
            color: #64748b;
            font-size: 14px;
        }

        .nav-link:hover,
        .sidebar-link:hover {
            background: #f1f5f9;
        }

        .nav-link.active,
        .sidebar-link.active {
            background: #e8f5ed;
            color: #087A3D;
            font-weight: 600;
        }
    </style>
@endpush

@push('scripts')
    <script>
        lucide.createIcons();

        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
        }
    </script>
@endpush
