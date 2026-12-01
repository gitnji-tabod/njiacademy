<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | NJI Academy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: Inter, sans-serif; }
    </style>
</head>

<body class="min-h-screen bg-slate-50">

<div class="grid min-h-screen lg:grid-cols-2">

    <!-- Left branding panel -->
    <section class="relative hidden overflow-hidden bg-[#063B28] p-12 text-white lg:flex lg:flex-col lg:justify-between">

        <a href="/" class="flex items-center gap-3">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white text-[#087A3D]">
                <i data-lucide="book-open" class="h-7 w-7"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold">NJI ACADEMY</h1>
                <p class="text-xs tracking-widest text-green-200">LEARN · BUILD · GROW</p>
            </div>
        </a>

        <div class="relative z-10 max-w-lg">
            <span class="rounded-full bg-white/10 px-4 py-2 text-xs font-semibold text-green-200">
                YOUR LEARNING JOURNEY STARTS HERE
            </span>

            <h2 class="mt-7 text-5xl font-extrabold leading-tight">
                Knowledge is the foundation of your future.
            </h2>

            <p class="mt-6 text-lg leading-8 text-green-100/70">
                Access your courses, learn at your own pace, complete practical projects and build skills that open new opportunities.
            </p>

            <div class="mt-10 space-y-5">
                <div class="flex items-center gap-3">
                    <i data-lucide="play-circle" class="text-yellow-400"></i>
                    <span class="text-sm">Structured video lessons</span>
                </div>
                <div class="flex items-center gap-3">
                    <i data-lucide="clipboard-check" class="text-yellow-400"></i>
                    <span class="text-sm">Quizzes and practical assessments</span>
                </div>
                <div class="flex items-center gap-3">
                    <i data-lucide="trending-up" class="text-yellow-400"></i>
                    <span class="text-sm">Track your learning progress</span>
                </div>
            </div>
        </div>

        <div class="text-xs text-green-100/50">
            © 2026 NJI Academy. All rights reserved.
        </div>

        <div class="absolute -bottom-32 -right-20 h-96 w-96 rounded-full border-[50px] border-white/5"></div>
    </section>


    <!-- Login form -->
    <section class="flex items-center justify-center px-6 py-12">

        <div class="w-full max-w-md">

            <!-- Mobile logo -->
            <a href="/" class="mb-12 flex items-center gap-3 lg:hidden">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#087A3D] text-white">
                    <i data-lucide="book-open"></i>
                </div>
                <span class="text-xl font-extrabold text-[#063B28]">NJI ACADEMY</span>
            </a>

            <div class="mb-9">
                <p class="text-sm font-bold uppercase tracking-widest text-[#087A3D]">
                    Welcome back
                </p>

                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">
                    Sign in to your account
                </h2>

                <p class="mt-3 text-sm text-slate-500">
                    Continue your learning journey with NJI Academy.
                </p>
            </div>

            <!-- Login form -->
            <form action="{{ route('login') }}" method="POST" class="space-y-5">

                @csrf

                @if ($errors->any())
                    <div class="rounded-xl bg-red-50 p-4 text-sm text-red-700" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                        Email address
                    </label>

                    <div class="relative">
                        <i data-lucide="mail" class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"></i>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="you@example.com"
                            required
                            autocomplete="email"
                            class="w-full rounded-xl border border-slate-200 bg-white py-3.5 pl-12 pr-4 text-sm outline-none transition focus:border-[#087A3D] focus:ring-4 focus:ring-green-100"
                        >
                    </div>
                </div>

                <div>
                    <div class="mb-2 flex justify-between">
                        <label for="password" class="text-sm font-semibold text-slate-700">
                            Password
                        </label>

                        <a href="/forgot-password" class="text-xs font-semibold text-[#087A3D] hover:underline">
                            Forgot password?
                        </a>
                    </div>

                    <div class="relative">
                        <i data-lucide="lock" class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"></i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                            autocomplete="current-password"
                            class="w-full rounded-xl border border-slate-200 bg-white py-3.5 pl-12 pr-12 text-sm outline-none transition focus:border-[#087A3D] focus:ring-4 focus:ring-green-100"
                        >

                        <button
                            type="button"
                            id="togglePassword"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-[#087A3D]"
                            aria-label="Show password"
                        >
                            <i data-lucide="eye" class="h-5 w-5"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 accent-[#087A3D]">
                        Remember me
                    </label>
                </div>

                <button
                    type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#087A3D] py-4 text-sm font-bold text-white shadow-lg shadow-green-900/10 transition hover:bg-[#063B28]"
                >
                    Sign in
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </button>

            </form>

            <div class="my-8 flex items-center gap-4">
                <div class="h-px flex-1 bg-slate-200"></div>
                <span class="text-xs text-slate-400">NEW TO NJI ACADEMY?</span>
                <div class="h-px flex-1 bg-slate-200"></div>
            </div>

            <a href="{{ route('register') }}" class="block w-full rounded-xl border border-slate-200 py-3.5 text-center text-sm font-bold text-slate-700 transition hover:border-[#087A3D] hover:text-[#087A3D]">
                Create an account
            </a>

            <p class="mt-10 text-center text-xs text-slate-400">
                By signing in, you agree to our
                <a href="/terms" class="font-semibold text-[#087A3D]">Terms of Service</a>
                and
                <a href="/privacy" class="font-semibold text-[#087A3D]">Privacy Policy</a>.
            </p>

        </div>
    </section>
</div>

<script>
    lucide.createIcons();

    const password = document.getElementById('password');
    const toggle = document.getElementById('togglePassword');

    toggle.addEventListener('click', () => {
        const showing = password.type === 'text';
        password.type = showing ? 'password' : 'text';

        toggle.innerHTML = showing
            ? '<i data-lucide="eye" class="h-5 w-5"></i>'
            : '<i data-lucide="eye-off" class="h-5 w-5"></i>';

        toggle.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
        lucide.createIcons();
    });
</script>

</body>
</html>