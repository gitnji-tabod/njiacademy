@extends('layouts.app')

@section('title', 'NJI Academy | HND Learning, Made Clear')
@section('description', 'Prepare for your HND exams, learn with your institution, or join an HND partnership programme with NJI Academy.')
@section('body-class', 'bg-white text-slate-800 antialiased')

@section('content')
    @include('layouts.partials.home-header')
    <main>
        @include('pages.home.hero')
        @include('pages.home.product-cards')
        @include('pages.home.about')
        @include('pages.home.courses')
        @include('pages.home.how-it-works')
        @include('pages.home.platform-preview')
        @include('pages.home.institutional-solutions')
        @include('pages.home.faq')
        @include('pages.home.contact')
    </main>
    @include('layouts.partials.home-footer')
@endsection

@push('scripts')
    @include('pages.home.scripts')
@endpush
