<?php
/**
 * Reusable FAQ section for inner pages.
 *
 * Expected variables: $faqId, $faqEyebrow, $faqTitle, $faqIntro,
 * $faqImage, $faqImageAlt, and $faqColumns (two arrays of FAQs).
 */
$faqId = $faqId ?? 'page-faq-title';
$faqEyebrow = $faqEyebrow ?? 'COMMON QUESTIONS';
$faqTitle = $faqTitle ?? 'Frequently Asked Questions';
$faqIntro = $faqIntro ?? 'Find clear answers to common questions.';
$faqImage = $faqImage ?? '/assets/images/event-festive.webp';
$faqImageAlt = $faqImageAlt ?? 'A welcoming Indian dining table prepared for guests';
$faqColumns = $faqColumns ?? [];
?>
<section class="faq-section page-section" aria-labelledby="<?= h($faqId) ?>">
  <div class="faq-heading">
    <p class="eyebrow"><?= h($faqEyebrow) ?></p>
    <h2 id="<?= h($faqId) ?>"><?= h($faqTitle) ?></h2>
    <p><?= h($faqIntro) ?></p>
  </div>
  <div class="faq-layout">
    <figure class="faq-visual">
      <img src="<?= h($faqImage) ?>" alt="<?= h($faqImageAlt) ?>" loading="lazy">
    </figure>
    <div class="faq-list">
      <?php foreach ($faqColumns as $column): ?>
        <div class="faq-column">
          <?php foreach ($column as [$faqIcon, $faqQuestion, $faqAnswer]): ?>
            <details>
              <summary><span class="faq-summary-content"><span class="faq-icon"><?= icon($faqIcon) ?></span><span><?= h($faqQuestion) ?></span></span></summary>
              <p><?= h($faqAnswer) ?></p>
            </details>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
