<header class="sticky top-0 z-50 border-b border-slate-100 bg-white/95 backdrop-blur">
  <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-3.5 lg:px-8" aria-label="Main navigation">
    <a href="#home" class="flex items-center gap-3" aria-label="NJI Academy home">
      <img src="{{ asset('images/nji-academy-logo.svg') }}" alt="" class="h-10 w-auto">
      <span class="hidden text-sm font-extrabold tracking-tight text-slate-900 sm:inline">HND Learning Platform</span>
    </a>
    <div class="hidden items-center gap-7 text-sm font-semibold text-slate-600 md:flex">
      <a href="#products" class="transition hover:text-blue-700">Our products</a>
      <a href="#specialties" class="transition hover:text-blue-700">HND specialties</a>
      <a href="#how-it-works" class="transition hover:text-blue-700">How it works</a>
      <a href="#institutions" class="transition hover:text-blue-700">For institutions</a>
      <a href="#faq" class="transition hover:text-blue-700">FAQs</a>
    </div>
    <div class="hidden items-center gap-2 md:flex">
      @auth
        <span class="px-3 text-sm font-semibold text-slate-600">{{ Auth::user()->name }}</span>
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button class="rounded-xl px-4 py-2.5 text-sm font-bold text-slate-600 transition hover:bg-slate-100" type="submit">Log out</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="rounded-xl px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-100">Log in</a>
        <a href="{{ route('register') }}" class="rounded-xl bg-blue-700 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-blue-800">Get started</a>
      @endauth
    </div>
    <button id="menu-toggle" class="rounded-xl p-2 text-slate-700 transition hover:bg-slate-100 md:hidden" type="button" aria-label="Open navigation menu" aria-controls="mobile-menu" aria-expanded="false">
      <i data-lucide="menu" class="h-5 w-5"></i>
    </button>
  </nav>
  <div id="mobile-menu" class="hidden border-t border-slate-100 bg-white px-5 py-5 shadow-lg md:hidden">
    <div class="mx-auto grid max-w-7xl gap-4 text-sm font-semibold text-slate-700">
      <a href="#products" class="py-1">Our products</a>
      <a href="#specialties" class="py-1">HND specialties</a>
      <a href="#how-it-works" class="py-1">How it works</a>
      <a href="#institutions" class="py-1">For institutions</a>
      <a href="#faq" class="py-1">FAQs</a>
      @auth
        <span class="border-t border-slate-100 pt-4 text-slate-500">{{ Auth::user()->name }}</span>
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button class="text-left" type="submit">Log out</button>
        </form>
      @else
        <div class="flex gap-3 border-t border-slate-100 pt-4">
          <a href="{{ route('login') }}" class="flex-1 rounded-xl border border-slate-200 px-4 py-3 text-center">Log in</a>
          <a href="{{ route('register') }}" class="flex-1 rounded-xl bg-blue-700 px-4 py-3 text-center text-white">Get started</a>
        </div>
      @endauth
    </div>
  </div>
</header>
