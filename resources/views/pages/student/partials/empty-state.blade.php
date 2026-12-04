<div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center sm:px-10">
    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-blue-700">
        <i data-lucide="{{ $icon ?? 'book-open' }}" class="h-7 w-7"></i>
    </span>
    <h2 class="mt-5 text-lg font-bold text-slate-900">{{ $title }}</h2>
    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">{{ $description }}</p>
    @if (! empty($actionUrl) && ! empty($actionLabel))
        <a href="{{ $actionUrl }}" class="mt-6 inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-700 px-5 text-sm font-bold text-white transition hover:bg-blue-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-800">
            {{ $actionLabel }}
            <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
        </a>
    @endif
</div>
