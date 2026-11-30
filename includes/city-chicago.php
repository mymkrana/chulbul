<?php
declare(strict_types=1);

/**
 * Dedicated Chicago Main City Landing Page (/city/chicago) — Chicago Flag & Lakefront Edition
 * 100% isolated under .chi-* (assets/css/city-chicago.css).
 * Scope: /city/chicago ONLY — does NOT modify the 4 existing Chicago sub-pages.
 * Primary Keyword: Website Design Chicago (broad main-page intent; links cleanly to 4 existing sub-pages).
 * Business Truthfulness: Headquartered in Gurugram, India; serves Chicago remotely in Central Time (CST/CDT).
 * Zero unsupported stats, zero fake local office/address/reviews/clients, zero 24/7 or ADA/ISO/PageSpeed guarantees.
 */

if (cbd_is_direct_script_request('city.php')) {
    cbd_redirect_path('/city/chicago');
}

$base = cbd_base_path();
$esc  = static fn(mixed $v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');

// Crisp uncovered miniature U.S. National Flag SVG (19:10 proportion, unique clipPath IDs)
$usFlagIndex = 0;
$renderUsFlag = static function () use (&$usFlagIndex): string {
    $usFlagIndex++;
    $cid = 'usChiClip' . $usFlagIndex;
    return '<svg class="chi-us-flag" viewBox="0 0 76 40" width="24" height="13" aria-hidden="true" focusable="false">'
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

// Chicago 6-Pointed Municipal Flag Star SVG
$renderChiStar = static fn(): string =>
    '<svg class="chi-star-svg" viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" focusable="false">'
    . '<polygon points="12,1 14.8,7.2 21.5,6.5 16.8,12 21.5,17.5 14.8,16.8 12,23 9.2,16.8 2.5,17.5 7.2,12 2.5,6.5 9.2,7.2" fill="#E4002B"/>'
    . '</svg>';

// SEO Metadata — Exact broad Website Design Chicago ownership
$canonicalUrl  = 'https://www.chulbuldesign.com/city/chicago';
$pageTitle     = 'Website Design Chicago | Custom Web Design & Development';
$metaDesc      = 'Looking for website design in Chicago? Chulbul Design builds custom, responsive, SEO-friendly websites from $799. Explore our services and request a quote.';
$shareImage    = 'https://www.chulbuldesign.com/assets/images/service-heroes/web-design-hero.webp';
$shareImageAlt = 'Custom website design and web development services for Chicago, IL businesses by Chulbul Design';

// 6 Core Website Design & Development Service Cards (Links cleanly to all 6 dedicated Chicago sub-pages)
$chicagoServices = [
    [
        'num'        => '01',
        'third'      => false,
        'featured'   => true,
        'icon'       => 'bi-palette2',
        'title'      => 'Custom Website Design & UI/UX',
        'desc'       => 'Original Figma layouts, clear visual hierarchy, and mobile-first grids tailored around your brand and buyer journey—never generic recycled templates.',
        'href'       => '/city/chicago/ui-ux-design',
        'link_label' => 'Explore UI/UX Design',
    ],
    [
        'num'        => '02',
        'third'      => false,
        'featured'   => false,
        'icon'       => 'bi-code-slash',
        'title'      => 'Custom Website Development',
        'desc'       => 'Clean front-end and back-end engineering in PHP, Laravel, React, or Next.js with reliable inquiry forms, CRM webhooks, and maintainable architecture.',
        'href'       => '/city/chicago/custom-web-development',
        'link_label' => 'Explore Custom Development',
    ],
    [
        'num'        => '03',
        'third'      => true,
        'featured'   => false,
        'icon'       => 'bi-shop-window',
        'title'      => 'Small Business Websites',
        'desc'       => 'Practical, mobile-friendly service websites built for local service businesses focused on clear service pages and qualified inquiries.',
        'href'       => '/city/chicago/small-business-web-design',
        'link_label' => 'Small Business Web Design',
    ],
    [
        'num'        => '04',
        'third'      => true,
        'featured'   => false,
        'icon'       => 'bi-wordpress',
        'title'      => 'WordPress Development',
        'desc'       => 'Lightweight Gutenberg block themes, clean plugin governance, and URL-safe migrations for teams that publish content in-house.',
        'href'       => '/city/chicago/wordpress-developer',
        'link_label' => 'WordPress Developer Services',
    ],
    [
        'num'        => '05',
        'third'      => true,
        'featured'   => false,
        'icon'       => 'bi-bag-check',
        'title'      => 'Ecommerce Development',
        'desc'       => 'Shopify, WooCommerce, and custom storefronts structured around clean product catalogs, mobile checkout, and shipping workflows.',
        'href'       => '/city/chicago/ecommerce-development',
        'link_label' => 'Ecommerce Development Services',
    ],
    [
        'num'        => '06',
        'third'      => true,
        'featured'   => false,
        'icon'       => 'bi-building',
        'title'      => 'B2B & Corporate Websites',
        'desc'       => 'Structured corporate and B2B lead-generation websites designed for executive evaluation, RFQ workflows, and CRM routing.',
        'href'       => '/city/chicago/b2b-web-design',
        'link_label' => 'B2B Web Design Services',
    ],
];

// 6 Business Growth Pillars + Verifiable Chicago Commercial District Context
$chicagoGrowthDistricts = [
    [
        'tag'  => 'Corporate & Financial Core',
        'name' => 'The Loop & LaSalle Corridor',
        'desc' => 'Professional services, legal, accounting, and advisory firms that need clear practice-area architecture, executive credibility, and straightforward consultation forms.',
    ],
    [
        'tag'  => 'Digital & Creative Hub',
        'name' => 'River North & Fulton Market',
        'desc' => 'B2B technology companies, SaaS teams, and hospitality brands looking for modern Figma UI systems, fast mobile performance, and clean CRM integrations.',
    ],
    [
        'tag'  => 'Local Retail & Clinics',
        'name' => 'Lincoln Park & Lakeview',
        'desc' => 'Neighborhood practices, clinics, and independent businesses that rely on readable service details, mobile click-to-call, and friction-free appointment requests.',
    ],
    [
        'tag'  => 'Healthcare & Institutions',
        'name' => 'Streeterville & Illinois Medical District',
        'desc' => 'Healthcare providers and specialty clinics requiring logical navigation, accessible typography contrast, and clear patient intake guidance.',
    ],
    [
        'tag'  => 'Industrial & B2B',
        'name' => 'O’Hare Corridor & Chicagoland Logistics',
        'desc' => 'Manufacturers, distributors, and logistics firms needing clear capability catalogs, RFQ quote workflows, and structured technical documentation.',
    ],
    [
        'tag'  => 'Greater Chicagoland',
        'name' => 'Evanston, Oak Brook, Schaumburg & Naperville',
        'desc' => 'Regional service businesses serving the wider metro area through truthful coverage pages rather than thin, repetitive suburb templates.',
    ],
];

// 6 Industries Served Across Chicago (Zero unsupported compliance/certification claims)
$chicagoIndustries = [
    [
        'tag'  => 'Professional Services',
        'name' => 'Law Firms, CPAs & Advisory Practices',
        'desc' => 'Structured practice-area pages, clear partner profiles, readable disclosures, and direct consultation scheduling without cluttered layouts.',
    ],
    [
        'tag'  => 'Finance & B2B',
        'name' => 'Financial Services & B2B Firms',
        'desc' => 'Credibility-focused corporate websites designed around clear service positioning, resource hubs, and CRM-connected inquiry capture.',
    ],
    [
        'tag'  => 'Industrial',
        'name' => 'Manufacturing, Logistics & Supply Chain',
        'desc' => 'Capability overviews, technical specification layouts, and multi-field RFQ forms built for procurement teams on desktop and mobile.',
    ],
    [
        'tag'  => 'Healthcare',
        'name' => 'Clinics, Dental & Wellness Practices',
        'desc' => 'Patient-friendly navigation covering services, practitioner credentials, accessible color contrast, and straightforward appointment links.',
    ],
    [
        'tag'  => 'Local Services',
        'name' => 'Home Services, Real Estate & Trades',
        'desc' => 'Mobile-first service pages, permissioned project galleries, verified business credentials, and clear call or quote actions.',
    ],
    [
        'tag'  => 'Commerce',
        'name' => 'Retail & Online Stores',
        'desc' => 'Shopify and WooCommerce storefronts focused on fast product discovery, clean variant selection, and sandbox-tested checkout flows.',
    ],
];

// 5-Step Website Design Process
$chicagoSteps = [
    ['num' => '01', 'title' => 'Discovery & Scope',     'desc' => 'Scheduled Central Time (CST/CDT) call to clarify your audience, sitemap, technical goals, and written USD quote.'],
    ['num' => '02', 'title' => 'Wireframes & Figma UI', 'desc' => 'Custom desktop and mobile layouts reviewed asynchronously or on live walkthroughs before development starts.'],
    ['num' => '03', 'title' => 'Clean Development',     'desc' => 'Responsive WordPress Gutenberg, custom PHP/Laravel, React/Next.js, or Shopify build on a private staging link.'],
    ['num' => '04', 'title' => 'SEO & Device QA',       'desc' => 'Titles, heading structure, canonical URLs, JSON-LD schema, form validation, and mobile/desktop testing.'],
    ['num' => '05', 'title' => 'Launch & Ownership',    'desc' => 'Smooth DNS cutover, SSL and Search Console setup, editor walkthrough, and handoff of agreed custom deliverables, custom source code, and design files.'],
];

// 6 Honest, Verifiable Reasons to Choose Chulbul Design (No fake metrics/awards/superlatives)
$chicagoWhyItems = [
    [
        'tag'  => 'Transparent Pricing',
        'name' => 'Written Fixed-Scope USD Quotes',
        'desc' => 'Every deliverable, page count, milestone, and exclusion is confirmed in writing before coding begins—starting from $799 USD for defined starter websites (up to 5 pages).',
    ],
    [
        'tag'  => 'Full Control',
        'name' => 'Clear Deliverable & Account Ownership',
        'desc' => 'Your domain, hosting, copy, Figma design files, and agreed custom source code stay in your own accounts—subject to standard third-party software, theme, plugin, font, and stock asset licenses.',
    ],
    [
        'tag'  => 'Remote Clarity',
        'name' => 'Scheduled Central Time (CST/CDT) Reviews',
        'desc' => 'Headquartered in Gurugram, India, our team schedules kickoff calls, Figma walkthroughs, and staging reviews during Central Time business hours.',
    ],
    [
        'tag'  => 'Search Foundations',
        'name' => 'Clean Technical SEO Built In',
        'desc' => 'Semantic HTML headings, clean URL architecture, XML sitemaps, accurate JSON-LD schema, and 301 redirect mapping for redesigns.',
    ],
    [
        'tag'  => 'Usability First',
        'name' => 'Responsive Mobile & Accessible Markup',
        'desc' => 'Readable typography, high-contrast color combinations, keyboard navigation, and accessible form labels tested across viewports.',
    ],
    [
        'tag'  => 'Direct Team',
        'name' => 'Work Directly With Designers & Developers',
        'desc' => 'Skip layered account-management relays—review prototypes and staging links directly with the team engineering your website.',
    ],
];

// Accurate Verified Pricing Tiers (Zero unverified Chicago market comparison claims)
$chicagoTiers = [
    [
        'tier'    => 'Starter Website',
        'price'   => '$799',
        'popular' => false,
        'desc'    => 'Defined starter scope (up to 5 pages) for small businesses launching a fast, mobile-friendly brochure website.',
        'items'   => [
            'Up to 5 custom responsive pages',
            'Mobile-first layout & click-to-call CTA',
            'Tested inquiry / quote form setup',
            'Foundational on-page SEO & clean URLs',
            'GA4, SSL & launch checklist setup',
            'Client-owned custom deliverables + 1 mo support',
        ],
    ],
    [
        'tier'    => 'Growth Business Website',
        'price'   => '$1,499',
        'popular' => true,
        'desc'    => 'Designed for growing firms needing original Figma UI, up to 15 responsive pages, and your choice of WordPress Gutenberg CMS or a custom-coded build.',
        'items'   => [
            'Up to 15 bespoke responsive pages',
            'Original Figma desktop & mobile UI design',
            'WordPress Gutenberg CMS or custom-coded build',
            'Technical SEO, structured schema & 301 redirects',
            'CRM, booking calendar, or analytics event wiring',
            'Client-owned custom deliverables + 3 mos support',
        ],
    ],
    [
        'tier'    => 'Custom & Ecommerce',
        'price'   => 'Written Quote',
        'popular' => false,
        'desc'    => 'Quoted in writing for Shopify/WooCommerce stores, B2B portals, complex migrations, or custom Laravel/Next.js builds.',
        'items'   => [
            'Shopify, WooCommerce, Laravel, or Next.js stack',
            'Product catalog, payment & shipping workflows',
            'CRM, ERP, Salesforce, or REST API integrations',
            'Staged migration, redirect & device QA checks',
            'Milestone schedule & written acceptance scope',
            'Client-owned custom deliverables & repo handoff',
        ],
    ],
];

// 6 Unique, Accurate FAQs — Exact 1:1 Source of Truth for Visible Accordion AND FAQPage JSON-LD
// (Replaces legacy 4x duplicated financial services FAQ, removes unsupported 24/7 & $4,000-$25,000 claims)
$chicagoFaqs = [
    [
        'q' => 'How much does website design cost in Chicago with Chulbul Design?',
        'a' => 'Our fixed-scope website design packages start at $799 USD for a Starter website (up to 5 custom responsive pages, tested inquiry form, foundational on-page SEO, GA4 and SSL setup, and 1 month of post-launch support) and $1,499 USD for a Growth Business website (up to 15 custom responsive pages, original Figma desktop and mobile UI, your choice of an editable WordPress Gutenberg CMS or a custom-coded build, technical SEO with 301 redirect setup, CRM or booking integration, and 3 months of post-launch support). Larger custom web applications, B2B portals, and full ecommerce stores are quoted in writing after reviewing your exact requirements. Domains, hosting, and paid third-party licenses remain under your own accounts.',
    ],
    [
        'q' => 'Do you have a physical office in Chicago, or do you work remotely?',
        'a' => 'Chulbul Design is headquartered in Gurugram, India and serves Chicago, Illinois businesses remotely. We do not operate a physical Chicago office or local on-site staff. Discovery calls, Figma design walkthroughs, and staging reviews are scheduled during Central Time (CST/CDT) via Zoom, Google Meet, email, or WhatsApp, supported by written milestones.',
    ],
    [
        'q' => 'How long does it take to design and launch a business website?',
        'a' => 'Most Starter (up to 5 pages) and Growth Business (up to 15 pages) websites take roughly 2 to 4 weeks from scope sign-off and content receipt, depending on page count, custom features, and feedback turnaround. Larger ecommerce builds, complex migrations, or custom web applications follow an agreed written milestone timeline.',
    ],
    [
        'q' => 'Will my business own the website code, domain, and design files?',
        'a' => 'Yes. Once final milestone payment is complete, you receive full ownership of the agreed custom deliverables—including your custom-written source code, database content, editable Figma design files, and accounts registered in your name (such as your domain, hosting, or Shopify store). Client ownership covers the custom work created for your project and remains subject to the license terms of any third-party software, open-source platforms, themes, plugins, fonts, or stock assets used in the build.',
    ],
    [
        'q' => 'Do your website builds include responsive mobile design and SEO foundations?',
        'a' => 'Yes. Every website is built mobile-first with responsive layouts, clean URLs, unique titles and meta descriptions, logical H1–H3 heading hierarchy, XML sitemaps, valid JSON-LD schema, and 301 redirect planning for redesigns. While no agency can guarantee specific Google rankings or traffic numbers, sound technical SEO gives your website a clean foundation for organic visibility.',
    ],
    [
        'q' => 'Do you also build specialized small business, WordPress, ecommerce, or B2B websites for Chicago companies?',
        'a' => 'Yes. Alongside broad custom website design and development on this page, we maintain dedicated Chicago service pages for Small Business Web Design, WordPress Development, Ecommerce Development (Shopify and WooCommerce), and B2B Web Design—all linked directly from our services section so you can explore the exact scope you need.',
    ],
];

// Valid 5-Schema JSON-LD Graph (Organization via header.php with Gurugram HQ + Service + BreadcrumbList + FAQPage + WebPage via header.php)
$jf = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;

$serviceSchema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'Service',
    '@id'         => $canonicalUrl . '#service',
    'name'        => 'Website Design Chicago',
    'serviceType' => 'Custom Website Design and Web Development',
    'url'         => $canonicalUrl,
    'description' => $metaDesc,
    'areaServed'  => [
        '@type'            => 'City',
        'name'             => 'Chicago',
        'containedInPlace' => [
            '@type' => 'AdministrativeArea',
            'name'  => 'Illinois',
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
        'name'            => 'Chicago Website Design & Development Services',
        'itemListElement' => [
            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Custom Website Design & UI/UX']],
            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Custom Website Development']],
            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Small Business Web Design']],
            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'WordPress Development']],
            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Ecommerce Store Development']],
            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'B2B & Corporate Web Design']],
        ],
    ],
];

