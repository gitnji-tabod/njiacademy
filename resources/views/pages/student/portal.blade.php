@php
    $screenDetails = [
        'dashboard' => ['Dashboard', 'A clear view of your HND exam preparation.'],
        'learning' => ['My learning', 'Pick up a course and keep building your understanding.'],
        'catalogue' => ['Browse courses', 'Explore published HND preparation courses.'],
        'course' => ['Course overview', 'Review the course outline and your learning access.'],
        'lesson' => ['Lesson', 'Study focused course material at your own pace.'],
        'quiz' => ['Lesson quiz', 'Check your understanding with a short practice quiz.'],
        'exams' => ['Mock examinations', 'Prepare with timed practice when an exam is available.'],
        'exam' => ['Practice examination', 'A timed, local-only interface preview.'],
        'results' => ['Assessment results', 'Review saved assessment results and practice feedback.'],
        'progress' => ['My progress', 'Understand your learning activity and performance.'],
        'resources' => ['Resources', 'Find study resources attached to courses you can access.'],
        'payments' => ['Payment history', 'Review your recorded orders and payment status.'],
        'profile' => ['Profile & settings', 'Manage your account details and preferences.'],
        'onboarding' => ['Getting started', 'Set up your learning journey step by step.'],
    ];
    [$screenTitle, $screenSubtitle] = $screenDetails[$screen] ?? $screenDetails['dashboard'];
@endphp

@extends('layouts.student')

@section('student-content')
    @if (session('status'))
        <div role="status" class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
    @endif

    @include('pages.student.screens.' . $screen)
@endsection
