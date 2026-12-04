<script>
  const initializeHomePage = () => {
    if (window.lucide) {
      window.lucide.createIcons();
    }

    const year = document.getElementById('year');
    if (year) {
      year.textContent = new Date().getFullYear();
    }

    const toggle = document.getElementById('menu-toggle');
    const menu = document.getElementById('mobile-menu');

    if (toggle && menu) {
      toggle.addEventListener('click', () => {
        const isOpening = menu.classList.contains('hidden');
        menu.classList.toggle('hidden');
        toggle.setAttribute('aria-expanded', String(isOpening));
        toggle.setAttribute('aria-label', isOpening ? 'Close navigation menu' : 'Open navigation menu');
        toggle.innerHTML = isOpening
          ? '<i data-lucide="x" class="h-5 w-5"></i>'
          : '<i data-lucide="menu" class="h-5 w-5"></i>';

        if (window.lucide) {
          window.lucide.createIcons();
        }
      });

      menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
          menu.classList.add('hidden');
          toggle.setAttribute('aria-expanded', 'false');
          toggle.setAttribute('aria-label', 'Open navigation menu');
          toggle.innerHTML = '<i data-lucide="menu" class="h-5 w-5"></i>';

          if (window.lucide) {
            window.lucide.createIcons();
          }
        });
      });
    }

    document.querySelectorAll('.faq-button').forEach((button) => {
      button.addEventListener('click', () => {
        const faq = button.closest('.faq');
        const isExpanded = faq.classList.toggle('open');
        button.setAttribute('aria-expanded', String(isExpanded));
      });
    });
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeHomePage, { once: true });
  } else {
    initializeHomePage();
  }
</script>
