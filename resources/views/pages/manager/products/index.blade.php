@extends('layouts.manager')

@section('manager-content')
    <section class="space-y-8">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-700">Product management</p>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">HND exam-preparation catalogue</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Create preparation packages, choose their platform courses, set XAF pricing, and manage availability.</p>
            </div>
            <span class="inline-flex min-h-10 items-center gap-2 rounded-xl border border-blue-100 bg-blue-50 px-3 text-xs font-bold text-blue-900"><i data-lucide="shield-check" class="h-4 w-4"></i>{{ $product->name }}</span>
        </div>

        <div class="grid gap-3 sm:grid-cols-3">
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-700"><i data-lucide="package" class="h-4 w-4"></i></span><p class="mt-3 text-xs font-semibold text-slate-500">Exam preparation packages</p><p class="mt-1 text-2xl font-bold text-slate-950">{{ number_format($packages->total()) }}</p></article>
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700"><i data-lucide="book-open-check" class="h-4 w-4"></i></span><p class="mt-3 text-xs font-semibold text-slate-500">Available platform courses</p><p class="mt-1 text-2xl font-bold text-slate-950">{{ number_format($courses->count()) }}</p></article>
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700"><i data-lucide="banknote" class="h-4 w-4"></i></span><p class="mt-3 text-xs font-semibold text-slate-500">Currency</p><p class="mt-1 text-2xl font-bold text-slate-950">XAF</p></article>
        </div>

        <section id="create-package" class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm sm:p-6">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.12em] text-blue-700">New exam-prep product</p>
                <h2 class="mt-1 text-lg font-bold text-slate-950">Create a preparation package</h2>
                <p class="mt-1 text-xs leading-5 text-slate-500">New packages start as drafts. Select platform-owned courses; institution-owned courses are not available in this catalogue.</p>
            </div>
            @if ($courses->isEmpty())
                <p class="mt-4 rounded-xl bg-amber-50 p-4 text-sm text-amber-900">Create platform courses in the <a href="{{ route('manager.academics.index') }}#courses" class="font-bold underline">academic catalogue</a> before configuring a package.</p>
            @else
                <form method="POST" action="{{ route('manager.packages.store') }}" class="mt-5 grid gap-3 rounded-xl bg-slate-50 p-4 sm:grid-cols-2 xl:grid-cols-4">
                    @csrf
                    <label class="text-xs font-semibold text-slate-600">Package key<input name="key" required maxlength="96" placeholder="hnd-accounting-prep" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label>
                    <label class="text-xs font-semibold text-slate-600">Package name<input name="name" required maxlength="255" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label>
                    <label class="text-xs font-semibold text-slate-600">Package type<select name="package_type" required class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"><option value="exam_prep">Exam preparation</option><option value="course_bundle">Course bundle</option><option value="mock_exam">Mock exam</option><option value="revision">Revision</option></select></label>
                    <label class="text-xs font-semibold text-slate-600">Specialty<select name="specialty_id" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"><option value="">All HND specialties</option>@foreach ($specialties as $specialty)<option value="{{ $specialty->id }}">{{ $specialty->name }} · {{ $specialty->programme->name }}</option>@endforeach</select></label>
                    <label class="text-xs font-semibold text-slate-600">HND level<select name="level_id" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"><option value="">All HND levels</option>@foreach ($levels as $level)<option value="{{ $level->id }}">{{ $level->name }}</option>@endforeach</select></label>
                    <label class="text-xs font-semibold text-slate-600 sm:col-span-2 xl:col-span-3">Included platform courses<select name="course_ids[]" required multiple size="4" class="mt-1.5 w-full rounded-lg border-slate-200 text-sm">@foreach ($courses as $course)<option value="{{ $course->id }}">{{ $course->name }} · {{ $course->code }} · {{ ucfirst($course->status) }}</option>@endforeach</select><span class="mt-1 block font-normal text-slate-500">Use Ctrl or Command to select multiple courses.</span></label>
                    <label class="text-xs font-semibold text-slate-600 sm:col-span-2 xl:col-span-4">Package description<textarea name="description" rows="2" maxlength="10000" class="mt-1.5 w-full rounded-lg border-slate-200 text-sm"></textarea></label>
                    <button class="min-h-11 rounded-xl bg-blue-800 px-5 text-sm font-bold text-white hover:bg-blue-900 sm:col-span-2 xl:col-span-4">Create draft package</button>
                </form>
            @endif
        </section>

        <section class="space-y-4">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div><p class="text-xs font-bold uppercase tracking-[0.12em] text-blue-700">Catalogue</p><h2 class="mt-1 text-lg font-bold text-slate-950">Preparation packages</h2></div>
                <p class="text-xs text-slate-500">Orders, payments, refunds and revenue are not part of this workspace.</p>
            </div>
            @forelse ($packages as $package)
                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex flex-col gap-4 border-b border-slate-100 bg-slate-50/70 p-5 sm:flex-row sm:items-start sm:justify-between sm:p-6">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-base font-bold text-slate-950">{{ $package->name }}</h3>
                                <span @class(['rounded-full px-2.5 py-1 text-[10px] font-bold capitalize', 'bg-emerald-50 text-emerald-700' => $package->status === 'active', 'bg-slate-200 text-slate-600' => $package->status === 'draft', 'bg-red-50 text-red-700' => $package->status === 'archived'])>{{ $package->status }}</span>
                            </div>
                            <p class="mt-1 text-xs text-slate-500">{{ $package->key }} · {{ str_replace('_', ' ', $package->package_type ?? 'exam_prep') }} · {{ $package->specialty?->name ?? 'All specialties' }} · {{ $package->level?->name ?? 'All levels' }}</p>
                            <p class="mt-3 text-xs leading-5 text-slate-600">{{ $package->description ?: 'No package description provided.' }}</p>
                        </div>
                        <div class="shrink-0 rounded-xl bg-white px-4 py-3 text-right ring-1 ring-slate-200">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Configured XAF price</p>
                            <p class="mt-1 text-lg font-bold text-blue-950">
                                @if ($package->prices->isNotEmpty())
                                    {{ number_format($package->prices->first()->amount) }} <span class="text-xs">XAF</span>
                                @else
                                    <span class="text-sm text-slate-400">Not set</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="grid gap-5 p-5 sm:p-6 xl:grid-cols-2">
                        <form method="POST" action="{{ route('manager.packages.update', $package) }}" class="space-y-3 rounded-xl bg-slate-50 p-4">
                            @csrf @method('PUT')
                            <h4 class="text-sm font-bold text-slate-800">Package configuration</h4>
                            <div class="grid gap-3 sm:grid-cols-2"><label class="text-xs font-semibold text-slate-600">Package key<input name="key" value="{{ $package->key }}" required maxlength="96" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label><label class="text-xs font-semibold text-slate-600">Package name<input name="name" value="{{ $package->name }}" required maxlength="255" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label></div>
                            <div class="grid gap-3 sm:grid-cols-3">
                                <label class="text-xs font-semibold text-slate-600">Package type<select name="package_type" required class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm">@foreach (['exam_prep' => 'Exam preparation', 'course_bundle' => 'Course bundle', 'mock_exam' => 'Mock exam', 'revision' => 'Revision'] as $type => $label)<option value="{{ $type }}" @selected(($package->package_type ?? 'exam_prep') === $type)>{{ $label }}</option>@endforeach</select></label>
                                <label class="text-xs font-semibold text-slate-600">Specialty<select name="specialty_id" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"><option value="">All specialties</option>@foreach ($specialties as $specialty)<option value="{{ $specialty->id }}" @selected($package->specialty_id === $specialty->id)>{{ $specialty->name }}</option>@endforeach</select></label>
                                <label class="text-xs font-semibold text-slate-600">HND level<select name="level_id" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"><option value="">All levels</option>@foreach ($levels as $level)<option value="{{ $level->id }}" @selected($package->level_id === $level->id)>{{ $level->name }}</option>@endforeach</select></label>
                            </div>
                            <label class="block text-xs font-semibold text-slate-600">Included platform courses<select name="course_ids[]" required multiple size="5" class="mt-1.5 w-full rounded-lg border-slate-200 text-sm">@foreach ($courses as $course)<option value="{{ $course->id }}" @selected($package->items->contains('course_id', $course->id))>{{ $course->name }} · {{ $course->code }} · {{ ucfirst($course->status) }}</option>@endforeach</select><span class="mt-1 block font-normal text-slate-500">Only platform-owned courses can be bundled.</span></label>
                            <label class="block text-xs font-semibold text-slate-600">Description<textarea name="description" rows="2" maxlength="10000" class="mt-1.5 w-full rounded-lg border-slate-200 text-sm">{{ $package->description }}</textarea></label>
                            <button class="min-h-10 rounded-lg border border-slate-200 bg-white px-4 text-sm font-bold text-slate-700 hover:bg-slate-100">Save package configuration</button>
                        </form>

                        <div class="space-y-4">
                            <section class="rounded-xl border border-slate-200 p-4">
                                <div class="flex flex-wrap items-center justify-between gap-3"><h4 class="text-sm font-bold text-slate-800">Pricing in XAF</h4><span class="text-[10px] text-slate-500">{{ $package->prices->count() }} price option(s)</span></div>
                                <div class="mt-3 space-y-3">
                                    @forelse ($package->prices as $price)
                                        <form method="POST" action="{{ route('manager.packages.price', $package) }}" class="grid gap-2 rounded-lg bg-slate-50 p-3 sm:grid-cols-[1fr_1fr_auto]">
                                            @csrf @method('PUT')
                                            <label class="text-[11px] font-semibold text-slate-600">{{ ucfirst(str_replace('_', ' ', $price->billing_interval)) }} amount (XAF)<input type="number" name="amount" min="1" max="9999999999" value="{{ $price->amount }}" required class="mt-1 min-h-9 w-full rounded-lg border-slate-200 text-xs"></label>
                                            <input type="hidden" name="billing_interval" value="{{ $price->billing_interval }}">
                                            <div class="self-end pb-2 text-[11px] font-semibold text-slate-600">{{ ucfirst(str_replace('_', ' ', $price->billing_interval)) }} billing</div>
                                            <button class="min-h-9 self-end rounded-lg border border-slate-200 bg-white px-3 text-xs font-bold text-slate-700 hover:bg-slate-100">Save price</button>
                                        </form>
                                    @empty
                                        <form method="POST" action="{{ route('manager.packages.price', $package) }}" class="grid gap-2 rounded-lg bg-slate-50 p-3 sm:grid-cols-[1fr_1fr_auto]">
                                            @csrf @method('PUT')
                                            <label class="text-[11px] font-semibold text-slate-600">Amount (XAF)<input type="number" name="amount" min="1" max="9999999999" required class="mt-1 min-h-9 w-full rounded-lg border-slate-200 text-xs"></label>
                                            <label class="text-[11px] font-semibold text-slate-600">Billing interval<select name="billing_interval" required class="mt-1 min-h-9 w-full rounded-lg border-slate-200 text-xs"><option value="one_time">One time</option><option value="monthly">Monthly</option><option value="yearly">Yearly</option></select></label>
                                            <button class="min-h-9 self-end rounded-lg bg-blue-800 px-3 text-xs font-bold text-white hover:bg-blue-900">Add price</button>
                                        </form>
                                    @endforelse
                                </div>
                            </section>
                            <form method="POST" action="{{ route('manager.packages.status', $package) }}" class="flex flex-col gap-3 rounded-xl border border-slate-200 p-4 sm:flex-row sm:items-end">
                                @csrf @method('PATCH')
                                <label class="flex-1 text-xs font-semibold text-slate-600">Availability status<select name="status" required class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"><option value="draft" @selected($package->status === 'draft')>Draft</option><option value="active" @selected($package->status === 'active')>Active</option><option value="archived" @selected($package->status === 'archived')>Archived</option></select></label>
                                <button class="min-h-10 rounded-lg bg-slate-900 px-4 text-sm font-bold text-white hover:bg-slate-800">Save availability</button>
                            </form>
                        </div>
                    </div>

                    <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                        <h4 class="text-xs font-bold uppercase tracking-wide text-slate-600">Included courses ({{ $package->items_count }})</h4>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @forelse ($package->items as $item)
                                @if ($item->course)
                                    <span class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-medium text-slate-700">{{ $item->course->name }} <span class="text-slate-400">· {{ $item->course->code }}</span></span>
                                @endif
                            @empty
                                <p class="text-xs text-slate-500">No course inclusions configured.</p>
                            @endforelse
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-700"><i data-lucide="package-plus" class="h-6 w-6"></i></span>
                    <h3 class="mt-4 text-sm font-bold text-slate-900">No exam-preparation packages yet</h3>
                    <p class="mt-1 text-xs text-slate-500">Create the first package using platform course content.</p>
                </div>
            @endforelse
            {{ $packages->links() }}
        </section>
    </section>
@endsection
