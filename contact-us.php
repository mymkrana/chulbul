<?php
require_once __DIR__ . '/includes/http.php';
if (cbd_is_direct_script_request('contact-us.php')) cbd_redirect_path('/contact-us');
$base = cbd_base_path();
require_once __DIR__ . '/includes/analytics-outcomes.php';
require_once __DIR__ . '/includes/lead-store.php';
$contactStatus = isset($_POST['submit']) ? 'invalid' : '';
$contactWhatsappUrl = 'https://wa.me/919990548795?text=' . rawurlencode('Hi Chulbul Design, I would like to discuss a website or development project.');
if(isset($_POST['submit'])){
    $validFields = true;
    foreach (['name', 'phone', 'cname', 'mag', 'email', 'project_type', 'budget'] as $field) {
        if (isset($_POST[$field]) && !is_string($_POST[$field])) $validFields = false;
    }
    if ($validFields) {
        $name        = mb_substr(trim(strip_tags($_POST['name'] ?? '')), 0, 120);
        $phone       = mb_substr(trim(strip_tags($_POST['phone'] ?? '')), 0, 24);
        $cname       = mb_substr(trim(strip_tags($_POST['cname'] ?? '')), 0, 160);
        $projectType = mb_substr(trim(strip_tags($_POST['project_type'] ?? '')), 0, 120);
        $budget      = mb_substr(trim(strip_tags($_POST['budget'] ?? '')), 0, 100);
        $mag         = mb_substr(trim(strip_tags($_POST['mag'] ?? '')), 0, 1500);
        $from        = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    } else {
        $name = $phone = $cname = $projectType = $budget = $mag = '';
        $from = false;
    }

    $storedParts = [];
    if ($from) $storedParts[] = "Email: {$from}";
    if ($projectType !== '') $storedParts[] = "Project Type: {$projectType}";
    if ($budget !== '') $storedParts[] = "Budget: {$budget}";
    if ($mag !== '') $storedParts[] = "Message: {$mag}";
    $storedBody = mb_substr(implode("\n", $storedParts), 0, 2000);

    if ($from && $name && $mag) {
        try {
            $savedLeadId = cbd_save_lead($name, $phone, $cname, $storedBody, 'contact-us');
        } catch (CbdLeadLimitException $error) {
            $contactStatus = 'limited';
        } catch (Throwable $error) {
            error_log('Contact enquiry could not be saved: ' . $error->getMessage());
            $contactStatus = 'failed';
        }
    }

    if (!in_array($contactStatus, ['failed', 'limited'], true) && $from && $name && $mag) {
        $subject = "New Contact Form Enquiry — " . ($projectType !== '' ? $projectType : $name);
        $message = "Name: $name\nEmail: $from\nPhone/WhatsApp: " . ($phone !== '' ? $phone : '-') . "\nCompany: " . ($cname !== '' ? $cname : '-') . "\nProject Type: " . ($projectType !== '' ? $projectType : '-') . "\nEstimated Budget: " . ($budget !== '' ? $budget : '-') . "\n\nMessage:\n$mag";
        $headers = "MIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\nFrom: Chulbul Leads <noreply@chulbuldesign.com>\r\nReply-To: $from\r\nX-Mailer: PHP/" . phpversion();
        $contactStatus = 'accepted';
        foreach (cbd_lead_recipients(true) as $recipient) {
            if (!@mail($recipient, $subject, $message, $headers)) {
                error_log('Contact enquiry email notification could not be sent to ' . $recipient . ' for lead ' . $savedLeadId);
                $contactStatus = 'saved';
            }
        }
        $waText = "Hi Chulbul Design, I just submitted an enquiry on Contact Us.\nName: {$name}\nEmail: {$from}";
        if ($projectType !== '') $waText .= "\nProject: {$projectType}";
        if ($budget !== '') $waText .= "\nBudget: {$budget}";
        $contactWhatsappUrl = 'https://wa.me/919990548795?text=' . rawurlencode($waText);
        $viewRef = is_string($_POST['_cbd_view'] ?? null) ? $_POST['_cbd_view'] : '';
        cbd_analytics_outcome('lead_saved', 'lead:' . $savedLeadId, 'Contact Us form', '/contact-us');
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8">
    <title>Contact Us | Request a Free Website Quote | Chulbul Design</title>
    <link rel="canonical" href="https://www.chulbuldesign.com/contact-us">
    <meta name="description" content="Request a written quote or free website review from Chulbul Design, Gurugram, India. We work remotely with clients in the US, UK, Australia, Canada and UAE.">
    <meta property="og:title" content="Contact Us | Request a Free Website Quote | Chulbul Design">
    <meta property="og:url" content="https://www.chulbuldesign.com/contact-us">
    <meta property="og:type" content="website">
    <meta property="og:description" content="Discuss your custom web design, Shopify/WooCommerce, WordPress, or SEO project with Chulbul Design. Email info@chulbuldesign.com or chat on WhatsApp.">
    <meta property="og:image" content="https://www.chulbuldesign.com/assets/images/chulbuldesign-social-share-original-logo-2026-09.jpg">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@chulbuldesign">
    <meta name="twitter:image" content="https://www.chulbuldesign.com/assets/images/chulbuldesign-social-share-original-logo-2026-09.jpg">
    <script type="application/ld+json">{"@context":"https://schema.org","@type":"ContactPage","name":"Contact Chulbul Design","url":"https://www.chulbuldesign.com/contact-us","mainEntity":{"@type":"Organization","name":"Chulbul Design","url":"https://www.chulbuldesign.com/","telephone":"+919990548795","email":"info@chulbuldesign.com","address":{"@type":"PostalAddress","streetAddress":"Sector 15, Flat No. 1277","addressLocality":"Gurugram","addressRegion":"Haryana","postalCode":"122001","addressCountry":"IN"}}}</script>
    <!-- Preload LCP image -->
    <link rel="preload" as="image" href="<?= $base ?>/assets/images/banner/contact.jpg" fetchpriority="high">
    <?php require __DIR__ . '/includes/header.php'; ?>

<?php
$hero = [
    'badge'      => 'Contact Us',
    'breadcrumb' => 'Contact',
    'h1'         => 'Happy to Help. <span class="text-[#EE483D]">Let\'s talk!</span>',
    'desc'       => 'Share your website goals, redesign URL, or store requirements for a transparent written quote. Headquartered in Gurugram, India with overlapping hours for US, UK, Canada, Australia & UAE clients.',
    'img'        => '/assets/images/banner/contact.jpg',
    'img_alt'    => 'Contact Chulbul Design',
];
require __DIR__ . '/includes/page-hero.php';
?>

<!-- Contact Section -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

        <!-- Contact Info -->
        <div class="bg-[#EE483D] rounded-2xl p-8 text-white">
            <a href="tel:+919990548795" class="block text-2xl font-bold mb-2 hover:underline">+91 99905 48795</a>
            <p class="text-white/80 text-xs mb-6">Gurugram, Haryana (India HQ) · Serving clients remotely worldwide</p>

            <div class="mb-5">
                <p class="text-white/75 text-xs uppercase tracking-wide mb-1">General Enquiry</p>
                <a href="mailto:info@chulbuldesign.com" class="text-white hover:underline">info@chulbuldesign.com</a>
            </div>
            <div class="mb-5">
                <p class="text-white/75 text-xs uppercase tracking-wide mb-1">Sales &amp; Quotes</p>
                <a href="mailto:sales@chulbuldesign.com" class="text-white hover:underline">sales@chulbuldesign.com</a>
            </div>
            <div class="mb-5">
                <p class="text-white/75 text-xs uppercase tracking-wide mb-1">Client Support</p>
                <a href="mailto:support@chulbuldesign.com" class="text-white hover:underline">support@chulbuldesign.com</a>
            </div>
            <div class="mb-6">
                <p class="text-white/75 text-xs uppercase tracking-wide mb-1">Billing &amp; Invoices</p>
                <a href="mailto:invoice@chulbuldesign.com" class="text-white hover:underline">invoice@chulbuldesign.com</a>
            </div>

            <a href="<?= htmlspecialchars($contactWhatsappUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center justify-center gap-2 w-full bg-white text-[#1e1e5c] font-bold text-sm px-4 py-3 rounded-xl hover:bg-gray-100 transition mb-6">
                <i class="bi bi-whatsapp text-green-600 text-base" aria-hidden="true"></i> Chat on WhatsApp Now
            </a>

            <div class="flex gap-4 text-2xl">
                <a href="<?= htmlspecialchars($contactWhatsappUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="hover:text-white/70 transition"><i class="bi bi-whatsapp"></i></a>
                <a href="https://www.facebook.com/chulbuldesign/" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="hover:text-white/70 transition"><i class="bi bi-facebook"></i></a>
                <a href="https://www.instagram.com/chulbuldesign/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="hover:text-white/70 transition"><i class="bi bi-instagram"></i></a>
                <a href="https://twitter.com/ChulbulDesign/" target="_blank" rel="noopener noreferrer" aria-label="X (Twitter)" class="hover:text-white/70 transition"><i class="bi bi-twitter-x"></i></a>
                <a href="https://www.linkedin.com/company/chulbuldesign/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="hover:text-white/70 transition"><i class="bi bi-linkedin"></i></a>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="lg:col-span-2 bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
            <h2 class="text-2xl font-bold text-[#EE483D] mb-6">What can we do for you?</h2>

            <?php if ($contactStatus === 'accepted' || $contactStatus === 'saved'): ?>
            <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 mb-6">
                <p class="font-semibold">Thank you! Your enquiry has been received. We'll respond by email during business hours.</p>
                <a href="<?= htmlspecialchars($contactWhatsappUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 mt-2 text-sm font-bold text-green-700 underline hover:text-green-900">
                    <i class="bi bi-whatsapp" aria-hidden="true"></i> Prefer faster chat? Continue on WhatsApp
                </a>
            </div>
            <?php elseif ($contactStatus === 'limited'): ?>
            <div role="alert" class="bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 mb-6">
                We already have your recent enquiries. Please wait a few minutes before sending another, or reach us on WhatsApp.
            </div>
            <?php elseif ($contactStatus !== ''): ?>
            <div role="alert" class="bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 mb-6">
                We could not send your message. Please enter your name, a valid email address, and your project details — or reach us on WhatsApp.
            </div>
            <?php endif; ?>

            <form method="post" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="sr-only">Your Name</label>
                        <input type="text" id="name" name="name" placeholder="Your Name *" required autocomplete="name"
                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#EE483D] focus:ring-1 focus:ring-[#EE483D] transition">
                    </div>
                    <div>
                        <label for="email" class="sr-only">Work Email</label>
                        <input type="email" id="email" name="email" placeholder="Work Email *" required autocomplete="email"
                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#EE483D] focus:ring-1 focus:ring-[#EE483D] transition">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="phone" class="sr-only">Phone or WhatsApp (Optional)</label>
                        <input type="tel" id="phone" name="phone" placeholder="Phone / WhatsApp (Optional, with country code)" autocomplete="tel" maxlength="24"
                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#EE483D] focus:ring-1 focus:ring-[#EE483D] transition">
                    </div>
                    <div>
                        <label for="cname" class="sr-only">Company Name or Website URL</label>
                        <input type="text" id="cname" name="cname" placeholder="Company Name or Current Website URL" autocomplete="organization"
                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#EE483D] focus:ring-1 focus:ring-[#EE483D] transition">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="project_type" class="sr-only">Project Type</label>
                        <select id="project_type" name="project_type"
                            class="w-full px-4 py-3 border border-gray-200 rounded-lg text-gray-700 bg-white focus:outline-none focus:border-[#EE483D] focus:ring-1 focus:ring-[#EE483D] transition">
                            <option value="">Project Type (Optional)</option>
                            <option value="Custom Business Website">Custom Business Website</option>
                            <option value="Shopify / WooCommerce Store">Shopify / WooCommerce Store</option>
                            <option value="WordPress Website or Redesign">WordPress Website or Redesign</option>
                            <option value="B2B / Corporate Website">B2B / Corporate Website</option>
                            <option value="Custom Web App / CRM">Custom Web App / CRM / Portal</option>
                            <option value="Technical SEO & Speed Audit">Technical SEO &amp; Speed Audit</option>
                        </select>
                    </div>
                    <div>
                        <label for="budget" class="sr-only">Estimated Budget</label>
                        <select id="budget" name="budget"
                            class="w-full px-4 py-3 border border-gray-200 rounded-lg text-gray-700 bg-white focus:outline-none focus:border-[#EE483D] focus:ring-1 focus:ring-[#EE483D] transition">
                            <option value="">Estimated Budget (Optional)</option>
                            <option value="Starter ($799 USD / A$699)">Starter ($799 USD / A$699)</option>
                            <option value="Growth ($1,499 USD / A$1,299)">Growth Business ($1,499 USD / A$1,299)</option>
                            <option value="Ecommerce / Custom ($2,500–$6,000)">Ecommerce / Custom ($2,500–$6,000)</option>
                            <option value="Enterprise / Web App ($6,000+)">Enterprise / Web App ($6,000+)</option>
                            <option value="Need a written estimate first">Not sure yet — send written estimate</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label for="mag" class="sr-only">Your Requirement</label>
                    <textarea id="mag" name="mag" placeholder="Tell us about your website goals, page count, current URL, or target timeline *" required rows="4"
                        class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-[#EE483D] focus:ring-1 focus:ring-[#EE483D] transition resize-none"></textarea>
                </div>
                <button type="submit" name="submit"
                    class="inline-flex items-center gap-2 bg-[#EE483D] text-white px-8 py-3 rounded-lg font-semibold hover:bg-red-600 transition">
                    <i class="bi bi-send-fill" aria-hidden="true"></i> Request Free Quote
                </button>
            </form>


        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
