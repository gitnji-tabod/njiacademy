@extends('layouts.app')

@section('title', 'NJI Academy | Learn Anything at Your Own Pace')
@section('description', 'NJI Academy - affordable, practical online learning for students in Cameroon.')
@section('body-class', 'bg-white text-slate-800 antialiased')

@push('tailwind-config')
    <script>
        tailwind.config = { theme: { extend: { colors: { nji: { green:'#087A3D', deep:'#063B28', red:'#CE2938', yellow:'#F5C542', pale:'#F1F8F3' } }, boxShadow:{card:'0 8px 28px rgba(15,23,42,.07)'} } } }
    </script>
@endpush

@push('styles')
    <style>
        body{font-family:Inter,sans-serif}html{scroll-behavior:smooth}
    .hero-wash{background:radial-gradient(circle at 82% 40%,rgba(8,122,61,.12),transparent 30%),linear-gradient(120deg,#f7fbf8,#fff 55%,#f5faf6)}
    .flag-bar{background:linear-gradient(90deg,#087A3D 0 33.333%,#CE2938 33.333% 66.666%,#F5C542 66.666%)}
    .course-card{transition:transform .2s ease,box-shadow .2s ease}.course-card:hover{transform:translateY(-4px);box-shadow:0 16px 35px rgba(15,23,42,.11)}
    .faq-answer{display:none}.faq.open .faq-answer{display:block}.faq.open .faq-chevron{transform:rotate(180deg)}
    </style>
@endpush

@section('content')
    @include('layouts.partials.home-header')
    <main>
        @include('pages.home.hero')
        @include('pages.home.courses')
        @include('pages.home.about')
        @include('pages.home.founder')
        @include('pages.home.learning-callout')
        @include('pages.home.certificate')
        @include('pages.home.instructors')
        @include('pages.home.device-support')
        @include('pages.home.faq')
        @include('pages.home.contact')
    </main>
    @include('layouts.partials.home-footer')
@endsection

@push('scripts')
    @include('pages.home.scripts')
@endpush
