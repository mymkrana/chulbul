<?php
declare(strict_types=1);

/**
 * Dedicated Kirkland Main City Landing Page (/city/kirkland) — Wave 1 Launch
 * Lake Washington Waterfront / Evergreen Pine + Marina Navy + USA Crimson Edition.
 * 100% isolated under .krk-* (assets/css/city-kirkland.css).
 * Primary Keyword: Web Design Kirkland (broad commercial hub intent).
 * Business Truthfulness: Headquartered in Gurugram, India; serves Kirkland remotely in Pacific Time (PST/PDT).
 * Zero fake Kirkland office, zero fake reviews/testimonials/clients, zero Kirkland geo.position coordinates.
 */

if (cbd_is_direct_script_request('city.php')) {
    cbd_redirect_path('/city/kirkland');
}

$base = cbd_base_path();
$esc  = static fn(mixed $v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');

// Crisp, complete, uncovered miniature U.S. National Flag SVG (19:10 proportion, unique clipPath IDs)
$usFlagIndex = 0;
$renderUsFlag = static function () use (&$usFlagIndex): string {
    $usFlagIndex++;
    $cid = 'usKirkClip' . $usFlagIndex;
    return '<svg class="krk-us-flag" viewBox="0 0 76 40" width="24" height="13" aria-hidden="true" focusable="false">'
        . '<clipPath id="' . $cid . '"><rect width="76" height="40" rx="2"/></clipPath>'
        . '<g clip-path="url(#' . $cid . ')">'
        . '<rect width="76" height="40" fill="#B22234"/>'
        . '<path d="M0 4.6h76M0 10.8h76M0 16.9h76M0 23.1h76M0 29.2h76M0 35.4h76" stroke="#FFFFFF" stroke-width="3.08"/>'
        . '<rect width="30.4" height="21.5" fill="#3C3B6E"/>'
        . '<g fill="#FFFFFF">'
        . '<circle cx="4.5" cy="3.5" r="1.05"/><circle cx="10.2" cy="3.5" r="1.05"/><circle cx="15.9" cy="3.5" r="1.05"/><circle cx="21.6" cy="3.5" r="1.05"/><circle cx="26.5" cy="3.5" r="1.05"/>'
        . '<circle cx="7.4" cy="7.1" r="1.05"/><circle cx="13.1" cy="7.1" r="1.05"/><circle cx="18.8" cy="7.1" r="1.05"/><circle cx="24.2" cy="7.1" r="1.05"/>'
        . '<circle cx="4.5" cy="10.7" r="1.05"/><circle cx="10.2" cy="10.7" r="1.05"/><circle cx="15.9" cy="10.7" r="1.05"/><circle cx="21.6" cy="10.7" r="1.05"/><circle cx="26.5" cy="10.7" r="1.05"/>'
        . '<circle cx="7.4" cy="14.3" r="1.05"/><circle cx="13.1" cy="14.3" r="1.05"/><circle cx="18.8" cy="14.3" r="1.05"/><circle cx="24.2" cy="14.3" r="1.05"/>'
        . '<circle cx="4.5" cy="17.9" r="1.05"/><circle cx="10.2" cy="17.9" r="1.05"/><circle cx="15.9" cy="17.9" r="1.05"/><circle cx="21.6" cy="17.9" r="1.05"/><circle cx="26.5" cy="17.9" r="1.05"/>'
        . '</g>'
        . '</g>'
        . '</svg>';
};

// Core SEO Metadata (Exact match to approved Kirkland Strategy Blueprint)
$canonicalUrl  = 'https://www.chulbuldesign.com/city/kirkland';
$pageTitle     = 'Web Design Kirkland | Custom Website Development from $799';
$metaDesc      = 'Looking for web design in Kirkland, WA? Chulbul Design builds custom, mobile-friendly business websites from $799 with clear USD pricing and Pacific Time calls.';
$shareImage    = 'https://www.chulbuldesign.com/assets/images/service-heroes/web-design-hero.webp';
$shareImageAlt = 'Custom web design and website development for Kirkland, WA businesses from $799 by Chulbul Design';

// 5 Core Kirkland Web Design & Development Services (Each links to its dedicated Kirkland service page)
$kirklandServices = [
    [
        'num'        => '01',
        'span'       => ' is-full',
        'featured'   => true,
        'icon'       => 'bi-code-slash',
        'title'      => 'Custom UI/UX Design & Full-Stack Web Development',
        'desc'       => 'Original Figma UI/UX design systems paired with clean full-stack engineering in PHP, Laravel, React, or Next.js—delivering responsive business websites, client portals, CRM/payment API integrations, fast Core Web Vitals, and 100% source code ownership.',
        'href'       => '/city/kirkland/custom-web-development',
        'link_label' => 'Kirkland Custom Web Development & UI/UX',
    ],
    [
        'num'        => '02',
        'span'       => ' is-wide',
        'featured'   => false,
        'icon'       => 'bi-shop-window',
        'title'      => 'Small Business Websites',
        'desc'       => 'Practical, editable service websites starting from $799 USD with clear contact forms, mobile click-to-call, and foundational on-page SEO.',
        'href'       => '/city/kirkland/small-business-web-design',
        'link_label' => 'Kirkland Small Business Web Design',
    ],
    [
        'num'        => '03',
        'span'       => ' is-wide',
        'featured'   => false,
        'icon'       => 'bi-wordpress',
        'title'      => 'WordPress Development',
        'desc'       => 'Lean custom Gutenberg themes, plugin governance, URL-safe migrations, and clean editor controls so your team updates content without layout bloat.',
        'href'       => '/city/kirkland/wordpress-developer',
        'link_label' => 'Kirkland WordPress Developer',
    ],
    [
        'num'        => '04',
        'span'       => ' is-wide',
        'featured'   => false,
        'icon'       => 'bi-bag-check',
        'title'      => 'Ecommerce Stores',
        'desc'       => 'Shopify, WooCommerce, and custom online stores built around clean product catalogs, mobile checkout, payment gateways, and shipping rules.',
        'href'       => '/city/kirkland/ecommerce-development',
        'link_label' => 'Kirkland Ecommerce Development',
    ],
    [
        'num'        => '05',
        'span'       => ' is-wide',
        'featured'   => false,
        'icon'       => 'bi-tools',
        'title'      => 'Contractor & Trade Websites',
        'desc'       => 'Service-led websites for residential remodeling, HVAC, plumbing, and roofing trades featuring real project galleries and fast mobile quote forms.',
        'href'       => '/city/kirkland/contractor-web-design',
        'link_label' => 'Kirkland Contractor Web Design',
    ],
];

// 6 Grounded, Verifiable Kirkland Commercial Districts & Eastside Context (ZERO fake office claims)
$kirklandDistricts = [
    [
        'tag'  => 'Waterfront & Core',
        'name' => 'Downtown Kirkland & Moss Bay',
        'desc' => 'Waterfront hospitality, boutique retail, salons, and advisory practices needing crisp mobile speed, clear hours, and effortless booking or contact flows.',
    ],
    [
        'tag'  => 'Medical & Retail Hub',
        'name' => 'Totem Lake & EvergreenHealth Corridor',
        'desc' => 'Clinics, dental offices, wellness studios, and multi-tenant retail centers focused on readable service pages, provider credentials, and mobile scheduling.',
    ],
    [
        'tag'  => 'Neighborhood Services',
        'name' => 'Juanita & Finn Hill',
        'desc' => 'Local family services, fitness studios, and residential trades needing clear service explanations and straightforward phone or quote-request journeys.',
    ],
    [
        'tag'  => 'B2B & Tech Offices',
        'name' => 'Houghton & Carillon Point',
        'desc' => 'Lakefront B2B consultancies, software firms, and financial practices requiring clean executive positioning, Figma UI consistency, and CRM lead routing.',
    ],
    [
        'tag'  => 'Residential & Remodeling',
        'name' => 'Rose Hill & Bridle Trails',
        'desc' => 'Custom home remodelers, landscapers, and trade contractors showcasing permissioned before-and-after project galleries and transparent estimate forms.',
    ],
    [
        'tag'  => 'Eastside Corridor',
        'name' => 'Neighboring Eastside & King County',
        'desc' => 'Many Kirkland companies serve clients across Bellevue, Redmond, Woodinville, Bothell, and Greater Seattle—supported cleanly through structured coverage pages.',
    ],
];

// 6 Key Kirkland Business Industries
$kirklandIndustries = [
    [
        'tag'  => 'Local Services',
        'name' => 'Professional & Advisory Firms',
        'desc' => 'CPA, legal, real estate, and consulting websites built for clear credibility, scannable practice areas, and consultation scheduling.',
    ],
    [
        'tag'  => 'Healthcare',
        'name' => 'Clinics, Dental & Wellness',
        'desc' => 'Mobile-first patient journeys highlighting accepted insurance info, practitioner bios, accessible contrast, and online booking links.',
    ],
    [
        'tag'  => 'Technology',
        'name' => 'Eastside Tech & B2B SaaS',
        'desc' => 'Fast product-marketing sites and custom web portals engineered with clean semantics, interactive demos, and HubSpot or Salesforce integration.',
    ],
    [
        'tag'  => 'Home Trades',
        'name' => 'Remodeling & Trade Contractors',
        'desc' => 'Dedicated trade service pages, WA license/insurance trust sections, project galleries, and click-to-call mobile headers.',
    ],
    [
        'tag'  => 'Hospitality',
        'name' => 'Waterfront Dining & Boutique Retail',
        'desc' => 'Fast-loading menus, reservations, seasonal promotions, and mobile maps designed for visitors browsing on the go.',
    ],
    [
        'tag'  => 'Online Retail',
        'name' => 'Specialty & D2C Ecommerce',
        'desc' => 'Custom Shopify or WooCommerce stores with clear product filtering, transparent shipping rules, and sandbox-tested checkout flows.',
    ],
];

// 3 Transparent USD Pricing Tiers (Consistent across Washington pages)
$kirklandTiers = [
    [
        'tier'    => 'Starter Website',
        'price'   => '$799',
        'popular' => false,
        'desc'    => 'Defined small business starter scope for Kirkland service companies launching a clean, mobile-friendly online presence.',
        'items'   => [
            'Up to 5 custom responsive pages',
            'Mobile-first layout & click-to-call CTA',
            'Tested inquiry / quote form setup',
            'Foundational on-page SEO & clean URLs',
            'GA4, SSL & launch checklist setup',
            '100% domain & code ownership + 1 mo support',
        ],
    ],
    [
        'tier'    => 'Growth Business Website',
        'price'   => '$1,499',
        'popular' => true,
        'desc'    => 'Built for established Kirkland firms, clinics, and B2B teams needing custom UI, editable CMS blocks, and deeper service architecture.',
        'items'   => [
            'Up to 15 bespoke responsive pages',
            'Original Figma UI/UX desktop & mobile design',
            'Editable WordPress Gutenberg or custom build',
            'Technical SEO, structured schema & 301 redirects',
            'CRM, booking calendar, or analytics event wiring',
            '100% ownership + 3 months post-launch support',
        ],
    ],
    [
        'tier'    => 'Custom & Ecommerce',
        'price'   => 'Written Quote',
        'popular' => false,
        'desc'    => 'Scoped in writing for Shopify/WooCommerce stores, multi-service portals, complex migrations, or custom Laravel/Next.js web apps.',
        'items'   => [
            'Shopify, WooCommerce, Laravel, or Next.js stack',
            'Product catalog, payment & shipping workflows',
            'ERP, Salesforce, HubSpot, or REST API integrations',
            'Full staging QA, speed & accessibility testing',
            'Milestone schedule & written acceptance checks',
            'Full repository & account handoff on completion',
        ],
    ],
];

// 5-Step Remote Pacific Time Process
$kirklandSteps = [
    ['num' => '01', 'title' => 'Discovery & Scope',  'desc' => 'Scheduled Pacific Time (PST/PDT) call to clarify your Kirkland audience, sitemap, and fixed USD milestone quote.'],
    ['num' => '02', 'title' => 'Figma UI/UX',        'desc' => 'Desktop and mobile Figma wireframes and visual designs reviewed asynchronously or on live Pacific Time walkthroughs.'],
    ['num' => '03', 'title' => 'Clean Development',  'desc' => 'Semantic HTML/CSS, lean WordPress Gutenberg, Shopify, or custom Laravel/Next.js build on a private staging link.'],
    ['num' => '04', 'title' => 'SEO & Device QA',    'desc' => 'Metadata, heading hierarchy, JSON-LD schema, form delivery, mobile tap targets, and Core Web Vitals checks.'],
    ['num' => '05', 'title' => 'Launch & Ownership', 'desc' => 'Smooth DNS cutover, SSL and Search Console verification, editor walkthrough, and 100% code and account ownership.'],
];

// 6 Real-Buyer FAQs — Exact 1:1 Source of Truth for Visible Accordion AND FAQPage JSON-LD
$kirklandFaqs = [
    [
        'q' => 'How much does web design cost in Kirkland, WA?',
        'a' => 'Our fixed-scope Kirkland web design packages start at $799 USD for a defined 5-page Starter website (responsive layout, tested inquiry form, foundational on-page SEO, GA4, SSL setup, and 1 month of support) and $1,499 USD for a Growth website (up to 15 pages, custom Figma UI design, editable CMS setup, technical SEO, and 3 months of support). Full ecommerce stores, complex migrations, and custom web applications are quoted in writing after reviewing your requirements. Third-party domains, hosting, and paid software licenses remain under your own accounts.',
    ],
    [
        'q' => 'Do you have an office in Kirkland, or do you work remotely?',
        'a' => 'Chulbul Design is headquartered in Gurugram, India and serves Kirkland, WA businesses remotely. We do not operate a physical office or local staff in Kirkland, Bellevue, or Seattle. Instead, we schedule discovery calls, design walkthroughs, and staging reviews during Pacific Time (PST/PDT) via Zoom, Google Meet, email, or WhatsApp—keeping communication direct and project pricing transparent through fixed written milestones.',
    ],
    [
        'q' => 'How long does it take to design and launch a Kirkland business website?',
        'a' => 'Most 5-page Starter and up-to-15-page Growth websites launch in 2 to 4 weeks once project scope, copy, and feedback milestones are confirmed. Larger ecommerce builds, multi-integration systems, or custom web applications follow a written milestone timeline agreed before work begins.',
    ],
    [
        'q' => 'Will my Kirkland business own 100% of the domain, website code, and design files?',
        'a' => 'Yes. Once final milestone payment is completed, you own your domain, brand assets, copy, and editable Figma design files outright—with zero proprietary CMS lock-in. On WordPress and custom PHP, Laravel, or Next.js builds, you receive full ownership of the source code, database, and hosting logins; on Shopify, you own your store account, domain, and custom theme code.',
    ],
    [
        'q' => 'Can you redesign our existing Kirkland website without losing Google rankings?',
        'a' => 'Before redesigning an existing website, we inventory live URLs, page titles, metadata, and high-value content, then map and test 1-to-1 301 redirects for every URL that changes. While no ethical agency can guarantee exact search rankings, careful redirect mapping, clean heading hierarchy, and mobile performance QA protect organic continuity.',
    ],
    [
        'q' => 'Do you build specialized WordPress, ecommerce, or contractor websites for Kirkland businesses?',
        'a' => 'Yes. Alongside broad custom website design and development for Kirkland businesses, we engineer custom WordPress Gutenberg sites, Shopify and WooCommerce stores, small business service websites, and trade contractor websites with project galleries and mobile quote forms—scoped honestly around your exact platform and lead workflow.',
    ],
];

// 5-Schema JSON-LD Graph (Gurugram Organization HQ + Kirkland Service areaServed + Breadcrumb + FAQPage + WebPage via header.php)
$jf = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;

$serviceSchema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'Service',
    '@id'         => $canonicalUrl . '#service',
    'name'        => 'Web Design Kirkland',
    'serviceType' => 'Custom Website Design and Web Development',
    'url'         => $canonicalUrl,
    'description' => $metaDesc,
    'areaServed'  => [
        '@type'            => 'City',
        'name'             => 'Kirkland',
        'containedInPlace' => [
            '@type' => 'AdministrativeArea',
            'name'  => 'Washington',
        ],
    ],
    'provider' => [
        '@type'     => 'Organization',
        '@id'       => 'https://www.chulbuldesign.com/#organization',
        'name'      => 'Chulbul Design',
        'url'       => 'https://www.chulbuldesign.com/',
        'telephone' => '+919990548795',
        'email'     => 'info@chulbuldesign.com',
        'address'   => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => 'Sector 15, Flat No. 1277',
            'addressLocality' => 'Gurugram',
            'addressRegion'   => 'Haryana',
            'postalCode'      => '122001',
            'addressCountry'  => 'IN',
        ],
    ],
    'availableChannel' => [
        '@type'             => 'ServiceChannel',
        'serviceUrl'        => $canonicalUrl,
        'availableLanguage' => 'English',
    ],
    'hasOfferCatalog' => [
        '@type'           => 'OfferCatalog',
        'name'            => 'Kirkland Web Design & Development Services',
        'itemListElement' => [
            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Custom Website Design & UI/UX']],
            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Custom Web Development']],
            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Small Business Web Design']],
            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'WordPress Development']],
            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Ecommerce Store Development']],
            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Contractor & Trade Web Design']],
        ],
    ],
];

