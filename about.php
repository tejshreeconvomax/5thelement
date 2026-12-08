<?php
$title = 'About Us';
$description = 'Learn about the Indian roots, generous hospitality, and shared-table spirit behind 5th Element.';
$pageClass = 'about-page';
$headerCta = 'Get in touch';
$headerTarget = 'contact.php';
require __DIR__ . '/layouts/inner-page-head.php';
?>
<section class="about-hero">
  <div class="about-hero-copy">
    <p class="eyebrow">5TH ELEMENT</p>
    <h1>Experience the Taste of India</h1>
    <p>Every table has a story, filled with authentic Indian flavors, good conversations, and lasting memories.</p>
    <a class="btn gold" href="<?= h(sample2_url('jacksonville.php')) ?>">Visit our table <?= icon('arrow') ?></a>
  </div>
  <figure class="about-hero-image"><img src="/assets/images/baymeadows-dine.webp" alt="A warm 5th Element dining table prepared for guests" fetchpriority="high">
    <!-- <figcaption>HOSPITALITY, WITH A ROYAL HEART</figcaption> -->
    <!-- <span class="about-hero-script">Every table<br>has a story.</span>
    <span class="about-hero-mark" aria-hidden="true">5<sup>th</sup></span> -->
  </figure>
</section>

<section class="about-story page-section">
  <div class="about-story-photo ornamental-photo"><img src="/assets/images/spices.webp" alt="A colourful assortment of Indian spices" loading="lazy"></div>
  <div class="about-story-copy">
    <p class="eyebrow">The Story behind 5th Element</p>
    <h2>A Modern Take on Timeless Indian Flavors</h2>
    <p>At 5th Element, we’re a team of passionate people brought together by one goal — to serve Indian cuisine that’s rich in tradition, yet fresh in approach.</p>
    <p>Founded by restaurateur Sridhar Sannala, 5th Element is born out of a deep love for India’s diverse food culture. What started as a simple idea has grown into a bold vision: to elevate Indian cuisine and present it with pride on a global table.</p>
    <p>Our kitchen blends old-world recipes with modern techniques, honoring the classics while introducing creative new dishes. From street-style favorites to refined regional specialties, every plate tells a story.</p>
    <p>Whether you’re here for a family meal, a business lunch, or a special celebration, 5th Element offers a vibrant dining experience that feels both familiar and exciting. </p>
    
  </div>
</section>

<section class="about-journey page-section">
  <div class="journey-heading">
    <!-- <p class="eyebrow">OUR JOURNEY</p> -->
    <h2>Our Journey so far..</h2>
  </div>
  <div class="journey-layout">
    <figure class="journey-overview"><img src="/assets/images/baymeadows-dine.webp" alt="A warmly lit 5th Element dining room" loading="lazy"></figure>
    <ol class="journey-timeline">
      <li class="journey-step"><span class="journey-year">2008</span><div class="journey-marker"><?= icon('spark') ?></div><div class="journey-copy"><h3>The Grand Beginning</h3><p>We opened the first 5th Element in Jacksonville’s Baymeadows, aiming to bring authentic Indian flavors to a wider audience</p></div><img src="/assets/images/jacksonville-bay-meadows.webp" alt="An assortment of Indian spices" loading="lazy"></li>
      <li class="journey-step"><span class="journey-year">2016</span><div class="journey-marker"><?= icon('spark') ?></div><div class="journey-copy"><h3>Palm Coast, FL</h3><p>By 2016, a new location was established in Palm Coast, Florida, expanding the brand’s presence in the state.</p></div><img src="/assets/images/palm-coast-fl.webp" alt="A warmly lit restaurant dining room" loading="lazy"></li>
      <li class="journey-step"><span class="journey-year">2022</span><div class="journey-marker"><?= icon('spark') ?></div><div class="journey-copy"><h3>Expansion to a few more places</h3><p>The Daytona Beach branches were operational by 2022, serving the South Florida region with their diverse menu.</p></div><img src="/assets/images/daytona-menu.webp" alt="Palm Coast, Florida" loading="lazy"></li>
      <li class="journey-step"><span class="journey-year">2024</span><div class="journey-marker"><?= icon('spark') ?></div><div class="journey-copy"><h3>The Journey Continues</h3><p>With the growing demand for fresh Indian Cuisine in South Florida, we opened in Jacksonville (Town Center).</p></div><img src="/assets/images/town-center.webp" alt="Town Center, Jacksonville" loading="lazy"></li>
    </ol>
  </div>
