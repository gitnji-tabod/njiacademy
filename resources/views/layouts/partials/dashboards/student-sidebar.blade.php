  <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200 flex flex-col -translate-x-full lg:translate-x-0 transition-transform">
    <div class="h-20 px-6 flex items-center border-b">
      <img src="{{ asset('images/nji-academy-logo.svg') }}" alt="NJI Academy" class="h-12 w-auto">
    </div>

    <div class="px-5 py-5">
      <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold mb-3">Learning space</p>
      <nav class="space-y-1">
        <a href="#" class="sidebar-link active"><i data-lucide="layout-dashboard"></i> Dashboard</a>
        <a href="#" class="sidebar-link"><i data-lucide="book-open"></i> My courses</a>
        <a href="#" class="sidebar-link"><i data-lucide="play-circle"></i> My lessons</a>
        <a href="#" class="sidebar-link"><i data-lucide="clipboard-check"></i> Quizzes</a>
        <a href="#" class="sidebar-link"><i data-lucide="file-up"></i> Assignments</a>
        <a href="#" class="sidebar-link"><i data-lucide="award"></i> Certificates</a>
      </nav>

      <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold mt-8 mb-3">Account</p>
      <nav class="space-y-1">
        <a href="#" class="sidebar-link"><i data-lucide="calendar-days"></i> Academic calendar</a>
        <a href="#" class="sidebar-link"><i data-lucide="bell"></i> Notifications</a>
        <a href="#" class="sidebar-link"><i data-lucide="settings"></i> Settings</a>
        <a href="#" class="sidebar-link"><i data-lucide="help-circle"></i> Help & support</a>
      </nav>
    </div>

    <div class="mt-auto p-5">
      <div class="rounded-xl bg-green-50 p-4">
        <p class="text-sm font-semibold text-green-900">Keep learning!</p>
        <p class="text-xs text-green-700 mt-1">Small steps every day lead to big achievements.</p>
      </div>
      @include('layouts.partials.logout-modal')
    </div>
  </aside>
