<?php
/**
 * Reusable contact dialogs. They stay closed until a future trigger opens
 * them with data-contact-popup-open="general" or "catering".
 */
?>
<dialog class="contact-popup" id="general-contact-popup" data-contact-popup aria-labelledby="general-contact-popup-title">
    <div class="contact-popup__shell">
        <header class="contact-popup__header">
            <div>
                <p class="eyebrow">SEND A NOTE</p>
                <h2 id="general-contact-popup-title">How can we help?</h2>
            </div>
            <button class="contact-popup__close" type="button" data-contact-popup-close aria-label="Close contact form">×</button>
        </header>
        <form class="event-form" data-email-draft data-email-subject="Website message">
            <div class="form-grid">
                <label>Name<input name="name" autocomplete="name" required></label>
                <label>Email<input name="email" type="email" autocomplete="email" required></label>
                <label>Phone<input name="phone" type="tel" autocomplete="tel"></label>
                <label>Preferred date<input name="date" type="date" required></label>
                <label class="wide">What can we help with?
                    <select name="occasion">
                        <option>Restaurant question</option>
                        <option>Catering enquiry</option>
                        <option>Private event</option>
                        <option>Feedback</option>
                        <option>Other</option>
                    </select>
                </label>
                <label class="wide">Your message<textarea name="details" rows="5" placeholder="Tell us a little more…" required></textarea></label>
            </div>
            <button class="btn gold" type="submit">Submit <?= icon('arrow') ?></button>
            <p class="form-help">Opens an email draft for you to review and send.</p>
            <p class="form-status" role="status"></p>
        </form>
    </div>
</dialog>

<dialog class="contact-popup" id="catering-contact-popup" data-contact-popup aria-labelledby="catering-contact-popup-title">
    <div class="contact-popup__shell">
        <header class="contact-popup__header">
            <div>
                <p class="eyebrow">PLAN YOUR EVENT</p>
                <h2 id="catering-contact-popup-title">Catering Enquiry</h2>
            </div>
            <button class="contact-popup__close" type="button" data-contact-popup-close aria-label="Close catering enquiry form">×</button>
        </header>
        <p class="contact-popup__intro">Tell us where, when, and what you have in mind. We’ll help you put together the menu and service your celebration deserves.</p>
        <form class="event-form" data-email-draft data-email-subject="Catering enquiry">
            <div class="form-grid">
                <label>Name<input name="name" autocomplete="name" required></label>
                <label>Email<input name="email" type="email" autocomplete="email" required></label>
                <label>Phone<input name="phone" type="tel" autocomplete="tel" required></label>
                <label>City<input name="city" autocomplete="address-level2" required></label>
                <label>Event date<input name="date" type="date" required></label>
                <label>Guests<input name="guests" type="number" min="1" max="100000" required></label>
                <label class="wide">Occasion
                    <select name="occasion">
                        <option>Wedding</option>
                        <option>Corporate event</option>
                        <option>Birthday</option>
                        <option>Family gathering</option>
                        <option>Festival</option>
                        <option>Other occasion</option>
                    </select>
                </label>
                <label class="wide">Tell us about your event<textarea name="details" rows="4" placeholder="Venue, favourite dishes, dietary needs…" required></textarea></label>
            </div>
            <button class="btn gold" type="submit">Submit enquiry <?= icon('arrow') ?></button>
            <!-- <p class="form-help">Opens an email draft for you to review and send. No booking or payment is made.</p> -->
            <p class="form-status" role="status"></p>
        </form>
    </div>
</dialog>
