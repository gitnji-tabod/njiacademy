  <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-white border-r flex flex-col -translate-x-full lg:translate-x-0 transition-transform">
    <div class="h-20 px-6 flex items-center border-b">
      <img src="{{ asset('images/nji-academy-logo.svg') }}" alt="NJI Academy" class="h-12 w-auto">
    </div>

    <div class="px-5 py-5">
      <p class="text-xs uppercase text-slate-400 tracking-wider font-semibold mb-3">Teaching</p>
      <nav class="space-y-1">
        <a href="#" class="nav-link active"><i data-lucide="layout-dashboard"></i> Dashboard</a>
        <a href="#" class="nav-link"><i data-lucide="book-open"></i> My courses</a>
        <a href="#" class="nav-link"><i data-lucide="layers"></i> Modules</a>
        <a href="#" class="nav-link"><i data-lucide="play-circle"></i> Lessons</a>
        <a href="#" class="nav-link"><i data-lucide="file-plus"></i> Learning materials</a>
        <a href="#" class="nav-link"><i data-lucide="clipboard-check"></i> Quizzes</a>
        <a href="#" class="nav-link"><i data-lucide="file-check"></i> Assignments</a>
      </nav>

      <p class="text-xs uppercase text-slate-400 tracking-wider font-semibold mt-8 mb-3">Management</p>
      <nav class="space-y-1">
        <a href="#" class="nav-link"><i data-lucide="users"></i> My learners</a>
        <a href="#" class="nav-link"><i data-lucide="chart-no-axes-combined"></i> Course analytics</a>
        <a href="#" class="nav-link"><i data-lucide="bell"></i> Notifications</a>
        <a href="#" class="nav-link"><i data-lucide="settings"></i> Settings</a>
      </nav>
    </div>

    <div class="mt-auto p-5">
      <div class="bg-green-50 rounded-xl p-4"><p class="text-sm font-semibold text-green-900">Teaching tip</p><p class="text-xs text-green-700 mt-1">Keep lessons focused, practical and easy to follow.</p></div>
      @include('layouts.partials.logout-modal')
    </div>
  </aside>
