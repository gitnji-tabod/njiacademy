<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('description', 'NJI Academy — affordable, practical online learning for students in Cameroon.')">
    <meta name="theme-color" content="#1d4ed8">
    <title>@yield('title', 'NJI Academy')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/nji-academy-logo.svg') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest"></script>
    @stack('styles')
</head>
<body class="@yield('body-class', 'bg-slate-50 text-slate-800')">
    @yield('content')
    @stack('scripts')
</body>
</html>
