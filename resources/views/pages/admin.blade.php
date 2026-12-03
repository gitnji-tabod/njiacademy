@extends('layouts.dashboard')

@section('title', 'NJI ACADEMY | Admin Dashboard')
@section('dashboard-title', 'Administrator Dashboard')
@section('dashboard-subtitle', 'Manage your learning platform.')
@section('profile-name', 'Platform Admin')
@section('profile-role', 'Administrator')
@section('profile-initials', 'AD')

@section('sidebar')
    @include('layouts.partials.dashboards.admin-sidebar')
@endsection

@section('dashboard-content')
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-7">
        <div><h1 class="text-2xl font-bold">Platform overview</h1><p class="text-sm text-slate-500 mt-1">Welcome back. Here's your platform's current activity.</p></div>
        <div class="flex flex-wrap gap-2">
          <button class="border bg-white rounded-lg px-4 py-2.5 text-sm font-medium flex items-center gap-2"><i data-lucide="calendar" class="w-4"></i> Academic year 2026/2027</button>
          <button class="bg-green-700 text-white rounded-lg px-4 py-2.5 text-sm font-semibold flex items-center gap-2"><i data-lucide="plus" class="w-4"></i> Add new</button>
        </div>
      </div>

      <section class="grid grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white border rounded-xl p-5"><div class="flex justify-between"><p class="text-sm text-slate-500">Total students</p><i data-lucide="users" class="text-green-700"></i></div><p class="text-3xl font-bold mt-4">486</p><p class="text-xs text-green-700 mt-1">Registered learners</p></div>
        <div class="bg-white border rounded-xl p-5"><div class="flex justify-between"><p class="text-sm text-slate-500">Active tutors</p><i data-lucide="presentation" class="text-blue-600"></i></div><p class="text-3xl font-bold mt-4">24</p><p class="text-xs text-slate-400 mt-1">Teaching staff</p></div>
        <div class="bg-white border rounded-xl p-5"><div class="flex justify-between"><p class="text-sm text-slate-500">Published courses</p><i data-lucide="book-open" class="text-purple-600"></i></div><p class="text-3xl font-bold mt-4">38</p><p class="text-xs text-slate-400 mt-1">Available courses</p></div>
        <div class="bg-white border rounded-xl p-5"><div class="flex justify-between"><p class="text-sm text-slate-500">Pending reviews</p><i data-lucide="clock" class="text-amber-600"></i></div><p class="text-3xl font-bold mt-4">12</p><p class="text-xs text-amber-600 mt-1">Require attention</p></div>
      </section>

      <section class="grid grid-cols-1 xl:grid-cols-3 gap-6 mt-8">
        <div class="xl:col-span-2 bg-white border rounded-xl p-5">
          <div class="flex justify-between items-center"><div><h2 class="font-bold">Platform activity</h2><p class="text-xs text-slate-400 mt-1">Illustrative learner registrations</p></div><select class="border rounded-lg px-3 py-2 text-xs bg-white"><option>Last 6 months</option><option>Last 12 months</option></select></div>
          <div class="h-52 flex items-end gap-3 sm:gap-6 mt-6 px-2">
            <div class="flex-1 flex flex-col items-center gap-2"><div class="w-full h-20 bg-green-200 rounded-t-lg"></div><span class="text-xs text-slate-400">Jul</span></div>
            <div class="flex-1 flex flex-col items-center gap-2"><div class="w-full h-28 bg-green-300 rounded-t-lg"></div><span class="text-xs text-slate-400">Aug</span></div>
            <div class="flex-1 flex flex-col items-center gap-2"><div class="w-full h-24 bg-green-400 rounded-t-lg"></div><span class="text-xs text-slate-400">Sep</span></div>
            <div class="flex-1 flex flex-col items-center gap-2"><div class="w-full h-36 bg-green-500 rounded-t-lg"></div><span class="text-xs text-slate-400">Oct</span></div>
            <div class="flex-1 flex flex-col items-center gap-2"><div class="w-full h-32 bg-green-600 rounded-t-lg"></div><span class="text-xs text-slate-400">Nov</span></div>
            <div class="flex-1 flex flex-col items-center gap-2"><div class="w-full h-44 bg-green-700 rounded-t-lg"></div><span class="text-xs text-slate-400">Dec</span></div>
          </div>
        </div>

        <div class="bg-white border rounded-xl p-5">
          <h2 class="font-bold">Academic structure</h2>
          <p class="text-xs text-slate-400 mt-1">Manage the learning hierarchy.</p>
          <div class="mt-5 space-y-3">
            <a href="#" class="flex items-center justify-between p-3 rounded-lg bg-slate-50 hover:bg-green-50"><span class="flex gap-3 items-center text-sm"><i data-lucide="building-2" class="text-green-700"></i> Departments</span><i data-lucide="chevron-right" class="w-4 text-slate-400"></i></a>
            <a href="#" class="flex items-center justify-between p-3 rounded-lg bg-slate-50 hover:bg-green-50"><span class="flex gap-3 items-center text-sm"><i data-lucide="graduation-cap" class="text-green-700"></i> Programmes</span><i data-lucide="chevron-right" class="w-4 text-slate-400"></i></a>
            <a href="#" class="flex items-center justify-between p-3 rounded-lg bg-slate-50 hover:bg-green-50"><span class="flex gap-3 items-center text-sm"><i data-lucide="layers" class="text-green-700"></i> Levels & semesters</span><i data-lucide="chevron-right" class="w-4 text-slate-400"></i></a>
            <a href="#" class="flex items-center justify-between p-3 rounded-lg bg-slate-50 hover:bg-green-50"><span class="flex gap-3 items-center text-sm"><i data-lucide="book-open" class="text-green-700"></i> Courses</span><i data-lucide="chevron-right" class="w-4 text-slate-400"></i></a>
          </div>
        </div>
      </section>

      <section class="grid grid-cols-1 xl:grid-cols-3 gap-6 mt-6">
        <div class="xl:col-span-2 bg-white border rounded-xl overflow-hidden">
          <div class="p-5 flex justify-between items-center"><div><h2 class="font-bold">Recent registrations</h2><p class="text-xs text-slate-400 mt-1">Recently added students</p></div><a href="#" class="text-sm text-green-700 font-semibold">View all →</a></div>
          <div class="overflow-x-auto">
            <table class="w-full text-sm min-w-[620px]">
              <thead class="bg-slate-50 text-slate-500 text-xs"><tr><th class="text-left p-4">Student</th><th class="text-left p-4">Programme</th><th class="text-left p-4">Level</th><th class="text-left p-4">Date</th><th class="text-left p-4">Status</th></tr></thead>
              <tbody class="divide-y">
                <tr><td class="p-4 font-semibold">Jane Doe</td><td class="p-4">HND Software Engineering</td><td class="p-4">200</td><td class="p-4 text-slate-500">Recently</td><td class="p-4"><span class="bg-green-50 text-green-700 rounded px-2 py-1 text-xs">Active</span></td></tr>
                <tr><td class="p-4 font-semibold">Peter N.</td><td class="p-4">HND Networking</td><td class="p-4">100</td><td class="p-4 text-slate-500">Recently</td><td class="p-4"><span class="bg-green-50 text-green-700 rounded px-2 py-1 text-xs">Active</span></td></tr>
                <tr><td class="p-4 font-semibold">Sarah M.</td><td class="p-4">HND Software Engineering</td><td class="p-4">100</td><td class="p-4 text-slate-500">Recently</td><td class="p-4"><span class="bg-amber-50 text-amber-700 rounded px-2 py-1 text-xs">Pending</span></td></tr>
              </tbody>
            </table>
          </div>
        </div>

        <aside class="space-y-6">
          <div class="bg-white border rounded-xl p-5">
            <h2 class="font-bold">Quick management</h2>
            <div class="mt-4 space-y-2">
              <button class="w-full flex items-center gap-3 p-3 rounded-lg bg-green-50 text-green-800 text-sm font-semibold"><i data-lucide="user-plus"></i> Register student</button>
              <button class="w-full flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 text-sm"><i data-lucide="user-round-plus"></i> Add tutor</button>
              <button class="w-full flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 text-sm"><i data-lucide="book-plus"></i> Create course</button>
              <button class="w-full flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 text-sm"><i data-lucide="users"></i> Enrol students</button>
              <button class="w-full flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 text-sm"><i data-lucide="megaphone"></i> Publish announcement</button>
            </div>
          </div>

          <div class="bg-white border rounded-xl p-5">
            <h2 class="font-bold">Platform status</h2>
            <div class="mt-4 space-y-4">
              <div class="flex justify-between text-sm"><span class="text-slate-500">Learning content</span><span class="text-green-700 font-semibold">Available</span></div>
              <div class="flex justify-between text-sm"><span class="text-slate-500">User accounts</span><span class="text-green-700 font-semibold">Active</span></div>
              <div class="flex justify-between text-sm"><span class="text-slate-500">Platform access</span><span class="text-green-700 font-semibold">Online</span></div>
              <p class="text-xs text-slate-400 border-t pt-3">Connect this section to real system health checks before production use.</p>
            </div>
          </div>
        </aside>
      </section>
@endsection
