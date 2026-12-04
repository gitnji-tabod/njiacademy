<div>
    <p class="text-xs font-bold uppercase tracking-[0.16em] text-blue-700">Your account</p>
    <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Profile & settings</h1>
    <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Your account details are shown from your NJI Academy profile.</p>
</div>

<div class="mt-7 grid gap-5 lg:grid-cols-[minmax(0,1.3fr)_minmax(16rem,0.7fr)]">
    <section class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">
        <div class="flex items-center gap-4 border-b border-slate-100 pb-5">
            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 text-lg font-bold text-blue-800">{{ str($student->name)->explode(' ')->map(fn ($part) => str($part)->substr(0, 1))->take(2)->implode('') }}</span>
            <div class="min-w-0">
                <h2 class="truncate text-base font-bold text-slate-900">{{ $student->name }}</h2>
                <p class="mt-1 text-xs text-slate-500">Independent HND learner</p>
            </div>
        </div>
        <dl class="mt-5 divide-y divide-slate-100">
            <div class="flex flex-col gap-1 py-4 sm:flex-row sm:items-center sm:justify-between">
                <dt class="text-xs text-slate-500">Full name</dt><dd class="text-xs font-semibold text-slate-800">{{ $student->name }}</dd>
            </div>
            <div class="flex flex-col gap-1 py-4 sm:flex-row sm:items-center sm:justify-between">
                <dt class="text-xs text-slate-500">Email address</dt><dd class="break-all text-xs font-semibold text-slate-800">{{ $student->email }}</dd>
            </div>
            <div class="flex flex-col gap-1 py-4 sm:flex-row sm:items-center sm:justify-between">
                <dt class="text-xs text-slate-500">Email verification</dt>
                <dd class="text-xs font-semibold {{ $student->email_verified_at ? 'text-emerald-700' : 'text-amber-700' }}">
                    {{ $student->email_verified_at ? 'Verified' : 'Not verified' }}
                    @unless ($student->email_verified_at)
                        <span class="font-normal text-slate-500">(email verification is not configured)</span>
                    @endunless
                </dd>
            </div>
            <div class="flex flex-col gap-1 py-4 sm:flex-row sm:items-center sm:justify-between">
                <dt class="text-xs text-slate-500">Account status</dt>
                <dd><span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold capitalize text-emerald-700">{{ str_replace('_', ' ', $student->account_status) }}</span></dd>
            </div>
            <div class="flex flex-col gap-1 py-4 sm:flex-row sm:items-center sm:justify-between">
                <dt class="text-xs text-slate-500">Member since</dt><dd class="text-xs font-semibold text-slate-800">{{ $student->created_at?->format('M j, Y') }}</dd>
            </div>
        </dl>
        <p class="mt-3 rounded-xl bg-slate-50 p-4 text-[11px] leading-5 text-slate-500">Profile editing, photo upload, language preferences, and password changes are not connected here. No unsaved changes can be submitted from this screen.</p>
    </section>

    <aside class="space-y-4">
        <section class="rounded-2xl border border-slate-200 bg-white p-5">
            <h2 class="text-sm font-bold text-slate-900">Learning preferences</h2>
            <div class="mt-4 flex gap-3 rounded-xl bg-slate-50 p-4">
                <i data-lucide="globe-2" class="h-4 w-4 shrink-0 text-blue-700"></i>
                <div><p class="text-xs font-semibold text-slate-800">Language</p><p class="mt-1 text-[10px] text-slate-500">English interface</p></div>
            </div>
            <div class="mt-2 flex gap-3 rounded-xl bg-slate-50 p-4">
                <i data-lucide="bell" class="h-4 w-4 shrink-0 text-blue-700"></i>
                <div><p class="text-xs font-semibold text-slate-800">Notifications</p><p class="mt-1 text-[10px] text-slate-500">Preferences are not configured</p></div>
            </div>
        </section>
        <section class="rounded-2xl border border-slate-200 bg-white p-5">
            <h2 class="text-sm font-bold text-slate-900">Account security</h2>
            <p class="mt-2 text-xs leading-5 text-slate-500">Sign out when using a shared device.</p>
            <form action="{{ route('logout') }}" method="POST" class="mt-4">
                @csrf
                <button type="submit" class="inline-flex min-h-10 items-center gap-2 rounded-xl border border-slate-200 px-4 text-xs font-bold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700"><i data-lucide="log-out" class="h-4 w-4"></i>Sign out</button>
            </form>
        </section>
    </aside>
</div>