$breadcrumbSchema = [
    '@context'        => 'https://schema.org',
    '@type'           => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://www.chulbuldesign.com/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Cities We Serve', 'item' => 'https://www.chulbuldesign.com/cities'],
        ['@type' => 'ListItem', 'position' => 3, 'name' => 'Kirkland Web Design', 'item' => $canonicalUrl],
    ],
];

$faqSchema = [
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(
        static fn(array $f): array => [
            '@type'          => 'Question',
            'name'           => $f['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
        ],
        $kirklandFaqs
    ),
];

// Header configuration (single charset, ZERO misleading Kirkland office geo coordinates, GEO/AEO WebPage schema)
$cbd_page_has_charset = true;
$_geo_meta = null;
$page_robots = 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1';
$page_styles = ['/assets/css/city-kirkland.css'];
$cbd_geo_page = [
    'url'        => $canonicalUrl,
    'name'       => $pageTitle,
    'description'=> $metaDesc,
    'inLanguage' => 'en-US',
    'about'      => [
        'Web Design Kirkland',
        'Kirkland Web Design',
        'Website Design Kirkland',
        'Web Development Kirkland',
        'Custom Web Development Kirkland',
    ],
    'speakable'  => ['h1', '.cbd-ai-summary', '#faq'],
];
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="utf-8">
    <title><?= $esc($pageTitle) ?></title>
    <meta name="description" content="<?= $esc($metaDesc) ?>">
    <link rel="canonical" href="<?= $esc($canonicalUrl) ?>">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_US">
    <meta property="og:title" content="<?= $esc($pageTitle) ?>">
    <meta property="og:description" content="<?= $esc($metaDesc) ?>">
    <meta property="og:url" content="<?= $esc($canonicalUrl) ?>">
    <meta property="og:image" content="<?= $esc($shareImage) ?>">
    <meta property="og:image:alt" content="<?= $esc($shareImageAlt) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= $esc($pageTitle) ?>">
    <meta name="twitter:description" content="<?= $esc($metaDesc) ?>">
    <meta name="twitter:image" content="<?= $esc($shareImage) ?>">
    <meta name="twitter:image:alt" content="<?= $esc($shareImageAlt) ?>">

    <script type="application/ld+json"><?= json_encode($serviceSchema, $jf) ?></script>
    <script type="application/ld+json"><?= json_encode($breadcrumbSchema, $jf) ?></script>
    <script type="application/ld+json"><?= json_encode($faqSchema, $jf) ?></script>
<?php require __DIR__ . '/header.php'; ?>

<div class="krk-page">

    <!-- 1. KIRKLAND LAKE WASHINGTON WATERFRONT HERO + QUOTE FORM -->
    <section class="krk-hero" aria-labelledby="krk-h1">
        <div class="krk-glow-1" aria-hidden="true"></div>
        <div class="krk-glow-2" aria-hidden="true"></div>
        <div class="krk-grid-bg" aria-hidden="true"></div>

        <!-- Subtle Lake Washington Waterfront, Marina & Cascade Ridge Silhouette -->
        <svg class="krk-waterfront-bg" viewBox="0 0 1440 220" preserveAspectRatio="xMidYMax slice" aria-hidden="true" focusable="false">
            <path d="M0 220 L0 162 Q170 116 350 150 Q560 88 760 142 Q980 104 1210 148 Q1340 124 1440 148 L1440 220 Z" fill="rgba(45,212,191,0.08)"/>
            <path d="M0 186 C260 168 510 208 780 186 C1030 166 1240 202 1440 182 L1440 220 L0 220 Z" fill="rgba(13,110,91,0.2)"/>
        </svg>

        <div class="krk-wrap">
            <nav class="krk-crumb" aria-label="Breadcrumb">
                <a href="<?= $base ?>/">Home</a>
                <span aria-hidden="true">/</span>
                <a href="<?= $base ?>/cities">Cities We Serve</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Kirkland Web Design</span>
            </nav>

            <div class="krk-hero-split">
                <div>
                    <span class="krk-live-pill">
                        <?= $renderUsFlag() ?>
                        <span>Kirkland, WA · Remote PST Delivery</span>
                        <span aria-hidden="true">·</span>
                        <span class="krk-tz-clock" id="krkLiveClock">Kirkland PT</span>
                    </span>

                    <h1 id="krk-h1" class="krk-h1">
                        Web Design Kirkland – <span class="krk-h1-grad">Custom Websites &amp; Web Development from $799</span>
                    </h1>

                    <p class="krk-hero-lead">
                        Work with a remote <strong>web design and custom web development team serving Kirkland, WA</strong> businesses. Headquartered in Gurugram, India, Chulbul Design builds fast, mobile-first business websites, WordPress platforms, and custom web apps with transparent USD packages starting at <strong>$799</strong> and scheduled Pacific Time (PST/PDT) reviews.
                    </p>

                    <div class="krk-hero-actions">
                        <a class="krk-btn krk-btn-primary" href="#project-enquiry">Get Your Free Kirkland Quote <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                        <a class="krk-btn krk-btn-ghost" href="#pricing">Compare USD Packages</a>
                    </div>

                    <ul class="krk-trust-row" aria-label="Kirkland delivery highlights">
                        <li><i class="bi bi-tag" aria-hidden="true"></i> Starter websites from $799 USD</li>
                        <li><i class="bi bi-clock" aria-hidden="true"></i> Scheduled Pacific Time calls</li>
                        <li><i class="bi bi-key" aria-hidden="true"></i> 100% code &amp; domain ownership</li>
                        <li><i class="bi bi-geo-alt" aria-hidden="true"></i> Remote team from Gurugram, India</li>
                    </ul>
                </div>

                <!-- Right: Flagship Gradient-Rimmed Kirkland Project Quote Card (Matches Seattle Hero Form) -->
                <aside id="project-enquiry" class="krk-form-shell" aria-labelledby="krk-form-title">
                    <div class="krk-form-card">
                        <div class="krk-form-head">
                            <span class="krk-form-badge"><?= $renderUsFlag() ?> Free Written USD Proposal</span>
                            <h2 id="krk-form-title">Start Your Kirkland Website Project</h2>
                            <p class="krk-form-sub">Share your goals — we reply during Pacific Time with honest platform advice and a fixed USD quote.</p>
                        </div>

                        <form id="cbdSpokeQuoteForm" class="krk-form" action="<?= $base ?>/lead-submit.php" method="post">
                            <input type="text" name="_hp" value="" tabindex="-1" autocomplete="off" class="krk-hp" aria-hidden="true">
                            <input type="hidden" name="source" value="city-kirkland-hub">
                            <input type="hidden" name="city" value="Kirkland">
                            <input type="hidden" name="page_url" value="<?= $esc($canonicalUrl) ?>">
                            <input type="hidden" name="form_version" value="city-service-v3">

                            <div class="krk-form-row">
                                <div class="krk-field">
                                    <label for="krkName">Your Name *</label>
                                    <input id="krkName" class="krk-input" type="text" name="name" autocomplete="name" maxlength="120" required>
                                </div>
                                <div class="krk-field">
                                    <label for="krkBiz">Business Name</label>
                                    <input id="krkBiz" class="krk-input" type="text" name="business" autocomplete="organization" maxlength="160">
                                </div>
                            </div>

                            <div class="krk-form-row">
                                <div class="krk-field">
                                    <label for="krkPhone">Phone / WhatsApp (+1)</label>
                                    <input id="krkPhone" class="krk-input" type="tel" name="phone" autocomplete="tel" maxlength="24" placeholder="+1 425 555 0140" aria-describedby="krk-contact-help">
                                </div>
                                <div class="krk-field">
                                    <label for="krkEmail">Work Email</label>
                                    <input id="krkEmail" class="krk-input" type="email" name="email" autocomplete="email" maxlength="190" aria-describedby="krk-contact-help">
                                </div>
                            </div>
                            <p id="krk-contact-help" class="krk-form-help">Enter at least one contact method: email or phone.</p>

                            <div class="krk-field">
                                <label for="krkServiceSelect">What are you looking to build?</label>
                                <select id="krkServiceSelect" class="krk-input" name="service">
                                    <option value="Kirkland Web Design">Starter Business Website ($799 · up to 5 pages)</option>
                                    <option value="Kirkland Growth Website ($1,499)">Growth Website + WordPress CMS ($1,499 · up to 15 pages)</option>
                                    <option value="Kirkland Custom Web Development & UI/UX">Custom UI/UX &amp; Web Development (Laravel, React, Next.js)</option>
                                    <option value="Kirkland WordPress Development">WordPress Developer &amp; Custom Gutenberg Theme</option>
                                    <option value="Kirkland Ecommerce Development">Ecommerce Store (Shopify or WooCommerce)</option>
                                    <option value="Kirkland Contractor Web Design">Contractor &amp; Home Services Website</option>
                                </select>
                            </div>

                            <div class="krk-field">
                                <label for="krkMsg">Project details &amp; current URL (optional)</label>
                                <textarea id="krkMsg" class="krk-input" name="message" rows="2" maxlength="1000" placeholder="e.g. Kirkland business or clinic, ~8 pages, redesign or new launch, target timeframe"></textarea>
                            </div>

                            <button id="cbdSpokeQuoteSubmit" class="krk-btn krk-btn-primary" type="submit" style="width:100%">
                                <i class="bi bi-send-fill" aria-hidden="true"></i> Request Free Kirkland Quote
                            </button>
                            <div id="cbdSpokeQuoteMessage" class="krk-form-status" role="status" aria-live="polite" hidden></div>
                        </form>

                        <a class="krk-wa-link" href="https://wa.me/919990548795?text=<?= rawurlencode('Hi Chulbul Design, I would like to discuss a Kirkland web design project.') ?>" target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-whatsapp" aria-hidden="true"></i> Prefer WhatsApp? Discuss your Kirkland website
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <!-- 2. INTRO + QUICK FACTS AI SUMMARY BOX (GEO/AEO) -->
    <section class="krk-sec" id="overview">
        <div class="krk-wrap">
            <div class="krk-intro-grid">
                <div class="krk-intro-copy">
                    <span class="krk-eyebrow">Kirkland Web Design Strategy</span>
                    <h2 class="krk-h2">Custom Website Design &amp; Development for <span class="krk-h2-accent">Kirkland Businesses</span></h2>
                    <p style="margin-top:16px">
                        Business owners looking for <strong>web design in Kirkland, WA</strong> need clear project scope, dependable mobile usability, and full ownership of their website without open-ended hourly billing or proprietary platform lock-in. Our <strong>website design Kirkland</strong> and <strong>custom web development Kirkland</strong> services combine original Figma layouts, clean responsive code, and fixed-scope USD milestones.
                    </p>
                    <p>
                        Every build starts with your buyer's questions—structuring clear service pages, fast mobile Core Web Vitals, accessible WCAG contrast, and reliable inquiry capture without promising guaranteed rankings or fabricated lead numbers. Chulbul Design is headquartered in Gurugram, India and serves Kirkland clients remotely through scheduled Pacific Time (PST/PDT) meetings, written milestones, and 100% ownership of your domain, code, and design files.
                    </p>
                </div>

                <aside class="cbd-ai-summary krk-ai-card" aria-label="Quick facts about Kirkland web design">
                    <h2>Quick Facts: Web Design in Kirkland, WA</h2>
                    <p>Chulbul Design provides custom website design and web development for Kirkland, Washington businesses—delivered remotely from Gurugram, India with Pacific Time collaboration and transparent USD pricing.</p>
                    <div class="krk-facts-grid">
                        <div class="krk-fact-cell"><span>Starter Pricing</span><strong>From $799 USD (5 pages)</strong></div>
                        <div class="krk-fact-cell"><span>Growth Package</span><strong>$1,499 USD (up to 15 pages)</strong></div>
                        <div class="krk-fact-cell"><span>Headquarters</span><strong>Gurugram, India (Remote)</strong></div>
                        <div class="krk-fact-cell"><span>Client Meetings</span><strong>Pacific Time (PST / PDT)</strong></div>
                        <div class="krk-fact-cell"><span>Core Platforms</span><strong>Custom, WordPress, Shopify</strong></div>
                        <div class="krk-fact-cell"><span>Ownership</span><strong>100% Code, Domain &amp; Files</strong></div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <!-- 3. SIX CORE SERVICES BENTO -->
    <section class="krk-sec krk-sec-mist" id="services">
        <div class="krk-wrap">
            <div class="krk-sec-head">
                <span class="krk-eyebrow">Services Overview</span>
                <h2 class="krk-h2">Core Web Design &amp; Development Services in <span class="krk-h2-accent">Kirkland</span></h2>
                <p class="krk-sub">Explore our broad Kirkland website design and development capabilities below—each scoped cleanly around your platform, content, and conversion goals.</p>
            </div>

            <div class="krk-bento">
                <?php foreach ($kirklandServices as $svc): ?>
                <article class="krk-bento-card<?= $esc($svc['span']) ?><?= $svc['featured'] ? ' is-featured' : '' ?>">
                    <div class="krk-bento-top">
                        <span class="krk-bento-ic"><i class="bi <?= $esc($svc['icon']) ?>" aria-hidden="true"></i></span>
                        <span class="krk-bento-num"><?= $esc($svc['num']) ?></span>
                    </div>
                    <h3><?= $esc($svc['title']) ?></h3>
                    <p><?= $esc($svc['desc']) ?></p>
                    <a class="krk-card-link" href="<?= $base . $esc($svc['href']) ?>">
                        <?= $esc($svc['link_label']) ?> <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 4. KIRKLAND COMMERCIAL DISTRICTS & TRUTHFUL REMOTE COVERAGE -->
    <section class="krk-sec" id="areas">
        <div class="krk-wrap">
            <div class="krk-sec-head">
                <span class="krk-eyebrow">Local Context · Remote Delivery</span>
                <h2 class="krk-h2">Serving Kirkland Commercial Districts &amp; <span class="krk-h2-accent">Eastside Remotely</span></h2>
                <p class="krk-sub">Kirkland's economy blends Lake Washington waterfront hospitality, Totem Lake healthcare and retail, Carillon Point offices, and residential home services. We structure sites around how your actual customers search and buy.</p>
            </div>

            <div class="krk-grid-3">
                <?php foreach ($kirklandDistricts as $area): ?>
                <article class="krk-card">
                    <span class="krk-tag"><?= $esc($area['tag']) ?></span>
                    <h3><?= $esc($area['name']) ?></h3>
                    <p><?= $esc($area['desc']) ?></p>
                </article>
                <?php endforeach; ?>
            </div>

            <div class="krk-remote-note">
                <strong>Transparent Remote Model:</strong> Chulbul Design is headquartered in Gurugram, India and does not maintain a physical office, local street address, or on-site staff in Kirkland, WA. All discovery calls, Figma design reviews, and launch walkthroughs are scheduled in Pacific Time (PST/PDT), with written milestones and direct access to your designer and developer.
            </div>
        </div>
    </section>

    <!-- 5. INDUSTRIES SERVED -->
    <section class="krk-sec krk-sec-mist" id="industries">
        <div class="krk-wrap">
            <div class="krk-sec-head">
                <span class="krk-eyebrow">Industry Fit</span>
                <h2 class="krk-h2">Industries We Build Websites For Across <span class="krk-h2-accent">Kirkland</span></h2>
                <p class="krk-sub">Practical information architecture and mobile conversion workflows matched to how Eastside buyers compare providers.</p>
            </div>

            <div class="krk-grid-3">
                <?php foreach ($kirklandIndustries as $ind): ?>
                <article class="krk-card">
                    <span class="krk-tag"><?= $esc($ind['tag']) ?></span>
                    <h3><?= $esc($ind['name']) ?></h3>
                    <p><?= $esc($ind['desc']) ?></p>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 6. TRANSPARENT USD PRICING -->
    <section class="krk-sec" id="pricing">
        <div class="krk-wrap">
            <div class="krk-sec-head">
                <span class="krk-eyebrow">Transparent USD Pricing</span>
                <h2 class="krk-h2">Clear Website Pricing for <span class="krk-h2-accent">Kirkland Businesses</span></h2>
                <p class="krk-sub">Fixed-scope USD milestones confirmed in writing before coding starts—no surprise hourly overruns and zero proprietary CMS lock-in.</p>
            </div>

            <div class="krk-price-grid">
                <?php foreach ($kirklandTiers as $tier): ?>
                <article class="krk-price-card<?= $tier['popular'] ? ' is-popular' : '' ?>">
                    <span class="krk-price-tier"><?= $esc($tier['tier']) ?></span>
                    <div class="krk-price-val"><?= $esc($tier['price']) ?></div>
                    <p class="krk-price-desc"><?= $esc($tier['desc']) ?></p>
                    <ul class="krk-price-list">
                        <?php foreach ($tier['items'] as $item): ?>
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> <span><?= $esc($item) ?></span></li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="krk-btn <?= $tier['popular'] ? 'krk-btn-primary' : 'krk-price-btn-outline' ?>" href="#project-enquiry" style="width:100%">
                        Request Written Scope
                    </a>
                </article>
                <?php endforeach; ?>
            </div>

            <div class="krk-remote-note" style="background:var(--krk-mist)">
                <strong>Pricing Clarity:</strong> The $799 Starter tier applies strictly to a defined 5-page business website scope. Full transactional ecommerce stores, complex content migrations, and custom web apps are scoped in writing. Third-party domains, web hosting, and paid plugins remain billed directly under your own accounts so you retain full ownership.
            </div>
        </div>
    </section>

    <!-- 7. 5-STEP REMOTE PACIFIC TIME PROCESS -->
    <section class="krk-sec krk-sec-dark" id="process">
        <div class="krk-wrap">
            <div class="krk-sec-head">
                <span class="krk-eyebrow">How We Work Remotely</span>
                <h2 class="krk-h2">Our 5-Step Pacific Time <span class="krk-h2-accent">Web Design Process</span></h2>
                <p class="krk-sub">Structured reviews, staging links, and documented acceptance checks keep remote delivery clear from kickoff to launch.</p>
            </div>

            <ol class="krk-steps">
                <?php foreach ($kirklandSteps as $step): ?>
                <li>
                    <span class="krk-step-num"><?= $esc($step['num']) ?></span>
                    <h3><?= $esc($step['title']) ?></h3>
                    <p><?= $esc($step['desc']) ?></p>
                </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>

    <!-- 8. VERIFIED CROSS-MARKET PORTFOLIO SHOWCASE (NO CLAIMED KIRKLAND CLIENTS) -->
    <?php
    require_once __DIR__ . '/portfolio-showcase.php';
    cbd_render_portfolio_showcase([
        'id'           => 'portfolio',
        'eyebrow'      => 'Selected Cross-Market Delivery Portfolio',
        'title'        => 'Work Worth Showing Off',
        'subtitle'     => 'Inspect live desktop and mobile client builds delivered across B2B websites, SaaS platforms, and ecommerce (cross-market examples, not claimed Kirkland client case studies) showing our engineering quality.',
        'start_slug'   => 'ssf-global',
        'hide_metrics' => true,
    ]);
    ?>

    <!-- 9. REGIONAL & PLANNING RESOURCES -->
    <section class="krk-sec krk-sec-mist" id="resources">
        <div class="krk-wrap">
            <div class="krk-sec-head">
                <span class="krk-eyebrow">Planning Resources</span>
                <h2 class="krk-h2">Washington Web Design &amp; <span class="krk-h2-accent">Planning Guides</span></h2>
                <p class="krk-sub">Compare regional service options, platform capabilities, and practical planning checklists before requesting a proposal.</p>
            </div>

            <div class="krk-res-grid">
                <a class="krk-res-card" href="<?= $base ?>/city/kirkland/small-business-web-design">
                    <span class="krk-tag">Kirkland Service</span>
                    <h3>Small Business Web Design Kirkland</h3>
                    <p>Mobile-friendly service pages, inquiry forms, editable content, and foundational on-page SEO starting at $799 USD.</p>
                    <span class="krk-res-cta">Explore Small Business Web Design →</span>
                </a>
                <a class="krk-res-card" href="<?= $base ?>/city/kirkland/wordpress-developer">
                    <span class="krk-tag">Kirkland Service</span>
                    <h3>WordPress Developer Kirkland</h3>
                    <p>Custom Gutenberg themes, disciplined plugin governance, URL-safe migrations, and documented security maintenance.</p>
                    <span class="krk-res-cta">Explore WordPress Development →</span>
                </a>
                <a class="krk-res-card" href="<?= $base ?>/city/kirkland/ecommerce-development">
                    <span class="krk-tag">Kirkland Service</span>
                    <h3>Ecommerce Web Design Kirkland</h3>
                    <p>Shopify, WooCommerce, and custom stores with clean product catalogs, payment gateways, shipping, and migrations.</p>
                    <span class="krk-res-cta">Explore Ecommerce Development →</span>
                </a>
                <a class="krk-res-card" href="<?= $base ?>/city/kirkland/contractor-web-design">
                    <span class="krk-tag">Kirkland Service</span>
                    <h3>Contractor Web Design Kirkland</h3>
                    <p>Dedicated HVAC, plumbing, roofing, and remodeling service pages, project galleries, WA license proof, and mobile quote forms.</p>
                    <span class="krk-res-cta">Explore Contractor Web Design →</span>
                </a>
                <a class="krk-res-card" href="<?= $base ?>/city/kirkland/custom-web-development">
                    <span class="krk-tag">Kirkland Service</span>
                    <h3>Custom Web Development &amp; UI/UX Kirkland</h3>
                    <p>Original Figma UI/UX systems paired with custom PHP, Laravel, React, Next.js, portals, and CRM/API integrations.</p>
                    <span class="krk-res-cta">Explore Custom Development →</span>
                </a>
                <a class="krk-res-card" href="<?= $base ?>/city/seattle">
                    <span class="krk-tag">Washington Hub</span>
                    <h3>Web Design Seattle &amp; Greater King County</h3>
                    <p>Explore our Seattle web design hub along with dedicated WordPress, small business, ecommerce, contractor, and UI/UX pages.</p>
                    <span class="krk-res-cta">Explore Seattle Web Design →</span>
                </a>
            </div>

            <div class="krk-cities-strip" aria-label="Other United States cities we serve remotely">
                <?php foreach (['Seattle' => 'seattle', 'San Francisco' => 'san-francisco', 'Chicago' => 'chicago', 'New York' => 'new-york', 'Dallas' => 'dallas', 'Boston' => 'boston', 'Miami' => 'miami', 'Atlanta' => 'atlanta'] as $usName => $usSlug): ?>
                <a class="krk-city-pill" href="<?= $base ?>/city/<?= $esc($usSlug) ?>"><?= $esc($usName) ?> Web Design</a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 10. KIRKLAND FAQs (1:1 MATCH WITH FAQPage JSON-LD) -->
    <section class="krk-sec" id="faq">
        <div class="krk-wrap">
            <div class="krk-sec-head">
                <span class="krk-eyebrow">Questions Before Scope</span>
                <h2 class="krk-h2">Kirkland Web Design <span class="krk-h2-accent">Frequently Asked Questions</span></h2>
            </div>

            <div class="krk-faq-list">
                <?php foreach ($kirklandFaqs as $faq): ?>
                <details>
                    <summary><?= $esc($faq['q']) ?><i class="bi bi-plus-lg" aria-hidden="true"></i></summary>
                    <p><?= $esc($faq['a']) ?></p>
                </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 11. BOTTOM CONVERSION CTA -->
    <section class="krk-cta-band" id="project-discussion">
        <div class="krk-wrap">
            <div class="krk-cta-grid">
                <div>
                    <span class="krk-eyebrow">Start Your Kirkland Website</span>
                    <h2 class="krk-h2" style="color:#fff">Get a Clear USD Quote for Your <span class="krk-h2-accent">Kirkland Website</span></h2>
                    <p class="krk-sub" style="color:rgba(235,248,248,.9)">Share your current website, business goals, and required features. Our Gurugram team will reply with a practical platform recommendation and written fixed-scope USD quote.</p>
                </div>

                <div class="krk-cta-box">
                    <h3>Discuss your project scope</h3>
                    <p>Starter websites from $799 USD · Growth websites from $1,499 USD · Scheduled Pacific Time calls · 100% client ownership.</p>
                    <a class="krk-btn krk-btn-primary" href="#project-enquiry" style="width:100%">Get My Kirkland Quote</a>
                    <a class="krk-cta-link" href="mailto:info@chulbuldesign.com">Email info@chulbuldesign.com</a>
                    <a class="krk-cta-link" href="tel:+919990548795">Call +91 9990 548 795</a>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
(() => {
    // Live Kirkland Pacific Time indicator
    const clock = document.getElementById('krkLiveClock');
    if (clock && typeof Intl !== 'undefined' && Intl.DateTimeFormat) {
        const updateClock = () => {
            try {
                const now = new Intl.DateTimeFormat('en-US', {
                    timeZone: 'America/Los_Angeles',
                    hour: 'numeric',
                    minute: '2-digit',
                    timeZoneName: 'short'
                }).format(new Date());
                clock.textContent = now;
            } catch (e) {}
        };
        updateClock();
        setInterval(updateClock, 60000);
    }

    // Verified /lead-submit.php handler (city-service-v3 flexible email-or-phone validation)
    const form = document.getElementById('cbdSpokeQuoteForm');
    if (!form) return;
    const button = document.getElementById('cbdSpokeQuoteSubmit');
    const status = document.getElementById('cbdSpokeQuoteMessage');
    const originalButton = button.innerHTML;

    ['email', 'phone'].forEach(name => {
        if (form.elements[name]) {
            form.elements[name].addEventListener('input', () => form.elements.email.setCustomValidity(''));
        }
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        form.elements.email.setCustomValidity(
            form.elements.email.value.trim() || form.elements.phone.value.trim()
                ? ''
                : 'Please enter an email address or phone number.'
        );
        if (!form.reportValidity()) return;

        button.disabled = true;
        button.innerHTML = '<i class="bi bi-arrow-repeat" aria-hidden="true"></i> Sending…';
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

            status.className = 'krk-form-status is-success';
            status.append(document.createTextNode('Thank you. Your Kirkland website inquiry has been received.'));
            if (data.whatsapp_url) {
                const link = document.createElement('a');
                link.href = data.whatsapp_url;
                link.target = '_blank';
                link.rel = 'noopener noreferrer';
                link.textContent = ' Continue on WhatsApp';
                status.append(link);
            }
            status.hidden = false;
            form.reset();
        } catch (error) {
            status.className = 'krk-form-status is-error';
            status.textContent = !(error instanceof SyntaxError) && !(error instanceof TypeError) && error.message && error.message !== 'Submission failed'
                ? error.message
                : 'Your request could not be sent. Please try again or use the WhatsApp link below.';
            status.hidden = false;
        } finally {
            button.disabled = false;
            button.innerHTML = originalButton;
        }
    });
})();
</script>

<?php require __DIR__ . '/footer.php'; ?>
