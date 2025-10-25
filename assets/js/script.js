// Año dinámico ya está en PHP; JS para menú móvil, scroll y parallax
const burger = document.getElementById('burger');
const panel = document.getElementById('mobilePanel');
if (burger && panel){
  const toggle = ()=>{
    const open = panel.classList.toggle('open');
    burger.setAttribute('aria-expanded', String(open));
  };
  burger.addEventListener('click', toggle);
  panel.querySelectorAll('a').forEach(a => a.addEventListener('click', ()=>{
    panel.classList.remove('open');
    burger.setAttribute('aria-expanded','false');
  }));
}

// Scroll suave para enlaces con hash
const smoothAnchors = document.querySelectorAll('a[href^="#"]');
smoothAnchors.forEach(a => {
  a.addEventListener('click', (e)=>{
    const id = a.getAttribute('href');
    if (id && id.length > 1){
      const el = document.querySelector(id);
      if (el){
        e.preventDefault();
        el.scrollIntoView({behavior:'smooth'});
      }
    }
  });
});

// Parallax del fondo del hero (ajusta variable CSS --hero-oy)
const heroMedia = document.querySelector('.hero-media');
if (heroMedia){
  const onScroll = ()=>{
    const y = window.scrollY || window.pageYOffset;
    const offset = Math.min(60, Math.max(-20, y * 0.2)); // rango seguro
    heroMedia.style.setProperty('--hero-oy', offset + 'px');
  };
  onScroll();
  window.addEventListener('scroll', onScroll, {passive:true});
}
