@extends('layouts.dashboard')

@section('title', 'NJI ACADEMY | Student Dashboard')
@section('dashboard-title', 'Student Dashboard')
@section('dashboard-subtitle', 'Your learning journey starts here.')
@section('profile-name', 'John Student')
@section('profile-role', 'HND Software Engineering')
@section('profile-initials', 'JS')

@section('sidebar')
    @include('layouts.partials.dashboards.student-sidebar')
@endsection

@section('dashboard-content')
<section class="rounded-2xl bg-gradient-to-r from-green-900 to-green-700 p-6 lg:p-8 text-white flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
          <p class="text-green-200 text-sm">WELCOME BACK</p>
          <h1 class="text-2xl lg:text-3xl font-bold mt-2">Hello, John! 👋</h1>
          <p class="text-green-100 text-sm mt-2 max-w-lg">You're making progress. Continue learning and take another step towards your goals.</p>
          <button class="mt-5 bg-white text-green-800 px-5 py-3 rounded-lg text-sm font-semibold hover:bg-green-50">Continue learning <span>→</span></button>
        </div>
        <div class="hidden md:flex w-36 h-36 rounded-full bg-white/10 items-center justify-center">
          <i data-lucide="graduation-cap" class="w-20 h-20 text-green-100"></i>
        </div>
      </section>

      <section class="grid grid-cols-2 xl:grid-cols-4 gap-4 mt-7">
        <div class="bg-white rounded-xl border p-5">
          <div class="flex justify-between"><span class="text-sm text-slate-500">Enrolled courses</span><i data-lucide="book-open" class="text-green-700"></i></div>
          <p class="text-3xl font-bold mt-4">06</p><p class="text-xs text-slate-400 mt-1">Current semester</p>
        </div>
        <div class="bg-white rounded-xl border p-5">
          <div class="flex justify-between"><span class="text-sm text-slate-500">Lessons completed</span><i data-lucide="check-circle" class="text-blue-600"></i></div>
          <p class="text-3xl font-bold mt-4">24</p><p class="text-xs text-slate-400 mt-1">Across all courses</p>
        </div>
        <div class="bg-white rounded-xl border p-5">
          <div class="flex justify-between"><span class="text-sm text-slate-500">Quizzes passed</span><i data-lucide="clipboard-check" class="text-amber-600"></i></div>
          <p class="text-3xl font-bold mt-4">18</p><p class="text-xs text-slate-400 mt-1">Successfully completed</p>
        </div>
        <div class="bg-white rounded-xl border p-5">
          <div class="flex justify-between"><span class="text-sm text-slate-500">Certificates</span><i data-lucide="award" class="text-purple-600"></i></div>
          <p class="text-3xl font-bold mt-4">02</p><p class="text-xs text-slate-400 mt-1">Earned achievements</p>
        </div>
      </section>

      <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mt-8">
        <section class="xl:col-span-2">
          <div class="flex justify-between items-center mb-4">
            <div><h2 class="font-bold text-lg">Continue learning</h2><p class="text-sm text-slate-400">Pick up where you left off.</p></div>
            <a href="#" class="text-sm font-semibold text-green-700">View all courses →</a>
          </div>

          <div class="space-y-4">
            <article class="bg-white border rounded-xl p-4 flex flex-col sm:flex-row gap-4">
              <div class="w-full sm:w-36 h-28 rounded-lg bg-green-100 flex items-center justify-center"><i data-lucide="code-2" class="w-12 h-12 text-green-700"></i></div>
              <div class="flex-1">
                <div class="flex justify-between gap-3"><span class="text-xs font-semibold text-green-700">SOFTWARE ENGINEERING</span><span class="text-xs text-slate-400">65% complete</span></div>
                <h3 class="font-bold mt-2">Algorithms and Programming in C</h3>
                <p class="text-xs text-slate-500 mt-1">Module 3 · Control Structures</p>
                <div class="w-full h-2 bg-slate-100 rounded-full mt-4"><div class="w-[65%] h-2 bg-green-600 rounded-full"></div></div>
                <button class="text-sm font-semibold text-green-700 mt-3">Continue course →</button>
              </div>
            </article>

            <article class="bg-white border rounded-xl p-4 flex flex-col sm:flex-row gap-4">
              <div class="w-full sm:w-36 h-28 rounded-lg bg-blue-100 flex items-center justify-center"><i data-lucide="database" class="w-12 h-12 text-blue-700"></i></div>
              <div class="flex-1">
                <div class="flex justify-between gap-3"><span class="text-xs font-semibold text-blue-700">SOFTWARE ENGINEERING</span><span class="text-xs text-slate-400">35% complete</span></div>
                <h3 class="font-bold mt-2">Introduction to Database Systems</h3>
                <p class="text-xs text-slate-500 mt-1">Module 2 · Database Concepts</p>
                <div class="w-full h-2 bg-slate-100 rounded-full mt-4"><div class="w-[35%] h-2 bg-blue-600 rounded-full"></div></div>
                <button class="text-sm font-semibold text-green-700 mt-3">Continue course →</button>
              </div>
            </article>
          </div>

          <div class="mt-8">
            <h2 class="font-bold text-lg mb-4">Your learning activity</h2>
            <div class="bg-white border rounded-xl p-5">
              <div class="flex justify-between items-center"><p class="text-sm text-slate-500">Lessons completed this week</p><span class="text-xs text-green-700 font-semibold">This week</span></div>
              <div class="flex items-end justify-between gap-3 h-36 mt-6">
                <div class="flex-1 flex flex-col items-center gap-2"><div class="bg-green-200 w-full rounded-t-md h-12"></div><span class="text-xs text-slate-400">Mon</span></div>
                <div class="flex-1 flex flex-col items-center gap-2"><div class="bg-green-500 w-full rounded-t-md h-24"></div><span class="text-xs text-slate-400">Tue</span></div>
                <div class="flex-1 flex flex-col items-center gap-2"><div class="bg-green-300 w-full rounded-t-md h-16"></div><span class="text-xs text-slate-400">Wed</span></div>
                <div class="flex-1 flex flex-col items-center gap-2"><div class="bg-green-600 w-full rounded-t-md h-28"></div><span class="text-xs text-slate-400">Thu</span></div>
                <div class="flex-1 flex flex-col items-center gap-2"><div class="bg-green-200 w-full rounded-t-md h-10"></div><span class="text-xs text-slate-400">Fri</span></div>
                <div class="flex-1 flex flex-col items-center gap-2"><div class="bg-green-300 w-full rounded-t-md h-20"></div><span class="text-xs text-slate-400">Sat</span></div>
                <div class="flex-1 flex flex-col items-center gap-2"><div class="bg-slate-100 w-full rounded-t-md h-6"></div><span class="text-xs text-slate-400">Sun</span></div>
              </div>
            </div>
          </div>
        </section>

        <aside class="space-y-6">
          <section class="bg-white border rounded-xl p-5">
            <h2 class="font-bold">My academic information</h2>
            <div class="mt-4 space-y-4 text-sm">
              <div class="flex justify-between"><span class="text-slate-500">Programme</span><span class="font-semibold">HND</span></div>
              <div class="flex justify-between"><span class="text-slate-500">Department</span><span class="font-semibold">Software Eng.</span></div>
              <div class="flex justify-between"><span class="text-slate-500">Level</span><span class="font-semibold">200</span></div>
              <div class="flex justify-between"><span class="text-slate-500">Semester</span><span class="font-semibold">Semester 1</span></div>
              <div class="flex justify-between"><span class="text-slate-500">Academic year</span><span class="font-semibold">2026/2027</span></div>
            </div>
          </section>

          <section class="bg-white border rounded-xl p-5">
            <div class="flex justify-between items-center"><h2 class="font-bold">Upcoming tasks</h2><i data-lucide="calendar" class="text-slate-400"></i></div>
            <div class="mt-4 space-y-4">
              <div class="flex gap-3"><div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center"><i data-lucide="clipboard-list"></i></div><div><p class="text-sm font-semibold">Complete C Programming quiz</p><p class="text-xs text-slate-400 mt-1">Practice · 5 questions</p></div></div>
              <div class="flex gap-3"><div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center"><i data-lucide="file-text"></i></div><div><p class="text-sm font-semibold">Submit database assignment</p><p class="text-xs text-slate-400 mt-1">Assignment · Submission pending</p></div></div>
            </div>
          </section>

          <section class="bg-white border rounded-xl p-5">
            <h2 class="font-bold">Announcements</h2>
            <div class="mt-4 border-l-2 border-green-600 pl-3">
              <p class="text-sm font-semibold">New learning materials available</p>
              <p class="text-xs text-slate-500 mt-1">Your tutor has uploaded new materials for your course.</p>
              <p class="text-xs text-slate-400 mt-2">Recently posted</p>
            </div>
          </section>
        </aside>
      </div>
@endsection
