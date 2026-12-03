<script>
  document.addEventListener('DOMContentLoaded',()=>{
    if(window.lucide)lucide.createIcons();
    document.getElementById('year').textContent=new Date().getFullYear();
    const toggle=document.getElementById('menu-toggle'),menu=document.getElementById('mobile-menu');
    toggle.addEventListener('click',()=>{const open=menu.classList.contains('hidden');menu.classList.toggle('hidden');toggle.setAttribute('aria-expanded',String(open));toggle.innerHTML=open?'<i data-lucide="x"></i>':'<i data-lucide="menu"></i>';if(window.lucide)lucide.createIcons();});
    menu.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{menu.classList.add('hidden');toggle.setAttribute('aria-expanded','false');toggle.innerHTML='<i data-lucide="menu"></i>';if(window.lucide)lucide.createIcons();}));
    document.querySelectorAll('.faq-button').forEach(button=>button.addEventListener('click',()=>button.closest('.faq').classList.toggle('open')));
    const filters=document.querySelectorAll('.course-filter'),cards=document.querySelectorAll('.course-card');
    filters.forEach(button=>button.addEventListener('click',()=>{const selected=button.dataset.filter;filters.forEach(item=>{item.classList.remove('bg-nji-green','text-white');item.classList.add('text-slate-500');});button.classList.add('bg-nji-green','text-white');button.classList.remove('text-slate-500');cards.forEach(card=>card.classList.toggle('hidden',selected!=='all'&&card.dataset.category!==selected));}));
  });
</script>
