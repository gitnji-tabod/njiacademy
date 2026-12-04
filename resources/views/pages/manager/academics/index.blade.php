@extends('layouts.manager')

@section('manager-content')
    <section class="space-y-8">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-700">Academic management</p>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">HND academic catalogue</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Organize departments, programmes, specialties, levels, academic dates, courses and curriculum mappings.</p>
            </div>
            <a href="{{ route('manager.academics.index') }}#courses" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-blue-800 px-4 text-sm font-bold text-white transition hover:bg-blue-900">
                <i data-lucide="plus" class="h-4 w-4"></i>Create course
            </a>
        </div>

        <nav aria-label="Academic catalogue sections" class="flex gap-2 overflow-x-auto pb-1">
            @foreach (['departments' => 'Departments', 'programmes' => 'Programmes', 'specialties' => 'Specialties', 'levels' => 'Levels', 'academic-years' => 'Academic years', 'courses' => 'Courses', 'modules' => 'Modules'] as $anchor => $label)
                <a href="#{{ $anchor }}" class="shrink-0 rounded-full border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-blue-200 hover:text-blue-800">{{ $label }}</a>
            @endforeach
        </nav>

        <section id="departments" class="scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.12em] text-blue-700">Foundation</p>
                    <h2 class="mt-1 text-lg font-bold text-slate-950">Departments</h2>
                </div>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ number_format($departments->total()) }} total</span>
            </div>
            <form method="POST" action="{{ route('manager.departments.store') }}" class="mt-5 grid gap-3 rounded-xl bg-slate-50 p-4 sm:grid-cols-2 xl:grid-cols-[0.7fr_1.2fr_1.5fr_auto]">
                @csrf
                <label class="text-xs font-semibold text-slate-600">Code
                    <input name="code" value="{{ old('code') }}" required maxlength="64" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm">
                </label>
                <label class="text-xs font-semibold text-slate-600">Department name
                    <input name="name" value="{{ old('name') }}" required maxlength="255" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm">
                </label>
                <label class="text-xs font-semibold text-slate-600">Description
                    <input name="description" value="{{ old('description') }}" maxlength="5000" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm">
                </label>
                <button class="min-h-10 self-end rounded-lg bg-blue-800 px-4 text-sm font-bold text-white hover:bg-blue-900">Add department</button>
            </form>
            <div class="mt-4 divide-y divide-slate-100">
                @forelse ($departments as $department)
                    <details class="group py-3">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4">
                            <span class="min-w-0">
                                <span class="block truncate text-sm font-semibold text-slate-800">{{ $department->name }}</span>
                                <span class="mt-1 block text-xs text-slate-500">{{ $department->code }} · {{ $department->programmes_count }} programmes</span>
                            </span>
                            <span class="flex shrink-0 items-center gap-3">
                                <span @class(['rounded-full px-2.5 py-1 text-[10px] font-bold', 'bg-emerald-50 text-emerald-700' => $department->is_active, 'bg-slate-100 text-slate-500' => ! $department->is_active])>{{ $department->is_active ? 'Active' : 'Inactive' }}</span>
                                <i data-lucide="chevron-down" class="h-4 w-4 text-slate-400 transition group-open:rotate-180"></i>
                            </span>
                        </summary>
                        <form method="POST" action="{{ route('manager.departments.update', $department) }}" class="mt-4 grid gap-3 rounded-xl bg-slate-50 p-4 sm:grid-cols-2 xl:grid-cols-[0.7fr_1.2fr_1.5fr_auto_auto]">
                            @csrf
                            @method('PUT')
                            <label class="text-xs font-semibold text-slate-600">Code
                                <input name="code" value="{{ $department->code }}" required maxlength="64" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm">
                            </label>
                            <label class="text-xs font-semibold text-slate-600">Name
                                <input name="name" value="{{ $department->name }}" required maxlength="255" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm">
                            </label>
                            <label class="text-xs font-semibold text-slate-600">Description
                                <input name="description" value="{{ $department->description }}" maxlength="5000" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm">
                            </label>
                            <label class="flex min-h-10 items-center gap-2 self-end text-xs font-semibold text-slate-600">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" @checked($department->is_active) class="rounded border-slate-300 text-blue-700">
                                Active
                            </label>
                            <button class="min-h-10 self-end rounded-lg border border-slate-200 bg-white px-4 text-sm font-bold text-slate-700 hover:bg-slate-100">Save</button>
                        </form>
                    </details>
                @empty
                    <p class="py-5 text-sm text-slate-500">No departments yet. Add the first academic department above.</p>
                @endforelse
            </div>
            {{ $departments->links() }}
        </section>

        <div class="grid gap-6 xl:grid-cols-2">
            <section id="programmes" class="scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <div><p class="text-xs font-bold uppercase tracking-[0.12em] text-blue-700">HND qualification</p><h2 class="mt-1 text-lg font-bold text-slate-950">Programmes</h2></div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ number_format($programmes->total()) }}</span>
                </div>
                <form method="POST" action="{{ route('manager.programmes.store') }}" class="mt-5 space-y-3 rounded-xl bg-slate-50 p-4">
                    @csrf
                    <label class="block text-xs font-semibold text-slate-600">Department
                        <select name="department_id" required class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm">
                            <option value="">Select department</option>
                            @foreach ($departmentsForSelect as $department)<option value="{{ $department->id }}">{{ $department->name }}</option>@endforeach
                        </select>
                    </label>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="text-xs font-semibold text-slate-600">Programme code<input name="code" value="{{ old('code') }}" required maxlength="64" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label>
                        <label class="text-xs font-semibold text-slate-600">Programme name<input name="name" value="{{ old('name') }}" required maxlength="255" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label>
                    </div>
                    <label class="block text-xs font-semibold text-slate-600">Description<textarea name="description" rows="2" maxlength="5000" class="mt-1.5 w-full rounded-lg border-slate-200 text-sm"></textarea></label>
                    <button class="min-h-10 rounded-lg bg-blue-800 px-4 text-sm font-bold text-white hover:bg-blue-900">Add HND programme</button>
                </form>
                <div class="mt-4 divide-y divide-slate-100">
                    @forelse ($programmes as $programme)
                        <details class="group py-3">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-3">
                                <span class="min-w-0"><span class="block truncate text-sm font-semibold text-slate-800">{{ $programme->name }}</span><span class="mt-1 block text-xs text-slate-500">{{ $programme->code }} · {{ $programme->department->name }} · {{ $programme->specialties_count }} specialties</span></span>
                                <span @class(['rounded-full px-2.5 py-1 text-[10px] font-bold', 'bg-emerald-50 text-emerald-700' => $programme->is_active, 'bg-slate-100 text-slate-500' => ! $programme->is_active])>{{ $programme->is_active ? 'Active' : 'Inactive' }}</span>
                            </summary>
                            <form method="POST" action="{{ route('manager.programmes.update', $programme) }}" class="mt-3 space-y-3 rounded-xl bg-slate-50 p-4">
                                @csrf @method('PUT')
                                <select name="department_id" required class="min-h-10 w-full rounded-lg border-slate-200 text-sm">@foreach ($departmentsForSelect as $department)<option value="{{ $department->id }}" @selected($programme->department_id === $department->id)>{{ $department->name }}</option>@endforeach</select>
                                <div class="grid gap-3 sm:grid-cols-2"><input name="code" value="{{ $programme->code }}" required maxlength="64" aria-label="Programme code" class="min-h-10 rounded-lg border-slate-200 text-sm"><input name="name" value="{{ $programme->name }}" required maxlength="255" aria-label="Programme name" class="min-h-10 rounded-lg border-slate-200 text-sm"></div>
                                <textarea name="description" rows="2" maxlength="5000" aria-label="Programme description" class="w-full rounded-lg border-slate-200 text-sm">{{ $programme->description }}</textarea>
                                <div class="flex items-center justify-between gap-3"><label class="flex items-center gap-2 text-xs font-semibold text-slate-600"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked($programme->is_active) class="rounded border-slate-300 text-blue-700">Active</label><button class="min-h-10 rounded-lg border border-slate-200 bg-white px-4 text-sm font-bold text-slate-700 hover:bg-slate-100">Save programme</button></div>
                            </form>
                        </details>
                    @empty
                        <p class="py-5 text-sm text-slate-500">Add departments before creating HND programmes.</p>
                    @endforelse
                </div>
                {{ $programmes->links() }}
            </section>

            <section id="specialties" class="scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <div><p class="text-xs font-bold uppercase tracking-[0.12em] text-blue-700">Study pathways</p><h2 class="mt-1 text-lg font-bold text-slate-950">Specialties</h2></div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ number_format($specialties->total()) }}</span>
                </div>
                <form method="POST" action="{{ route('manager.specialties.store') }}" class="mt-5 space-y-3 rounded-xl bg-slate-50 p-4">
                    @csrf
                    <label class="block text-xs font-semibold text-slate-600">HND programme
                        <select name="programme_id" required class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"><option value="">Select programme</option>@foreach ($programmesForSelect as $programme)<option value="{{ $programme->id }}">{{ $programme->name }} · {{ $programme->department->name }}</option>@endforeach</select>
                    </label>
                    <div class="grid gap-3 sm:grid-cols-2"><label class="text-xs font-semibold text-slate-600">Specialty code<input name="code" value="{{ old('code') }}" required maxlength="64" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label><label class="text-xs font-semibold text-slate-600">Specialty name<input name="name" value="{{ old('name') }}" required maxlength="255" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label></div>
                    <label class="block text-xs font-semibold text-slate-600">Description<textarea name="description" rows="2" maxlength="5000" class="mt-1.5 w-full rounded-lg border-slate-200 text-sm"></textarea></label>
                    <button class="min-h-10 rounded-lg bg-blue-800 px-4 text-sm font-bold text-white hover:bg-blue-900">Add specialty</button>
                </form>
                <div class="mt-4 divide-y divide-slate-100">
                    @forelse ($specialties as $specialty)
                        <details class="group py-3">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-3"><span class="min-w-0"><span class="block truncate text-sm font-semibold text-slate-800">{{ $specialty->name }}</span><span class="mt-1 block truncate text-xs text-slate-500">{{ $specialty->code }} · {{ $specialty->programme->name }}</span></span><i data-lucide="chevron-down" class="h-4 w-4 shrink-0 text-slate-400"></i></summary>
                            <form method="POST" action="{{ route('manager.specialties.update', $specialty) }}" class="mt-3 space-y-3 rounded-xl bg-slate-50 p-4">
                                @csrf @method('PUT')
                                <select name="programme_id" required class="min-h-10 w-full rounded-lg border-slate-200 text-sm">@foreach ($programmesForSelect as $programme)<option value="{{ $programme->id }}" @selected($specialty->programme_id === $programme->id)>{{ $programme->name }}</option>@endforeach</select>
                                <div class="grid gap-3 sm:grid-cols-2"><input name="code" value="{{ $specialty->code }}" required maxlength="64" aria-label="Specialty code" class="min-h-10 rounded-lg border-slate-200 text-sm"><input name="name" value="{{ $specialty->name }}" required maxlength="255" aria-label="Specialty name" class="min-h-10 rounded-lg border-slate-200 text-sm"></div>
                                <textarea name="description" rows="2" maxlength="5000" aria-label="Specialty description" class="w-full rounded-lg border-slate-200 text-sm">{{ $specialty->description }}</textarea>
                                <div class="flex items-center justify-between gap-3"><label class="flex items-center gap-2 text-xs font-semibold text-slate-600"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked($specialty->is_active) class="rounded border-slate-300 text-blue-700">Active</label><button class="min-h-10 rounded-lg border border-slate-200 bg-white px-4 text-sm font-bold text-slate-700 hover:bg-slate-100">Save specialty</button></div>
                            </form>
                        </details>
                    @empty
                        <p class="py-5 text-sm text-slate-500">Create an HND programme before adding specialties.</p>
                    @endforelse
                </div>
                {{ $specialties->links() }}
            </section>
        </div>

        <section id="levels" class="scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-3"><div><p class="text-xs font-bold uppercase tracking-[0.12em] text-blue-700">HND framework</p><h2 class="mt-1 text-lg font-bold text-slate-950">HND levels</h2></div><p class="text-xs text-slate-500">Two standard levels are retained for curriculum mappings.</p></div>
            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                @foreach ($levels as $level)
                    <form method="POST" action="{{ route('manager.levels.update', $level) }}" class="flex flex-col gap-3 rounded-xl bg-slate-50 p-4 sm:flex-row sm:items-end">
                        @csrf @method('PUT')
                        <label class="flex-1 text-xs font-semibold text-slate-600">{{ $level->name }}<input name="name" value="{{ $level->name }}" required maxlength="255" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label>
                        <label class="w-full text-xs font-semibold text-slate-600 sm:w-24">Order<input name="sort_order" type="number" min="1" max="2" value="{{ $level->sort_order }}" required class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label>
                        <button class="min-h-10 rounded-lg border border-slate-200 bg-white px-4 text-sm font-bold text-slate-700 hover:bg-slate-100">Save</button>
                    </form>
                @endforeach
            </div>
        </section>

        <section id="academic-years" class="scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div><p class="text-xs font-bold uppercase tracking-[0.12em] text-blue-700">Planning calendar</p><h2 class="mt-1 text-lg font-bold text-slate-950">Academic years and semesters</h2></div>
            <form method="POST" action="{{ route('manager.academic-years.store') }}" class="mt-5 grid gap-3 rounded-xl bg-slate-50 p-4 sm:grid-cols-2 xl:grid-cols-[1fr_1fr_1fr_1fr_auto]">
                @csrf
                <label class="text-xs font-semibold text-slate-600">Academic year code<input name="code" value="{{ old('code') }}" placeholder="2026-2027" required maxlength="24" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label>
                <label class="text-xs font-semibold text-slate-600">Start date<input name="starts_on" type="date" value="{{ old('starts_on') }}" required class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label>
                <label class="text-xs font-semibold text-slate-600">End date<input name="ends_on" type="date" value="{{ old('ends_on') }}" required class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label>
                <label class="text-xs font-semibold text-slate-600">Status<select name="status" required class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"><option value="planned">Planned</option><option value="active">Active</option><option value="completed">Completed</option></select></label>
                <button class="min-h-10 self-end rounded-lg bg-blue-800 px-4 text-sm font-bold text-white hover:bg-blue-900">Add year</button>
            </form>
            <div class="mt-5 grid gap-4 xl:grid-cols-2">
                @forelse ($academicYears as $academicYear)
                    <article class="rounded-xl border border-slate-200 p-4">
                        <form method="POST" action="{{ route('manager.academic-years.update', $academicYear) }}" class="grid gap-3 sm:grid-cols-2">
                            @csrf @method('PUT')
                            <label class="text-xs font-semibold text-slate-600">Year code<input name="code" value="{{ $academicYear->code }}" required maxlength="24" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label>
                            <label class="text-xs font-semibold text-slate-600">Status<select name="status" required class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm">@foreach (['planned', 'active', 'completed'] as $status)<option value="{{ $status }}" @selected($academicYear->status === $status)>{{ ucfirst($status) }}</option>@endforeach</select></label>
                            <label class="text-xs font-semibold text-slate-600">Starts<input name="starts_on" type="date" value="{{ $academicYear->starts_on->toDateString() }}" required class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label>
                            <label class="text-xs font-semibold text-slate-600">Ends<input name="ends_on" type="date" value="{{ $academicYear->ends_on->toDateString() }}" required class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label>
                            <button class="min-h-10 rounded-lg border border-slate-200 bg-white px-4 text-sm font-bold text-slate-700 hover:bg-slate-100 sm:col-span-2">Save academic year</button>
                        </form>
                        <div class="mt-5 border-t border-slate-100 pt-4">
                            <h3 class="text-sm font-bold text-slate-800">Semesters</h3>
                            @forelse ($academicYear->semesters as $semester)
                                <details class="group mt-3 rounded-lg bg-slate-50 p-3">
                                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3"><span class="text-sm font-semibold text-slate-700">{{ $semester->name }} · {{ ucfirst($semester->status) }}</span><i data-lucide="chevron-down" class="h-4 w-4 text-slate-400"></i></summary>
                                    <form method="POST" action="{{ route('manager.semesters.update', $semester) }}" class="mt-3 grid gap-3 sm:grid-cols-2">
                                        @csrf @method('PUT')
                                        <input name="name" value="{{ $semester->name }}" required maxlength="255" aria-label="Semester name" class="min-h-10 rounded-lg border-slate-200 text-sm">
                                        <select name="status" required aria-label="Semester status" class="min-h-10 rounded-lg border-slate-200 text-sm">@foreach (['planned', 'active', 'completed'] as $status)<option value="{{ $status }}" @selected($semester->status === $status)>{{ ucfirst($status) }}</option>@endforeach</select>
                                        <input name="starts_on" type="date" value="{{ $semester->starts_on->toDateString() }}" required aria-label="Semester start date" class="min-h-10 rounded-lg border-slate-200 text-sm">
                                        <input name="ends_on" type="date" value="{{ $semester->ends_on->toDateString() }}" required aria-label="Semester end date" class="min-h-10 rounded-lg border-slate-200 text-sm">
                                        <button class="min-h-10 rounded-lg border border-slate-200 bg-white px-3 text-xs font-bold text-slate-700 sm:col-span-2">Save semester</button>
                                    </form>
                                </details>
                            @empty
                                <p class="mt-2 text-xs text-slate-500">No semesters have been added to this year.</p>
                            @endforelse
                            <form method="POST" action="{{ route('manager.semesters.store', $academicYear) }}" class="mt-4 grid gap-2 rounded-lg border border-dashed border-slate-300 p-3 sm:grid-cols-2">
                                @csrf
                                <select name="number" required aria-label="Semester number" class="min-h-10 rounded-lg border-slate-200 text-sm"><option value="">Semester number</option><option value="1">Semester 1</option><option value="2">Semester 2</option></select>
                                <input name="name" required maxlength="255" placeholder="Semester name" class="min-h-10 rounded-lg border-slate-200 text-sm">
                                <input name="starts_on" type="date" required aria-label="New semester start date" class="min-h-10 rounded-lg border-slate-200 text-sm">
                                <input name="ends_on" type="date" required aria-label="New semester end date" class="min-h-10 rounded-lg border-slate-200 text-sm">
                                <select name="status" required class="min-h-10 rounded-lg border-slate-200 text-sm"><option value="planned">Planned</option><option value="active">Active</option><option value="completed">Completed</option></select>
                                <button class="min-h-10 rounded-lg bg-blue-800 px-3 text-xs font-bold text-white hover:bg-blue-900">Add semester</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Create an academic year to set semester dates.</p>
                @endforelse
            </div>
            {{ $academicYears->links() }}
        </section>

        <section id="courses" class="scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div><p class="text-xs font-bold uppercase tracking-[0.12em] text-blue-700">Platform catalogue</p><h2 class="mt-1 text-lg font-bold text-slate-950">HND courses</h2><p class="mt-1 text-xs text-slate-500">Only platform-owned courses appear here. Institution-owned courses are excluded.</p></div>
                <form method="GET" action="{{ route('manager.academics.index') }}" class="flex gap-2"><input name="search" value="{{ $search }}" placeholder="Search course name or code" class="min-h-10 w-full rounded-lg border-slate-200 text-sm sm:w-64"><button class="min-h-10 rounded-lg border border-slate-200 px-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Search</button></form>
            </div>
            <form method="POST" action="{{ route('manager.courses.store') }}" class="mt-5 grid gap-3 rounded-xl bg-blue-50/70 p-4 sm:grid-cols-2 xl:grid-cols-[1fr_1.4fr_0.8fr_1.2fr_auto]">
                @csrf
                <label class="text-xs font-semibold text-slate-600">Department<select name="department_id" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"><option value="">Shared / unassigned</option>@foreach ($departmentsForSelect as $department)<option value="{{ $department->id }}">{{ $department->name }}</option>@endforeach</select></label>
                <label class="text-xs font-semibold text-slate-600">Course name<input name="name" required maxlength="255" value="{{ old('name') }}" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label>
                <label class="text-xs font-semibold text-slate-600">Course code<input name="code" required maxlength="64" value="{{ old('code') }}" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label>
                <label class="text-xs font-semibold text-slate-600">Credits<input type="number" min="0" max="100" name="credit_value" value="{{ old('credit_value') }}" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label>
                <button class="min-h-10 self-end rounded-lg bg-blue-800 px-4 text-sm font-bold text-white hover:bg-blue-900">Create draft</button>
                <label class="text-xs font-semibold text-slate-600 sm:col-span-2 xl:col-span-3">Course description<textarea name="description" rows="2" maxlength="10000" class="mt-1.5 w-full rounded-lg border-slate-200 text-sm"></textarea></label>
                <label class="text-xs font-semibold text-slate-600 sm:col-span-2 xl:col-span-2">Learning objectives<textarea name="learning_objectives" rows="2" maxlength="10000" class="mt-1.5 w-full rounded-lg border-slate-200 text-sm"></textarea></label>
            </form>
            <div class="mt-5 divide-y divide-slate-100">
                @forelse ($courses as $course)
                    <details class="group py-4">
                        <summary class="flex cursor-pointer list-none items-start justify-between gap-4">
                            <span class="min-w-0"><span class="block truncate text-sm font-bold text-slate-900">{{ $course->name }}</span><span class="mt-1 block truncate text-xs text-slate-500">{{ $course->code }} · {{ $course->department?->name ?? 'Shared course' }} · {{ $course->modules_count }} modules · {{ $course->course_mappings_count }} curriculum paths</span></span>
                            <span class="flex shrink-0 items-center gap-2"><span @class(['rounded-full px-2.5 py-1 text-[10px] font-bold capitalize', 'bg-emerald-50 text-emerald-700' => $course->status === 'published', 'bg-slate-100 text-slate-600' => $course->status !== 'published'])>{{ $course->status }}</span><i data-lucide="chevron-down" class="h-4 w-4 text-slate-400 transition group-open:rotate-180"></i></span>
                        </summary>
                        <div class="mt-4 grid gap-5 xl:grid-cols-2">
                            <form method="POST" action="{{ route('manager.courses.update', $course) }}" class="space-y-3 rounded-xl bg-slate-50 p-4">
                                @csrf @method('PUT')
                                <h3 class="text-sm font-bold text-slate-800">Course details</h3>
                                <select name="department_id" class="min-h-10 w-full rounded-lg border-slate-200 text-sm"><option value="">Shared / unassigned</option>@foreach ($departmentsForSelect as $department)<option value="{{ $department->id }}" @selected($course->department_id === $department->id)>{{ $department->name }}</option>@endforeach</select>
                                <div class="grid gap-3 sm:grid-cols-[1fr_2fr]"><input name="code" value="{{ $course->code }}" required maxlength="64" aria-label="Course code" class="min-h-10 rounded-lg border-slate-200 text-sm"><input name="name" value="{{ $course->name }}" required maxlength="255" aria-label="Course name" class="min-h-10 rounded-lg border-slate-200 text-sm"></div>
                                <label class="block text-xs font-semibold text-slate-600">Credits<input type="number" min="0" max="100" name="credit_value" value="{{ $course->credit_value }}" class="mt-1.5 min-h-10 w-full rounded-lg border-slate-200 text-sm"></label>
                                <textarea name="description" rows="3" maxlength="10000" aria-label="Course description" class="w-full rounded-lg border-slate-200 text-sm">{{ $course->description }}</textarea>
                                <textarea name="learning_objectives" rows="3" maxlength="10000" aria-label="Learning objectives" class="w-full rounded-lg border-slate-200 text-sm">{{ $course->learning_objectives }}</textarea>
                                <button class="min-h-10 rounded-lg border border-slate-200 bg-white px-4 text-sm font-bold text-slate-700 hover:bg-slate-100">Save course</button>
                            </form>
                            <div class="space-y-4">
                                <form method="POST" action="{{ route('manager.courses.curriculum.store', $course) }}" class="space-y-3 rounded-xl border border-slate-200 p-4">
                                    @csrf
                                    <h3 class="text-sm font-bold text-slate-800">Add to HND curriculum</h3>
                                    <select name="programme_id" required class="min-h-10 w-full rounded-lg border-slate-200 text-sm"><option value="">Select programme</option>@foreach ($programmesForSelect as $programme)<option value="{{ $programme->id }}">{{ $programme->name }} · {{ $programme->department->name }}</option>@endforeach</select>
                                    <select name="specialty_id" required class="min-h-10 w-full rounded-lg border-slate-200 text-sm"><option value="">Select specialty</option>@foreach ($specialtiesForSelect as $specialty)<option value="{{ $specialty->id }}">{{ $specialty->name }} · {{ $specialty->programme->name }}</option>@endforeach</select>
                                    <div class="grid gap-3 sm:grid-cols-2"><select name="level_id" required class="min-h-10 rounded-lg border-slate-200 text-sm"><option value="">HND level</option>@foreach ($levelsForSelect as $level)<option value="{{ $level->id }}">{{ $level->name }}</option>@endforeach</select><select name="academic_year_id" required class="min-h-10 rounded-lg border-slate-200 text-sm"><option value="">Academic year</option>@foreach ($academicYearsForSelect as $year)<option value="{{ $year->id }}">{{ $year->code }}</option>@endforeach</select></div>
                                    <select name="semester_id" required class="min-h-10 w-full rounded-lg border-slate-200 text-sm"><option value="">Semester</option>@foreach ($semestersForSelect as $semester)<option value="{{ $semester->id }}">{{ $semester->academicYear->code }} · {{ $semester->name }}</option>@endforeach</select>
                                    <button class="min-h-10 rounded-lg bg-blue-800 px-4 text-sm font-bold text-white hover:bg-blue-900">Add curriculum path</button>
                                </form>
                                <form method="POST" action="{{ route('manager.modules.store', $course) }}" class="space-y-3 rounded-xl border border-dashed border-slate-300 p-4">
                                    @csrf
                                    <h3 class="text-sm font-bold text-slate-800">Add course module</h3>
                                    <div class="grid gap-3 sm:grid-cols-[0.7fr_1.3fr]"><input name="code" required maxlength="64" placeholder="Module code" class="min-h-10 rounded-lg border-slate-200 text-sm"><input name="title" required maxlength="255" placeholder="Module title" class="min-h-10 rounded-lg border-slate-200 text-sm"></div>
                                    <div class="grid gap-3 sm:grid-cols-[1fr_6rem]"><input name="description" maxlength="10000" placeholder="Description (optional)" class="min-h-10 rounded-lg border-slate-200 text-sm"><input name="position" type="number" min="1" max="999" value="{{ $course->modules_count + 1 }}" required aria-label="Module position" class="min-h-10 rounded-lg border-slate-200 text-sm"></div>
                                    <button class="min-h-10 rounded-lg border border-slate-200 bg-white px-4 text-sm font-bold text-slate-700 hover:bg-slate-100">Add module</button>
                                </form>
                            </div>
                        </div>
                        @if ($course->courseMappings->isNotEmpty())
                            <div class="mt-4 rounded-xl bg-blue-50/70 p-4">
                                <h3 class="text-xs font-bold uppercase tracking-wide text-blue-900">Mapped curriculum paths</h3>
                                <div class="mt-3 flex flex-wrap gap-2">
                                    @foreach ($course->courseMappings as $mapping)
                                        <span class="rounded-lg border border-blue-100 bg-white px-3 py-2 text-xs font-medium text-slate-700">{{ $mapping->programme->name }} · {{ $mapping->specialty->name }} · {{ $mapping->level->name }} · {{ $mapping->academicYear->code }} · {{ $mapping->semester->name }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        <div class="mt-4 flex flex-wrap gap-2">
                            @if ($course->status !== 'published' && auth()->user()->hasPlatformPermission('content.publish'))
                                <form method="POST" action="{{ route('manager.courses.publish', $course) }}">@csrf @method('PATCH')<button class="min-h-10 rounded-lg border border-emerald-200 bg-emerald-50 px-3 text-xs font-bold text-emerald-800 hover:bg-emerald-100">Publish course</button></form>
                            @endif
                            @if ($course->status !== 'archived')
                                <form method="POST" action="{{ route('manager.courses.archive', $course) }}" onsubmit="return confirm('Archive this platform course? Existing curriculum and package history will be preserved.')">@csrf @method('PATCH')<button class="min-h-10 rounded-lg border border-slate-200 px-3 text-xs font-bold text-slate-600 hover:bg-slate-50">Archive course</button></form>
                            @endif
                        </div>
                    </details>
                @empty
                    <p class="py-5 text-sm text-slate-500">No platform courses match this search. Create a course above.</p>
                @endforelse
            </div>
            {{ $courses->links() }}
        </section>

        <section id="modules" class="scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div><p class="text-xs font-bold uppercase tracking-[0.12em] text-blue-700">Course structure</p><h2 class="mt-1 text-lg font-bold text-slate-950">Manage module order</h2></div>
            <div class="mt-4 divide-y divide-slate-100">
                @forelse ($modules as $module)
                    <details class="group py-3">
                        <summary class="flex cursor-pointer list-none items-start justify-between gap-4"><span class="min-w-0"><span class="block truncate text-sm font-semibold text-slate-800">{{ $module->title }}</span><span class="mt-1 block truncate text-xs text-slate-500">{{ $module->course->name }} · {{ $module->code }} · {{ $module->lessons_count }} lessons</span></span><span class="flex shrink-0 items-center gap-2 text-xs font-semibold text-slate-500">Order {{ $module->position }}<i data-lucide="chevron-down" class="h-4 w-4"></i></span></summary>
                        <form method="POST" action="{{ route('manager.modules.update', $module) }}" class="mt-3 grid gap-3 rounded-xl bg-slate-50 p-4 sm:grid-cols-2 xl:grid-cols-[1fr_2fr_1fr_0.6fr_auto]">
                            @csrf @method('PUT')
                            <input name="code" value="{{ $module->code }}" required maxlength="64" aria-label="Module code" class="min-h-10 rounded-lg border-slate-200 text-sm">
                            <input name="title" value="{{ $module->title }}" required maxlength="255" aria-label="Module title" class="min-h-10 rounded-lg border-slate-200 text-sm">
                            <input name="description" value="{{ $module->description }}" maxlength="10000" aria-label="Module description" class="min-h-10 rounded-lg border-slate-200 text-sm">
                            <input name="position" type="number" min="1" max="999" value="{{ $module->position }}" required aria-label="Module position" class="min-h-10 rounded-lg border-slate-200 text-sm">
                            <select name="status" required aria-label="Module status" class="min-h-10 rounded-lg border-slate-200 text-sm">@foreach (['draft', 'published', 'archived'] as $status)<option value="{{ $status }}" @selected($module->status === $status)>{{ ucfirst($status) }}</option>@endforeach</select>
                            <button class="min-h-10 rounded-lg border border-slate-200 bg-white px-4 text-sm font-bold text-slate-700 hover:bg-slate-100">Save module</button>
                        </form>
                        <div class="mt-2 flex gap-2">
                            @foreach (['up' => 'Move up', 'down' => 'Move down'] as $direction => $label)
                                <form method="POST" action="{{ route('manager.modules.position', $module) }}">@csrf @method('PATCH')<input type="hidden" name="direction" value="{{ $direction }}"><button class="min-h-10 rounded-lg px-3 text-xs font-bold text-blue-800 hover:bg-blue-50">{{ $label }}</button></form>
                            @endforeach
                        </div>
                    </details>
                @empty
                    <p class="py-5 text-sm text-slate-500">Course modules will appear here after you add them to a platform course.</p>
                @endforelse
            </div>
            {{ $modules->links() }}
        </section>
    </section>
@endsection
