<style>
  @media (min-width: 521px) and (max-width: 1024px) {
    .site-footer, .home-page .site-footer { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .site-footer > div:first-child, .home-page .site-footer > div:first-child { grid-column: auto; }
  }
  .site-footer .footer-app-download a {
    transition: background-color 180ms ease, border-color 180ms ease, color 180ms ease, transform 180ms ease;
  }
  .site-footer .footer-app-download a:hover,
  .site-footer .footer-app-download a:focus-visible {
    background-color: rgba(226, 190, 117, 0.14);
    border-color: #e2be75 !important;
    color: #fff4dc !important;
    transform: translateY(-2px);
  }
  .site-footer .footer-app-download a:focus-visible {
    outline: 2px solid #e2be75;
    outline-offset: 3px;
  }
  @media (prefers-reduced-motion: reduce) {
    .site-footer .footer-app-download a { transition: none; }
  }
</style>
<footer class="site-footer" id="contact">
  <div><a class="wordmark" href="<?= h(sample2_url()) ?>"><img class="brand-logo" src="<?= h(asset_url('images/5th-element-logo-transparent.png')) ?>" alt="5th Element Indian Restaurant" width="160" height="86"></a>
    <p>Indian flavors.<br><em>A warm welcome, always.</em></p>
    <div class="footer-app-download" style="margin-top: 24px; padding-top: 18px; border-top: 1px solid rgba(226,190,117,.25); max-width: 320px;">
      <p style="margin: 0 0 12px; font-size: 14px; line-height: 1.5; color: #ead7b5;">Download our app for exclusive offers.</p>
      <div style="display: flex; flex-wrap: wrap; gap: 8px;">
        <a href="https://apps.apple.com/us/app/5thelement-order-food-online/id6743055724" target="_blank" rel="noopener noreferrer" aria-label="Download on the App Store" style="display: inline-flex; align-items: center; gap: 9px; margin: 0; padding: 8px 11px; min-height: 44px; border: 1px solid rgba(226,190,117,.38); border-radius: 6px; color: #f5e7ce; font: 600 13px/1.15 sans-serif; text-decoration: none; white-space: nowrap;"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" style="width:20px; height:20px; max-width:20px; flex:0 0 20px;"><path d="M17.05 12.54c.03 3.08 2.7 4.1 2.73 4.11-.02.07-.43 1.48-1.42 2.94-.86 1.26-1.75 2.51-3.15 2.54-1.37.03-1.81-.81-3.38-.81-1.57 0-2.06.79-3.36.84-1.35.05-2.39-1.37-3.26-2.62C3.43 16.98 2.05 12.32 3.91 9.1c.92-1.6 2.56-2.61 4.34-2.64 1.35-.03 2.62.91 3.4.91.78 0 2.32-1.13 3.94-.96.68.03 2.59.27 3.81 2.06-.1.06-2.28 1.33-2.35 4.07ZM14.53 4.7c.72-.87 1.21-2.08 1.08-3.28-1.04.04-2.31.69-3.06 1.56-.67.77-1.25 2-1.09 3.18 1.16.09 2.35-.59 3.07-1.46Z"/></svg> <span>App Store</span></a>
        <a href="https://play.google.com/store/apps/details?id=com.mycompany.my5thelementapp" target="_blank" rel="noopener noreferrer" aria-label="Get it on Google Play" style="display: inline-flex; align-items: center; gap: 9px; margin: 0; padding: 8px 11px; min-height: 44px; border: 1px solid rgba(226,190,117,.38); border-radius: 6px; color: #f5e7ce; font: 600 13px/1.15 sans-serif; text-decoration: none; white-space: nowrap;"><img src="/assets/images/google-play-logo.svg" width="20" height="20" alt="" aria-hidden="true" style="width:20px !important; height:20px !important; max-width:20px !important; object-fit:contain; flex:0 0 20px; filter:brightness(0) invert(90%) sepia(15%);"> <span>Google Play</span></a>
      </div>
    </div>
  </div>
  <div>
    <p class="eyebrow">EXPLORE</p>
    <a href="<?= h(sample2_url()) ?>">Home</a>
    <a href="<?= h(sample2_url('about.php')) ?>">About us</a>
    <!-- <a href="<?= h(sample2_url('jacksonville.php')) ?>">Jacksonville restaurant</a> -->
    <a href="<?= h(sample2_url('catering.php')) ?>">Catering services</a>
    <!-- <a href="<?= h(sample2_url('catering/jacksonville/')) ?>">Jacksonville catering</a> -->
    <a href="<?= h(sample2_url('contact.php')) ?>">Contact us</a>
  </div>
  <div>
    <p class="eyebrow">Our Restaurant Locations</p>
    <a href="jacksonville.php">Baymeadows, Jacksonville</a>
    <a href="#">Towncenter, Jacksonville</a>
    <a href="#">Daytona Beach</a>
    <a href="#">Palm Coast</a>
  </div>
  <div>
    <p class="eyebrow">Our Catering Locations</p>
    <a href="/catering/jacksonville.php">Baymeadows, Jacksonville</a>
    <a href="#">Towncenter, Jacksonville</a>
    <a href="#">Daytona Beach</a>
    <a href="#">Palm Coast</a>
  </div>
  <div class="footer-base"><span>© <?= date('Y') ?> 5th Element Indian Restaurant</span><div class="footer-payment-logos" role="group" aria-label="Payment methods" style="display:flex; flex-wrap:wrap; justify-content:center; align-items:center; gap:6px;">
  <span style="display:grid; place-items:center; width:48px; height:30px; background:#35465e; border-radius:3px;"><img src="/assets/images/payment/master.svg" alt="Mastercard" width="32" height="20" style="width:48px; max-width:48px; height:30px; object-fit:contain;"></span>
  <span style="display:grid; place-items:center; width:48px; height:30px; background:#fff; border-radius:3px;"><img src="/assets/images/payment/visa.svg" alt="Visa" width="36" height="20" style="width:48px; max-width:48px; height:30px; object-fit:contain;"></span>
  <span style="display:grid; place-items:center; width:48px; height:30px; background:#35465e; border-radius:3px;"><img src="/assets/images/payment/maestro.svg" alt="Maestro" width="32" height="20" style="width:48px; max-width:48px; height:30px; object-fit:contain;"></span>
  <span style="display:grid; place-items:center; width:48px; height:30px; background:#5A31F4; border-radius:3px;"><img src="/assets/images/payment/shopify_pay.svg" alt="Shop Pay" width="38" height="20" style="width:48px; max-width:48px; height:30px; object-fit:contain;"></span>
  <span style="display:grid; place-items:center; width:48px; height:30px; background:#111; border-radius:3px;"><img src="/assets/images/payment/apple_pay.svg" alt="Apple Pay" width="38" height="20" style="width:48px; max-width:48px; height:30px; object-fit:contain;"></span>
  <span style="display:grid; place-items:center; width:48px; height:30px; background:#fff; border-radius:3px;"><img src="/assets/images/payment/google_pay.svg" alt="Google Pay" width="38" height="20" style="width:48px; max-width:48px; height:30px; object-fit:contain;"></span>
</div></div>
  <div class="footer-gold-border" aria-hidden="true"></div>
</footer>
<div class="app-download-widget" data-app-download-widget>
  <aside class="app-download-popup" id="app-download-popup" data-app-download-popup role="dialog" aria-modal="false" aria-labelledby="app-download-message" aria-hidden="true" hidden>
    <button class="app-download-popup__close" type="button" data-app-download-close aria-label="Close app offer">×</button>
    <span class="app-download-popup__eyebrow" aria-hidden="true">5TH ELEMENT</span>
    <p id="app-download-message">Download App for Exclusive Offers!</p>
  </aside>
<a class="app-download-trigger" href="https://apps.apple.com/us/app/5thelement-order-food-online/id6743055724" target="_blank" rel="noopener noreferrer" aria-label="Download on the App Store" style="right: calc(var(--app-download-edge) + 64px);"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" style="width:20px; height:20px; max-width:20px; flex:0 0 20px;"><path d="M17.05 12.54c.03 3.08 2.7 4.1 2.73 4.11-.02.07-.43 1.48-1.42 2.94-.86 1.26-1.75 2.51-3.15 2.54-1.37.03-1.81-.81-3.38-.81-1.57 0-2.06.79-3.36.84-1.35.05-2.39-1.37-3.26-2.62C3.43 16.98 2.05 12.32 3.91 9.1c.92-1.6 2.56-2.61 4.34-2.64 1.35-.03 2.62.91 3.4.91.78 0 2.32-1.13 3.94-.96.68.03 2.59.27 3.81 2.06-.1.06-2.28 1.33-2.35 4.07ZM14.53 4.7c.72-.87 1.21-2.08 1.08-3.28-1.04.04-2.31.69-3.06 1.56-.67.77-1.25 2-1.09 3.18 1.16.09 2.35-.59 3.07-1.46Z"/></svg></a>
    <a class="app-download-trigger" href="https://play.google.com/store/apps/details?id=com.mycompany.my5thelementapp" target="_blank" rel="noopener noreferrer" aria-label="Get it on Google Play">
    <img class="app-download-trigger__play-logo" src="/assets/images/google-play-logo.svg" alt="" aria-hidden="true">
    <span class="sr-only">Get it on Google Play</span>
  </a>
</div>
<script>
  (() => {
    const widget = document.querySelector('[data-app-download-widget]');
    if (!widget) return;


    const popup = widget.querySelector('[data-app-download-popup]');
    const closeButton = widget.querySelector('[data-app-download-close]');
    const sessionKey = '5th-element-app-download-offer-shown';
    let closeTimer;

    const openPopup = () => {
      window.clearTimeout(closeTimer);
      popup.hidden = false;
      popup.setAttribute('aria-hidden', 'false');

      window.requestAnimationFrame(() => popup.classList.add('is-visible'));
    };

    const closePopup = () => {
      popup.classList.remove('is-visible');
      popup.setAttribute('aria-hidden', 'true');

      closeTimer = window.setTimeout(() => {
        if (!popup.classList.contains('is-visible')) popup.hidden = true;
      }, 240);
    };



    widget.querySelectorAll('a.app-download-trigger').forEach(link => {
      link.addEventListener('mouseenter', openPopup);
      link.addEventListener('focus', openPopup);
    });
    closeButton.addEventListener('click', closePopup);
    document.addEventListener('keydown', event => {
      if (event.key === 'Escape' && !popup.hidden) {
        closePopup();

      }
    });

    try {
      if (!window.sessionStorage.getItem(sessionKey)) {
        window.setTimeout(() => {
          if (!window.sessionStorage.getItem(sessionKey)) {
            window.sessionStorage.setItem(sessionKey, '1');
            openPopup();
          }
        }, 30000);
      }
    } catch (error) {
      window.setTimeout(openPopup, 30000);
    }
  })();
</script>
