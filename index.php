<?php require_once __DIR__ . '/includes/functions.php'; ?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/webp" href="/assets/images/5th-element-site-icon.webp">
  <title>5th Element — Tradition with a little fire</title>
  <meta name="description" content="Discover Indian cuisine and warm hospitality at 5th Element in Florida. Explore our dishes, find your restaurant, or plan a catered celebration.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Antic+Didone&family=Libre+Franklin:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/styles/typography.css?v=6">
  <link rel="stylesheet" href="/assets/styles/home.css?v=32">
  <link rel="stylesheet" href="/assets/styles/google-reviews.css?v=2">
  <link rel="stylesheet" href="/assets/styles/button-style.css?v=1">
  <script>document.documentElement.classList.add('has-site-loader');</script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const links = document.querySelectorAll('[data-order-app-link]');
      if (!links.length) return;
      const agent = navigator.userAgent || '';
      const isApple = /iPhone|iPad|iPod|Macintosh/i.test(agent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
      if (isApple && !/Android/i.test(agent)) links.forEach(link => { link.href = 'https://apps.apple.com/us/app/5thelement-order-food-online/id6743055724'; });
    });
  </script>
</head>

<body class="home-page">
  <svg xmlns="http://www.w3.org/2000/svg" class="icon-definitions" aria-hidden="true">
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
    </defs>
  </svg>
  <a class="skip" href="#main">Skip to content</a>
  <?php $pageClass = 'home-page';
  $headerCta = 'Find a table';
  $headerTarget = '#locations';
  require __DIR__ . '/components/layout/header.php';
  unset($headerCta, $headerTarget); ?>
  <nav class="homepage-section-nav" aria-label="Homepage sections" data-section-nav>
    <div class="homepage-section-nav__track">
      <a class="is-active" href="#home" data-section-link="home" aria-current="true"><svg aria-hidden="true">
          <use href="#icon-lotus" />
        </svg><span>Home</span></a>
      <a href="#dining" data-section-link="dining"><svg aria-hidden="true">
          <use href="#icon-dine" />
        </svg><span>Dining</span></a>
      <a href="#cuisines" data-section-link="cuisines"><svg aria-hidden="true">
          <use href="#icon-order" />
        </svg><span>Menu</span></a>
      <a href="#locations" data-section-link="locations"><svg aria-hidden="true">
          <use href="#icon-pin" />
        </svg><span>Locations</span></a>
      <a href="#takeout" data-section-link="takeout"><svg aria-hidden="true">
          <use href="#icon-bag" />
        </svg><span>Takeout</span></a>
      <a href="#weekly" data-section-link="weekly"><svg aria-hidden="true">
          <use href="#icon-feast" />
        </svg><span>Weekly Menu</span></a>
      <a href="#our-story" data-section-link="our-story"><svg aria-hidden="true">
          <use href="#icon-lotus" />
        </svg><span>Our Story</span></a>
      <a href="#celebrations" data-section-link="celebrations"><svg aria-hidden="true">
          <use href="#icon-feast" />
        </svg><span>Catering</span></a>
      <a href="#testimonials-section" data-section-link="testimonials-section"><svg aria-hidden="true" viewBox="0 0 24 24">
          <path d="m12 2.8 2.8 5.7 6.3.9-4.6 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.4l6.3-.9L12 2.8Z" />
        </svg><span>Reviews</span></a>
      <a href="#blogs" data-section-link="blogs"><svg aria-hidden="true">
          <use href="#icon-order" />
        </svg><span>Blog</span></a>
    </div>
  </nav>
  <main id="main">
    <section class="hero home-feast-hero" id="home">
      <div class="hero-slider-bg hero-slider-bg--restaurant is-active" data-hero-bg="0" aria-hidden="true"></div>
      <div class="hero-slider-bg hero-slider-bg--catering" data-hero-bg="1" aria-hidden="true"></div>
      <!-- <div class="hero-topline"><span>Served fresh across Florida.</span></div> -->
      <div class="hero-canvas">
        <div class="hero-slides" aria-roledescription="carousel" aria-label="Restaurant and catering highlights">
          <div class="hero-copy hero-slide is-active" data-hero-slide="0" role="group" aria-roledescription="slide" aria-label="1 of 2: Restaurant">
            <p class="eyebrow">Welcome to 5th Element</p>
            <h1>Bold Flavors.<br><em>A Warm Welcome.</em></h1>
            <p class="intro">Enjoy authentic Indian and Indo-Chinese cuisine for dine-in or takeout at our four Florida locations: Baymeadows, Town Center, Palm Coast, and Daytona Beach.</p>
            <div class="hero-actions">
              <a class="button gold" href="#locations">Find a Location</a>
              <a class="text-link" href="https://play.google.com/store/apps/details?id=com.mycompany.my5thelementapp" target="_blank" rel="noopener noreferrer" data-order-app-link>Order Takeout →</a>
            </div>
          </div>
          <div class="hero-copy hero-slide" data-hero-slide="1" role="group" aria-roledescription="slide" aria-label="2 of 2: Catering" aria-hidden="true" inert>
            <p class="eyebrow">Catering for Every Occasion</p>
            <h2 class="hero-slide-title">Bring Everyone Together<br><em>Over Great Food</em></h2>
            <p class="intro">From weddings and corporate events to family celebrations, we’ll help you create a memorable menu featuring Indian and Indo-Chinese favorites.</p>
            <div class="hero-actions">
              <a class="button gold" href="/catering.php#enquiry">Plan Your Event</a>
              <a class="text-link" href="/catering.php">Explore Catering →</a>
            </div>
          </div>
        </div>
      </div>
      <button type="button" class="hero-slider-arrow hero-slider-arrow--prev" data-hero-prev aria-label="Previous slide">&#8592;</button>
      <button type="button" class="hero-slider-arrow hero-slider-arrow--next" data-hero-next aria-label="Next slide">&#8594;</button>
      <form class="hero-location" action="/jacksonville.php" id="location-form">
        <label for="restaurant-select"><svg class="icon" aria-hidden="true">
            <use href="#icon-pin" />
          </svg> YOUR NEXT STOP</label>
        <select id="restaurant-select" aria-label="Choose your restaurant">
          <option value="/jacksonville.php">Baymeadows, Jacksonville</option>
          <option value="/contact.php#locations">Towncenter, Jacksonville</option>
          <option value="/contact.php#locations">Daytona</option>
          <option value="/contact.php#locations">Palm Coast</option>
        </select>
        <button type="submit">Explore restaurant & order <span>↗</span></button>
        <a href="#dining" class="scroll-cue">SCROLL TO DISCOVER ↓</a>
      </form>
    </section>
    <section class="service-strip" aria-label="Restaurant services">
      <a href="#locations">
        <svg class="icon" aria-hidden="true">
          <use href="#icon-pin" />
        </svg>
        Our locations
        <small>Across Florida</small>
      </a>
      <a href="#locations">
        <svg class="icon" aria-hidden="true">
          <use href="#icon-dine" />
        </svg>
        Dine-in
        <small>A Place to Gather, A Reason to Stay.</small>
      </a>
      <a href="#locations">
        <svg class="icon" aria-hidden="true">
          <use href="#icon-bag" />
        </svg>
        Takeout
        <small>Freshly packed for you</small>
      </a>
      <a href="#locations">
        <svg class="icon" aria-hidden="true">
          <use href="#icon-delivery" />
        </svg>
        Delivery
        <small>Check your local restaurant</small>
      </a>
      <a href="#celebrations">
        <svg class="icon" aria-hidden="true">
          <use href="#icon-feast" />
        </svg>
        Catering
        <small>For every occasion</small>
      </a>
    </section>

    <?php require __DIR__ . '/sections/home/dining-options.php'; ?>
    <?php require __DIR__ . '/sections/home/category-showcase.php'; ?>
    <?php require __DIR__ . '/sections/home/restaurant-locations.php'; ?>
    <section class="takeout-banner" id="takeout" aria-label="Takeout">
      <div class="takeout-banner__content">
        <!-- <p class="takeout-banner__eyebrow">Takeout</p> -->
        <h2>Order Online &amp; Pick Up</h2>
        <p class="takeout-banner__copy">Enjoy your favorite Indian dishes<br>from the comfort of your home.</p>
        <ul class="takeout-banner__details" aria-label="Takeout options">
          <li><svg aria-hidden="true" viewBox="0 0 24 24">
              <path d="M4 5h16v12H4zM8 19h8M9 9h6M9 13h4" />
            </svg><span>Order<br>Online</span></li>
          <li><svg aria-hidden="true" viewBox="0 0 24 24">
              <path d="M7 8h10l1 12H6L7 8ZM9 8V6a3 3 0 0 1 6 0v2M9 12h.01M15 12h.01M9 15h.01M15 15h.01" />
            </svg><span>Pick Up at<br>Restaurant</span></li>
        </ul>
        <a class="takeout-banner__cta" href="https://play.google.com/store/apps/details?id=com.mycompany.my5thelementapp" target="_blank" rel="noopener noreferrer" data-order-app-link>Order Now</a>
      </div>
      <div class="takeout-banner__visual">
        <div class="takeout-banner__frame">
          <img class="takeout-banner__food" src="/assets/images/dish-biryani.webp" alt="Freshly prepared Indian biryani for takeout" loading="lazy">
          <img class="takeout-banner__frame-art" src="/assets/images/takeout-islamic-frame.png" alt="" aria-hidden="true" loading="lazy">
        </div>
      </div>
    </section>
    <?php require __DIR__ . '/sections/home/weekly-specials.php'; ?>
    <section class="story section" id="our-story">
      <div class="story-art">
        <img src="/assets/images/indian-cuisine.webp" alt="A colourful selection of Indian ingredients and spices" loading="lazy">
        <!-- <span class="image-note">Every flavour has a story.</span> -->
      </div>
      <div class="story-copy">
        <p class="lotus-eyebrow">A Culinary Experience Beyond the Essentials</p>
        <h2>Discover the Fifth Element</h2>
        <p>Welcome to 5th Element, where catering meets craftsmanship. We bring you a rich blend of Indian and Indo-Chinese cuisine, inspired by centuries of tradition and served with a modern, flavorful twist. Every dish is thoughtfully prepared using handpicked spices and premium ingredients from around the world—because you deserve nothing less than exceptional.</p>
        <p>With multiple locations across Florida, 5th Element has become a trusted name for Indian food lovers in the Sunshine State. From intimate gatherings to grand celebrations, we turn every event into a luxurious culinary journey. Bold flavours. Elegant presentation. An experience your guests won&apos;t forget.</p>
        <a class="text-link dark" href="/about.php">Discover Our Story <span>→</span></a>
      </div>
    </section>
    <section class="celebrations" id="celebrations">
      <div class="celebration-photo"><img src="/assets/images/Indian-Catering.webp" alt="A generous Indian catering spread for a celebration" loading="lazy"></div>
      <div class="celebration-copy"><span class="ornament" aria-hidden="true">✧</span>
        <div class="celebration-content">
          <p class="eyebrow">FOR EVERY OCCASION</p>
          <h2>Catering Services</h2>
          <p>A wedding feast. A family milestone. A lunch that brings the team together. Let us bring the flavours of India to your celebration.</p><a class="button gold" href="/catering.php">View Catering</a>
        </div>
      </div>
      <ul class="occasion-list feast-occasion-tags" aria-label="Celebration types">
        <li>Weddings</li>
        <li>Corporate events</li>
        <li>Private parties</li>
        <li>Family gatherings</li>
        <li>Special events</li>
      </ul>
    </section>
    <?php require __DIR__ . '/sections/home/community.php'; ?>
  </main>

  <?php require __DIR__ . '/components/layout/footer.php'; ?>

  <script>
    document.querySelector('#location-form').addEventListener('submit', event => {
      event.preventDefault();
      window.location.href = document.querySelector('#restaurant-select').value;
    });
    const toggle = document.querySelector('.nav-toggle');
    const nav = document.querySelector('#inner-nav');

    function closeMenu() {
      toggle.setAttribute('aria-expanded', 'false');
      nav.classList.remove('is-open');
    }
    toggle.addEventListener('click', () => {
      const open = toggle.getAttribute('aria-expanded') !== 'true';
      toggle.setAttribute('aria-expanded', String(open));
      nav.classList.toggle('is-open', open);
    });
    nav.querySelectorAll('a').forEach(link => link.addEventListener('click', closeMenu));
    document.addEventListener('keydown', event => {
      if (event.key === 'Escape') {
        closeMenu();
        toggle.focus();
      }
    });
    const newsletterForm = document.querySelector('#newsletter-form');
    if (newsletterForm) newsletterForm.addEventListener('submit', event => {
      event.preventDefault();
      document.querySelector('#newsletter-status').textContent = 'Thank you! This is a design preview; your email has not been subscribed.';
    });
  </script>
  <script src="/assets/scripts/site-loader.js?v=1" defer></script>
  <script src="/assets/scripts/carousel.js?v=4" defer></script>
  <script src="/assets/scripts/google-reviews.js?v=2" defer></script>
  <script src="/assets/scripts/home.js?v=2" defer></script>
  <script src="/assets/scripts/hero-slider.js?v=2" defer></script>
</body>

</html>
