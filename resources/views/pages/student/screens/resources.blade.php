<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-700">Study library</p>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Learning resources</h1>
        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Published resources attached to courses you can currently access.</p>
    </div>
    <label class="relative block w-full sm:max-w-xs">
        <span class="sr-only">Search resources</span>
        <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
        <input type="search" data-resource-search placeholder="Search resources" class="min-h-10 w-full rounded-xl border border-slate-200 bg-white pl-9 pr-3 text-xs outline-none transition placeholder:text-slate-400 focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
    </label>
</div>

<div class="mt-7 flex flex-wrap gap-2">
    <span class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-3 py-1.5 text-[10px] font-bold text-blue-800"><i data-lucide="lock-keyhole" class="h-3.5 w-3.5"></i>Protected course access</span>
    <span class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1.5 text-[10px] font-semibold text-slate-600"><i data-lucide="download" class="h-3.5 w-3.5"></i>Secure downloads are not connected yet</span>
</div>

@if ($resources->isNotEmpty())
    <div class="mt-5 grid gap-3 md:grid-cols-2">
        @foreach ($resources as $resource)
            <article data-resource-card data-resource-name="{{ mb_strtolower($resource->title . ' ' . ($resource->lesson->courseModule->course->name ?? '')) }}" class="flex items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-4">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-700"><i data-lucide="{{ str_contains($resource->contentAsset->mime_type, 'pdf') ? 'file-text' : 'file' }}" class="h-5 w-5"></i></span>
                    <div class="min-w-0">
                        <h2 class="truncate text-xs font-bold text-slate-900">{{ $resource->title }}</h2>
                        <p class="mt-1 truncate text-[10px] text-slate-500">{{ $resource->lesson->courseModule->course->name }} · {{ $resource->contentAsset->mime_type }}</p>
                    </div>
                </div>
                <button type="button" disabled title="Secure downloads have not been connected" class="inline-flex min-h-9 shrink-0 cursor-not-allowed items-center gap-1.5 rounded-lg border border-slate-200 px-3 text-[10px] font-bold text-slate-400">
                    <i data-lucide="download" class="h-3.5 w-3.5"></i>Unavailable
                </button>
            </article>
        @endforeach
    </div>
    <p data-resource-empty-filter class="mt-4 hidden rounded-xl bg-slate-100 p-4 text-center text-sm text-slate-500">No resources match your search.</p>
@else
    <div class="mt-5">
        @include('pages.student.partials.empty-state', [
            'icon' => 'library',
            'title' => 'No published resources yet',
            'description' => $courses->isEmpty()
                ? 'Resources are listed here when they are published inside a course you can access.'
                : 'No downloadable materials have been published for your accessible courses yet.',
            'actionLabel' => $courses->isEmpty() ? 'Explore courses' : null,
            'actionUrl' => $courses->isEmpty() ? route('student.screen', ['screen' => 'catalogue']) : null,
        ])
    </div>
@endif