</section>

<section class="about-amenities">
  <div class="amenities-panel">
    <h2>Our Amenities</h2>
    <p>Each 5th Element location is designed for comfort and convenience. From spacious seating and easy parking to online ordering, third-party delivery, and inclusive menu options like vegan, gluten-free, and Halal—we make every visit smooth, satisfying, and enjoyable. Catering services are also available for events of all sizes.</p>
    <div class="amenities-list">
      <article class="amenity-item"><span class="amenity-symbol"><?= icon('wifi') ?></span><h3>WiFi</h3></article>
      <article class="amenity-item"><span class="amenity-symbol"><?= icon('wheelchair') ?></span><h3>Accessibility-Friendly</h3></article>
      <article class="amenity-item"><span class="amenity-symbol"><?= icon('music') ?></span><h3>Live Music</h3></article>
      <article class="amenity-item"><span class="amenity-symbol"><?= icon('car') ?></span><h3>Parking</h3></article>
    </div>
  </div>
</section>

<section class="about-invitation"><span class="about-invitation-elephant about-invitation-elephant--left" aria-hidden="true"></span><span class="about-invitation-elephant about-invitation-elephant--right" aria-hidden="true"></span><span class="rosette" aria-hidden="true"></span>
  <p class="eyebrow">THE FIFTH ELEMENT</p>
  <h2>Our Restaurant</h2>
  <p>That is the part we are here for.</p><a class="btn outline" href="#general-contact-popup" data-contact-popup-open="general-contact-popup">Start a conversation <?= icon('arrow') ?></a>
</section>

<section class="faq-section page-section" aria-labelledby="about-faq-title">
  <div class="faq-heading">
    <p class="eyebrow">COMMON QUESTIONS</p>
    <h2 id="about-faq-title">About 5th Element</h2>
    <p>Learn more about our story, restaurants, amenities, and catering.</p>
  </div>
  <div class="faq-layout">
    <figure class="faq-visual">
      <img src="/assets/images/baymeadows/jacksonville-bay-meadows.webp" alt="Indian biryani and curries prepared for a shared meal" loading="lazy">
    </figure>
    <div class="faq-list">
      <div class="faq-column">
      <details>
      <summary><span class="faq-summary-content"><span class="faq-icon"><?= icon('feast') ?></span><span>What is 5th Element known for?</span></span></summary>
      <p>5th Element combines authentic Indian and Indo-Chinese cuisine with modern presentation, premium ingredients, and traditional cooking techniques.</p>
      </details>
      <details>
      <summary><span class="faq-summary-content"><span class="faq-icon"><?= icon('spark') ?></span><span>Who founded 5th Element?</span></span></summary>
      <p>5th Element was founded by restaurateur Sridhar Sannala.</p>
      </details>
      <details>
      <summary><span class="faq-summary-content"><span class="faq-icon"><?= icon('clock') ?></span><span>When did 5th Element open its first restaurant?</span></span></summary>
      <p>The first 5th Element restaurant opened in Jacksonville’s Baymeadows area in 2008.</p>
      </details>
      <details>
      <summary><span class="faq-summary-content"><span class="faq-icon"><?= icon('pin') ?></span><span>Where has 5th Element expanded?</span></span></summary>
      <p>The brand expanded to Palm Coast in 2016, Daytona Beach by 2022, and Jacksonville Town Center in 2024.</p>
      </details>
      </div>
      <div class="faq-column">
      <details>
      <summary><span class="faq-summary-content"><span class="faq-icon"><?= icon('leaf') ?></span><span>Does 5th Element offer vegetarian and dietary-friendly choices?</span></span></summary>
      <p>The restaurants feature inclusive options such as vegetarian, vegan, gluten-free, and Halal-friendly choices. Availability may vary by location.</p>
      </details>
      <details>
      <summary><span class="faq-summary-content"><span class="faq-icon"><?= icon('wifi') ?></span><span>What amenities are available at 5th Element restaurants?</span></span></summary>
      <p>Listed amenities include Wi-Fi, accessibility-friendly facilities, live music, and parking.</p>
      </details>
      <details>
      <summary><span class="faq-summary-content"><span class="faq-icon"><?= icon('feast') ?></span><span>Does 5th Element provide catering?</span></span></summary>
      <p>Yes. Catering is available for events of different sizes, including celebrations, gatherings, and corporate occasions.</p>
      </details>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/layouts/inner-page-foot.php'; ?>
