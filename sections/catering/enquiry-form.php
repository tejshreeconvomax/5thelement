<section class="enquiry-section <?= h($enquiryClass ?? '') ?>" id="enquiry">
<?php if (empty($enquiryFormOnly)): ?>
    <div class="enquiry-story">
        <div class="enquiry-portrait"><img src="/assets/images/event-wedding.webp" alt="An elegant setting for a special celebration" loading="lazy"><span class="rosette" aria-hidden="true"></span></div>
        <div class="enquiry-message">
                <p class="eyebrow lotus-eyebrow">PLAN YOUR EVENT</p>
            <h2>Catering Enquiry</h2>
            <p>Tell us where, when, and what you have in mind. We’ll help you put together the menu and service your celebration deserves.</p>
            <div class="contact-lines">
                <a href="mailto:caterings@my5thelement.com"><?= icon('mail') ?> caterings@my5thelement.com</a>
                <a href="tel:5102995378"><?= icon('phone') ?> (510) 299-5378</a>
            </div>
        </div>
    </div>
<?php endif; ?>
    <form class="event-form" data-email-draft>
        <?php if (!empty($enquiryFormOnly)): ?>
            <div class="catering-hero-form-heading">
                <!-- <p class="eyebrow">PLAN YOUR EVENT</p> -->
                <h2>Send Us a Message</h2>
                <!-- <p>Share a few details and our catering team will help shape your menu and service.</p> -->
            </div>
        <?php else: ?>
            <p class="eyebrow">YOUR EVENT DETAILS</p>
        <?php endif; ?>
        <div class="form-grid"><label>Name<input name="name" autocomplete="name" required></label><label>Email<input name="email" type="email" autocomplete="email" required></label><label>Phone<input name="phone" type="tel" autocomplete="tel" required></label><label>City<input name="city" autocomplete="address-level2" required></label><label>Event date<input name="date" type="date" required></label><label>Guests<input name="guests" type="number" min="1" max="100000" required></label><label class="wide">Occasion<select name="occasion">
                    <option>Wedding</option>
                    <option>Corporate event</option>
                    <option>Birthday</option>
                    <option>Family gathering</option>
                    <option>Festival</option>
                    <option>Other occasion</option>
                </select></label><label class="wide">Tell us about your event<textarea name="details" rows="4" placeholder="Venue, favourite dishes, dietary needs…" required></textarea></label></div><button class="btn gold" type="submit">Submit enquiry <?= icon('arrow') ?></button>
        <!-- <p class="form-help">Opens an email draft for you to review and send. No booking or payment is made.</p> -->
        <p class="form-status" role="status"></p>
    </form>
</section>
