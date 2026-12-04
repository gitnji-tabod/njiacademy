@extends('layouts.super-admin')

@section('super-admin-content')
    <section class="space-y-6">
        <div>
            <a href="{{ route('super-admin.dashboard') }}" class="text-xs font-semibold text-slate-500 hover:text-blue-700">Platform overview</a>
            <p class="mt-4 text-xs font-bold uppercase tracking-[0.16em] text-blue-700">Access control</p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Roles & permissions</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Inspect platform-wide and institution-scoped role boundaries without conflating the two assignment systems.</p>
        </div>

        <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs leading-5 text-amber-900">
            This page is read-only. Role-permission mutation is not exposed because the app has no audited role-administration service or last-Super-Admin protection.
        </div>

        <section class="grid gap-4 xl:grid-cols-2">
            @forelse ($roles as $role)
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div><p class="text-[10px] font-bold uppercase tracking-[0.14em] text-blue-700">{{ $role->group?->name ?? 'Ungrouped' }} · {{ ucfirst($role->scope) }} scope</p><h2 class="mt-2 text-base font-bold text-slate-900">{{ $role->name }}</h2><p class="mt-1 font-mono text-[11px] text-slate-500">{{ $role->key }}</p></div>
                        <div class="flex gap-2 text-center">
                            <div class="rounded-xl bg-blue-50 px-3 py-2"><p class="text-lg font-bold text-blue-950">{{ number_format($role->platform_assignments_count) }}</p><p class="text-[9px] font-semibold text-blue-800">Platform records</p></div>
                            <div class="rounded-xl bg-violet-50 px-3 py-2"><p class="text-lg font-bold text-violet-950">{{ number_format($role->institution_assignments_count) }}</p><p class="text-[9px] font-semibold text-violet-800">Institution records</p></div>
                        </div>
                    </div>
                    <div class="mt-5 border-t border-slate-100 pt-4">
                        <h3 class="text-xs font-bold text-slate-700">Permissions</h3>
                        @if ($role->permissions->isNotEmpty())
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach ($role->permissions as $permission)
                                    <span title="{{ $permission->name }}" class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 font-mono text-[10px] text-slate-700">{{ $permission->key }}</span>
                                @endforeach
                            </div>
                        @else
                            <p class="mt-2 text-xs text-slate-500">No permissions assigned.</p>
                        @endif
                    </div>
                </article>
            @empty
                <p class="rounded-2xl border border-slate-200 bg-white p-6 text-sm text-slate-500">No roles have been configured.</p>
            @endforelse
        </section>
    </section>
@endsection
