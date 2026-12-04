@extends('layouts.manager')

@section('manager-content')
    <section class="space-y-8">
        <div class="flex flex-col gap-5 rounded-3xl bg-gradient-to-br from-blue-950 via-blue-900 to-indigo-800 p-6 text-white shadow-sm sm:flex-row sm:items-end sm:justify-between sm:p-8">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-blue-200">{{ now()->format('l, F j, Y') }}</p>
                <h1 class="mt-3 text-2xl font-bold tracking-tight sm:text-3xl">Welcome, {{ $manager->name }}</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-blue-100">Keep the HND learning catalogue accurate, useful, and ready for learners.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('manager.academics.index') }}#courses" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-white px-4 text-sm font-bold text-blue-950 transition hover:bg-blue-50">
                    <i data-lucide="plus" class="h-4 w-4"></i>Create course
                </a>
                <a href="{{ route('manager.content.index') }}#lessons" class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-white/25 px-4 text-sm font-semibold text-white transition hover:bg-white/10">
                    <i data-lucide="file-plus-2" class="h-4 w-4"></i>Create lesson
                </a>
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['Departments', 'departments', 'building-2'],
                ['Specialties', 'specialties', 'graduation-cap'],
                ['Platform courses', 'courses', 'book-open'],
                ['Course modules', 'modules', 'layers-3'],
                ['Lessons', 'lessons', 'notebook-tabs'],
                ['Published lessons', 'published_lessons', 'badge-check'],
                ['Draft lessons', 'draft_lessons', 'file-pen-line'],
                ['Active prep packages', 'active_packages', 'package-check'],
            ] as [$label, $key, $icon])
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-4">
                        <p class="text-xs font-semibold text-slate-500">{{ $label }}</p>
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-700"><i data-lucide="{{ $icon }}" class="h-4 w-4"></i></span>
                    </div>
                    <p class="mt-4 text-2xl font-bold tracking-tight text-slate-900">{{ number_format($statistics[$key]) }}</p>
                </article>
            @endforeach
        </div>

        <div class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-blue-700">Content management</p>
                        <h2 class="mt-1 text-lg font-bold text-slate-900">Review and keep learning moving</h2>
                    </div>
                    @if (auth()->user()->hasPlatformPermission('content.review'))
                        <a href="{{ route('manager.content.index') }}#review-queue" class="inline-flex min-h-10 items-center gap-2 rounded-xl border border-slate-200 px-3 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                            <i data-lucide="clipboard-check" class="h-4 w-4"></i>Review content
                        </a>
                    @endif
                </div>
                <div class="mt-5 grid gap-3 sm:grid-cols-3">
                    <div class="rounded-xl bg-blue-50 p-4">
                        <p class="text-xs font-medium text-blue-800">Awaiting review</p>
                        <p class="mt-2 text-2xl font-bold text-blue-950">{{ number_format($statistics['pending_reviews']) }}</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-medium text-slate-600">Recently updated courses</p>
                        <p class="mt-2 text-2xl font-bold text-slate-900">{{ $recentCourses->count() }}</p>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-medium text-slate-600">Recently updated lessons</p>
                        <p class="mt-2 text-2xl font-bold text-slate-900">{{ $recentLessons->count() }}</p>
                    </div>
                </div>
                <div class="mt-6 grid gap-6 lg:grid-cols-2">
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Recently updated courses</h3>
                        @forelse ($recentCourses as $course)
                            <div class="mt-3 flex items-start justify-between gap-3 border-b border-slate-100 pb-3 last:border-0">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-800">{{ $course->name }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $course->code }} · {{ $course->department?->name ?? 'Shared course' }}</p>
                                </div>
                                <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold capitalize text-slate-600">{{ str_replace('_', ' ', $course->status) }}</span>
                            </div>
                        @empty
                            <p class="mt-3 rounded-xl bg-slate-50 p-4 text-sm text-slate-500">No platform courses have been created yet.</p>
                        @endforelse
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Recently updated lessons</h3>
                        @forelse ($recentLessons as $lesson)
                            <div class="mt-3 flex items-start justify-between gap-3 border-b border-slate-100 pb-3 last:border-0">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-800">{{ $lesson->title }}</p>
                                    <p class="mt-1 truncate text-xs text-slate-500">{{ $lesson->courseModule?->course?->name ?? 'Course unavailable' }} · {{ $lesson->courseModule?->title }}</p>
                                </div>
                                <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold capitalize text-slate-600">{{ str_replace('_', ' ', $lesson->status) }}</span>
                            </div>
                        @empty
                            <p class="mt-3 rounded-xl bg-slate-50 p-4 text-sm text-slate-500">No platform lessons have been created yet.</p>
                        @endforelse
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-blue-700">HND exam preparation</p>
                        <h2 class="mt-1 text-lg font-bold text-slate-900">Preparation packages</h2>
                    </div>
                    <a href="{{ route('manager.products.index') }}" class="inline-flex min-h-9 items-center gap-2 rounded-lg px-2 text-xs font-bold text-blue-800 hover:bg-blue-50">Manage <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i></a>
                </div>
                <div class="mt-5 space-y-3">
                    @forelse ($packages as $package)
                        <article class="rounded-xl border border-slate-100 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-slate-800">{{ $package->name }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $package->items_count }} included course{{ $package->items_count === 1 ? '' : 's' }} · {{ $package->specialty?->name ?? 'All specialties' }}</p>
                                </div>
                                <span class="rounded-full px-2.5 py-1 text-[10px] font-bold capitalize {{ $package->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $package->status }}</span>
                            </div>
                            <p class="mt-3 text-sm font-bold text-blue-900">
                                @if ($package->prices->isNotEmpty())
                                    {{ number_format($package->prices->first()->amount) }} XAF
                                @else
                                    Price not configured
                                @endif
                            </p>
                        </article>
                    @empty
                        <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">No exam-preparation packages are configured yet.</p>
                    @endforelse
                </div>
                <p class="mt-4 rounded-xl bg-amber-50 px-4 py-3 text-xs leading-5 text-amber-900">This overview shows catalogue configuration only. It does not expose orders, payment records, or revenue.</p>
            </section>
        </div>
    </section>
@endsection
