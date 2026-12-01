<!-- Logout button in dashboard navigation -->
<button
    onclick="document.getElementById('logoutModal').classList.remove('hidden')"
    class="flex w-full items-center gap-3 rounded-lg px-4 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-50"
>
    <i data-lucide="log-out" class="h-5 w-5"></i>
    Sign out
</button>


<!-- Logout confirmation modal -->
<div
    id="logoutModal"
    class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/50 px-4 backdrop-blur-sm"
    role="dialog"
    aria-modal="true"
    aria-labelledby="logoutTitle"
>
    <div class="w-full max-w-sm rounded-2xl bg-white p-7 shadow-2xl">

        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-red-50 text-red-600">
            <i data-lucide="log-out" class="h-7 w-7"></i>
        </div>

        <div class="mt-5 text-center">
            <h2 id="logoutTitle" class="text-xl font-extrabold text-slate-900">
                Sign out?
            </h2>

            <p class="mt-2 text-sm leading-6 text-slate-500">
                Are you sure you want to sign out of NJI Academy? Your learning progress will remain saved.
            </p>
        </div>

        <div class="mt-7 grid grid-cols-2 gap-3">

            <button
                onclick="document.getElementById('logoutModal').classList.add('hidden')"
                class="rounded-xl border border-slate-200 px-4 py-3 text-sm font-bold text-slate-600 hover:bg-slate-50"
            >
                Cancel
            </button>

            <!-- Laravel logout form -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button
                    type="submit"
                    class="w-full rounded-xl bg-red-600 px-4 py-3 text-sm font-bold text-white hover:bg-red-700"
                >
                    Yes, sign out
                </button>
            </form>

        </div>
    </div>
</div>

<script>
    lucide.createIcons();

    document.getElementById('logoutModal').addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.add('hidden');
        }
    });
</script>