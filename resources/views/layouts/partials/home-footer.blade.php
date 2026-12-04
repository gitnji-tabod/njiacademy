<footer class="bg-slate-950 text-white">
  <div class="mx-auto grid max-w-7xl gap-10 px-5 py-12 sm:grid-cols-2 lg:grid-cols-[1.3fr_.8fr_.8fr_1fr] lg:px-8 lg:py-16">
    <div>
      <a href="#home" class="inline-flex items-center gap-3">
        <img src="{{ asset('images/nji-academy-logo.svg') }}" alt="" class="h-11 w-auto rounded-lg bg-white p-1.5">
        <span class="text-sm font-extrabold">NJI Academy</span>
      </a>
      <p class="mt-4 max-w-xs text-sm leading-6 text-slate-400">A learning platform for HND exam preparation, institutional learning, and partnership programmes.</p>
    </div>
    <div>
      <h2 class="text-sm font-bold">Explore</h2>
      <ul class="mt-4 grid gap-3 text-sm text-slate-400">
        <li><a href="#products" class="transition hover:text-white">Our products</a></li>
        <li><a href="#specialties" class="transition hover:text-white">HND specialties</a></li>
        <li><a href="#how-it-works" class="transition hover:text-white">How it works</a></li>
        <li><a href="#faq" class="transition hover:text-white">FAQs</a></li>
      </ul>
    </div>
    <div>
      <h2 class="text-sm font-bold">For learners &amp; institutions</h2>
      <ul class="mt-4 grid gap-3 text-sm text-slate-400">
        <li><a href="{{ route('register') }}" class="transition hover:text-white">Create learner account</a></li>
        <li><a href="{{ route('login') }}" class="transition hover:text-white">Log in</a></li>
        <li><a href="#institutions" class="transition hover:text-white">Institutional LMS</a></li>
        <li><a href="#partnerships" class="transition hover:text-white">Partnership programme</a></li>
      </ul>
    </div>
    <div>
      <h2 class="text-sm font-bold">Get in touch</h2>
      <p class="mt-4 text-sm leading-6 text-slate-400">Questions about your learning journey or bringing your institution onto the platform?</p>
      <a href="mailto:hello@njacademy.com" class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-blue-300 transition hover:text-white">
        <i data-lucide="mail" class="h-4 w-4"></i>hello@njacademy.com
      </a>
    </div>
  </div>
  <div class="border-t border-white/10">
    <div class="mx-auto flex max-w-7xl flex-col justify-between gap-2 px-5 py-5 text-xs text-slate-500 sm:flex-row lg:px-8">
      <p>© <span id="year"></span> NJI Academy. All rights reserved.</p>
      <p>Supporting HND learners and institutions in Cameroon.</p>
    </div>
  </div>
</footer>