$breadcrumbSchema = [
    '@context'        => 'https://schema.org',
    '@type'           => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://www.chulbuldesign.com/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Cities We Serve', 'item' => 'https://www.chulbuldesign.com/cities'],
        ['@type' => 'ListItem', 'position' => 3, 'name' => 'Website Design Chicago', 'item' => $canonicalUrl],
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
        $chicagoFaqs
    ),
];

// Header configuration: single charset, ZERO misleading Chicago geo.position/ICBM coordinates, GEO/AEO WebPage schema
$cbd_page_has_charset = true;
$_geo_meta = null;
$page_robots = 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1';
$page_styles = ['/assets/css/city-chicago.css'];
$cbd_geo_page = [
    'url'         => $canonicalUrl,
    'name'        => $pageTitle,
    'description' => $metaDesc,
    'inLanguage'  => 'en-US',
    'about'       => [
        'Website Design Chicago',
        'Web Design Chicago',
        'Website Development Chicago',
        'Web Design Agency Chicago',
        'Custom Website Design Chicago',
    ],
    'speakable'   => ['h1', '.cbd-ai-summary', '#faq'],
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

<div class="chi-page">

    <!-- 1. CHICAGO LAKEFRONT & SKYLINE HERO + FLAGSHIP QUOTE FORM -->
    <section class="chi-hero" aria-labelledby="chi-h1">
        <div class="chi-glow-1" aria-hidden="true"></div>
        <div class="chi-glow-2" aria-hidden="true"></div>
        <div class="chi-grid-bg" aria-hidden="true"></div>

        <!-- Subtle Chicago Skyline (Willis Tower + Hancock Silhouette + Lake Michigan Wave) -->
        <svg class="chi-skyline-bg" viewBox="0 0 1440 225" preserveAspectRatio="xMidYMax slice" aria-hidden="true" focusable="false">
            <g fill="rgba(255,255,255,0.075)">
                <!-- Willis Tower silhouette -->
                <rect x="210" y="72" width="44" height="153"/>
                <rect x="220" y="48" width="24" height="24"/>
                <rect x="224" y="16" width="2.5" height="32"/>
                <rect x="237" y="16" width="2.5" height="32"/>
                <!-- Surrounding Loop towers -->
                <rect x="165" y="114" width="36" height="111"/>
                <rect x="264" y="102" width="38" height="123"/>
                <rect x="312" y="132" width="32" height="93"/>
                <!-- Tapered John Hancock silhouette -->
                <polygon points="1170,225 1184,54 1218,54 1232,225"/>
                <rect x="1191" y="24" width="2.5" height="30"/>
                <rect x="1208" y="24" width="2.5" height="30"/>
                <rect x="1244" y="116" width="40" height="109"/>
            </g>
            <!-- Lake Michigan soft wave ribbon -->
            <path d="M0 192 C280 174 520 212 780 192 C1040 172 1260 208 1440 186 L1440 225 L0 225 Z" fill="rgba(65,182,230,0.16)"/>
        </svg>

        <div class="chi-wrap">
            <nav class="chi-crumb" aria-label="Breadcrumb">
                <a href="<?= $base ?>/">Home</a>
                <span aria-hidden="true">/</span>
                <a href="<?= $base ?>/cities">Cities We Serve</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Website Design Chicago</span>
            </nav>

            <div class="chi-hero-split">
                <div>
                    <span class="chi-live-pill">
                        <?= $renderUsFlag() ?>
                        <?= $renderChiStar() ?>
                        <span>Chicago, IL · Remote CST/CDT Delivery</span>
                        <span aria-hidden="true">·</span>
                        <span class="chi-tz-clock" id="chiLiveClock">Central Time</span>
                    </span>

                    <h1 id="chi-h1" class="chi-h1">
                        Website Design &amp; Development Agency in <span class="chi-h1-grad">Chicago</span>
                    </h1>

                    <p class="chi-hero-lead">
                        Work with a dedicated remote <strong>website design and web development team serving Chicago, Illinois</strong> businesses. Headquartered in Gurugram, India, Chulbul Design builds custom, responsive, SEO-friendly business websites, WordPress platforms, B2B sites, and online stores—with transparent USD packages starting at <strong>$799</strong> and scheduled Central Time (CST/CDT) reviews.
                    </p>

                    <div class="chi-hero-actions">
                        <a class="chi-btn chi-btn-primary" href="#chicago-quote-form">Request a Free Quote <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                        <a class="chi-btn chi-btn-ghost" href="#pricing">Compare USD Packages</a>
                    </div>

                    <ul class="chi-trust-row" aria-label="Chicago remote delivery highlights">
                        <li><i class="bi bi-tag" aria-hidden="true"></i> Starter websites from $799 USD</li>
                        <li><i class="bi bi-clock" aria-hidden="true"></i> Scheduled Central Time reviews</li>
                        <li><i class="bi bi-key" aria-hidden="true"></i> Client-owned custom code &amp; domain</li>
                        <li><i class="bi bi-geo-alt" aria-hidden="true"></i> Remote team from Gurugram, India</li>
                    </ul>
                </div>

                <!-- Right: Flagship Chicago Quote Form (Preserves #cityQuoteForm & existing lead-submit.php fields) -->
                <aside id="chicago-quote-form" class="chi-form-shell" aria-labelledby="chi-form-title">
                    <div class="chi-form-card">
                        <div class="chi-form-head">
                            <span class="chi-form-badge"><?= $renderUsFlag() ?> Free Written USD Proposal</span>
                            <div id="chi-form-title" class="chi-form-title">Start Your Website Project</div>
                            <p class="chi-form-sub">Share your website goals — we reply during Central Time (CST/CDT) with a practical recommendation and written USD quote.</p>
                        </div>

                        <form id="cityQuoteForm" class="chi-form" action="<?= $base ?>/lead-submit.php" method="post">
                            <input type="text" name="_hp" value="" tabindex="-1" autocomplete="off" class="chi-hp" aria-hidden="true">
                            <input type="hidden" name="source" value="city-chicago">
                            <input type="hidden" name="city" value="Chicago">
                            <input type="hidden" name="page_url" value="<?= $esc($canonicalUrl) ?>">
                            <input type="hidden" name="form_version" value="city-project-v2">

                            <div class="chi-form-row">
                                <div class="chi-field">
                                    <label for="chiName">Your Name *</label>
                                    <input id="chiName" class="chi-input" type="text" name="name" autocomplete="name" maxlength="120" required>
                                </div>
                                <div class="chi-field">
                                    <label for="chiBiz">Business Name *</label>
                                    <input id="chiBiz" class="chi-input" type="text" name="business" autocomplete="organization" maxlength="160" required>
                                </div>
                            </div>

                            <div class="chi-form-row">
                                <div class="chi-field">
                                    <label for="chiPhone">Phone / WhatsApp (+1) *</label>
                                    <input id="chiPhone" class="chi-input" type="tel" name="phone" autocomplete="tel" maxlength="24" placeholder="+1 312 555 0140" required>
                                </div>
                                <div class="chi-field">
                                    <label for="chiEmail">Work Email</label>
                                    <input id="chiEmail" class="chi-input" type="email" name="email" autocomplete="email" maxlength="190">
                                </div>
                            </div>

                            <div class="chi-field">
                                <label for="chiServiceSelect">What are you looking to build?</label>
                                <select id="chiServiceSelect" class="chi-input" name="service">
                                    <option value="Website Design Chicago — Starter ($799)">Starter Website ($799 USD · up to 5 pages)</option>
                                    <option value="Website Design Chicago — Growth ($1,499)">Growth Business Website ($1,499 USD · up to 15 pages, WordPress or custom build)</option>
                                    <option value="Custom Website Development Chicago">Custom Website Development (PHP, Laravel, React, Next.js)</option>
                                    <option value="Chicago Small Business Web Design">Small Business Website Design</option>
                                    <option value="Chicago WordPress Development">WordPress Development &amp; Redesign</option>
                                    <option value="Chicago Ecommerce Development">Ecommerce Store (Shopify or WooCommerce)</option>
                                    <option value="Chicago B2B Web Design">B2B / Corporate Website Design</option>
                                </select>
                            </div>

                            <div class="chi-field">
                                <label for="chiMsg">Project details &amp; current URL (optional)</label>
                                <textarea id="chiMsg" class="chi-input" name="message" rows="2" maxlength="1000" placeholder="e.g. B2B firm or service business, ~10 pages, redesign or new build, target timeline"></textarea>
                            </div>

                            <button id="cityQuoteSubmit" class="chi-btn chi-btn-primary" type="submit" style="width:100%">
                                <i class="bi bi-send-fill" aria-hidden="true"></i> Request a Free Quote
                            </button>
                            <div id="cityQuoteMessage" class="chi-form-status" role="status" aria-live="polite" hidden></div>
                        </form>

                        <a class="chi-wa-link" href="https://wa.me/919990548795?text=<?= rawurlencode('Hi Chulbul Design, I would like to discuss a website design project for my Chicago business.') ?>" target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-whatsapp" aria-hidden="true"></i> Prefer WhatsApp? Discuss your website project
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <!-- 2. CUSTOM WEBSITE DESIGN SERVICES + QUICK FACTS (GEO/AEO) -->
    <section class="chi-sec" id="overview">
        <div class="chi-wrap">
            <div class="chi-intro-grid">
                <div class="chi-intro-copy">
                    <span class="chi-eyebrow">Website Design Chicago</span>
                    <h2 class="chi-h2">Custom Website Design Services for <span class="chi-h2-accent">Chicago Businesses</span></h2>
                    <p style="margin-top:16px">
                        A clear, well-engineered business website helps local and regional buyers understand your services, verify credibility, and take the next step on desktop or mobile. Whether you are launching a new company site or replacing an outdated layout, our <strong>website design</strong> and <strong>website development services in Chicago</strong> focus on practical architecture, readable content hierarchy, and dependable inquiry capture.
                    </p>
                    <p>
                        Chulbul Design is headquartered in Gurugram, India and serves Chicago and Illinois businesses remotely—we do not operate a local office or on-site staff. Instead, you work directly with our designers and developers through scheduled Central Time (CST/CDT) meetings, clear written USD milestones starting at <strong>$799</strong>, and clear client ownership of your agreed custom deliverables, custom source code, design files, and accounts (subject to third-party software and license terms).
                    </p>
                </div>

                <aside class="cbd-ai-summary chi-ai-card" aria-label="Quick facts about Chicago website design">
                    <h3>Quick Facts: Website Design in Chicago, IL</h3>
                    <p>Chulbul Design provides custom website design and web development for Chicago, Illinois businesses—delivered remotely from Gurugram, India with scheduled Central Time collaboration and transparent USD pricing.</p>
                    <div class="chi-facts-grid">
                        <div class="chi-fact-cell"><span>Starter Website</span><strong>$799 USD (up to 5 pages)</strong></div>
                        <div class="chi-fact-cell"><span>Growth Website</span><strong>$1,499 USD (up to 15 pages, WP/Custom)</strong></div>
                        <div class="chi-fact-cell"><span>Headquarters</span><strong>Gurugram, India (Remote)</strong></div>
                        <div class="chi-fact-cell"><span>Client Meetings</span><strong>Central Time (CST / CDT)</strong></div>
                        <div class="chi-fact-cell"><span>Core Platforms</span><strong>Custom, WordPress, Shopify</strong></div>
                        <div class="chi-fact-cell"><span>Ownership</span><strong>Custom Code, Files &amp; Domain</strong></div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <!-- 3. PROFESSIONAL WEB DESIGN THAT SUPPORTS BUSINESS GROWTH + CHICAGO AREAS -->
    <section class="chi-sec chi-sec-mist" id="growth">
        <div class="chi-wrap">
            <div class="chi-sec-head">
                <span class="chi-eyebrow">Built for Real Buyers</span>
                <h2 class="chi-h2">Professional Web Design That Supports <span class="chi-h2-accent">Business Growth</span></h2>
                <p class="chi-sub">Effective business website design connects clear messaging, mobile usability, technical SEO foundations, and straightforward contact paths across Chicago's diverse commercial corridors.</p>
            </div>

            <div class="chi-grid-3">
                <?php foreach ($chicagoGrowthDistricts as $area): ?>
                <article class="chi-card">
                    <span class="chi-tag"><?= $esc($area['tag']) ?></span>
                    <h3><?= $esc($area['name']) ?></h3>
                    <p><?= $esc($area['desc']) ?></p>
                </article>
                <?php endforeach; ?>
            </div>

            <div class="chi-remote-note">
                <strong>Remote Delivery Transparency:</strong> Chulbul Design operates from Gurugram, India and serves Chicago and greater Chicagoland remotely. We do not maintain a local office or street address; all discovery calls, design walkthroughs, and staging reviews are scheduled in Central Time (CST/CDT).
            </div>
        </div>
    </section>

    <!-- 4. OUR WEBSITE DESIGN & DEVELOPMENT SERVICES (LINKS TO ALL 4 EXISTING CHICAGO SUB-PAGES) -->
    <section class="chi-sec" id="services">
        <div class="chi-wrap">
            <div class="chi-sec-head">
                <span class="chi-eyebrow">Core Capabilities</span>
                <h2 class="chi-h2">Our Website Design &amp; <span class="chi-h2-accent">Development Services</span></h2>
                <p class="chi-sub">Start with broad custom web design and development below, or explore one of our six specialized Chicago service pages for platform-specific scope.</p>
            </div>

            <div class="chi-bento">
                <?php foreach ($chicagoServices as $svc): ?>
                <article class="chi-bento-card<?= $svc['third'] ? ' is-third' : '' ?><?= $svc['featured'] ? ' is-featured' : '' ?>">
                    <div class="chi-bento-top">
                        <span class="chi-bento-ic"><i class="bi <?= $esc($svc['icon']) ?>" aria-hidden="true"></i></span>
                        <span class="chi-bento-num"><?= $esc($svc['num']) ?></span>
                    </div>
                    <h3><?= $esc($svc['title']) ?></h3>
                    <p><?= $esc($svc['desc']) ?></p>
                    <a class="chi-card-link" href="<?= $base . $esc($svc['href']) ?>">
                        <?= $esc($svc['link_label']) ?> <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 5. WEBSITE DESIGN SOLUTIONS FOR DIFFERENT INDUSTRIES -->
    <section class="chi-sec chi-sec-mist" id="industries">
        <div class="chi-wrap">
            <div class="chi-sec-head">
                <span class="chi-eyebrow">Industry Solutions</span>
                <h2 class="chi-h2">Website Design Solutions for <span class="chi-h2-accent">Different Industries</span></h2>
                <p class="chi-sub">We adapt page hierarchy, trust placement, and inquiry workflows to match how buyers actually evaluate businesses in your sector.</p>
            </div>

            <div class="chi-grid-3">
                <?php foreach ($chicagoIndustries as $ind): ?>
                <article class="chi-card">
                    <span class="chi-tag"><?= $esc($ind['tag']) ?></span>
                    <h3><?= $esc($ind['name']) ?></h3>
                    <p><?= $esc($ind['desc']) ?></p>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 6. OUR WEBSITE DESIGN PROCESS (DARK LAKEFRONT BAND) -->
    <section class="chi-sec chi-sec-dark" id="process">
        <div class="chi-wrap">
            <div class="chi-sec-head">
                <span class="chi-eyebrow">Structured Workflow</span>
                <h2 class="chi-h2">Our Website <span class="chi-h2-accent">Design Process</span></h2>
                <p class="chi-sub">Clear milestones, private staging previews, and scheduled Central Time reviews keep every website project predictable from discovery to launch.</p>
            </div>

            <ol class="chi-steps">
                <?php foreach ($chicagoSteps as $step): ?>
                <li>
                    <span class="chi-step-num"><?= $esc($step['num']) ?></span>
                    <h3><?= $esc($step['title']) ?></h3>
                    <p><?= $esc($step['desc']) ?></p>
                </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>

    <!-- 7. WHY CHOOSE CHULBUL DESIGN FOR WEBSITE DESIGN IN CHICAGO? -->
    <section class="chi-sec" id="why-us">
        <div class="chi-wrap">
            <div class="chi-sec-head">
                <span class="chi-eyebrow">Accountable Delivery</span>
                <h2 class="chi-h2">Why Choose Chulbul Design for <span class="chi-h2-accent">Website Design in Chicago?</span></h2>
                <p class="chi-sub">Practical engineering, honest communication, and documented ownership—without inflated retainers or unverifiable promises.</p>
            </div>

            <div class="chi-grid-3">
                <?php foreach ($chicagoWhyItems as $why): ?>
                <article class="chi-card">
                    <span class="chi-tag"><?= $esc($why['tag']) ?></span>
                    <h3><?= $esc($why['name']) ?></h3>
                    <p><?= $esc($why['desc']) ?></p>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 8. WEBSITE DESIGN PRICING AND PROJECT SCOPE -->
    <section class="chi-sec chi-sec-mist" id="pricing">
        <div class="chi-wrap">
            <div class="chi-sec-head">
                <span class="chi-eyebrow">Transparent USD Pricing</span>
                <h2 class="chi-h2">Website Design Pricing and <span class="chi-h2-accent">Project Scope</span></h2>
                <p class="chi-sub">Clear fixed-scope packages documented in writing before work begins so you know exactly what is included at every milestone.</p>
            </div>

            <div class="chi-price-grid">
                <?php foreach ($chicagoTiers as $tier): ?>
                <article class="chi-price-card<?= $tier['popular'] ? ' is-popular' : '' ?>">
                    <span class="chi-price-tier"><?= $esc($tier['tier']) ?></span>
                    <div class="chi-price-val"><?= $esc($tier['price']) ?></div>
                    <p class="chi-price-desc"><?= $esc($tier['desc']) ?></p>
                    <ul class="chi-price-list">
                        <?php foreach ($tier['items'] as $item): ?>
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> <span><?= $esc($item) ?></span></li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="chi-btn <?= $tier['popular'] ? 'chi-btn-primary' : 'chi-price-btn-outline' ?>" href="#chicago-quote-form" style="width:100%">
                        Request Written Scope
                    </a>
                </article>
                <?php endforeach; ?>
            </div>

            <div class="chi-remote-note">
                <strong>Scope &amp; Ownership Clarity:</strong> The $799 Starter package covers up to 5 responsive pages, and the $1,499 Growth Business package covers up to 15 responsive pages on either WordPress Gutenberg CMS or a custom-coded build. Larger multi-service platforms, full ecommerce checkouts, legacy migrations, and custom web applications are quoted in writing. Client ownership covers agreed custom deliverables, custom source code, and design files upon final payment, subject to third-party software, theme, plugin, font, and stock asset licenses; domains, web hosting, and paid software licenses stay registered directly under your own accounts.
            </div>
        </div>
    </section>

    <!-- 9. VERIFIED CROSS-MARKET PORTFOLIO SHOWCASE (NO FABRICATED CHICAGO CLIENT CLAIMS) -->
    <?php
    require_once __DIR__ . '/portfolio-showcase.php';
    cbd_render_portfolio_showcase([
        'id'           => 'portfolio',
        'eyebrow'      => 'Selected Cross-Market Delivery Portfolio',
        'title'        => 'Work Worth Showing Off',
        'subtitle'     => 'Inspect live desktop and mobile client builds across B2B websites, SaaS platforms, and ecommerce (cross-market examples, not claimed Chicago client case studies) demonstrating our design and code quality.',
        'start_slug'   => 'ssf-global',
        'hide_metrics' => true,
    ]);
    ?>

    <!-- 10. SPECIALIZED CHICAGO SERVICES & PLANNING GUIDES -->
    <section class="chi-sec chi-sec-mist" id="resources">
        <div class="chi-wrap">
            <div class="chi-sec-head">
                <span class="chi-eyebrow">Chicago Hub Resources</span>
                <h2 class="chi-h2">Specialized Chicago Services &amp; <span class="chi-h2-accent">Planning Guides</span></h2>
                <p class="chi-sub">Explore our dedicated Chicago service pages and practical planning guides to compare platform trade-offs and project scope.</p>
            </div>

            <div class="chi-res-grid">
                <a class="chi-res-card" href="<?= $base ?>/city/chicago/small-business-web-design">
                    <span class="chi-tag">Specialized Service</span>
                    <h3>Small Business Web Design in Chicago</h3>
                    <p>Mobile-friendly service pages, inquiry forms, editable content, and local SEO foundations for growing local businesses.</p>
                    <span class="chi-res-cta">Explore Small Business Web Design →</span>
                </a>
                <a class="chi-res-card" href="<?= $base ?>/city/chicago/wordpress-developer">
                    <span class="chi-tag">Specialized Service</span>
                    <h3>WordPress Developer for Chicago Teams</h3>
                    <p>Custom Gutenberg themes, clean plugin governance, migrations, and maintainable publishing workflows on WordPress.</p>
                    <span class="chi-res-cta">Explore WordPress Services →</span>
                </a>
                <a class="chi-res-card" href="<?= $base ?>/city/chicago/ecommerce-development">
                    <span class="chi-tag">Specialized Service</span>
                    <h3>Ecommerce Development in Chicago</h3>
                    <p>Shopify, WooCommerce, and custom online stores engineered around product catalogs, checkout UX, and shipping rules.</p>
                    <span class="chi-res-cta">Explore Ecommerce Services →</span>
                </a>
                <a class="chi-res-card" href="<?= $base ?>/city/chicago/b2b-web-design">
                    <span class="chi-tag">Specialized Service</span>
                    <h3>B2B Web Design in Chicago</h3>
                    <p>Corporate and B2B lead-generation websites structured around executive evaluation, RFQs, and CRM integration.</p>
                    <span class="chi-res-cta">Explore B2B Web Design →</span>
                </a>
                <a class="chi-res-card" href="<?= $base ?>/blog/chicago-web-design-costs-b2b-financial-guide-2026">
                    <span class="chi-tag">Planning Guide</span>
                    <h3>Chicago Web Design Costs &amp; B2B Planning Guide</h3>
                    <p>Practical guide to scoping website deliverables, redesign checklists, and platform trade-offs for B2B and service organizations.</p>
                    <span class="chi-res-cta">Read Planning Guide →</span>
                </a>
                <a class="chi-res-card" href="<?= $base ?>/blog/website-redesign-seo-checklist-migration-guide">
                    <span class="chi-tag">Redesign Guide</span>
                    <h3>Website Redesign &amp; SEO Migration Checklist</h3>
                    <p>How to inventory URLs, map 301 redirects, and protect organic search signals during a business website redesign.</p>
                    <span class="chi-res-cta">Read Redesign Checklist →</span>
                </a>
            </div>

            <div class="chi-cities-strip" aria-label="Other United States cities we serve remotely">
                <?php foreach (['New York' => 'new-york', 'Seattle' => 'seattle', 'Kirkland' => 'kirkland', 'San Francisco' => 'san-francisco', 'Dallas' => 'dallas', 'Boston' => 'boston', 'Miami' => 'miami', 'Atlanta' => 'atlanta'] as $usName => $usSlug): ?>
                <a class="chi-city-pill" href="<?= $base ?>/city/<?= $esc($usSlug) ?>"><?= $esc($usName) ?> Web Design</a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 11. FREQUENTLY ASKED QUESTIONS (EXACT 1:1 MATCH WITH FAQPage JSON-LD) -->
    <section class="chi-sec" id="faq">
        <div class="chi-wrap">
            <div class="chi-sec-head">
                <span class="chi-eyebrow">Questions Before Scope</span>
                <h2 class="chi-h2">Frequently Asked Questions About <span class="chi-h2-accent">Website Design in Chicago</span></h2>
            </div>

            <div class="chi-faq-list">
                <?php foreach ($chicagoFaqs as $faq): ?>
                <details>
                    <summary><?= $esc($faq['q']) ?><i class="bi bi-plus-lg" aria-hidden="true"></i></summary>
                    <p><?= $esc($faq['a']) ?></p>
                </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 12. LET'S BUILD YOUR BUSINESS WEBSITE (BOTTOM CTA) -->
    <section class="chi-cta-band" id="project-discussion">
        <div class="chi-wrap">
            <div class="chi-cta-grid">
                <div>
                    <span class="chi-eyebrow">Start Your Project</span>
                    <h2 class="chi-h2" style="color:#fff">Let&rsquo;s Build Your <span class="chi-h2-accent">Business Website</span></h2>
                    <p class="chi-sub" style="color:rgba(235,247,255,.9)">Share your current website, target audience, and project goals. Our Gurugram team will reply with a practical platform recommendation and a written fixed-scope USD quote.</p>
                </div>

                <div class="chi-cta-box">
                    <h3>Request your written USD scope</h3>
                    <p>Starter websites from $799 USD · Growth websites from $1,499 USD · Central Time (CST/CDT) meetings · Client-owned custom deliverables.</p>
                    <a class="chi-btn chi-btn-primary" href="#chicago-quote-form" style="width:100%">Request a Free Quote</a>
                    <a class="chi-cta-link" href="mailto:info@chulbuldesign.com">Email info@chulbuldesign.com</a>
                    <a class="chi-cta-link" href="tel:+919990548795">Call +91 9990 548 795</a>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
(() => {
    // Live Chicago Central Time clock
    const clock = document.getElementById('chiLiveClock');
    if (clock && typeof Intl !== 'undefined' && Intl.DateTimeFormat) {
        const updateClock = () => {
            try {
                clock.textContent = new Intl.DateTimeFormat('en-US', {
                    timeZone: 'America/Chicago',
                    hour: 'numeric',
                    minute: '2-digit',
                    timeZoneName: 'short'
                }).format(new Date());
            } catch (e) {}
        };
        updateClock();
        setInterval(updateClock, 60000);
    }

    // Verified /lead-submit.php handler preserving #cityQuoteForm & city-project-v2 contract
    const form = document.getElementById('cityQuoteForm');
    if (!form) return;
    const button = document.getElementById('cityQuoteSubmit');
    const status = document.getElementById('cityQuoteMessage');
    const originalButton = button.innerHTML;

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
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

            status.className = 'chi-form-status is-success';
            status.append(document.createTextNode('Thank you. Your Chicago website inquiry has been received.'));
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
            status.className = 'chi-form-status is-error';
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
