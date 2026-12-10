(() => {
  const hero = document.querySelector('.home-feast-hero');
  if (!hero) return;
  const slides = [...hero.querySelectorAll('[data-hero-slide]')];
  const backgrounds = [...hero.querySelectorAll('[data-hero-bg]')];
  const dots = [...hero.querySelectorAll('[data-hero-dot]')];
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  let current = 0, paused = reduced.matches, hovered = false, timer;
  const show = index => {
    current = (index + slides.length) % slides.length;
    slides.forEach((slide, i) => { const active = i === current; slide.classList.toggle('is-active', active); slide.inert = !active; slide.setAttribute('aria-hidden', String(!active)); });
    backgrounds.forEach((bg, i) => bg.classList.toggle('is-active', i === current));
    dots.forEach((dot, i) => { dot.classList.toggle('is-active', i === current); if (i === current) dot.setAttribute('aria-current', 'true'); else dot.removeAttribute('aria-current'); });
  };
  const restart = () => { clearInterval(timer); if (!paused && !hovered && !document.hidden) timer = setInterval(() => show(current + 1), 7000); };
  const move = index => { show(index); restart(); };
  hero.querySelector('[data-hero-prev]').addEventListener('click', () => move(current - 1));
  hero.querySelector('[data-hero-next]').addEventListener('click', () => move(current + 1));
  dots.forEach((dot, i) => dot.addEventListener('click', () => move(i)));
  hero.addEventListener('mouseenter', () => { hovered = true; restart(); });
  hero.addEventListener('mouseleave', () => { hovered = false; restart(); });
  hero.addEventListener('focusin', () => { hovered = true; restart(); });
  hero.addEventListener('focusout', event => { if (!hero.contains(event.relatedTarget)) { hovered = false; restart(); } });
  document.addEventListener('visibilitychange', restart);
  restart();
})();
