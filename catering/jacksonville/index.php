<?php $title = 'Jacksonville Catering Menu';
$description = 'Explore Jacksonville catering dishes, tray sizes and indicative pricing. Prepare a menu enquiry for your wedding, party or corporate event.';
$pageClass = 'menu-page';
$headerTarget = '#catering-contact-popup';
$projectRoot = dirname(__DIR__, 2);
require $projectRoot . '/layouts/inner-page-head.php';
$menuData = json_decode(file_get_contents($projectRoot . '/data/menus/jacksonville-catering-menu.json'), true, 512, JSON_THROW_ON_ERROR); ?>
<section class="contact-hero">
  <div class="contact-hero-copy">
    <p class="eyebrow" style="text-transform: uppercase;">Jacksonville's Highest Rated Catering Service</p>
    <h1>Make your special occasion unforgettable with authentic Indian cuisine</h1>
    <p>Make your event extraordinary with our Indian food catering. Whether it’s a wedding, engagement party, or a milestone celebration, we provide a wide range of delicious Indian dishes that are perfect for any special occasion.</p>
    <div class="button-row"><a href="#catering-menu" class="btn gold">View Menu</a><a href="#catering-contact-popup" data-contact-popup-open="catering-contact-popup" class="btn outline">Get Quote</a></div>
  </div>
  <aside class="contact-hero-card"><img src="/assets/images/catering.webp" alt="A selection of Indian dishes prepared for a catered celebration" fetchpriority="high">
    <div><strong>A feast, composed<br>for your occasion.</strong><a href="tel:9048934265">Call catering <b aria-hidden="true">↗</b></a></div>
  </aside>
</section>
<div class="menu-contact-bar">
  <a href="tel:9048934265"><?= icon('phone') ?> (904) 893-4265</a>
  <a href="tel:5102995378"><?= icon('phone') ?> (510) 299-5378</a>
  <a href="mailto:caterings@my5thelement.com"><?= icon('mail') ?> caterings@my5thelement.com</a>
</div>
<section class="page-section menu-section" id="catering-menu">
  <img class="menu-section-anna" src="/assets/images/menu-assurance-host.png" alt="" aria-hidden="true" loading="lazy">
  <div class="section-title">
    <div>
      <p class="eyebrow">CATERING MENU</p>
      <h2>Our Menu</h2>
    </div>
    <p>Indicative prices from the project’s catering menu.<br>Final pricing and availability are confirmed by our team.</p>
  </div>
  <div class="tray-guide">
    <span><?= icon('feast') ?> TRAY GUIDE</span>
    <span>Small <b>8–12 guests</b></span>
    <span>Medium <b>15–20 guests</b></span>
    <span>Medium large <b>30–40 guests</b></span>
    <span>Large <b>50–60 guests</b></span>
  </div>
  <div class="menu-workspace">
    <aside class="menu-sidebar">
      <label class="search-label" for="dish-search">Find a dish</label>
      <div class="search-box"><?= icon('search') ?><input id="dish-search" type="search" placeholder="Search the full menu…"></div>
      <p class="eyebrow">MENU CATEGORIES</p>
      <div class="menu-category-dropdown" data-category-dropdown>
        <span class="menu-category-dropdown__label">Select Menu Category</span>
        <details class="menu-category-dropdown__control">
          <summary><span data-category-current>All dishes</span><span aria-hidden="true">⌄</span></summary>
          <div class="menu-category-dropdown__list" role="listbox" aria-label="Select Menu Category">
            <button type="button" data-category="all" aria-pressed="true" role="option">All dishes</button>
            <?php foreach ($menuData as $i => $category): ?>
              <button type="button" data-category="<?= $i ?>" aria-pressed="false" role="option"><?= h($category['label']) ?></button>
            <?php endforeach; ?>
          </div>
        </details>
      </div>
      <div class="menu-categories" aria-label="Catering categories">
        <button type="button" data-category="all" aria-pressed="true">All dishes <span><?= array_sum(array_map(fn($c) => count($c['items']), $menuData)) ?></span></button>
        <?php foreach ($menuData as $i => $category): ?>
          <button type="button" data-category="<?= $i ?>" aria-pressed="false"><?= h($category['label']) ?>
            <span><?= count($category['items']) ?></span>
          </button>
        <?php endforeach; ?>
      </div>
    </aside>
    <div class="menu-results">
      <div class="results-heading">
        <h3 id="result-title">All dishes</h3>
        <span id="result-count" role="status"></span>
      </div>
      <div id="dish-results" class="dish-results"></div>
      <noscript>
        <p>Enable JavaScript to filter dishes and build an enquiry. You can still browse the full menu below.</p>
        <?php foreach ($menuData as $category): ?>
          <h3><?= h($category['label']) ?></h3>
          <?php foreach ($category['items'] as $item): ?>
            <p><?= h($item['name']) ?> — <?= $item['options'] ? h('$' . $item['options'][0]['price']) . ' and up' : h($item['simple'] . ' ' . $item['unit']) ?></p>
        <?php endforeach;
        endforeach; ?>
      </noscript>
      <button class="btn outline" type="button" id="load-more">Show More</button>
    </div>
  </div>
