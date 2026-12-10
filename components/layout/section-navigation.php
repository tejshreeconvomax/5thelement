<svg xmlns="http://www.w3.org/2000/svg" class="icon-definitions" style="display:none" aria-hidden="true">
    <defs>
      <symbol id="icon-pin" viewBox="0 0 24 24">
        <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z" />
        <circle cx="12" cy="10" r="3" />
      </symbol>
      <symbol id="icon-dine" viewBox="0 0 24 24">
        <path d="M4 2v7m3-7v7m3-7v7M4 7h6M7 9v13M19 2c-4 3-4 9 0 10V2Zm0 10v10" />
      </symbol>
      <symbol id="icon-bag" viewBox="0 0 24 24">
        <path d="M4 8h16l1 13H3L4 8Zm4 0V6a4 4 0 0 1 8 0v2" />
      </symbol>
      <symbol id="icon-order" viewBox="0 0 24 24">
        <rect x="5" y="2" width="14" height="20" rx="2" />
        <path d="M9 6h6m-6 4h6m-6 4h4m-2 4h2" />
      </symbol>
      <symbol id="icon-delivery" viewBox="0 0 24 24">
        <path d="M1 5h13v12H1V5Zm13 4h5l4 5v3h-9M3 9h6" />
        <circle cx="5" cy="18" r="3" />
        <circle cx="18" cy="18" r="3" />
      </symbol>
      <symbol id="icon-feast" viewBox="0 0 24 24">
        <path d="M2 18h20M4 18a8 8 0 0 1 16 0M12 10V7m-2 0h4M4 22h16M8 3l1 2m7-2-1 2" />
      </symbol>
      <symbol id="icon-lotus" viewBox="0 0 24 24">
        <path d="M12 20C4 16 7 7 12 2c5 5 8 14 0 18Zm0 0C3 22 1 12 2 8c4 0 8 3 10 7m0 5c9 2 11-8 10-12-4 0-8 3-10 7" />
      </symbol>
      <symbol id="icon-story" viewBox="0 0 24 24"><path d="M12 6c-3-3-6-3-9-2v15c3-1 6-1 9 2m0-15c3-3 6-3 9-2v15c-3-1-6-1-9 2m0-15v15"/></symbol>
      <symbol id="icon-journey" viewBox="0 0 24 24"><circle cx="5" cy="18" r="2"/><circle cx="19" cy="5" r="2"/><path d="M7 18h5c5 0 5-6 0-6H9c-4 0-4-5 0-5h8"/></symbol>
      <symbol id="icon-gallery" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="15" rx="2"/><circle cx="8" cy="10" r="1.5"/><path d="m4 17 5-5 4 4 2-2 5 4"/></symbol>
      <symbol id="icon-faq" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.5 2.5 0 0 1 5 0c0 2-2.5 2-2.5 4m0 3h.01"/></symbol>
      <symbol id="icon-reviews" viewBox="0 0 24 24"><path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z"/></symbol>
      <symbol id="icon-contact" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></symbol>
      <symbol id="icon-celebration" viewBox="0 0 24 24"><path d="M4 20 9 7l8 8L4 20Zm5-13 8 8M14 3v3m4-1-2 2m4 2h-3"/></symbol>
      <symbol id="icon-hospitality" viewBox="0 0 24 24"><path d="M12 20s-8-5-8-11a4 4 0 0 1 8-1 4 4 0 0 1 8 1c0 6-8 11-8 11Z"/></symbol>
    </defs>
  </svg>
<nav class="homepage-section-nav" aria-label="Page sections" data-section-nav hidden>
  <div class="homepage-section-nav__track"></div>
</nav>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const nav = document.querySelector('[data-section-nav]');
  const track = nav.querySelector('.homepage-section-nav__track');
  const main = document.querySelector('main');
  const footer = document.querySelector('.site-footer');
  if (!main) return;
  const labels = {
    'about-hero': 'Introduction', 'about-story': 'Our Story', 'about-journey': 'Our Journey',
    'about-amenities': 'Our Hospitality', 'about-invitation': 'Visit Us',
    'catering-hero': 'Catering', 'occasion-section': 'Occasions', 'craft-section': 'Our Services',
    'gallery-section': 'Gallery', 'faq-section': 'FAQs', 'local-services': 'Our Services',
    'buffet-section': 'Lunch Buffet', 'visit-section': 'Visit Us', 'contact-hero': 'Welcome',
    'contact-main': 'Contact Us', 'menu-section': 'Menu', 'quote-section': 'Your Menu',
    'menu-assurance': 'Our Promise', 'checkout-shell': 'Checkout'
  };
  const sections = Array.from(main.querySelectorAll('section')).filter(section =>
    !section.parentElement.closest('section') && !section.matches('[data-location-cart]') && !section.hidden && getComputedStyle(section).display !== 'none'
  );
  const iconByLabel = {
    'Introduction': 'lotus', 'Welcome': 'lotus', 'Overview': 'lotus',
    'Our Story': 'story', 'Our Journey': 'journey', 'Our Hospitality': 'hospitality',
    'Visit Us': 'pin', 'Catering': 'feast', 'Occasions': 'celebration',
    'Our Services': 'feast', 'Gallery': 'gallery', 'FAQs': 'faq',
    'Lunch Buffet': 'dine', 'Contact Us': 'contact', 'Menu': 'order',
    'Your Menu': 'order', 'Your Cart': 'bag', 'Checkout': 'bag',
    'Our Promise': 'hospitality', 'Reviews': 'reviews',
    'Our Catering Locations': 'pin'
  };
  const targets = sections.map((section, index) => {
    if (!section.id) section.id = `page-section-${index + 1}`;
    const classLabel = Object.entries(labels).find(([name]) => section.classList.contains(name));
    const heading = section.querySelector('h1, h2');
    let label = section.id === 'testimonials-section' ? 'Reviews' : (classLabel ? classLabel[1] : heading?.textContent.trim().replace(/\s+/g, ' '));
    if (!label) label = index === 0 ? (document.body.classList.contains('menu-page') ? 'Your Cart' : 'Overview') : `Section ${index + 1}`;
    if (label.length > 28) label = label.slice(0, 25).trimEnd() + '…';
    const link = document.createElement('a');
    link.href = `#${section.id}`;
    link.dataset.sectionLink = section.id;
    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    svg.setAttribute('aria-hidden', 'true');
    const use = document.createElementNS('http://www.w3.org/2000/svg', 'use');
    use.setAttribute('href', `#icon-${iconByLabel[label] || 'lotus'}`);
    svg.appendChild(use);
    const text = document.createElement('span');
    text.textContent = label;
    link.append(svg, text);
    track.appendChild(link);
    return { section, link };
  });
  if (!targets.length) return;
  track.style.gridTemplateColumns = `repeat(${targets.length}, minmax(0, 1fr))`;
  nav.hidden = false;
  const update = () => {
    let active = targets[0];
    targets.forEach(target => { if (target.section.getBoundingClientRect().top <= 140) active = target; });
    targets.forEach(target => {
      const selected = target === active;
      target.link.classList.toggle('is-active', selected);
      if (selected) target.link.setAttribute('aria-current', 'location');
      else target.link.removeAttribute('aria-current');
    });
  };
  window.addEventListener('scroll', update, { passive: true });
  update();
  if (footer && 'IntersectionObserver' in window) {
    new IntersectionObserver(entries => {
      const visible = entries[0].isIntersecting;
      nav.classList.toggle('is-footer-hidden', visible);
      document.body.classList.toggle('section-nav-footer-visible', visible);
    }).observe(footer);
  }
});
</script>