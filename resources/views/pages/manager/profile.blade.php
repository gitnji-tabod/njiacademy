@extends('layouts.manager')

@section('manager-content')
    <section class="mx-auto max-w-3xl space-y-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-700">Manager account</p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">My profile</h1>
            <p class="mt-2 text-sm leading-6 text-slate-600">View your account details and access the learning catalogue workspace.</p>
        </div>
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="flex items-center gap-4 border-b border-slate-100 pb-5">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 text-lg font-bold text-blue-900">
                    {{ str($manager->name)->explode(' ')->map(fn ($part) => str($part)->substr(0, 1))->take(2)->implode('') }}
                </span>
                <div class="min-w-0">
                    <h2 class="truncate text-lg font-bold text-slate-950">{{ $manager->name }}</h2>
                    <p class="mt-1 text-sm text-slate-500">Content manager</p>
                </div>
            </div>
            <dl class="mt-5 grid gap-5 sm:grid-cols-2">
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Email address</dt><dd class="mt-1.5 break-all text-sm font-semibold text-slate-800">{{ $manager->email }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Account created</dt><dd class="mt-1.5 text-sm font-semibold text-slate-800">{{ $manager->created_at?->format('F j, Y') ?? 'Not available' }}</dd></div>
            </dl>
        </article>
    </section>
@endsection
