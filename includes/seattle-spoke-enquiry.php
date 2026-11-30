<?php // Short enquiry form used on Seattle and Kirkland service pages. ?>
<aside id="project-enquiry" class="cbd-seattle-enquiry" aria-labelledby="seattle-enquiry-title">
    <span class="cbd-spoke-section-label"><svg class="sea-us-flag" viewBox="0 0 76 40" width="24" height="13" aria-hidden="true" focusable="false"><clipPath id="usSeaSpokeFlag2"><rect width="76" height="40" rx="2"/></clipPath><g clip-path="url(#usSeaSpokeFlag2)"><rect width="76" height="40" fill="#B22234"/><path d="M0 4.6h76M0 10.8h76M0 16.9h76M0 23.1h76M0 29.2h76M0 35.4h76" stroke="#FFFFFF" stroke-width="3.08"/><rect width="30.4" height="21.5" fill="#3C3B6E"/><g fill="#FFFFFF"><circle cx="4.5" cy="3.5" r="1.05"/><circle cx="10.2" cy="3.5" r="1.05"/><circle cx="15.9" cy="3.5" r="1.05"/><circle cx="21.6" cy="3.5" r="1.05"/><circle cx="26.5" cy="3.5" r="1.05"/><circle cx="7.4" cy="7.1" r="1.05"/><circle cx="13.1" cy="7.1" r="1.05"/><circle cx="18.8" cy="7.1" r="1.05"/><circle cx="24.2" cy="7.1" r="1.05"/><circle cx="4.5" cy="10.7" r="1.05"/><circle cx="10.2" cy="10.7" r="1.05"/><circle cx="15.9" cy="10.7" r="1.05"/><circle cx="21.6" cy="10.7" r="1.05"/><circle cx="26.5" cy="10.7" r="1.05"/><circle cx="7.4" cy="14.3" r="1.05"/><circle cx="13.1" cy="14.3" r="1.05"/><circle cx="18.8" cy="14.3" r="1.05"/><circle cx="24.2" cy="14.3" r="1.05"/><circle cx="4.5" cy="17.9" r="1.05"/><circle cx="10.2" cy="17.9" r="1.05"/><circle cx="15.9" cy="17.9" r="1.05"/><circle cx="21.6" cy="17.9" r="1.05"/><circle cx="26.5" cy="17.9" r="1.05"/></g></g></svg> <?= $escape($city['name']) ?> · Free project discussion</span>
    <h2 id="seattle-enquiry-title">Get a website quote</h2>
    <p>Share your email or phone. We will reply about your project during business hours.</p>
    <form id="cbdSpokeQuoteForm" class="cbd-spoke-form" action="<?= $base ?>/lead-submit.php" method="post">
        <input type="text" name="_hp" value="" tabindex="-1" autocomplete="off" class="cbd-spoke-honeypot" aria-hidden="true">
        <input type="hidden" name="source" value="<?= $escape($formSource) ?>">
        <input type="hidden" name="city" value="<?= $escape($city['name']) ?>">
        <input type="hidden" name="service" value="<?= $escape($formService) ?>">
        <input type="hidden" name="page_url" value="<?= $escape($page['canonical_url']) ?>">
        <input type="hidden" name="form_version" value="city-service-v3">
        <label>Name <input type="text" name="name" autocomplete="name" maxlength="120" required></label>
        <p id="seattle-contact-help" class="cbd-seattle-contact-help">Enter at least one: email or phone.</p>
        <label>Email <input type="email" name="email" autocomplete="email" maxlength="190" aria-describedby="seattle-contact-help"></label>
        <label>Phone / WhatsApp (optional if email supplied) <input type="tel" name="phone" autocomplete="tel" maxlength="24" placeholder="<?= $city['slug'] === 'kirkland' ? 'e.g. +1 425 555 0140' : ($city['slug'] === 'chicago' ? 'e.g. +1 312 555 0140' : 'e.g. +1 206 555 0123') ?>" aria-describedby="seattle-contact-help"></label>
        <details class="cbd-seattle-project-details">
            <summary>Add project details (optional)</summary>
            <label>Business / company <input type="text" name="business" autocomplete="organization" maxlength="160"></label>
            <label><?= $escape($contentText('form_message_label', 'What are you planning?')) ?><textarea name="message" rows="3" maxlength="1000" placeholder="<?= $escape($contentText('form_message_placeholder', 'Current website, goals and required features')) ?>"></textarea></label>
        </details>
        <button id="cbdSpokeQuoteSubmit" class="cbd-spoke-btn cbd-spoke-btn-primary" type="submit"><i class="bi bi-send-fill" aria-hidden="true"></i> Get My Project Quote</button>
        <p class="cbd-seattle-contact-help">No obligation. Your details are used to respond to this inquiry.</p>
        <div id="cbdSpokeQuoteMessage" class="cbd-spoke-form-message" role="status" aria-live="polite" hidden></div>
    </form>
    <a class="cbd-seattle-contact-link" href="https://wa.me/919990548795?text=<?= rawurlencode('Hi Chulbul Design, I would like to discuss ' . $formService . '.') ?>" target="_blank" rel="noopener noreferrer">Prefer WhatsApp? Discuss your project</a>
</aside>
