<?php
declare(strict_types=1);

/**
 * Dedicated Sydney Small Business Web Design Page (/city/sydney/small-business-web-design)
 * Unified Sydney Spoke Visual System (twin craft with /city/sydney/ecommerce-development)
 * 100% isolated under .sydsb-* | Palette: Sydney Flag (#252973, #D52F33, #F0BA19) + Harbour Teal (#1B9BBB) + Sand (#FAF7F0)
 */

if (cbd_is_direct_script_request('city-spoke.php')) {
    cbd_redirect_path('/city/sydney/small-business-web-design');
}

$base = cbd_base_path();
$esc  = static fn(mixed $v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');

// Crisp, complete, uncovered miniature Australian National Flag SVG (2:1 official ratio, PM&C compliant, unique clipPath IDs)
$auFlagIndex = 0;
$renderAuFlag = static function () use (&$auFlagIndex): string {
    $auFlagIndex++;
    $cid = 'auSbClip' . $auFlagIndex;
    return '<svg class="sydsb-au-flag" viewBox="0 0 60 30" width="22" height="11" aria-hidden="true" focusable="false">'
        . '<rect width="60" height="30" fill="#012169"/>'
        . '<clipPath id="' . $cid . '"><path d="M0 0h30v15H0z"/></clipPath>'
        . '<g clip-path="url(#' . $cid . ')">'
        . '<path d="M0 0l30 15m0-15L0 15" stroke="#fff" stroke-width="3"/>'
        . '<path d="M0 0l30 15m0-15L0 15" stroke="#C8102E" stroke-width="1.6"/>'
        . '<path d="M15 0v15M0 7.5h30" stroke="#fff" stroke-width="5"/>'
        . '<path d="M15 0v15M0 7.5h30" stroke="#C8102E" stroke-width="3"/>'
        . '</g>'
        . '<circle cx="15" cy="22.5" r="2.7" fill="#fff"/>'
        . '<circle cx="45" cy="24.5" r="1.7" fill="#fff"/>'
        . '<circle cx="38" cy="13.5" r="1.7" fill="#fff"/>'
        . '<circle cx="45" cy="6.2" r="1.7" fill="#fff"/>'
        . '<circle cx="52.5" cy="11.5" r="1.7" fill="#fff"/>'
        . '<circle cx="48.5" cy="16.8" r="1.1" fill="#fff"/>'
        . '</svg>';
};

// SEO Metadata (Exact approved specs)
$canonicalUrl  = 'https://www.chulbuldesign.com/city/sydney/small-business-web-design';
$pageTitle     = 'Small Business Web Design Sydney | Websites from A$699';
$metaDesc      = 'Get professional small business web design in Sydney. We create mobile-friendly, SEO-ready websites with custom designs, enquiry forms and transparent pricing from A$699.';
$shareImage    = 'https://www.chulbuldesign.com/assets/images/service-heroes/web-design-hero.webp';
$shareImageAlt = 'Responsive small business web design visual showing desktop and mobile layouts by Chulbul Design';

// 1. Small Business Website Design Services (3 crisp, scannable cards)
$servicePlatforms = [
    [
        'heading'    => 'WordPress Website Design for Small Businesses',
        'icon'       => 'bi-wordpress',
        'popular'    => true,
        'best_for'   => 'Sydney tradespeople, consultants, clinics, and local service firms wanting easy editing, clean local SEO, and flexible growth.',
        'watch_for'  => 'Requires reliable Australian/APAC hosting, lean plugins, and periodic WordPress updates with routine backups.',
        'ownership'  => '100% open-source ownership of your custom theme, database, domain, and hosting account with full admin access.',
        'href'       => '/wordpress-development',
        'link_label' => 'Explore WordPress Development',
    ],
    [
        'heading'    => 'Custom Website Design and Development',
        'icon'       => 'bi-code-square',
        'popular'    => false,
        'best_for'   => 'B2B advisors, studios, and startups wanting a bespoke layout, focused landing pages, or lean custom PHP/HTML5 code.',
        'watch_for'  => 'Structural layout updates usually require developer input unless paired with a lightweight CMS editor.',
        'ownership'  => 'Full client ownership of custom source code, brand assets, and deployment files on your preferred hosting.',
        'href'       => '/web-development',
        'link_label' => 'Explore Custom Web Development',
    ],
    [
        'heading'    => 'Shopify Websites for Small Retail Businesses',
        'icon'       => 'bi-bag-check',
        'popular'    => false,
        'best_for'   => 'Independent Sydney shops and local product makers pairing a polished brand website with straightforward AUD checkout or Click & Collect.',
        'watch_for'  => 'Involves monthly Shopify plan fees, optional paid apps, and Shopify-hosted SaaS platform rules.',
        'ownership'  => 'You own your domain, brand visuals, product data, customer list, and custom theme under your own Shopify account.',
        'href'       => '/city/sydney/ecommerce-development',
        'link_label' => 'Explore Sydney Ecommerce',
    ],
];

// 2. Essential Features of a Small Business Website (4 concise cards)
$essentialFeatures = [
    [
        'icon'        => 'bi-phone',
        'heading'     => 'Mobile-Friendly and Responsive Website Design',
        'description' => 'Mobile-first layouts with clear typography, thumb-friendly menus, and clean spacing so Sydney customers can browse services and contact you effortlessly on any screen.',
    ],
    [
        'icon'        => 'bi-telephone-inbound',
        'heading'     => 'Contact Forms, Quote Requests and Click-to-Call',
        'description' => 'Prominent tap-to-call buttons paired with concise, spam-protected quote forms that capture service type, suburb, and enquiry details directly to your business inbox.',
    ],
    [
        'icon'        => 'bi-geo-alt',
        'heading'     => 'Local SEO and Sydney Service Area Pages',
        'description' => 'Clean URLs, descriptive metadata, logical headings, and dedicated service pages tailored to the Sydney suburbs your team genuinely covers.',
    ],
    [
        'icon'        => 'bi-patch-check',
        'heading'     => 'Customer Reviews, Testimonials and Trust Signals',
        'description' => 'Structured space for your real Google reviews, ABN or trade licences, insurance details, and genuine project photos — never invented testimonials.',
    ],
];

// 3. Our Small Business Website Design Process (6 crisp stages)
$processStages = [
    [
        'num'         => '01',
        'heading'     => 'Business Requirements and Competitor Research',
        'description' => 'A focused discovery call in Sydney local time (AEST/AEDT) to clarify your services, target suburbs, and local competitors, followed by a written fixed-scope AUD quote.',
    ],
    [
        'num'         => '02',
        'heading'     => 'Website Structure and Content Planning',
        'description' => 'We map your sitemap, navigation flow, and page-level calls to action — plus 301 redirect planning when upgrading an existing business website.',
    ],
    [
        'num'         => '03',
        'heading'     => 'Custom UI Design and Wireframing',
        'description' => 'We design clean desktop and mobile layouts reflecting your brand identity and local credibility, collecting your sign-off before coding starts.',
    ],
    [
        'num'         => '04',
        'heading'     => 'Website Development and CMS Setup',
        'description' => 'Approved designs are built cleanly on WordPress, custom HTML/PHP, or Shopify with responsive layouts, enquiry forms, click-to-call, and simple editing fields.',
    ],
    [
        'num'         => '05',
        'heading'     => 'SEO, Speed and Mobile Testing',
        'description' => 'On a private staging link, we test mobile usability, verify form delivery and spam protection, compress images, and audit metadata and heading structure.',
    ],
    [
        'num'         => '06',
        'heading'     => 'Website Launch and Handover',
        'description' => 'We launch on your live domain with SSL and Google Search Console sitemap setup, then hand over full admin access with a practical editing walkthrough.',
    ],
];

// 4. What Is Included in Our Small Business Website Packages? (6 concise dark cards)
$packageInclusions = [
    [
        'icon'        => 'bi-search',
        'heading'     => 'On-Page SEO and Technical SEO Setup',
        'description' => 'Semantic HTML, single H1 per page, unique title tags and meta descriptions, canonicals, descriptive alt text, and accurate structured data.',
    ],
    [
        'icon'        => 'bi-speedometer2',
        'heading'     => 'Responsive Design and Performance Optimisation',
        'description' => 'Fluid phone, tablet, and desktop layouts with properly sized images and lean CSS/JS built for smooth Australian mobile browsing.',
    ],
    [
        'icon'        => 'bi-envelope-check',
        'heading'     => 'Contact Forms and Spam Protection',
        'description' => 'Validated quote and enquiry forms with honeypot/spam filtering, clear confirmation states, and verified inbox delivery.',
    ],
    [
        'icon'        => 'bi-shield-lock',
        'heading'     => 'SSL, Hosting and Website Security',
        'description' => 'Guidance on Australian/APAC hosting under your own account, HTTPS/SSL setup, secure admin logins, and backup best practices.',
    ],
    [
        'icon'        => 'bi-diagram-2',
        'heading'     => 'Google Search Console and Sitemap Setup',
        'description' => 'Clean XML sitemap generation, robots.txt verification, optional GA4 tracking setup, and Search Console submission at launch.',
    ],
    [
        'icon'        => 'bi-person-workspace',
        'heading'     => 'Website Admin Access and Training',
        'description' => 'Full administrator credentials on handover plus a straightforward video or AEST/AEDT walkthrough for everyday text and photo updates.',
    ],
];

// 5. How Much Does Small Business Web Design Cost in Sydney? (4 concise factor cards)
$pricingFactors = [
    [
        'heading'     => 'Website Pages and Design Complexity',
        'description' => 'Our Starter website (up to 5 pages) starts from A$699 and our Growth website (up to 15 pages with custom UI and WordPress CMS) starts from A$1,299. Larger sitemaps are scoped transparently in AUD.',
    ],
    [
        'heading'     => 'Content Writing and SEO Requirements',
        'description' => 'Providing your own copy and brand photos keeps budgets lean. Adding Australian English copywriting, keyword planning, or dedicated suburb landing pages is itemised upfront.',
    ],
    [
        'heading'     => 'Custom Features and Integrations',
        'description' => 'Core quote forms and Google Maps are included; online booking tools, CRM syncing (HubSpot, Zoho, ServiceM8), custom calculators, or Shopify retail setups are quoted clearly before build.',
    ],
    [
        'heading'     => 'Ongoing Maintenance and Support',
        'description' => 'Starter includes 1 month of post-launch support and Growth includes 3 months. Domains (.com.au), hosting, paid plugins, and optional care plans remain separate under your own accounts.',
    ],
];

// 6. Why Choose Our Small Business Website Designers? (3 crisp pillars)
$whyChoose = [
    [
        'icon'        => 'bi-receipt-cutoff',
        'heading'     => 'Transparent Pricing and Project Milestones',
        'description' => 'Fixed-scope AUD quotes from A$699 with clear deliverables, exclusions, and staged milestones before development begins.',
    ],
    [
        'icon'        => 'bi-chat-dots',
        'heading'     => 'Direct Communication and Project Updates',
        'description' => 'Headquartered in Gurugram, India, our team works directly with Sydney owners remotely via email, WhatsApp, and AEST/AEDT video calls.',
    ],
    [
        'icon'        => 'bi-key',
        'heading'     => 'Website Ownership and Platform Flexibility',
        'description' => 'Full code, database, and hosting ownership on WordPress/custom builds; full store account, domain, data, and custom theme ownership on Shopify.',
    ],
];

// 7. Contextual Internal Links (6 concise cards — verified HTTP 200 on production)
$contextualResources = [
    [
        'href'  => '/city/sydney',
        'label' => 'Sydney Web Design Overview',
        'desc'  => 'Compare full Sydney website packages (Starter A$699, Growth A$1,299, Enterprise) and services.',
    ],
    [
        'href'  => '/web-design',
        'label' => 'Custom Web Design Services',
        'desc'  => 'See how our UI/UX design craft builds brand trust and clear enquiry paths.',
    ],
    [
        'href'  => '/wordpress-development',
        'label' => 'WordPress Website Development',
        'desc'  => 'Lightweight block-based WordPress builds your team can update effortlessly.',
    ],
    [
        'href'  => '/landing-page-design',
        'label' => 'Landing Page Design',
        'desc'  => 'Focused service and campaign pages built to capture local leads.',
    ],
    [
        'href'  => '/website-redesign',
        'label' => 'Website Redesign Services',
        'desc'  => 'Refresh an outdated website with planned 301 redirects and stronger mobile UX.',
    ],
    [
        'href'  => '/web-development',
        'label' => 'Custom Web Development',
        'desc'  => 'Clean front-end and PHP engineering for tailored small business features.',
    ],
];

// 8. FAQs — Single source of truth for visible <details> (with H3) AND FAQPage JSON-LD
$sbFaqs = [
    [
        'q' => 'How Much Does a Small Business Website Cost in Sydney?',
        'a' => 'Our small business web design packages for Sydney businesses start from A$699 for a 5-page Starter website (mobile-responsive design, contact form, Google Maps, on-page SEO setup, GA4, SSL setup, and 1 month post-launch support). Our Growth package starts from A$1,299 for up to 15 pages with custom UI, WordPress CMS, Search Console setup, and 3 months support. Larger scopes, booking systems, or Shopify retail builds are quoted upfront in AUD, with third-party domains, hosting, and paid licences billed separately under your own accounts.',
    ],
    [
        'q' => 'How Long Does It Take to Build a Small Business Website?',
        'a' => 'Most 5-page Starter and up-to-15-page Growth small business websites take around 2 to 4 weeks from scope sign-off and content receipt, depending on page count, custom features, and feedback turnaround. We confirm a realistic milestone schedule in writing before work starts.',
    ],
    [
        'q' => 'Is WordPress a Good Choice for a Small Business Website?',
        'a' => 'Yes — for most Sydney service businesses, tradespeople, and consultants, WordPress offers full site ownership, simple everyday content editing, strong on-page SEO control, and no mandatory platform commission. It does require reliable hosting and periodic updates, which we walk through at handover. For product-led small retailers, Shopify can be a simpler alternative.',
    ],
    [
        'q' => 'Will I Own My Website After It Is Completed?',
        'a' => 'Yes. Upon final milestone payment, you own your domain name, brand assets, copy, and custom design files. On WordPress and custom PHP/HTML builds, you receive full code, database, and administrator ownership on your chosen hosting account. On Shopify, you own your store account, domain, product data, customer list, and custom theme while Shopify hosts the core platform under your subscription.',
    ],
    [
        'q' => 'Can You Design a Website for My Sydney Business Remotely?',
        'a' => 'Yes. Chulbul Design is headquartered in Gurugram, India and delivers all Sydney small business websites remotely — we do not operate a physical Sydney office. Discovery calls, design reviews, staging walkthroughs, and handovers are scheduled in Sydney local time (AEST/AEDT) over Google Meet, Zoom, email, or WhatsApp.',
    ],
];

// Clean 5-Schema Graph (NO duplicate Organization, NO fake Sydney address/reviews)
$jf = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;

$organizationSchema = [
    '@context'     => 'https://schema.org',
    '@type'        => 'Organization',
    '@id'          => 'https://www.chulbuldesign.com/#organization',
    'name'         => 'Chulbul Design',
    'url'          => 'https://www.chulbuldesign.com/',
    'logo'         => [
        '@type' => 'ImageObject',
        'url'   => 'https://www.chulbuldesign.com/assets/images/logo/chulbuldesign.svg',
    ],
    'email'        => 'info@chulbuldesign.com',
    'telephone'    => '+919990548795',
    'foundingDate' => '2013',
    'address'      => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => 'Sector 15, Flat No. 1277',
        'addressLocality' => 'Gurugram',
        'addressRegion'   => 'Haryana',
        'postalCode'      => '122001',
        'addressCountry'  => 'IN',
    ],
    'sameAs'       => [
        'https://www.facebook.com/chulbuldesign',
        'https://www.instagram.com/chulbuldesign',
        'https://twitter.com/ChulbulDesign',
        'https://www.linkedin.com/company/chulbuldesign/',
        'https://techbehemoths.com/company/chulbul-design',
    ],
];

