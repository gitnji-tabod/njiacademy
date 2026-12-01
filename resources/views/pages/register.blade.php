<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create account | NJI Academy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: Inter, sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-slate-50">
    <main class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-6 py-12">
        <a href="{{ route('home') }}" class="text-xl font-extrabold text-[#063B28]">NJI ACADEMY</a>

        <div class="mt-10">
            <p class="text-sm font-bold uppercase tracking-widest text-[#087A3D]">Get started</p>
            <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">Create your account</h1>
            <p class="mt-3 text-sm text-slate-500">Join NJI Academy and start your learning journey.</p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="mt-8 space-y-5">
            @csrf

            @if ($errors->any())
                <div class="rounded-xl bg-red-50 p-4 text-sm text-red-700" role="alert">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Full name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm outline-none transition focus:border-[#087A3D] focus:ring-4 focus:ring-green-100">
            </div>

            <div>
                <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm outline-none transition focus:border-[#087A3D] focus:ring-4 focus:ring-green-100">
            </div>

            <div>
                <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Password</label>
                <input id="password" name="password" type="password" required autocomplete="new-password"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm outline-none transition focus:border-[#087A3D] focus:ring-4 focus:ring-green-100">
            </div>

            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm outline-none transition focus:border-[#087A3D] focus:ring-4 focus:ring-green-100">
            </div>

            <button type="submit" class="w-full rounded-xl bg-[#087A3D] py-4 text-sm font-bold text-white transition hover:bg-[#063B28]">
                Create account
            </button>
        </form>

        <p class="mt-8 text-center text-sm text-slate-500">
            Already have an account?
            <a href="{{ route('login') }}" class="font-semibold text-[#087A3D] hover:underline">Log in</a>
        </p>
    </main>
</body>
</html>
