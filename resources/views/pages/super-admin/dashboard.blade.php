@extends('layouts.super-admin')

@section('super-admin-content')
    <div class="space-y-8">
        <section id="overview" class="flex flex-col gap-5 rounded-3xl bg-gradient-to-br from-blue-950 via-blue-900 to-indigo-800 p-6 text-white shadow-sm sm:flex-row sm:items-end sm:justify-between sm:p-8">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-blue-200">{{ now()->format('l, F j, Y') }}</p>
                <h1 class="mt-3 text-2xl font-bold tracking-tight sm:text-3xl">Welcome, {{ $admin->name }}</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-blue-100">A live view of NJI Academy’s users, institutions, learning products, and financial activity.</p>
            </div>
            <a href="{{ route('super-admin.applications.index') }}" class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-4 text-sm font-bold text-blue-950 transition hover:bg-blue-50">
                <i data-lucide="clipboard-check" class="h-4 w-4"></i>Review applications
            </a>
        </section>

        @if ($searchResults !== null)
            <section id="search-results" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-blue-700">Global search</p>
                        <h2 class="mt-1 text-lg font-bold text-slate-900">Results for “{{ $searchTerm }}”</h2>
                    </div>
                    <a href="{{ route('super-admin.dashboard') }}" class="text-xs font-semibold text-slate-500 hover:text-blue-700">Clear search</a>
                </div>
                <div class="mt-5 grid gap-5 lg:grid-cols-2">
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Users</h3>
                        <div class="mt-3 divide-y divide-slate-100">
                            @forelse ($searchResults['users'] as $user)
                                <div class="flex items-center justify-between gap-3 py-3">
                                    <div class="min-w-0"><p class="truncate text-sm font-semibold text-slate-800">{{ $user->name }}</p><p class="truncate text-xs text-slate-500">{{ $user->email }}</p></div>
                                    <span class="shrink-0 text-[10px] font-semibold capitalize text-slate-500">{{ str_replace('_', ' ', $user->account_status) }}</span>
                                </div>
                            @empty
                                <p class="py-3 text-xs text-slate-500">No matching users.</p>
                            @endforelse
                        </div>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Institutions</h3>
                        <div class="mt-3 divide-y divide-slate-100">
                            @forelse ($searchResults['institutions'] as $institution)
                                <div class="flex items-center justify-between gap-3 py-3">
                                    <div class="min-w-0"><p class="truncate text-sm font-semibold text-slate-800">{{ $institution->name }}</p><p class="truncate text-xs text-slate-500">{{ $institution->contact_email }}</p></div>
                                    <span class="shrink-0 text-[10px] font-semibold capitalize text-slate-500">{{ str_replace('_', ' ', $institution->status) }}</span>
                                </div>
                            @empty
                                <p class="py-3 text-xs text-slate-500">No matching institutions.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <section aria-label="Platform statistics">
            <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    ['Total users', 'users', 'users-round', 'All registered accounts'],
                    ['Active students', 'students', 'graduation-cap', 'Across platform and institutions'],
                    ['Active tutors', 'tutors', 'presentation', 'Current role assignments'],
                    ['Registered institutions', 'institutions', 'building-2', 'Approved institution records'],
                    ['Applications awaiting review', 'pending_applications', 'clipboard-clock', 'Submitted applications'],
                    ['Active institution licences', 'active_licences', 'badge-check', 'Within their licence dates'],
                    ['Active products', 'active_products', 'boxes', 'Across all product lines'],
                    ['Published courses', 'published_courses', 'book-open-check', 'Platform and institution courses'],
                ] as [$label, $key, $icon, $caption])
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-xs font-semibold text-slate-500">{{ $label }}</p>
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-700"><i data-lucide="{{ $icon }}" class="h-4 w-4"></i></span>
                        </div>
                        <p class="mt-4 text-2xl font-bold tracking-tight text-slate-900">{{ number_format($statistics[$key]) }}</p>
                        <p class="mt-1 text-[11px] text-slate-500">{{ $caption }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section id="product-overview" class="space-y-4">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-blue-700">Three business lines</p>
                    <h2 class="mt-1 text-lg font-bold text-slate-900">Product overview</h2>
                </div>
                <p class="text-xs text-slate-500">Live counts from platform records</p>
            </div>
            <div class="grid gap-4 xl:grid-cols-3">
                @foreach ($productOverview as $product)
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <div class="flex items-start gap-3">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700"><i data-lucide="{{ $product['icon'] }}" class="h-5 w-5"></i></span>
                            <div class="min-w-0">
                                <h3 class="text-sm font-bold text-slate-900">{{ $product['title'] }}</h3>
                                <p class="mt-1 text-xs leading-5 text-slate-500">{{ $product['description'] }}</p>
                            </div>
                        </div>
                        <dl class="mt-5 divide-y divide-slate-100">
                            @foreach ($product['metrics'] as $metric)
                                <div class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                                    <dt class="text-xs text-slate-500">{{ $metric['label'] }}</dt>
                                    <dd class="text-sm font-bold text-slate-900">{{ number_format($metric['value']) }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </article>
                @endforeach
            </div>
        </section>

        <section id="financial-overview" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-blue-700">Commerce & finance</p>
                    <h2 class="mt-1 text-lg font-bold text-slate-900">Verified payment activity</h2>
                    <p class="mt-1 text-xs text-slate-500">{{ $periodLabel }} · Amounts shown in XAF</p>
                </div>
                <form method="GET" action="{{ route('super-admin.dashboard') }}" class="flex items-center gap-2">
                    @if ($searchTerm !== '')
                        <input type="hidden" name="q" value="{{ $searchTerm }}">
                    @endif
                    <label for="finance-period" class="text-xs font-semibold text-slate-600">Period</label>
                    <select id="finance-period" name="period" onchange="this.form.submit()" class="min-h-10 rounded-xl border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-700 focus:border-blue-400 focus:outline-none focus:ring-4 focus:ring-blue-100">
                        @foreach (['30' => 'Last 30 days', '90' => 'Last 90 days', '365' => 'Last 12 months', 'all' => 'All time'] as $key => $label)
                            <option value="{{ $key }}" @selected($period === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            <div class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-6">
                @foreach ([
                    ['Gross verified collections', $financialSummary['gross_collections'], 'bg-blue-50 text-blue-900'],
                    ['Processed refunds', $financialSummary['processed_refunds'], 'bg-amber-50 text-amber-900'],
                    ['Net collections', $financialSummary['net_collections'], 'bg-emerald-50 text-emerald-900'],
                ] as [$label, $amount, $classes])
                    <article class="rounded-xl p-4 {{ $classes }}">
                        <p class="text-[11px] font-semibold">{{ $label }}</p>
                        <p class="mt-3 text-lg font-bold">{{ number_format($amount) }} <span class="text-xs font-semibold">XAF</span></p>
                    </article>
                @endforeach
                @foreach ([
                    ['Verified payments', 'verified_payments'],
                    ['Awaiting verification', 'pending_payments'],
                    ['Failed payments', 'failed_payments'],
                ] as [$label, $key])
                    <article class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-[11px] font-semibold text-slate-500">{{ $label }}</p>
                        <p class="mt-3 text-lg font-bold text-slate-900">{{ number_format($financialSummary[$key]) }}</p>
                    </article>
                @endforeach
            </div>
            <p class="mt-4 text-[11px] leading-5 text-slate-500">Gross collections include only payments marked paid after verified provider processing. Refunds are subtracted only after processing; orders and entitlements are reported separately.</p>
        </section>

        <div class="grid gap-6 xl:grid-cols-[1.3fr_0.7fr]">
            <section id="activity" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-end justify-between gap-3 p-5 sm:p-6">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-blue-700">Platform activity</p>
                        <h2 class="mt-1 text-lg font-bold text-slate-900">Recent operations</h2>
                    </div>
                    <span class="text-xs text-slate-500">Latest user, institution, commerce, content, and partnership events</span>
                </div>
                @if ($activity->isNotEmpty())
                    <div class="divide-y divide-slate-100">
                        @foreach ($activity as $item)
                            <article class="flex items-start gap-3 px-5 py-4 sm:px-6">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600"><i data-lucide="{{ $item['icon'] }}" class="h-4 w-4"></i></span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                        <p class="text-xs font-bold text-slate-800">{{ $item['title'] }}</p>
                                        @if ($item['status'])
                                            <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[9px] font-semibold capitalize text-slate-600">{{ str_replace('_', ' ', $item['status']) }}</span>
                                        @endif
                                    </div>
                                    <p class="mt-1 truncate text-xs text-slate-500">{{ $item['detail'] }}</p>
                                    <p class="mt-1 text-[10px] text-slate-400">{{ $item['occurred_at']?->format('M j, Y · g:i A') ?? 'Date unavailable' }}</p>
                                </div>
                                @if ($item['amount'])
                                    <p class="shrink-0 text-xs font-bold text-slate-700">{{ $item['amount'] }}</p>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="px-5 pb-6 text-sm text-slate-500">No platform activity has been recorded yet.</p>
                @endif
            </section>

            <section id="pending-actions" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-blue-700">Needs attention</p>
                        <h2 class="mt-1 text-lg font-bold text-slate-900">Pending actions</h2>
                    </div>
                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-800">{{ number_format($attentionCount) }} total</span>
                </div>
                @if ($pendingActions->isNotEmpty())
                    <div class="mt-5 space-y-2">
                        @foreach ($pendingActions as $action)
                            <article class="flex items-center gap-3 rounded-xl border border-slate-100 p-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-700"><i data-lucide="{{ $action['icon'] }}" class="h-4 w-4"></i></span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-bold text-slate-800">{{ $action['label'] }}</p>
                                    <p class="mt-1 text-[10px] leading-4 text-slate-500">{{ $action['description'] }}</p>
                                </div>
                                <span class="text-sm font-bold text-slate-900">{{ number_format($action['count']) }}</span>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="mt-5 rounded-xl bg-emerald-50 p-4 text-sm font-medium text-emerald-800">No pending operational actions were found.</p>
                @endif
                <p class="mt-4 border-t border-slate-100 pt-4 text-[10px] leading-5 text-slate-500">Security alerts and infrastructure health are not shown here because this application does not yet provide structured alerting or health telemetry.</p>
            </section>
        </div>
    </div>
@endsection