$serviceSchema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'Service',
    '@id'         => $canonicalUrl . '#service',
    'name'        => 'Small Business Web Design Sydney',
    'serviceType' => 'Small Business Website Design, WordPress Website Design & Custom Website Development',
    'url'         => $canonicalUrl,
    'description' => $metaDesc,
    'areaServed'  => [
        '@type'            => 'City',
        'name'             => 'Sydney',
        'containedInPlace' => [
            '@type'            => 'AdministrativeArea',
            'name'             => 'New South Wales',
            'containedInPlace' => [
                '@type' => 'Country',
                'name'  => 'Australia',
            ],
        ],
    ],
    'provider'    => ['@id' => 'https://www.chulbuldesign.com/#organization'],
    'availableChannel' => [
        '@type'             => 'ServiceChannel',
        'serviceUrl'        => $canonicalUrl,
        'availableLanguage' => 'English',
    ],
    'hasOfferCatalog' => [
        '@type'           => 'OfferCatalog',
        'name'            => 'Small Business Web Design Sydney Packages',
        'itemListElement' => [
            [
                '@type'         => 'Offer',
                'name'          => 'Starter Small Business Website',
                'price'         => '699',
                'priceCurrency' => 'AUD',
                'itemOffered'   => [
                    '@type'       => 'Service',
                    'name'        => 'Starter Small Business Website (Up to 5 Pages)',
                    'description' => 'Mobile-first responsive design, up to 5 pages, contact form and Google Maps, on-page SEO setup, GA4, SSL setup, and 1 month post-launch support.',
                ],
            ],
            [
                '@type'         => 'Offer',
                'name'          => 'Growth Small Business Website',
                'price'         => '1299',
                'priceCurrency' => 'AUD',
                'itemOffered'   => [
                    '@type'       => 'Service',
                    'name'        => 'Growth Small Business Website (Up to 15 Pages)',
                    'description' => 'Custom UI design, up to 15 pages, WordPress CMS and blog, advanced on-page SEO, performance optimisation, Google Search Console, and 3 months post-launch support.',
                ],
            ],
            [
                '@type'       => 'Offer',
                'name'        => 'Custom & Retail Small Business Website',
                'itemOffered' => [
                    '@type'       => 'Service',
                    'name'        => 'Custom Website Development or Shopify Small Retail Website',
                    'description' => 'Bespoke website features, integrations, or Shopify retail setup scoped in a written AUD proposal.',
                ],
            ],
        ],
    ],
];

