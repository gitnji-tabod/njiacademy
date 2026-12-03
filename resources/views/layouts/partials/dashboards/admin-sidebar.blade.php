  <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-white border-r flex flex-col -translate-x-full lg:translate-x-0 transition-transform">
    <div class="h-20 px-6 flex items-center border-b">
      <img src="{{ asset('images/nji-academy-logo.svg') }}" alt="NJI Academy" class="h-12 w-auto">
    </div>

    <div class="px-5 py-5">
      <p class="text-xs uppercase text-slate-400 tracking-wider font-semibold mb-3">Overview</p>
      <nav class="space-y-1">
        <a href="#" class="nav-link active"><i data-lucide="layout-dashboard"></i> Dashboard</a>
        <a href="#" class="nav-link"><i data-lucide="chart-no-axes-combined"></i> Analytics</a>
      </nav>

      <p class="text-xs uppercase text-slate-400 tracking-wider font-semibold mt-7 mb-3">Academic management</p>
      <nav class="space-y-1">
        <a href="#" class="nav-link"><i data-lucide="building-2"></i> Departments</a>
        <a href="#" class="nav-link"><i data-lucide="graduation-cap"></i> Programmes</a>
        <a href="#" class="nav-link"><i data-lucide="layers"></i> Levels & semesters</a>
        <a href="#" class="nav-link"><i data-lucide="book-open"></i> Courses</a>
        <a href="#" class="nav-link"><i data-lucide="users"></i> Enrolments</a>
      </nav>

      <p class="text-xs uppercase text-slate-400 tracking-wider font-semibold mt-7 mb-3">Platform management</p>
      <nav class="space-y-1">
        <a href="#" class="nav-link"><i data-lucide="user-round"></i> Students</a>
        <a href="#" class="nav-link"><i data-lucide="presentation"></i> Tutors</a>
        <a href="#" class="nav-link"><i data-lucide="file-text"></i> Learning content</a>
        <a href="#" class="nav-link"><i data-lucide="clipboard-check"></i> Assessments</a>
        <a href="#" class="nav-link"><i data-lucide="calendar-days"></i> Academic calendar</a>
        <a href="#" class="nav-link"><i data-lucide="megaphone"></i> Announcements</a>
      </nav>

      <p class="text-xs uppercase text-slate-400 tracking-wider font-semibold mt-7 mb-3">System</p>
      <nav class="space-y-1">
        <a href="#" class="nav-link"><i data-lucide="shield-check"></i> Roles & permissions</a>
        <a href="#" class="nav-link"><i data-lucide="settings"></i> Platform settings</a>
      </nav>
    </div>

    <div class="mt-auto p-5">@include('layouts.partials.logout-modal')</div>
  </aside>
