@extends('layouts.dashboard')

@section('title', 'NJI ACADEMY | Tutor Dashboard')
@section('dashboard-title', 'Tutor Dashboard')
@section('dashboard-subtitle', 'Manage your courses and learners.')
@section('profile-name', 'Michael Tutor')
@section('profile-role', 'Tutor')
@section('profile-initials', 'MT')

@section('sidebar')
    @include('layouts.partials.dashboards.tutor-sidebar')
@endsection

@section('dashboard-content')
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-7">
        <div><h1 class="text-2xl font-bold">Good morning, Michael 👋</h1><p class="text-sm text-slate-500 mt-1">Here's what's happening with your courses today.</p></div>
        <button class="bg-green-700 hover:bg-green-800 text-white rounded-lg px-5 py-3 text-sm font-semibold flex items-center gap-2"><i data-lucide="plus" class="w-4 h-4"></i> Create new lesson</button>
      </div>

      <section class="grid grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white border rounded-xl p-5"><div class="flex justify-between"><p class="text-sm text-slate-500">Assigned courses</p><i data-lucide="book-open" class="text-green-700"></i></div><p class="text-3xl font-bold mt-4">04</p><p class="text-xs text-slate-400 mt-1">Across assigned programmes</p></div>
        <div class="bg-white border rounded-xl p-5"><div class="flex justify-between"><p class="text-sm text-slate-500">Total learners</p><i data-lucide="users" class="text-blue-600"></i></div><p class="text-3xl font-bold mt-4">128</p><p class="text-xs text-slate-400 mt-1">Enrolled in your courses</p></div>
        <div class="bg-white border rounded-xl p-5"><div class="flex justify-between"><p class="text-sm text-slate-500">Published lessons</p><i data-lucide="play-circle" class="text-purple-600"></i></div><p class="text-3xl font-bold mt-4">32</p><p class="text-xs text-slate-400 mt-1">Available to learners</p></div>
        <div class="bg-white border rounded-xl p-5"><div class="flex justify-between"><p class="text-sm text-slate-500">Pending reviews</p><i data-lucide="file-clock" class="text-amber-600"></i></div><p class="text-3xl font-bold mt-4">09</p><p class="text-xs text-amber-600 mt-1">Require your attention</p></div>
      </section>

      <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mt-8">
        <section class="xl:col-span-2">
          <div class="flex items-center justify-between mb-4"><div><h2 class="font-bold text-lg">My assigned courses</h2><p class="text-sm text-slate-400">Courses you're currently responsible for.</p></div><a href="#" class="text-sm text-green-700 font-semibold">View all →</a></div>
          <div class="space-y-4">
            <article class="bg-white border rounded-xl p-5">
              <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div><span class="text-xs font-semibold text-green-700">HND · LEVEL 200 · SEMESTER 1</span><h3 class="font-bold mt-2">Algorithms and Programming in C</h3><p class="text-xs text-slate-400 mt-1">Course code: SWE114</p></div>
                <span class="bg-green-50 text-green-700 px-3 py-1 rounded-full text-xs font-semibold w-fit">Published</span>
              </div>
              <div class="grid grid-cols-3 gap-3 mt-5 border-t pt-4">
                <div><p class="text-xl font-bold">58</p><p class="text-xs text-slate-400">Learners</p></div>
                <div><p class="text-xl font-bold">12</p><p class="text-xs text-slate-400">Lessons</p></div>
                <div><p class="text-xl font-bold">85%</p><p class="text-xs text-slate-400">Completion</p></div>
              </div>
              <div class="flex flex-wrap gap-2 mt-5"><button class="bg-green-700 text-white px-4 py-2 rounded-lg text-xs font-semibold">Manage course</button><button class="border px-4 py-2 rounded-lg text-xs font-semibold">View learners</button></div>
            </article>

            <article class="bg-white border rounded-xl p-5">
              <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div><span class="text-xs font-semibold text-blue-700">HND · LEVEL 200 · SEMESTER 1</span><h3 class="font-bold mt-2">Introduction to Database Systems</h3><p class="text-xs text-slate-400 mt-1">Course code: SWE202</p></div>
                <span class="bg-green-50 text-green-700 px-3 py-1 rounded-full text-xs font-semibold w-fit">Published</span>
              </div>
              <div class="grid grid-cols-3 gap-3 mt-5 border-t pt-4">
                <div><p class="text-xl font-bold">42</p><p class="text-xs text-slate-400">Learners</p></div>
                <div><p class="text-xl font-bold">08</p><p class="text-xs text-slate-400">Lessons</p></div>
                <div><p class="text-xl font-bold">62%</p><p class="text-xs text-slate-400">Completion</p></div>
              </div>
              <div class="flex flex-wrap gap-2 mt-5"><button class="bg-green-700 text-white px-4 py-2 rounded-lg text-xs font-semibold">Manage course</button><button class="border px-4 py-2 rounded-lg text-xs font-semibold">View learners</button></div>
            </article>
          </div>

          <section class="mt-8">
            <div class="flex justify-between items-center mb-4"><h2 class="font-bold text-lg">Recent learner submissions</h2><a href="#" class="text-sm text-green-700 font-semibold">View all</a></div>
            <div class="bg-white border rounded-xl overflow-x-auto">
              <table class="w-full text-sm min-w-[600px]">
                <thead class="bg-slate-50 text-slate-500 text-xs"><tr><th class="text-left p-4">Student</th><th class="text-left p-4">Assignment</th><th class="text-left p-4">Submitted</th><th class="text-left p-4">Status</th><th class="text-left p-4">Action</th></tr></thead>
                <tbody class="divide-y">
                  <tr><td class="p-4 font-semibold">Jane Doe</td><td class="p-4">C Programming Project</td><td class="p-4 text-slate-500">Today</td><td class="p-4"><span class="text-amber-700 bg-amber-50 px-2 py-1 rounded text-xs">Pending</span></td><td class="p-4"><a href="#" class="text-green-700 font-semibold">Review</a></td></tr>
                  <tr><td class="p-4 font-semibold">Peter N.</td><td class="p-4">Database Assignment</td><td class="p-4 text-slate-500">Yesterday</td><td class="p-4"><span class="text-amber-700 bg-amber-50 px-2 py-1 rounded text-xs">Pending</span></td><td class="p-4"><a href="#" class="text-green-700 font-semibold">Review</a></td></tr>
                  <tr><td class="p-4 font-semibold">Sarah M.</td><td class="p-4">C Programming Project</td><td class="p-4 text-slate-500">Yesterday</td><td class="p-4"><span class="text-green-700 bg-green-50 px-2 py-1 rounded text-xs">Reviewed</span></td><td class="p-4"><a href="#" class="text-green-700 font-semibold">View</a></td></tr>
                </tbody>
              </table>
            </div>
          </section>
        </section>

        <aside class="space-y-6">
          <section class="bg-white border rounded-xl p-5">
            <h2 class="font-bold">Quick actions</h2>
            <div class="mt-4 space-y-2">
              <button class="w-full flex items-center gap-3 p-3 rounded-lg bg-green-50 text-green-800 text-sm font-semibold"><i data-lucide="plus-circle"></i> Create a course lesson</button>
              <button class="w-full flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 text-sm"><i data-lucide="video"></i> Add YouTube video</button>
              <button class="w-full flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 text-sm"><i data-lucide="file-up"></i> Upload learning material</button>
              <button class="w-full flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 text-sm"><i data-lucide="clipboard-list"></i> Create a quiz</button>
              <button class="w-full flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 text-sm"><i data-lucide="file-plus"></i> Create an assignment</button>
            </div>
          </section>

          <section class="bg-white border rounded-xl p-5">
            <h2 class="font-bold">Quiz checklist</h2>
            <p class="text-xs text-slate-400 mt-1">Before publishing a lesson quiz</p>
            <div class="mt-4 space-y-3 text-sm">
              <div class="flex gap-2"><i data-lucide="check-circle" class="text-green-600 w-4"></i> Add five MCQ questions</div>
              <div class="flex gap-2"><i data-lucide="check-circle" class="text-green-600 w-4"></i> Provide answer options</div>
              <div class="flex gap-2"><i data-lucide="check-circle" class="text-green-600 w-4"></i> Set correct answers</div>
              <div class="flex gap-2"><i data-lucide="check-circle" class="text-green-600 w-4"></i> Review quiz instructions</div>
            </div>
          </section>

          <section class="bg-white border rounded-xl p-5">
            <h2 class="font-bold">Recent activity</h2>
            <div class="mt-4 space-y-4">
              <div class="flex gap-3"><div class="w-8 h-8 bg-green-50 text-green-700 rounded-full flex items-center justify-center"><i data-lucide="user-plus" class="w-4"></i></div><div><p class="text-sm font-semibold">New learner enrolled</p><p class="text-xs text-slate-400">Recently</p></div></div>
              <div class="flex gap-3"><div class="w-8 h-8 bg-blue-50 text-blue-700 rounded-full flex items-center justify-center"><i data-lucide="check" class="w-4"></i></div><div><p class="text-sm font-semibold">Lesson quiz completed</p><p class="text-xs text-slate-400">Recently</p></div></div>
            </div>
          </section>
        </aside>
      </div>
@endsection