$breadcrumbSchema = [
    '@context'        => 'https://schema.org',
    '@type'           => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://www.chulbuldesign.com/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Sydney Web Design', 'item' => 'https://www.chulbuldesign.com/city/sydney'],
        ['@type' => 'ListItem', 'position' => 3, 'name' => 'Small Business Web Design', 'item' => $canonicalUrl],
    ],
];

$faqSchema = [
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(static fn(array $faq): array => [
        '@type'          => 'Question',
        'name'           => $faq['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
    ], $sbFaqs),
];

// Header flags: single charset, single Organization, zero misleading geo.* meta, optimal CSS loading
$cbd_page_has_charset       = true;
$cbd_skip_global_org_schema = true;
$cbd_defer_custom_css       = true;
$cbd_skip_header_fonts      = true;
$page_robots                = 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1';
$page_styles                = ['/assets/css/city-sydney-small-business.css'];
$_geo_meta                  = null; // Never emit misleading Sydney physical office coordinates
$cbd_geo_page = [
    'url'         => $canonicalUrl,
    'name'        => $pageTitle,
    'description' => $metaDesc,
    'inLanguage'  => 'en-AU',
    'about'       => [
        'Small Business Web Design Sydney',
        'Small Business Website Design Sydney',
        'WordPress Website Design Sydney',
        'Local Business Website Design Sydney',
    ],
    'speakable'   => ['h1', '#sydsb-intro-summary', '#faq'],
];
?>
<!DOCTYPE html>
<html lang="en-AU">
<head>
    <meta charset="utf-8">
    <title><?= $esc($pageTitle) ?></title>
    <meta name="description" content="<?= $esc($metaDesc) ?>">
    <link rel="canonical" href="<?= $esc($canonicalUrl) ?>">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_AU">
    <meta property="og:site_name" content="Chulbul Design">
    <meta property="og:title" content="<?= $esc($pageTitle) ?>">
    <meta property="og:description" content="<?= $esc($metaDesc) ?>">
    <meta property="og:url" content="<?= $esc($canonicalUrl) ?>">
    <meta property="og:image" content="<?= $esc($shareImage) ?>">
    <meta property="og:image:type" content="image/webp">
    <meta property="og:image:width" content="960">
    <meta property="og:image:height" content="640">
    <meta property="og:image:alt" content="<?= $esc($shareImageAlt) ?>">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@chulbuldesign">
    <meta name="twitter:title" content="<?= $esc($pageTitle) ?>">
    <meta name="twitter:description" content="<?= $esc($metaDesc) ?>">
    <meta name="twitter:image" content="<?= $esc($shareImage) ?>">
    <meta name="twitter:image:alt" content="<?= $esc($shareImageAlt) ?>">

    <!-- Non-blocking Typography (Denk One display + Inter body + JetBrains Mono; preconnects provided once by header.php) -->
    <link href="https://fonts.googleapis.com/css2?family=Denk+One&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Denk+One&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet"></noscript>

    <!-- Structured Data: Organization + Service + BreadcrumbList + FAQPage (+ WebPage via header.php) -->
    <script type="application/ld+json"><?= json_encode($organizationSchema, $jf) ?></script>
    <script type="application/ld+json"><?= json_encode($serviceSchema, $jf) ?></script>
    <script type="application/ld+json"><?= json_encode($breadcrumbSchema, $jf) ?></script>
    <script type="application/ld+json"><?= json_encode($faqSchema, $jf) ?></script>

    <?php require __DIR__ . '/header.php'; ?>

<div class="sydsb-page">

    <!-- ═══════════════════════════════════════════════
         1. SYDNEY SMALL BUSINESS HERO + SLEEK INTERACTIVE WEB DESIGN PREVIEW
    ═══════════════════════════════════════════════ -->
    <section class="sydsb-hero" aria-labelledby="sydsb-h1">
        <div class="sydsb-glow-1" aria-hidden="true"></div>
        <div class="sydsb-glow-2" aria-hidden="true"></div>
        <div class="sydsb-glow-3" aria-hidden="true"></div>
        <div class="sydsb-hero-grid-bg" aria-hidden="true"></div>

        <div class="sydsb-wrap">
            <div class="sydsb-hero-split">
                <!-- Left: Value Proposition -->
                <div>
                    <nav class="sydsb-crumb" aria-label="Breadcrumb">
                        <a href="<?= $base ?>/">Home</a>
                        <span aria-hidden="true">/</span>
                        <a href="<?= $base ?>/city/sydney">Sydney Web Design</a>
                        <span aria-hidden="true">/</span>
                        <span aria-current="page">Small Business Web Design</span>
                    </nav>

                    <div>
                        <span class="sydsb-live-pill">
                            <?= $renderAuFlag() ?>
                            <span>WordPress · Custom Websites · Local SEO</span>
                            <span aria-hidden="true">·</span>
                            <span class="sydsb-tz-clock" id="sydsbLiveClock">Sydney AEST/AEDT</span>
                        </span>
                    </div>

                    <h1 id="sydsb-h1" class="sydsb-h1">
                        Small Business Web Design Sydney – <span class="sydsb-h1-accent">Professional Websites from A$699</span>
                    </h1>

                    <p class="sydsb-hero-lead">
                        Website design services for small businesses across Sydney, delivered remotely by Chulbul Design. We build mobile-friendly, SEO-ready <strong>WordPress</strong>, <strong>custom</strong>, and <strong>small retail</strong> websites designed to turn local visitors into calls and quote requests — with Sydney local time (AEST/AEDT) check-ins and clear AUD pricing.
                    </p>

                    <div class="sydsb-hero-ctas">
                        <a href="#project-enquiry" class="sydsb-btn sydsb-btn-red">
                            <i class="bi bi-file-earmark-text-fill" aria-hidden="true"></i> Get a Free Website Quote
                        </a>
                        <a href="<?= $base ?>/contact-us" class="sydsb-btn sydsb-btn-glass">
                            Discuss Your Website Project <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>

                    <ul class="sydsb-trust-list" aria-label="Delivery commitments">
                        <li><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Remote delivery from Gurugram, India</li>
                        <li><i class="bi bi-clock-fill" aria-hidden="true"></i> Sydney local time (AEST/AEDT) calls</li>
                        <li><i class="bi bi-file-earmark-check-fill" aria-hidden="true"></i> Starter A$699 · Growth A$1,299</li>
                    </ul>
                </div>

                <!-- Right: Sleek Dark Glass Small Business Web Design & Lead-Capture Preview -->
                <div class="sydsb-mock-shell" data-sydsb-preview>
                    <div class="sydsb-mock-window">
                        <div class="sydsb-mock-bar">
                            <span class="sydsb-mock-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                            <span class="sydsb-mock-url" data-sydsb-url>harbourplumbing.com.au</span>
                            <span style="font-size:11px;font-weight:700;color:#F0BA19;">From A$699</span>
                        </div>

                        <div class="sydsb-mock-tabs" role="tablist" aria-label="Preview small business website type">
                            <button type="button" class="sydsb-mock-tab is-active" role="tab" aria-selected="true" data-sydsb-tab="trades">WordPress / Trades</button>
                            <button type="button" class="sydsb-mock-tab" role="tab" aria-selected="false" data-sydsb-tab="consultant">Custom / Services</button>
                            <button type="button" class="sydsb-mock-tab" role="tab" aria-selected="false" data-sydsb-tab="retail">Local Retail</button>
                        </div>

                        <div class="sydsb-mock-body">
                            <div class="sydsb-preview-grid">
                                <!-- Left Mini Card: Website Layout & UX Blueprint -->
                                <div class="sydsb-site-card">
                                    <div class="sydsb-site-visual">
                                        <div>
                                            <span class="sydsb-tag-chip" data-sydsb-badge>WORDPRESS · LOCAL SERVICE</span>
                                            <div style="font-size:11px;color:#e0f2fe;margin-top:6px;" data-sydsb-sub>Mobile-First · Easy Block Editor</div>
                                        </div>
                                        <i class="bi bi-window-desktop" style="font-size:25px;color:#F0BA19;" aria-hidden="true"></i>
                                    </div>
                                    <div class="sydsb-site-title" data-sydsb-title>Service Pages &amp; Trust Signals</div>
                                    <div class="sydsb-pills-mini" data-sydsb-chips>
                                        <span class="is-on">Click-to-Call</span>
                                        <span>Quote Form</span>
                                        <span>Suburb SEO</span>
                                    </div>
                                    <div style="font-size:11px;color:rgba(226,232,240,0.8);" data-sydsb-note>
                                        Clear service hierarchy, genuine Google reviews &amp; fast mobile navigation.
                                    </div>
                                </div>

                                <!-- Right Mini Card: Enquiry & Launch Readiness -->
                                <div class="sydsb-lead-card">
                                    <div class="sydsb-lead-head">
                                        <span><i class="bi bi-telephone-inbound" aria-hidden="true"></i> Lead Capture Flow</span>
                                        <span data-sydsb-zone>Sydney NSW</span>
                                    </div>
                                    <div class="sydsb-lead-rows">
                                        <div class="sydsb-lead-row"><span>Device Fit</span><span data-sydsb-r1>Mobile + Desktop</span></div>
                                        <div class="sydsb-lead-row"><span>Enquiries</span><span data-sydsb-r2>Call + Quote Form</span></div>
                                        <div class="sydsb-lead-row"><span>SEO &amp; Sitemap</span><span>On-Page + GSC</span></div>
                                        <div class="sydsb-lead-row"><span>Ownership</span><span>100% Client Admin</span></div>
                                    </div>
                                    <a href="#project-enquiry" class="sydsb-preview-cta">
                                        Get a Free Website Quote <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="sydsb-stack-strip">
                                <div class="sydsb-stack-label">
                                    <span>Built Into Every Small Business Website</span>
                                    <span style="color:#F0BA19;">~2–4 Weeks Typical</span>
                                </div>
                                <div class="sydsb-stack-pills">
                                    <span>Responsive UI</span>
                                    <span>Click-to-Call</span>
                                    <span>Spam-Safe Forms</span>
                                    <span>On-Page SEO</span>
                                    <span>SSL / HTTPS</span>
                                    <span>GA4 + Sitemap</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         2. WEBSITE DESIGN FOR SMALL BUSINESSES IN SYDNEY (INTRO + CHECKLIST + QUICK FACTS)
    ═══════════════════════════════════════════════ -->
    <section class="sydsb-sec" aria-labelledby="sydsb-intro-h2">
        <div class="sydsb-wrap">
            <div class="sydsb-intro-grid">
                <div id="sydsb-intro-summary">
                    <span class="sydsb-kicker"><i class="bi bi-compass-fill" aria-hidden="true"></i> Built for Sydney Small Businesses</span>
                    <h2 id="sydsb-intro-h2" class="sydsb-h2">
                        Website Design for <span class="sydsb-grad">Small Businesses in Sydney</span>
                    </h2>
                    <div class="sydsb-prose">
                        <p>
                            Your website often shapes whether potential customers trust your business enough to get in touch. Generic templates with slow mobile menus, buried phone numbers, and vague service copy quietly cost Sydney small businesses enquiries every week.
                        </p>
                        <p>
                            Our <strong>small business web design Sydney</strong> service supports local tradespeople, consultants, clinics, contractors, and independent retailers across Sydney CBD, North Sydney, Inner West, Eastern Suburbs, Parramatta, Chatswood, and Northern Beaches. Chulbul Design is headquartered in Gurugram, India and delivers every project remotely (with no physical Sydney office) — combining direct designer access with transparent pricing from A$699.
                        </p>
                        <p>
                            Refreshing an existing site instead of starting fresh? Review our <a href="<?= $base ?>/website-redesign">website redesign service</a> or compare options on our <a href="<?= $base ?>/city/sydney">Sydney web design overview</a>.
                        </p>
                    </div>
                </div>

                <aside class="sydsb-checklist-card" aria-label="What makes a Sydney small business website convert">
                    <div class="sydsb-pat-stars" aria-hidden="true"></div>
                    <span class="sydsb-kicker" style="color:#F0BA19;background:rgba(240,186,25,0.14);border-color:rgba(240,186,25,0.34);margin-bottom:6px;">
                        Remote Coverage Across Greater Sydney
                    </span>
                    <div class="sydsb-checklist-title">Built to turn local searches into real enquiries.</div>
                    <p>Tailored remotely from Gurugram for Sydney CBD advisors, Inner West clinics &amp; studios, and Parramatta or Northern Beaches trades.</p>
                    <ul>
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>Clear service pages &amp; suburb coverage structure</span></li>
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>Mobile click-to-call &amp; spam-safe quote forms</span></li>
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>Starter A$699 (5 pages) &amp; Growth A$1,299 (15 pages)</span></li>
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>Scheduled calls in Sydney local time (AEST/AEDT)</span></li>
                    </ul>
                </aside>
            </div>

            <!-- Compact Quick Facts Summary Strip (Clean <div> — keeps exact H2 blueprint pure) -->
            <div class="sydsb-summary-box" style="margin-top:38px;" aria-label="Quick facts summary">
                <div class="sydsb-summary-kicker"><?= $renderAuFlag() ?> Quick Facts · Sydney Small Business Web Design</div>
                <p class="sydsb-summary-text">
                    Chulbul Design delivers custom small business websites for Sydney businesses remotely from Gurugram, India — starting at A$699 (Starter) and A$1,299 (Growth), typically completed in 2 to 4 weeks once scope and content are confirmed.
                </p>
                <div class="sydsb-summary-grid">
                    <div class="sydsb-summary-cell"><span>Starting Price</span><strong>A$699 Starter · A$1,299 Growth</strong></div>
                    <div class="sydsb-summary-cell"><span>Typical Timeline</span><strong>~2 to 4 weeks (written schedule)</strong></div>
                    <div class="sydsb-summary-cell"><span>Service Area</span><strong>Sydney, NSW (Remote)</strong></div>
                    <div class="sydsb-summary-cell"><span>Delivery HQ</span><strong>Gurugram, India (AEST/AEDT calls)</strong></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         3. SMALL BUSINESS WEBSITE DESIGN SERVICES IN SYDNEY (3 H3 CARDS)
    ═══════════════════════════════════════════════ -->
    <section id="services" class="sydsb-sec sydsb-sec-sand" aria-labelledby="sydsb-services-h2">
        <div class="sydsb-wrap">
            <div class="sydsb-head">
                <span class="sydsb-kicker"><?= $renderAuFlag() ?> Right Platform, Right Fit</span>
                <h2 id="sydsb-services-h2" class="sydsb-h2">
                    Small Business Website Design <span class="sydsb-grad">Services in Sydney</span>
                </h2>
                <p class="sydsb-lead">
                    We recommend the platform that fits your editing workflow, budget, and growth plans — with honest pros, trade-offs, and ownership details upfront. Also explore our <a href="<?= $base ?>/web-design" class="sydsb-inline-link">custom web design process</a>.
                </p>
            </div>

            <div class="sydsb-platform-grid">
                <?php foreach ($servicePlatforms as $item): ?>
                <article class="sydsb-plat-card<?= $item['popular'] ? ' is-popular' : '' ?>">
                    <?php if ($item['popular']): ?>
                    <div class="sydsb-pat-stars" aria-hidden="true"></div>
                    <?php endif; ?>
                    <div class="sydsb-plat-icon" aria-hidden="true"><i class="bi <?= $esc($item['icon']) ?>"></i></div>
                    <h3><?= $esc($item['heading']) ?></h3>
                    <p class="sydsb-plat-block"><strong>Best fit:</strong> <?= $esc($item['best_for']) ?></p>
                    <p class="sydsb-plat-block"><strong>Watch for:</strong> <?= $esc($item['watch_for']) ?></p>
                    <p class="sydsb-plat-block"><strong>Ownership &amp; hosting:</strong> <?= $esc($item['ownership']) ?></p>
                    <a href="<?= $esc($base . $item['href']) ?>" class="sydsb-plat-link">
                        <?= $esc($item['link_label']) ?> <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         4. ESSENTIAL FEATURES OF A SMALL BUSINESS WEBSITE (STICKY SPLIT + 4 H3 CARDS)
    ═══════════════════════════════════════════════ -->
    <section id="features" class="sydsb-sec" aria-labelledby="sydsb-features-h2">
        <div class="sydsb-wrap">
            <div class="sydsb-arch-split">
                <div class="sydsb-arch-aside">
                    <span class="sydsb-kicker"><i class="bi bi-layout-text-window-reverse" aria-hidden="true"></i> Lead-Ready Foundations</span>
                    <h2 id="sydsb-features-h2" class="sydsb-h2">
                        Essential Features of a <span class="sydsb-grad">Small Business Website</span>
                    </h2>
                    <p class="sydsb-lead" style="margin-bottom:22px;">
                        Practical features engineered to help Sydney visitors understand what you offer, verify your credibility, and enquire quickly. Need single-goal campaign pages? View our <a href="<?= $base ?>/landing-page-design" class="sydsb-inline-link">landing page design</a> service.
                    </p>
                    <a href="#project-enquiry" class="sydsb-btn sydsb-btn-blue">
                        Get a Free Website Quote <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="sydsb-arch-grid">
                    <?php foreach ($essentialFeatures as $feat): ?>
                    <article class="sydsb-arch-card">
                        <span class="sydsb-arch-icon" aria-hidden="true"><i class="bi <?= $esc($feat['icon']) ?>"></i></span>
                        <h3><?= $esc($feat['heading']) ?></h3>
                        <p><?= $esc($feat['description']) ?></p>
                    </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         5. OUR SMALL BUSINESS WEBSITE DESIGN PROCESS (6 H3 STAGES)
    ═══════════════════════════════════════════════ -->
    <section id="process" class="sydsb-sec sydsb-sec-sand" aria-labelledby="sydsb-process-h2">
        <div class="sydsb-wrap">
            <div class="sydsb-head">
                <span class="sydsb-kicker"><i class="bi bi-diagram-3-fill" aria-hidden="true"></i> Structured Delivery</span>
                <h2 id="sydsb-process-h2" class="sydsb-h2">
                    Our Small Business <span class="sydsb-grad">Website Design Process</span>
                </h2>
                <p class="sydsb-lead">
                    Six clear milestones with staging previews and written approvals — typically taking around 2 to 4 weeks for Starter and Growth websites once content is ready.
                </p>
            </div>

            <div class="sydsb-process-grid">
                <?php foreach ($processStages as $stage): ?>
                <article class="sydsb-step-card">
                    <span class="sydsb-step-num" aria-hidden="true"><?= $esc($stage['num']) ?></span>
                    <h3><?= $esc($stage['heading']) ?></h3>
                    <p><?= $esc($stage['description']) ?></p>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         6. DARK SYDNEY HARBOUR PACKAGES & INCLUSIONS (6 H3 CARDS)
    ═══════════════════════════════════════════════ -->
    <section id="packages" class="sydsb-sec sydsb-sec-cosmic" aria-labelledby="sydsb-included-h2">
        <div class="sydsb-pat-stars" aria-hidden="true"></div>
        <div class="sydsb-wrap">
            <div class="sydsb-head">
                <span class="sydsb-kicker"><i class="bi bi-stars" aria-hidden="true"></i> Clear Deliverables</span>
                <h2 id="sydsb-included-h2" class="sydsb-h2">
                    What Is Included in Our <span class="sydsb-grad">Small Business Website Packages?</span>
                </h2>
                <p class="sydsb-lead">
                    Core SEO, mobile responsiveness, security, and training are built into every tier — never hidden as surprise extras.
                </p>
            </div>

            <!-- Compact 3-Tier Ribbon (Light & scannable — zero heavy table bloat) -->
            <div class="sydsb-tier-ribbon" aria-label="Package pricing tiers">
                <div class="sydsb-tier-pill">
                    <span class="sydsb-tier-name">Starter Website</span>
                    <strong class="sydsb-tier-price">A$699</strong>
                    <span class="sydsb-tier-meta">Up to 5 pages · Mobile-first · Contact form &amp; Maps · On-page SEO &amp; GA4 · 1 month support</span>
                </div>
                <div class="sydsb-tier-pill is-highlight">
                    <span class="sydsb-tier-name">Growth Website · Most Popular</span>
                    <strong class="sydsb-tier-price">A$1,299</strong>
                    <span class="sydsb-tier-meta">Up to 15 pages · Custom UI · WordPress CMS &amp; blog · Search Console &amp; speed setup · 3 months support</span>
                </div>
                <div class="sydsb-tier-pill">
                    <span class="sydsb-tier-name">Custom / Small Retail</span>
                    <strong class="sydsb-tier-price">Custom Quote</strong>
                    <span class="sydsb-tier-meta">Booking/CRM integrations, Shopify retail, or larger multi-suburb sites quoted upfront in AUD</span>
                </div>
            </div>

            <div class="sydsb-cap-grid">
                <?php foreach ($packageInclusions as $inc): ?>
                <article class="sydsb-cap-card">
                    <span class="sydsb-cap-icon" aria-hidden="true"><i class="bi <?= $esc($inc['icon']) ?>"></i></span>
                    <h3><?= $esc($inc['heading']) ?></h3>
                    <p><?= $esc($inc['description']) ?></p>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         7. PRICING FACTORS (4 H3 CARDS) + WHY CHOOSE US (3 H3 CARDS)
    ═══════════════════════════════════════════════ -->
    <section id="pricing" class="sydsb-sec" aria-labelledby="sydsb-cost-h2">
        <div class="sydsb-wrap">
            <div class="sydsb-head">
                <span class="sydsb-kicker"><?= $renderAuFlag() ?> Honest AUD Budgeting</span>
                <h2 id="sydsb-cost-h2" class="sydsb-h2">
                    How Much Does <span class="sydsb-grad">Small Business Web Design Cost in Sydney?</span>
                </h2>
                <p class="sydsb-lead">
                    Our remote Gurugram delivery model keeps small business web design affordable from A$699 while pricing every extra requirement transparently upfront.
                </p>
            </div>

            <div class="sydsb-factors-grid">
                <?php foreach ($pricingFactors as $factor): ?>
                <article class="sydsb-factor-card">
                    <h3><?= $esc($factor['heading']) ?></h3>
                    <p><?= $esc($factor['description']) ?></p>
                </article>
                <?php endforeach; ?>
            </div>

            <div class="sydsb-pricing-note">
                <i class="bi bi-info-circle-fill" aria-hidden="true"></i>
                <div>
                    <strong>Transparent Third-Party Costs:</strong> Domain registration (<code>.com.au</code>), web hosting, business email, paid plugins, or Shopify subscriptions stay in your business name and are billed directly by those providers — never hidden inside our design quote.
                </div>
            </div>
        </div>
    </section>

    <section id="why-us" class="sydsb-sec sydsb-sec-sand" style="padding-top:64px;padding-bottom:64px;" aria-labelledby="sydsb-why-h2">
        <div class="sydsb-wrap">
            <div class="sydsb-head" style="margin-bottom:36px;">
                <span class="sydsb-kicker">Accountable Remote Partnership</span>
                <h2 id="sydsb-why-h2" class="sydsb-h2">
                    Why Choose Our <span class="sydsb-grad">Small Business Website Designers?</span>
                </h2>
                <p class="sydsb-lead">
                    Clear AUD milestones, direct communication in Sydney local time (AEST/AEDT), and full client ownership from day one.
                </p>
            </div>

            <div class="sydsb-why-grid">
                <?php foreach ($whyChoose as $pillar): ?>
                <article class="sydsb-why-card">
                    <span class="sydsb-why-icon" aria-hidden="true"><i class="bi <?= $esc($pillar['icon']) ?>"></i></span>
                    <h3><?= $esc($pillar['heading']) ?></h3>
                    <p><?= $esc($pillar['description']) ?></p>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         8. SMALL BUSINESS WEBSITE DESIGN PORTFOLIO (GENUINE NON-SYDNEY WORK)
    ═══════════════════════════════════════════════ -->
    <div style="background:#ffffff;padding:28px 24px 0;">
        <div class="sydsb-proof-banner" role="note" aria-label="Portfolio project location disclosure">
            <i class="bi bi-info-circle-fill" aria-hidden="true"></i>
            <div>
                <strong>Verified Non-Sydney Portfolio Note:</strong> Every project below is a genuine Chulbul Design build shown to illustrate our small business, professional service, and retail web design craft — none are Sydney-based clients: <strong>Ayla Solutions</strong> (international consultancy), <strong>Pride &amp; Justice</strong> (India legal practice), <strong>Umang Aatray</strong> (New Delhi, India lawyer), <strong>Tuitionly</strong> (online education service), and <strong>Brunswick Fur Food</strong> (Melbourne, Victoria, Australia small retail Shopify store).
            </div>
        </div>
    </div>
    <?php
    require_once __DIR__ . '/portfolio-showcase.php';
    cbd_render_portfolio_showcase([
        'id'           => 'portfolio',
        'eyebrow'      => 'Selected Website Builds',
        'title'        => 'Small Business Website Design Portfolio',
        'subtitle'     => 'Inspect live desktop and mobile websites we have designed across consulting, legal services, education, and Melbourne small retail — zero fabricated metrics or Sydney client claims.',
        'start_slug'   => 'ayla-solutions',
        'only_slugs'   => ['ayla-solutions', 'prideandjustice', 'umang-aatray', 'tuitionly', 'brunswick-fur-food'],
        'hide_metrics' => true,
        'note'         => 'Genuine non-Sydney portfolio projects delivered remotely by Chulbul Design.',
    ]);
    ?>

    <!-- ═══════════════════════════════════════════════
         9. RELATED SYDNEY & WEB DESIGN RESOURCES (No extra H2/H3 outside blueprint)
    ═══════════════════════════════════════════════ -->
    <section id="related" class="sydsb-sec sydsb-sec-sand" aria-label="Related Sydney and web design services">
        <div class="sydsb-wrap">
            <div class="sydsb-head" style="margin-bottom:34px;">
                <span class="sydsb-kicker"><i class="bi bi-journal-richtext" aria-hidden="true"></i> Related Services</span>
                <div class="sydsb-rel-heading">Explore Related <span class="sydsb-grad">Web Design &amp; Sydney Services</span></div>
            </div>

            <div class="sydsb-res-grid">
                <?php foreach ($contextualResources as $res): ?>
                <a href="<?= $esc($base . $res['href']) ?>" class="sydsb-res-card">
                    <div class="sydsb-res-title"><?= $esc($res['label']) ?></div>
                    <p><?= $esc($res['desc']) ?></p>
                    <span>Explore page <i class="bi bi-arrow-up-right" aria-hidden="true"></i></span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         10. SPLIT FAQ SECTION (EXACT 5 H3s == FAQPage JSON-LD)
    ═══════════════════════════════════════════════ -->
    <section id="faq" class="sydsb-sec" aria-labelledby="sydsb-faq-h2">
        <div class="sydsb-wrap">
            <div class="sydsb-faq-split">
                <div class="sydsb-faq-aside">
                    <span class="sydsb-kicker"><i class="bi bi-question-circle-fill" aria-hidden="true"></i> Straight Answers</span>
                    <h2 id="sydsb-faq-h2" class="sydsb-h2">
                        Small Business Web Design <span class="sydsb-grad">Sydney – FAQs</span>
                    </h2>
                    <p class="sydsb-lead" style="margin-bottom:22px;">
                        Clear answers on AUD pricing, build timelines, WordPress suitability, website ownership, and remote AEST/AEDT delivery.
                    </p>
                    <a href="#project-enquiry" class="sydsb-btn sydsb-btn-blue">
                        Get a Free Website Quote <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="sydsb-faq-list">
                    <?php foreach ($sbFaqs as $i => $faq): ?>
                    <details class="sydsb-faq-item"<?= $i === 0 ? ' open' : '' ?>>
                        <summary>
                            <h3 class="sydsb-faq-h3"><?= $esc($faq['q']) ?></h3>
                            <span class="sydsb-faq-plus" aria-hidden="true"><i class="bi bi-plus-lg"></i></span>
                        </summary>
                        <div class="sydsb-faq-body"><?= $esc($faq['a']) ?></div>
                    </details>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         11. SYDNEY SMALL BUSINESS ENQUIRY FORM (IDENTICAL SLEEK PANEL TO SYDNEY ECOMMERCE)
    ═══════════════════════════════════════════════ -->
    <section id="project-enquiry" class="sydsb-sec" style="padding-top:20px;" aria-labelledby="sydsb-cta-h2">
        <div class="sydsb-wrap">
            <div class="sydsb-enquiry-panel">
                <div class="sydsb-pat-stars" aria-hidden="true"></div>
                <div class="sydsb-enquiry-grid">
                    <div class="sydsb-enquiry-copy">
                        <span class="sydsb-kicker" style="color:#F0BA19;background:rgba(240,186,25,0.14);border-color:rgba(240,186,25,0.34);">
                            <?= $renderAuFlag() ?> Sydney Small Business Enquiry
                        </span>
                        <h2 id="sydsb-cta-h2">Ready to Build a Website for Your <span class="sydsb-h1-accent">Sydney Small Business?</span></h2>
                        <p>
                            Share your business type, Sydney suburbs covered, rough page count (e.g. Starter 5 pages or Growth up to 15 pages), and whether you are launching fresh or redesigning. Our Gurugram team replies during Sydney local time (AEST/AEDT) with a clear written AUD quote.
                        </p>
                        <ul class="sydsb-enquiry-bullets">
                            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Honest WordPress, custom, or Shopify platform advice</li>
                            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Fixed-scope AUD quote from A$699 with clear milestones</li>
                            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Full client ownership of domain, website &amp; admin access</li>
                            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Remote delivery with AEST/AEDT video check-ins</li>
                        </ul>
                        <div style="display:flex;flex-wrap:wrap;gap:10px;">
                            <a href="<?= $base ?>/contact-us" class="sydsb-btn sydsb-btn-glass">
                                <i class="bi bi-chat-left-text" aria-hidden="true"></i> Discuss Your Website Project
                            </a>
                            <a href="https://wa.me/919990548795?text=Hi%20Chulbul%20Design%2C%20I%20would%20like%20a%20quote%20for%20a%20small%20business%20website%20in%20Sydney."
                               target="_blank" rel="noopener noreferrer" class="sydsb-btn sydsb-btn-glass">
                                <i class="bi bi-whatsapp" aria-hidden="true"></i> Chat on WhatsApp
                            </a>
                        </div>
                    </div>

                    <div class="sydsb-form-box">
                        <form id="cbdSpokeQuoteForm" action="<?= $base ?>/lead-submit.php" method="post" style="display:flex;flex-direction:column;gap:12px;">
                            <input type="text" name="_hp" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                            <input type="hidden" name="source" value="city-sydney-small-business-web-design-spoke">
                            <input type="hidden" name="city" value="Sydney">
                            <input type="hidden" name="service" value="Small Business Web Design">
                            <input type="hidden" name="page_url" value="<?= $esc($canonicalUrl) ?>">
                            <input type="hidden" name="form_version" value="city-sydney-small-business-v4">

                            <div class="sydsb-form-row">
                                <div class="sydsb-field">
                                    <label for="sydsbName">Your Name *</label>
                                    <input id="sydsbName" class="sydsb-input" type="text" name="name" autocomplete="name" required>
                                </div>
                                <div class="sydsb-field">
                                    <label for="sydsbBiz">Business Name *</label>
                                    <input id="sydsbBiz" class="sydsb-input" type="text" name="business" autocomplete="organization" maxlength="160" required>
                                </div>
                            </div>

                            <div class="sydsb-form-row">
                                <div class="sydsb-field">
                                    <label for="sydsbPhone">Phone / WhatsApp (+61) *</label>
                                    <input id="sydsbPhone" class="sydsb-input" type="tel" name="phone" autocomplete="tel" maxlength="24" required>
                                </div>
                                <div class="sydsb-field">
                                    <label for="sydsbEmail">Work Email</label>
                                    <input id="sydsbEmail" class="sydsb-input" type="email" name="email" autocomplete="email">
                                </div>
                            </div>

                            <div class="sydsb-field">
                                <label for="sydsbMsg">Business type, rough page count &amp; website goals</label>
                                <textarea id="sydsbMsg" class="sydsb-input" name="message" rows="3" maxlength="1000" placeholder="e.g. Sydney plumbing/consulting business, ~5–10 pages on WordPress, quote form, click-to-call, or current site URL"></textarea>
                            </div>

                            <div class="sydsb-form-row">
                                <div class="sydsb-field">
                                    <label for="sydsbBudget">Budget range in AUD (optional)</label>
                                    <input id="sydsbBudget" class="sydsb-input" type="text" name="budget" maxlength="100" placeholder="e.g. A$699 Starter, A$1,299 Growth, or Custom">
                                </div>
                                <div class="sydsb-field">
                                    <label for="sydsbTime">Target launch window (optional)</label>
                                    <input id="sydsbTime" class="sydsb-input" type="text" name="timeline" maxlength="100" placeholder="e.g. Next month or Exploring">
                                </div>
                            </div>

                            <button id="cbdSpokeQuoteSubmit" type="submit" class="sydsb-btn sydsb-btn-red" style="width:100%;margin-top:4px;">
                                <i class="bi bi-send-fill" aria-hidden="true"></i> Get a Free Website Quote
                            </button>
                            <div id="cbdSpokeQuoteMessage" class="sydsb-form-msg" role="status" aria-live="polite" hidden></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

<script>
(() => {
    // 1. Live Sydney Clock (AEST/AEDT)
    const clockEl = document.getElementById('sydsbLiveClock');
    if (clockEl && typeof Intl !== 'undefined' && Intl.DateTimeFormat) {
        const tick = () => {
            try {
                const t = new Intl.DateTimeFormat('en-AU', {
                    timeZone: 'Australia/Sydney',
                    hour: 'numeric',
                    minute: '2-digit',
                    hour12: true,
                    timeZoneName: 'short'
                }).format(new Date());
                clockEl.textContent = 'Sydney ' + t;
            } catch (e) {}
        };
        tick();
        setInterval(tick, 60000);
    }

    // 2. Interactive Small Business Website Preview Switcher
    const preview = document.querySelector('[data-sydsb-preview]');
    if (preview) {
        const states = {
            trades: {
                url: 'harbourplumbing.com.au',
                badge: 'WORDPRESS · LOCAL SERVICE',
                sub: 'Mobile-First · Easy Block Editor',
                title: 'Service Pages & Trust Signals',
                chips: ['Click-to-Call', 'Quote Form', 'Suburb SEO'],
                note: 'Clear service hierarchy, genuine Google reviews & fast mobile navigation.',
                zone: 'Sydney NSW',
                r1: 'Mobile + Desktop',
                r2: 'Call + Quote Form'
            },
            consultant: {
                url: 'northshoreadvisory.com.au',
                badge: 'CUSTOM UI · PROFESSIONAL',
                sub: 'Credibility-First · Fast Load',
                title: 'Practice Areas & Booking Flow',
                chips: ['Credentials', 'Intro Call CTA', 'Clean Schema'],
                note: 'Structured team profiles, service guides & direct consultation booking.',
                zone: 'CBD / North',
                r1: 'Bespoke Layout',
                r2: 'Booking + Email'
            },
            retail: {
                url: 'surryhillsstudio.com.au',
                badge: 'SHOPIFY · SMALL RETAIL',
                sub: 'Managed Hosting · AUD Checkout',
                title: 'Brand Story & Local Ordering',
                chips: ['AUD Checkout', 'Click & Collect', 'Mobile Shop'],
                note: 'Clean small-retail storefront with easy product updates & zero server upkeep.',
                zone: 'Metro + AU',
                r1: 'Shopify 2.0',
                r2: 'Pickup + Post'
            }
        };
        const tabs = preview.querySelectorAll('[data-sydsb-tab]');
        const setTab = (key) => {
            const s = states[key];
            if (!s) return;
            tabs.forEach((b) => {
                const on = b.getAttribute('data-sydsb-tab') === key;
                b.classList.toggle('is-active', on);
                b.setAttribute('aria-selected', on ? 'true' : 'false');
            });
            const q = (sel) => preview.querySelector(sel);
            q('[data-sydsb-url]').textContent = s.url;
            q('[data-sydsb-badge]').textContent = s.badge;
            q('[data-sydsb-sub]').textContent = s.sub;
            q('[data-sydsb-title]').textContent = s.title;
            q('[data-sydsb-note]').textContent = s.note;
            q('[data-sydsb-zone]').textContent = s.zone;
            q('[data-sydsb-r1]').textContent = s.r1;
            q('[data-sydsb-r2]').textContent = s.r2;
            const chipsBox = q('[data-sydsb-chips]');
            if (chipsBox) {
                chipsBox.innerHTML = s.chips.map((v, i) => '<span' + (i === 0 ? ' class="is-on"' : '') + '>' + v + '</span>').join('');
            }
        };
        tabs.forEach((b) => b.addEventListener('click', () => setTab(b.getAttribute('data-sydsb-tab'))));
    }

    // 3. Lead Form Submission (lead-submit.php)
    const form = document.getElementById('cbdSpokeQuoteForm');
    if (!form) return;
    const button = document.getElementById('cbdSpokeQuoteSubmit');
    const status = document.getElementById('cbdSpokeQuoteMessage');
    const originalButton = button.innerHTML;

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!form.reportValidity()) return;
        button.disabled = true;
        button.innerHTML = '<i class="bi bi-arrow-repeat animate-spin" aria-hidden="true"></i> Sending…';
        status.hidden = true;
        status.replaceChildren();

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'Accept': 'application/json' }
            });
            const data = await response.json();
            if (!response.ok || !data.success) throw new Error(data.error || 'Submission failed');

            status.className = 'sydsb-form-msg is-success';
            status.append(document.createTextNode('Thank you! Your Sydney small business website enquiry has been received. We will reply during Sydney local time (AEST/AEDT).'));
            if (data.whatsapp_url) {
                const link = document.createElement('a');
                link.href = data.whatsapp_url;
                link.target = '_blank';
                link.rel = 'noopener noreferrer';
                link.style.textDecoration = 'underline';
                link.textContent = ' Continue on WhatsApp';
                status.append(link);
            }
            status.hidden = false;
            form.reset();
        } catch (error) {
            status.className = 'sydsb-form-msg is-error';
            status.textContent = 'Your request could not be sent right now. Please try again or reach us directly on WhatsApp.';
            status.hidden = false;
        } finally {
            button.disabled = false;
            button.innerHTML = originalButton;
        }
    });
})();
</script>

<?php require __DIR__ . '/footer.php'; ?>