</section>
<section class="quote-section page-section" id="your-menu">
  <div>
    <p class="eyebrow">YOUR MENU ENQUIRY</p>
    <h2>Catering Enquiry</h2>
    <p>Add dishes from the menu to discuss with our catering team. Quantities represent trays or units; minimum orders shown in dish names still apply.</p>
    <p class="fine-print">Food totals are indicative. Taxes, delivery, staffing, and optional event services are confirmed with your final quote.</p>
  </div>
  <div class="quote-card">
    <div id="quote-items">
      <p>Your enquiry list is empty. Add a dish to get started.</p>
    </div>
    <div class="quote-total"><span>Indicative food total</span><strong id="quote-total">$0.00</strong></div>
    <a href="#catering-contact-popup" data-contact-popup-open="catering-contact-popup" class="btn gold">Request Quote</a>
    <p id="quote-status" role="status" class="fine-print"></p>
  </div>
</section>
<!-- <section class="page-section extras-section">
  <div class="section-title">
    <div>
      <p class="eyebrow">BEYOND THE MENU</p>
      <h2>The finishing <em>touches.</em></h2>
    </div>
    <p>Ask for an event-specific quote for these services.</p>
  </div>
  <div class="extras-grid">
    <?php foreach ([['feast', 'Live food stations', 'Chaat, dosa, and tandoor stations. Chef and station charges may apply.'], ['dine', 'Buffet setup & service', 'Discuss staffing, refill service, and service duration.'], ['spark', 'Presentation & equipment', 'Ask about copper chafing dishes and event presentation.'], ['truck', 'Delivery', 'Delivery charges depend on your venue and distance.']] as $index => [$ic, $name, $copy]): ?>
    <article class="extra-panel" data-extra-panel>
      <span class="extra-index">0<?= $index + 1 ?></span>
      <div class="extra-emblem"><?= icon($ic) ?></div>
      <h3><?= h($name) ?></h3>
      <p><?= h($copy) ?></p>
      <a href="#enquiry" class="extra-link">Ask about this <span aria-hidden="true">↗</span></a>
    </article>
    <?php endforeach; ?>
  </div>
</section> -->
<section class="menu-assurance">
  <img class="menu-assurance-host" src="/assets/images/menu-assurance-family-feast.webp" alt="" aria-hidden="true" loading="lazy">
  <p class="eyebrow">A MENU MADE PERSONAL</p>
  <h2>From a family gathering<br>to <em>a magnificent wedding.</em></h2>
  <p>Share your dietary preferences, service needs, and favourite flavours. We’ll help you shape the celebration.</p>
</section>
<script id="catering-data" type="application/json" data-cart-location-id="jacksonville">
  <?= json_encode($menuData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
</script>
<?php $cartLocationId = 'jacksonville';
$cartLocationName = 'Jacksonville Catering';
$cartImage = '/assets/images/catering.webp';
require $projectRoot . '/components/commerce/location-cart.php';
unset($cartLocationId, $cartLocationName, $cartImage);
// $enquiryClass = 'menu-enquiry-section';
// require $projectRoot . '/sections/catering/enquiry-form.php';
// unset($enquiryClass);
$faqId = 'jacksonville-catering-faq-title';
$faqEyebrow = 'MENU QUESTIONS';
$faqTitle = 'Jacksonville Catering Menu FAQs';
$faqIntro = 'Get familiar with tray sizes, indicative pricing, menu choices, and quote requests before planning your event.';
$faqImage = '/assets/images/catering.webp';
$faqImageAlt = 'Indian dishes arranged for a Jacksonville catering event';
$faqColumns = [
  [
    ['dishes', 'What does the Jacksonville catering menu include?', 'The menu features Indian dishes across appetizers, entrées, rice, breads, desserts, and other catering selections.'],
    ['feast', 'How do the tray sizes work?', 'Small trays serve about 8–12 guests, medium trays 15–20, medium-large trays 30–40, and large trays 50–60 guests.'],
    ['custom-menu', 'Can I build a menu for my event?', 'Yes. Add dishes to your enquiry list and share your event details so the catering team can help shape the menu.'],
  ],
  [
    ['spark', 'Are the prices shown on the menu final?', 'Displayed prices are indicative. Final pricing and availability are confirmed by the catering team after reviewing your event details.'],
    ['leaf', 'Can I request vegetarian or dietary-friendly dishes?', 'Yes. Include dietary preferences and service needs in your enquiry so the team can confirm suitable selections.'],
    ['mail', 'How do I request a catering quote?', 'Add your preferred dishes, select Request Quote, and complete the catering enquiry form with your date, guest count, and occasion.'],
  ],
];
require $projectRoot . '/components/faq-section.php';
unset($faqId, $faqEyebrow, $faqTitle, $faqIntro, $faqImage, $faqImageAlt, $faqColumns);
require $projectRoot . '/layouts/inner-page-foot.php'; ?>
