@extends('layouts.manager')

@section('manager-content')
    <section class="space-y-8">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-700">Learning content</p>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Content studio</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Create versioned HND lessons, attach private learning resources, build five-question quizzes, and publish reviewed material.</p>
            </div>
            <a href="#create-lesson" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-800 px-4 text-sm font-bold text-white transition hover:bg-blue-900">
                <i data-lucide="file-plus-2" class="h-4 w-4"></i>Create lesson
            </a>
        </div>

        <div class="grid gap-3 sm:grid-cols-3">
            <a href="#create-lesson" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-blue-200">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-700"><i data-lucide="file-plus-2" class="h-4 w-4"></i></span>
                <span class="mt-3 block text-sm font-bold text-slate-900">Create lesson</span>
                <span class="mt-1 block text-xs text-slate-500">Build learning content under a platform course.</span>
            </a>
            <a href="#review-queue" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-blue-200">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-700"><i data-lucide="clipboard-check" class="h-4 w-4"></i></span>
                <span class="mt-3 block text-sm font-bold text-slate-900">Review queue</span>
                <span class="mt-1 block text-xs text-slate-500">{{ number_format($reviewQueue->total()) }} versions awaiting review.</span>
            </a>
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700"><i data-lucide="paperclip" class="h-4 w-4"></i></span>
                <span class="mt-3 block text-sm font-bold text-slate-900">Private resources</span>
                <span class="mt-1 block text-xs text-slate-500">{{ number_format($resourceCount) }} platform-available file resources.</span>
            </div>
        </div>

        <section id="create-lesson" class="scroll-mt-24 rounded-2xl border border-blue-100 bg-white p-5 shadow-sm sm:p-6">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.12em] text-blue-700">New content</p>
                <h2 class="mt-1 text-lg font-bold text-slate-950">Create a versioned lesson</h2>
                <p class="mt-1 text-xs leading-5 text-slate-500">Choose a platform-owned course module. The first lesson version is saved as a draft.</p>
            </div>
            @if ($modules->isEmpty())
                <p class="mt-4 rounded-xl bg-amber-50 p-4 text-sm text-amber-900">Create a platform course and module in the <a href="{{ route('manager.academics.index') }}#courses" class="font-bold underline">academic catalogue</a> before adding lessons.</p>
            @else
                <form method="POST" action="{{ route('manager.lessons.store') }}" class="mt-5 grid gap-3 rounded-xl bg-slate-50 p-4 sm:grid-cols-2 xl:grid-cols-4">
                    @csrf
                    <label class="text-xs font-semibold text-slate-600 sm:col-span-2 xl:col-span-4">Course module
                        <select name="course_module_id" required class="mt-1.5 min-h-11 w-full rounded-lg border-slate-200 text-sm">
                            <option value="">Select a platform module</option>
                            @foreach ($modules as $module)<option value="{{ $module->id }}">{{ $module->course->name }} · {{ $module->title }} ({{ $module->code }})</option>@endforeach
                        </select>
                    </label>
                    <label class="text-xs font-semibold text-slate-600">Lesson code<input name="code" value="{{ old('code') }}" required maxlength="64" class="mt-1.5 min-h-11 w-full rounded-lg border-slate-200 text-sm"></label>
                    <label class="text-xs font-semibold text-slate-600 sm:col-span-1 xl:col-span-2">Lesson title<input name="title" value="{{ old('title') }}" required maxlength="255" class="mt-1.5 min-h-11 w-full rounded-lg border-slate-200 text-sm"></label>
                    <label class="text-xs font-semibold text-slate-600">Duration (minutes)<input name="estimated_duration_minutes" type="number" min="1" max="1440" value="{{ old('estimated_duration_minutes') }}" class="mt-1.5 min-h-11 w-full rounded-lg border-slate-200 text-sm"></label>
                    <label class="text-xs font-semibold text-slate-600">Position<input name="position" type="number" min="1" max="999" value="{{ old('position', 1) }}" required class="mt-1.5 min-h-11 w-full rounded-lg border-slate-200 text-sm"></label>
                    <label class="text-xs font-semibold text-slate-600 sm:col-span-2 xl:col-span-3">Summary<textarea name="summary" rows="2" maxlength="5000" class="mt-1.5 w-full rounded-lg border-slate-200 text-sm">{{ old('summary') }}</textarea></label>
                    <label class="text-xs font-semibold text-slate-600 sm:col-span-2">Learning objectives<textarea name="learning_objectives" rows="2" maxlength="10000" class="mt-1.5 w-full rounded-lg border-slate-200 text-sm">{{ old('learning_objectives') }}</textarea></label>
                    <label class="text-xs font-semibold text-slate-600 sm:col-span-2 xl:col-span-4">Lesson content<textarea name="body" rows="8" required maxlength="100000" placeholder="Write the lesson content. It will be stored as an immutable version." class="mt-1.5 w-full rounded-lg border-slate-200 text-sm leading-6">{{ old('body') }}</textarea></label>
                    <div class="flex flex-wrap items-center justify-between gap-3 sm:col-span-2 xl:col-span-4"><p class="text-xs text-slate-500">Text is escaped when displayed. Create a new version for content changes.</p><button class="min-h-11 rounded-xl bg-blue-800 px-5 text-sm font-bold text-white hover:bg-blue-900">Create lesson draft</button></div>
                </form>
            @endif
        </section>

        <section id="review-queue" class="scroll-mt-24 rounded-2xl border border-amber-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div><p class="text-xs font-bold uppercase tracking-[0.12em] text-amber-700">Quality assurance</p><h2 class="mt-1 text-lg font-bold text-slate-950">Review queue</h2><p class="mt-1 text-xs text-slate-500">Only platform-owned course versions awaiting review are listed.</p></div>
                <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-800">{{ number_format($reviewQueue->total()) }} awaiting</span>
            </div>
            <div class="mt-4 divide-y divide-slate-100">
                @forelse ($reviewQueue as $version)
                    <article class="py-4">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0">
                                <h3 class="text-sm font-bold text-slate-900">{{ $version->lesson->title }} <span class="font-medium text-slate-500">· v{{ $version->version }}</span></h3>
                                <p class="mt-1 text-xs text-slate-500">{{ $version->lesson->courseModule->course->name }} · submitted by {{ $version->creator?->name ?? 'Former user' }} · {{ $version->created_at?->diffForHumans() }}</p>
                                <details class="mt-3">
                                    <summary class="cursor-pointer text-xs font-semibold text-blue-800">Read lesson version</summary>
                                    <pre class="mt-2 max-h-80 overflow-auto whitespace-pre-wrap rounded-xl bg-slate-50 p-4 text-xs leading-6 text-slate-700">{{ $version->body }}</pre>
                                </details>
                            </div>
                            @if (auth()->user()->hasPlatformPermission('content.review'))
                                <div class="flex shrink-0 flex-wrap gap-2">
                                    <form method="POST" action="{{ route('manager.content.review', $version) }}">@csrf<input type="hidden" name="status" value="approved"><button class="min-h-10 rounded-lg bg-emerald-700 px-3 text-xs font-bold text-white hover:bg-emerald-800">Approve</button></form>
                                    <details class="relative">
                                        <summary class="flex min-h-10 cursor-pointer list-none items-center rounded-lg border border-red-200 px-3 text-xs font-bold text-red-700 hover:bg-red-50">Request changes</summary>
                                        <form method="POST" action="{{ route('manager.content.review', $version) }}" class="absolute right-0 top-full z-10 mt-2 w-[min(22rem,85vw)] rounded-xl border border-slate-200 bg-white p-4 shadow-xl">
                                            @csrf<input type="hidden" name="status" value="rejected"><label class="block text-xs font-semibold text-slate-600">Feedback<textarea name="comments" rows="3" required maxlength="5000" class="mt-1.5 w-full rounded-lg border-slate-200 text-sm"></textarea></label><button class="mt-3 min-h-10 rounded-lg bg-red-700 px-3 text-xs font-bold text-white hover:bg-red-800">Return to author</button>
                                        </form>
                                    </details>
                                </div>
                            @endif
                        </div>
                    </article>
                @empty
                    <p class="py-5 text-sm text-slate-500">The review queue is clear. Drafts appear here after they are submitted for review.</p>
                @endforelse
            </div>
            {{ $reviewQueue->links() }}
        </section>

        <section id="lessons" class="scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div><p class="text-xs font-bold uppercase tracking-[0.12em] text-blue-700">Content library</p><h2 class="mt-1 text-lg font-bold text-slate-950">Platform lessons</h2><p class="mt-1 text-xs text-slate-500">Institution-owned course content is excluded unless a separate workflow explicitly grants platform rights.</p></div>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ number_format($lessons->total()) }} lessons</span>
            </div>
            <div class="mt-5 divide-y divide-slate-100">
                @forelse ($lessons as $lesson)
                    <details class="group py-5">
                        <summary class="flex cursor-pointer list-none items-start justify-between gap-4">
                            <span class="min-w-0">
                                <span class="block truncate text-sm font-bold text-slate-900">{{ $lesson->title }}</span>
                                <span class="mt-1 block truncate text-xs text-slate-500">{{ $lesson->courseModule->course->name }} · {{ $lesson->courseModule->title }} · {{ $lesson->code }}</span>
                                <span class="mt-2 flex flex-wrap gap-2">
                                    <span @class(['rounded-full px-2.5 py-1 text-[10px] font-bold capitalize', 'bg-emerald-50 text-emerald-700' => $lesson->status === 'published', 'bg-slate-100 text-slate-600' => $lesson->status !== 'published'])>{{ str_replace('_', ' ', $lesson->status) }}</span>
                                    <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold text-blue-800">{{ $lesson->versions_count }} versions</span>
                                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold text-slate-600">{{ $lesson->resources->count() }} files · {{ $lesson->links_count }} links · {{ $lesson->quizzes_count }} quiz</span>
                                </span>
                            </span>
                            <i data-lucide="chevron-down" class="mt-1 h-4 w-4 shrink-0 text-slate-400 transition group-open:rotate-180"></i>
                        </summary>
                        <div class="mt-5 space-y-5">
                            <div class="grid gap-5 xl:grid-cols-2">
                                <form method="POST" action="{{ route('manager.lessons.update', $lesson) }}" class="space-y-3 rounded-xl bg-slate-50 p-4">
                                    @csrf @method('PUT')
                                    <h3 class="text-sm font-bold text-slate-800">Lesson details</h3>
                                    <div class="grid gap-3 sm:grid-cols-2"><input name="code" value="{{ $lesson->code }}" required maxlength="64" aria-label="Lesson code" class="min-h-10 rounded-lg border-slate-200 text-sm"><input name="title" value="{{ $lesson->title }}" required maxlength="255" aria-label="Lesson title" class="min-h-10 rounded-lg border-slate-200 text-sm"></div>
                                    <textarea name="summary" rows="2" maxlength="5000" aria-label="Lesson summary" class="w-full rounded-lg border-slate-200 text-sm">{{ $lesson->summary }}</textarea>
                                    <textarea name="learning_objectives" rows="2" maxlength="10000" aria-label="Lesson learning objectives" class="w-full rounded-lg border-slate-200 text-sm">{{ $lesson->learning_objectives }}</textarea>
                                    <div class="grid gap-3 sm:grid-cols-2"><label class="text-xs font-semibold text-slate-600">Duration (minutes)<input name="estimated_duration_minutes" type="number" min="1" max="1440" value="{{ $lesson->estimated_duration_minutes }}" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label><label class="text-xs font-semibold text-slate-600">Position<input name="position" type="number" min="1" max="999" value="{{ $lesson->position }}" required class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label></div>
                                    <button class="min-h-10 rounded-lg border border-slate-200 bg-white px-4 text-sm font-bold text-slate-700 hover:bg-slate-100">Save lesson details</button>
                                </form>
                                <form method="POST" action="{{ route('manager.lessons.versions.store', $lesson) }}" class="space-y-3 rounded-xl border border-slate-200 p-4">
                                    @csrf
                                    <h3 class="text-sm font-bold text-slate-800">Create next content version</h3>
                                    <p class="text-xs text-slate-500">The existing versions remain in the audit history. New versions start as drafts.</p>
                                    <textarea name="body" rows="8" required maxlength="100000" placeholder="Write revised lesson content..." class="w-full rounded-lg border-slate-200 text-sm leading-6"></textarea>
                                    <button class="min-h-10 rounded-lg bg-blue-800 px-4 text-sm font-bold text-white hover:bg-blue-900">Save new version</button>
                                </form>
                            </div>

                            <section class="rounded-xl border border-slate-200 p-4">
                                <h3 class="text-sm font-bold text-slate-800">Version history</h3>
                                <div class="mt-3 space-y-3">
                                    @foreach ($lesson->versions as $version)
                                        <article class="rounded-lg bg-slate-50 p-3">
                                            <div class="flex flex-wrap items-center justify-between gap-3">
                                                <div class="flex flex-wrap items-center gap-2"><span class="text-xs font-bold text-slate-800">Version {{ $version->version }}</span><span @class(['rounded-full px-2 py-1 text-[10px] font-bold capitalize', 'bg-emerald-50 text-emerald-700' => in_array($version->status, ['approved', 'published'], true), 'bg-amber-50 text-amber-800' => $version->status === 'in_review', 'bg-slate-200 text-slate-700' => ! in_array($version->status, ['approved', 'published', 'in_review'], true)])>{{ str_replace('_', ' ', $version->status) }}</span><span class="text-[10px] text-slate-500">{{ $version->created_at?->format('M j, Y') }}</span></div>
                                                <div class="flex flex-wrap gap-2">
                                                    @if ($version->status === 'draft')
                                                        <form method="POST" action="{{ route('manager.content.submit-review', $version) }}">@csrf<button class="min-h-9 rounded-lg border border-amber-200 bg-white px-3 text-[11px] font-bold text-amber-800 hover:bg-amber-50">Submit for review</button></form>
                                                    @endif
                                                    @if ($version->status === 'approved' && auth()->user()->hasPlatformPermission('content.publish'))
                                                        <form method="POST" action="{{ route('manager.content.publish', $version) }}">@csrf<button class="min-h-9 rounded-lg bg-emerald-700 px-3 text-[11px] font-bold text-white hover:bg-emerald-800">Publish version</button></form>
                                                    @endif
                                                    @if ($version->status === 'published' && auth()->user()->hasPlatformPermission('content.publish'))
                                                        <form method="POST" action="{{ route('manager.content.unpublish', $version) }}" onsubmit="return confirm('Unpublish this lesson version?')">@csrf @method('DELETE')<button class="min-h-9 rounded-lg border border-slate-200 bg-white px-3 text-[11px] font-bold text-slate-700 hover:bg-slate-100">Unpublish</button></form>
                                                    @endif
                                                </div>
                                            </div>
                                            <details class="mt-2"><summary class="cursor-pointer text-xs font-semibold text-blue-800">Preview version content</summary><pre class="mt-2 max-h-80 overflow-auto whitespace-pre-wrap rounded-lg bg-white p-3 text-xs leading-6 text-slate-700">{{ $version->body }}</pre></details>
                                            @if ($version->reviews->isNotEmpty())
                                                <div class="mt-3 space-y-2 border-t border-slate-200 pt-3">
                                                    @foreach ($version->reviews as $review)
                                                        <p class="text-xs text-slate-600"><span class="font-semibold">{{ ucfirst($review->status) }}</span> by {{ $review->reviewer?->name ?? 'Former user' }}@if ($review->comments) · {{ $review->comments }}@endif</p>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </article>
                                    @endforeach
                                </div>
                            </section>

                            <div class="grid gap-5 xl:grid-cols-2">
                                <section class="rounded-xl border border-slate-200 p-4">
                                    <h3 class="text-sm font-bold text-slate-800">Files and study resources</h3>
                                    <p class="mt-1 text-xs leading-5 text-slate-500">Private files are stored outside the public web root. Current upload limit is 2 MB; allowed formats: PDF, DOCX, PPTX, XLSX and common images.</p>
                                    <form method="POST" enctype="multipart/form-data" action="{{ route('manager.resources.store', $lesson) }}" class="mt-4 space-y-3 rounded-lg bg-slate-50 p-3">
                                        @csrf
                                        <input name="title" required maxlength="255" placeholder="Resource title" class="min-h-10 w-full rounded-lg border-slate-200 text-sm">
                                        <input name="description" maxlength="5000" placeholder="Short description (optional)" class="min-h-10 w-full rounded-lg border-slate-200 text-sm">
                                        <input type="file" name="file" required accept=".pdf,.docx,.pptx,.xlsx,.jpg,.jpeg,.png,.webp" class="min-h-10 w-full rounded-lg border border-slate-200 bg-white text-xs file:mr-3 file:min-h-10 file:border-0 file:bg-blue-50 file:px-3 file:font-semibold file:text-blue-800">
                                        <button class="min-h-10 rounded-lg bg-blue-800 px-4 text-xs font-bold text-white hover:bg-blue-900">Upload private resource</button>
                                    </form>
                                    <div class="mt-4 space-y-3">
                                        @forelse ($lesson->resources as $resource)
                                            <article class="rounded-lg border border-slate-100 p-3">
                                                <div class="flex flex-wrap items-center justify-between gap-2">
                                                    <div class="min-w-0"><p class="truncate text-xs font-bold text-slate-800">{{ $resource->title }}</p><p class="mt-1 text-[10px] text-slate-500">{{ $resource->contentAsset->original_file_name ?: $resource->contentAsset->file_name }} · {{ number_format($resource->contentAsset->byte_size / 1024, 0) }} KB</p></div>
                                                    <a href="{{ route('manager.resources.download', $resource) }}" class="inline-flex min-h-9 items-center gap-1 rounded-lg bg-blue-50 px-3 text-[11px] font-bold text-blue-800 hover:bg-blue-100"><i data-lucide="download" class="h-3.5 w-3.5"></i>Download</a>
                                                </div>
                                                @if ($resource->contentAsset->owner_institution_id)
                                                    <p class="mt-2 text-[10px] font-semibold text-amber-800">Licensed institution asset · read-only</p>
                                                @else
                                                    <details class="mt-3"><summary class="cursor-pointer text-[11px] font-semibold text-slate-600">Edit resource</summary>
                                                        <form method="POST" enctype="multipart/form-data" action="{{ route('manager.resources.update', $resource) }}" class="mt-2 space-y-2">@csrf @method('PUT')<input name="title" value="{{ $resource->title }}" required maxlength="255" class="min-h-9 w-full rounded-lg border-slate-200 text-xs"><input name="description" value="{{ $resource->description }}" maxlength="5000" class="min-h-9 w-full rounded-lg border-slate-200 text-xs"><input type="file" name="file" accept=".pdf,.docx,.pptx,.xlsx,.jpg,.jpeg,.png,.webp" class="min-h-9 w-full rounded-lg border border-slate-200 bg-white text-[10px] file:mr-2 file:min-h-9 file:border-0 file:bg-slate-100 file:px-2"><button class="min-h-9 rounded-lg border border-slate-200 bg-white px-3 text-[11px] font-bold text-slate-700">Save / replace file</button></form>
                                                    </details>
                                                    <form method="POST" action="{{ route('manager.resources.destroy', $resource) }}" onsubmit="return confirm('Remove this resource? Its file version history will be retained.')" class="mt-2">@csrf @method('DELETE')<button class="text-[11px] font-semibold text-red-700 hover:underline">Remove resource</button></form>
                                                @endif
                                            </article>
                                        @empty
                                            <p class="text-xs text-slate-500">No platform-available files are attached.</p>
                                        @endforelse
                                    </div>
                                </section>

                                <section class="rounded-xl border border-slate-200 p-4">
                                    <h3 class="text-sm font-bold text-slate-800">Video and learning links</h3>
                                    <form method="POST" action="{{ route('manager.links.store', $lesson) }}" class="mt-4 space-y-3 rounded-lg bg-slate-50 p-3">
                                        @csrf
                                        <input name="title" required maxlength="255" placeholder="Link title" class="min-h-10 w-full rounded-lg border-slate-200 text-sm">
                                        <input name="url" type="url" required placeholder="https://..." class="min-h-10 w-full rounded-lg border-slate-200 text-sm">
                                        <input name="description" maxlength="5000" placeholder="Description (optional)" class="min-h-10 w-full rounded-lg border-slate-200 text-sm">
                                        <button class="min-h-10 rounded-lg bg-blue-800 px-4 text-xs font-bold text-white hover:bg-blue-900">Add HTTPS link</button>
                                    </form>
                                    <div class="mt-4 space-y-3">
                                        @forelse ($lesson->links as $link)
                                            <details class="rounded-lg border border-slate-100 p-3">
                                                <summary class="flex cursor-pointer list-none items-center justify-between gap-3"><span class="truncate text-xs font-bold text-slate-800">{{ $link->title }}</span><i data-lucide="chevron-down" class="h-4 w-4 shrink-0 text-slate-400"></i></summary>
                                                <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" class="mt-2 block break-all text-[11px] font-medium text-blue-800 underline">{{ $link->url }}</a>
                                                <form method="POST" action="{{ route('manager.links.update', $link) }}" class="mt-3 space-y-2">@csrf @method('PUT')<input name="title" value="{{ $link->title }}" required maxlength="255" class="min-h-9 w-full rounded-lg border-slate-200 text-xs"><input name="url" type="url" value="{{ $link->url }}" required class="min-h-9 w-full rounded-lg border-slate-200 text-xs"><input name="description" value="{{ $link->description }}" maxlength="5000" class="min-h-9 w-full rounded-lg border-slate-200 text-xs"><button class="min-h-9 rounded-lg border border-slate-200 bg-white px-3 text-[11px] font-bold text-slate-700">Save link</button></form>
                                                <form method="POST" action="{{ route('manager.links.destroy', $link) }}" onsubmit="return confirm('Remove this link?')" class="mt-2">@csrf @method('DELETE')<button class="text-[11px] font-semibold text-red-700 hover:underline">Remove link</button></form>
                                            </details>
                                        @empty
                                            <p class="text-xs text-slate-500">No learning links attached.</p>
                                        @endforelse
                                    </div>
                                </section>
                            </div>

                            <section class="rounded-xl border border-slate-200 p-4">
                                <div class="flex flex-wrap items-start justify-between gap-3"><div><h3 class="text-sm font-bold text-slate-800">Lesson quiz</h3><p class="mt-1 text-xs text-slate-500">Active quizzes require exactly five single-answer multiple-choice questions.</p></div></div>
                                @forelse ($lesson->quizzes as $quiz)
                                    <div class="mt-4 space-y-4 rounded-lg bg-slate-50 p-4">
                                        @if ($quiz->status === 'draft')
                                            <form method="POST" action="{{ route('manager.quizzes.update', $quiz) }}" class="grid gap-3 sm:grid-cols-2">
                                                @csrf @method('PUT')
                                                <input name="title" value="{{ $quiz->title }}" required maxlength="255" aria-label="Quiz title" class="min-h-10 rounded-lg border-slate-200 text-sm sm:col-span-2">
                                                <textarea name="instructions" rows="2" maxlength="5000" aria-label="Quiz instructions" class="rounded-lg border-slate-200 text-sm sm:col-span-2">{{ $quiz->instructions }}</textarea>
                                                <label class="text-xs font-semibold text-slate-600">Pass mark (%)<input type="number" name="passing_score_percent" min="0" max="100" value="{{ $quiz->passing_score_percent }}" required class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label>
                                                <label class="text-xs font-semibold text-slate-600">Time limit (minutes)<input type="number" name="time_limit_minutes" min="1" max="180" value="{{ $quiz->time_limit_seconds ? intdiv($quiz->time_limit_seconds, 60) : '' }}" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label>
                                                <label class="text-xs font-semibold text-slate-600">Max attempts<input type="number" name="max_attempts" min="1" max="20" value="{{ $quiz->max_attempts }}" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label>
                                                <p class="self-end text-xs text-slate-500">{{ $quiz->questions->count() }} / 5 questions · {{ $quiz->attempts()->count() }} learner attempts</p>
                                                <button class="min-h-10 rounded-lg border border-slate-200 bg-white px-4 text-sm font-bold text-slate-700 hover:bg-slate-100 sm:col-span-2">Save quiz settings</button>
                                            </form>
                                            <form method="POST" action="{{ route('manager.quizzes.status', $quiz) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="active"><button class="min-h-10 rounded-lg bg-emerald-700 px-4 text-xs font-bold text-white hover:bg-emerald-800">Activate quiz</button></form>
                                        @else
                                            <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg bg-emerald-50 p-3">
                                                <p class="text-xs font-semibold text-emerald-900">{{ $quiz->title }} · Active · {{ $quiz->questions->count() }} questions · {{ $quiz->attempts()->count() }} learner attempts</p>
                                                <form method="POST" action="{{ route('manager.quizzes.status', $quiz) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="draft"><button class="min-h-9 rounded-lg border border-emerald-200 bg-white px-3 text-[11px] font-bold text-emerald-900 hover:bg-emerald-100">Return to draft</button></form>
                                            </div>
                                        @endif
                                        <div class="space-y-3">
                                            @if ($quiz->status === 'draft')
                                                @foreach ($quiz->questions as $question)
                                                    <details class="rounded-lg border border-slate-200 bg-white p-3">
                                                    <summary class="flex cursor-pointer list-none items-start justify-between gap-3"><span class="text-xs font-semibold text-slate-800">Q{{ $question->position }}. {{ $question->prompt }}</span><i data-lucide="chevron-down" class="h-4 w-4 shrink-0 text-slate-400"></i></summary>
                                                    <form method="POST" action="{{ route('manager.questions.update', $question) }}" class="mt-3 space-y-2">
                                                        @csrf @method('PUT')
                                                        <textarea name="prompt" rows="2" required maxlength="10000" aria-label="Question prompt" class="w-full rounded-lg border-slate-200 text-xs">{{ $question->prompt }}</textarea>
                                                        <textarea name="explanation" rows="2" maxlength="10000" aria-label="Answer explanation" placeholder="Explanation for learners (optional)" class="w-full rounded-lg border-slate-200 text-xs">{{ $question->explanation }}</textarea>
                                                        <div class="grid gap-2 sm:grid-cols-2">
                                                            @foreach ($question->options as $optionIndex => $option)
                                                                <input name="options[{{ $optionIndex }}]" value="{{ $option->body }}" required maxlength="1000" aria-label="Answer option {{ $optionIndex + 1 }}" class="min-h-9 rounded-lg border-slate-200 text-xs">
                                                            @endforeach
                                                        </div>
                                                        <div class="grid gap-2 sm:grid-cols-3">
                                                            <label class="text-[11px] font-semibold text-slate-600">Correct answer<select name="correct_option" required class="mt-1 min-h-9 w-full rounded-lg border-slate-200 text-xs">@foreach ($question->options as $optionIndex => $option)<option value="{{ $optionIndex }}" @selected($option->is_correct)>Option {{ $optionIndex + 1 }}</option>@endforeach</select></label>
                                                            <label class="text-[11px] font-semibold text-slate-600">Points<input type="number" name="points" min="1" max="100" value="{{ $question->points }}" required class="mt-1 min-h-9 w-full rounded-lg border-slate-200 text-xs"></label>
                                                            <button class="mt-auto min-h-9 rounded-lg border border-slate-200 bg-white px-3 text-[11px] font-bold text-slate-700">Save question</button>
                                                        </div>
                                                    </form>
                                                    <div class="mt-2 flex flex-wrap items-center gap-2">
                                                        @foreach (['up' => 'Move up', 'down' => 'Move down'] as $direction => $label)
                                                            <form method="POST" action="{{ route('manager.questions.position', $question) }}">@csrf @method('PATCH')<input type="hidden" name="direction" value="{{ $direction }}"><button class="min-h-8 rounded px-2 text-[10px] font-semibold text-blue-800 hover:bg-blue-50">{{ $label }}</button></form>
                                                        @endforeach
                                                        <form method="POST" action="{{ route('manager.questions.destroy', $question) }}" onsubmit="return confirm('Remove this question from the draft quiz?')">@csrf @method('DELETE')<button class="min-h-8 rounded px-2 text-[10px] font-semibold text-red-700 hover:bg-red-50">Delete question</button></form>
                                                    </div>
                                                    </details>
                                                @endforeach
                                            @else
                                                @foreach ($quiz->questions as $question)
                                                    <article class="rounded-lg border border-slate-200 bg-white p-3">
                                                        <p class="text-xs font-semibold text-slate-800">Q{{ $question->position }}. {{ $question->prompt }}</p>
                                                        <ol class="mt-2 list-inside list-[upper-alpha] space-y-1 text-[11px] text-slate-600">@foreach ($question->options as $option)<li>{{ $option->body }}@if ($option->is_correct) <span class="font-bold text-emerald-700">(correct)</span>@endif</li>@endforeach</ol>
                                                    </article>
                                                @endforeach
                                            @endif
                                        </div>
                                        @if ($quiz->status === 'draft' && $quiz->questions->count() < 5)
                                            <form method="POST" action="{{ route('manager.questions.store', $quiz) }}" class="space-y-3 rounded-lg border border-dashed border-slate-300 bg-white p-4">
                                                @csrf
                                                <h4 class="text-xs font-bold uppercase tracking-wide text-slate-700">Add multiple-choice question {{ $quiz->questions->count() + 1 }}</h4>
                                                <textarea name="prompt" rows="2" required maxlength="10000" placeholder="Enter the question" class="w-full rounded-lg border-slate-200 text-sm"></textarea>
                                                <textarea name="explanation" rows="2" maxlength="10000" placeholder="Explanation for learners (optional)" class="w-full rounded-lg border-slate-200 text-sm"></textarea>
                                                <div class="grid gap-2 sm:grid-cols-2">@for ($optionIndex = 0; $optionIndex < 4; $optionIndex++)<input name="options[{{ $optionIndex }}]" required maxlength="1000" placeholder="Option {{ $optionIndex + 1 }}" class="min-h-10 rounded-lg border-slate-200 text-sm">@endfor</div>
                                                <div class="grid gap-3 sm:grid-cols-3"><label class="text-xs font-semibold text-slate-600">Correct option<select name="correct_option" required class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm">@for ($optionIndex = 0; $optionIndex < 4; $optionIndex++)<option value="{{ $optionIndex }}">Option {{ $optionIndex + 1 }}</option>@endfor</select></label><label class="text-xs font-semibold text-slate-600">Points<input type="number" name="points" min="1" max="100" value="1" required class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label><button class="mt-auto min-h-10 rounded-lg bg-blue-800 px-4 text-xs font-bold text-white hover:bg-blue-900">Add question</button></div>
                                            </form>
                                        @endif
                                    </div>
                                @empty
                                    <form method="POST" action="{{ route('manager.quizzes.store', $lesson) }}" class="mt-4 grid gap-3 rounded-lg bg-slate-50 p-4 sm:grid-cols-2">
                                        @csrf
                                        <input name="title" required maxlength="255" placeholder="Quiz title" class="min-h-10 rounded-lg border-slate-200 text-sm sm:col-span-2">
                                        <textarea name="instructions" rows="2" maxlength="5000" placeholder="Instructions (optional)" class="rounded-lg border-slate-200 text-sm sm:col-span-2"></textarea>
                                        <label class="text-xs font-semibold text-slate-600">Pass mark (%)<input type="number" name="passing_score_percent" min="0" max="100" value="60" required class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label>
                                        <label class="text-xs font-semibold text-slate-600">Time limit (minutes)<input type="number" name="time_limit_minutes" min="1" max="180" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label>
                                        <label class="text-xs font-semibold text-slate-600">Max attempts<input type="number" name="max_attempts" min="1" max="20" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label>
                                        <button class="mt-auto min-h-10 rounded-lg bg-blue-800 px-4 text-sm font-bold text-white hover:bg-blue-900">Create draft quiz</button>
                                    </form>
                                @endforelse
                            </section>
                        </div>
                    </details>
                @empty
                    <p class="py-8 text-center text-sm text-slate-500">No platform lessons yet. Use the form above to create the first lesson.</p>
                @endforelse
            </div>
            {{ $lessons->links() }}
        </section>
    </section>
@endsection
