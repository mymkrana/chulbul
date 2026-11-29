<?php
declare(strict_types=1);

/**
 * Dedicated Seattle Main City Landing Page (/city/seattle) — Emerald City Edition
 * 100% isolated from all 4 Seattle subpages and all other city pages (uses assets/css/city-seattle.css).
 * Palette: Seattle City Flag Teal (#008B8B / #0B7A75) + Puget Sound Navy (#081E2E) + USA Crimson (#B22234) + Puget Mist (#F1F8F8)
 * Primary Keyword: Web Design Seattle (broad main-page intent; links cleanly to 4 existing subpages without cannibalization)
 */

if (cbd_is_direct_script_request('city.php')) {
    cbd_redirect_path('/city/seattle');
}

$base = cbd_base_path();
$esc  = static fn(mixed $v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');

// Crisp, complete, uncovered miniature U.S. National Flag SVG (19:10 proportion, U.S. Flag Code compliant, unique clipPath IDs)
$usFlagIndex = 0;
$renderUsFlag = static function () use (&$usFlagIndex): string {
    $usFlagIndex++;
    $cid = 'usSeaClip' . $usFlagIndex;
    return '<svg class="sea-us-flag" viewBox="0 0 76 40" width="24" height="13" aria-hidden="true" focusable="false">'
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

// Inherit live DB blogs & related cities when DB is available; verified live fallbacks when local MySQL is offline
$dbData = (isset($location_page) && ($location_page['status'] ?? '') === 'ok')
    ? ($location_page['data'] ?? [])
    : [];

$seattleBlogs = !empty($dbData['blogs']) ? $dbData['blogs'] : [
    [
        'href'      => '/blog/web-design-kirkland-bellevue-wa-small-business-guide-2026',
        'title'     => 'Web Design in Kirkland & Bellevue, WA: 2026 Eastside Small Business, Pricing & Local SEO Guide',
        'excerpt'   => 'Compare 2026 Seattle and Eastside pricing tiers, local SEO structure, and practical agency evaluation criteria.',
        'category'  => 'Seattle Guide',
        'read_time' => '9 min read',
    ],
    [
        'href'      => '/blog/seattle-contractor-website-lead-audit',
        'title'     => 'Seattle Contractor Website Lead Audit: Turning Local Searches Into Quote Calls',
        'excerpt'   => 'A practical checklist for King County HVAC, plumbing, roofing, and trade websites focused on mobile quote conversion.',
        'category'  => 'Seattle Guide',
        'read_time' => '8 min read',
    ],
    [
        'href'      => '/blog/seattle-ecommerce-website-brief-checklist',
        'title'     => 'Seattle Ecommerce Website Brief Checklist: Scope Before Requesting Quotes',
        'excerpt'   => 'Organize your product catalog, payment gateways, and shipping rules before hiring a Shopify or WooCommerce partner.',
        'category'  => 'Seattle Guide',
        'read_time' => '7 min read',
    ],
    [
        'href'      => '/blog/seattle-ecommerce-inventory-shipping-accounting-integrations',
        'title'     => 'Seattle Ecommerce Integrations: Inventory, Shipping & Accounting Without Guesswork',
        'excerpt'   => 'How growing Pacific Northwest online stores connect storefronts cleanly to fulfillment and accounting tools.',
        'category'  => 'Seattle Guide',
        'read_time' => '7 min read',
    ],
];

$relatedCities = [
    'Kirkland'      => 'kirkland',
    'San Francisco' => 'san-francisco',
    'Chicago'       => 'chicago',
    'Dallas'        => 'dallas',
    'Boston'        => 'boston',
    'Atlanta'       => 'atlanta',
    'Miami'         => 'miami',
];

// SEO Metadata — Focused strictly on broad "web design Seattle" + "website development Seattle" main-page ownership
$canonicalUrl  = 'https://www.chulbuldesign.com/city/seattle';
$pageTitle     = 'Web Design Seattle | Custom Website Development from $799';
$metaDesc      = 'Looking for web design in Seattle? Chulbul Design builds custom, mobile-friendly business websites from $799, with clear USD pricing and Pacific Time collaboration.';
$shareImage    = 'https://www.chulbuldesign.com/assets/images/service-heroes/web-design-hero.webp';
$shareImageAlt = 'Custom web design and website development for Seattle businesses from $799 by Chulbul Design';

// 6 Dedicated Seattle Subpages (All 6 Emerald City / USA themed service pages)
$seattleSubpages = [
    [
        'slug'       => 'ui-ux-design',
        'tag'        => 'UI/UX & Design',
        'title'      => 'UI/UX & Custom Website Design in Seattle',
        'desc'       => 'Original Figma wireframes, responsive website redesigns, high-clarity landing pages, and WCAG-accessible design systems.',
        'href'       => '/city/seattle/ui-ux-design',
        'link_label' => 'Explore Seattle UI/UX Design',
    ],
    [
        'slug'       => 'custom-web-development',
        'tag'        => 'Full-Stack Dev',
        'title'      => 'Custom Web Development in Seattle',
        'desc'       => 'Bespoke PHP, Laravel, React, and Next.js websites, customer portals, and clean CRM/payment API integrations.',
        'href'       => '/city/seattle/custom-web-development',
        'link_label' => 'Explore Custom Web Development',
    ],
    [
        'slug'       => 'small-business-web-design',
        'tag'        => 'Small Business',
        'title'      => 'Small Business Web Design in Seattle',
        'desc'       => 'Mobile-first websites for Seattle local businesses starting at $799 with clear quote forms, service pages, and SEO foundations.',
        'href'       => '/city/seattle/small-business-web-design',
        'link_label' => 'Explore Small Business Web Design',
    ],
    [
        'slug'       => 'wordpress-developer',
        'tag'        => 'WordPress CMS',
        'title'      => 'WordPress Developer & Web Design in Seattle',
        'desc'       => 'Lightweight custom themes, Gutenberg blocks, SEO-safe migrations, and straightforward in-house editing without plugin bloat.',
        'href'       => '/city/seattle/wordpress-developer',
        'link_label' => 'Explore Seattle WordPress Services',
    ],
    [
        'slug'       => 'ecommerce-development',
        'tag'        => 'Online Stores',
        'title'      => 'Ecommerce Development in Seattle',
        'desc'       => 'Dedicated Shopify, WooCommerce, and custom online store architecture with checkout, shipping, and inventory integrations.',
        'href'       => '/city/seattle/ecommerce-development',
        'link_label' => 'Explore Seattle Ecommerce Services',
    ],
    [
        'slug'       => 'contractor-web-design',
        'tag'        => 'Home Services',
        'title'      => 'Contractor Website Design in Seattle',
        'desc'       => 'Lead-focused websites for Seattle HVAC, plumbing, roofing, and remodeling contractors with click-to-call and quote flows.',
        'href'       => '/city/seattle/contractor-web-design',
        'link_label' => 'Explore Contractor Web Design',
    ],
];

// 6 Broad Seattle Web Design & Development Service Cards (Each links to its dedicated Seattle subpage)
$seattleServices = [
    [
        'num'        => '01',
        'span'       => 'sea-span-6',
        'featured'   => true,
        'icon'       => 'bi-palette2',
        'icClass'    => 'sea-ic-teal',
        'title'      => 'Custom Website Design & UI/UX',
        'desc'       => 'Original Figma layouts, mobile-first grids, and conversion-focused page hierarchy crafted around your Seattle brand — never recycled templates.',
        'href'       => '/city/seattle/ui-ux-design',
        'link_label' => 'Seattle UI/UX & Website Design',
    ],
    [
        'num'        => '02',
        'span'       => 'sea-span-6',
        'featured'   => false,
        'icon'       => 'bi-code-slash',
        'icClass'    => 'sea-ic-navy',
        'title'      => 'Custom Web Development',
        'desc'       => 'Clean frontend and backend engineering in PHP, Laravel, React, or Next.js with reliable lead forms, CRM webhooks, and scalable architecture.',
        'href'       => '/city/seattle/custom-web-development',
        'link_label' => 'Seattle Custom Web Development',
    ],
    [
        'num'        => '03',
        'span'       => 'sea-span-3',
        'featured'   => false,
        'icon'       => 'bi-building-check',
        'icClass'    => 'sea-ic-emerald',
        'title'      => 'Small Business Websites',
        'desc'       => 'Practical websites for local Seattle service firms and startups focused on calls, quote requests, and clear local credibility.',
        'href'       => '/city/seattle/small-business-web-design',
        'link_label' => 'Small Business Web Design',
    ],
    [
        'num'        => '04',
        'span'       => 'sea-span-3',
        'featured'   => false,
        'icon'       => 'bi-wordpress',
        'icClass'    => 'sea-ic-sky',
        'title'      => 'WordPress Development',
        'desc'       => 'Fast, easy-to-edit custom WordPress websites structured for clean URLs, content publishing, and long-term stability.',
        'href'       => '/city/seattle/wordpress-developer',
        'link_label' => 'Seattle WordPress Developer',
    ],
    [
        'num'        => '05',
        'span'       => 'sea-span-3',
        'featured'   => false,
        'icon'       => 'bi-bag-check',
        'icClass'    => 'sea-ic-crimson',
        'title'      => 'Ecommerce Stores',
        'desc'       => 'Shopify and WooCommerce storefronts engineered for product discovery, smooth mobile checkout, and US shipping rules.',
        'href'       => '/city/seattle/ecommerce-development',
        'link_label' => 'Seattle Ecommerce Development',
    ],
    [
        'num'        => '06',
        'span'       => 'sea-span-3',
        'featured'   => false,
        'icon'       => 'bi-tools',
        'icClass'    => 'sea-ic-amber',
        'title'      => 'Contractor Websites',
        'desc'       => 'Specialized sites for King County home-service contractors built around service-area clarity, reviews, and rapid quote capture.',
        'href'       => '/city/seattle/contractor-web-design',
        'link_label' => 'Seattle Contractor Web Design',
    ],
];

// 8 Greater Seattle & Eastside Areas Served Remotely (Useful context — ZERO physical office claim)
$seattleAreas = [
    ['name' => 'Downtown Seattle', 'tag' => 'Corporate & Legal', 'desc' => 'Credibility-first corporate, legal, and advisory websites designed for executive evaluation and consultation bookings.'],
    ['name' => 'South Lake Union', 'tag' => 'Tech & SaaS',       'desc' => 'Sharp product-marketing and SaaS websites explaining complex software clearly and capturing demo requests.'],
    ['name' => 'Bellevue',         'tag' => 'Eastside B2B',      'desc' => 'Structured B2B, financial, and healthcare websites with clean navigation and CRM-connected inquiry forms.'],
    ['name' => 'Kirkland',         'tag' => 'Local & Retail',    'desc' => 'Mobile-friendly small business, waterfront hospitality, and retail websites built for local discovery.'],
    ['name' => 'Redmond',          'tag' => 'Engineering',       'desc' => 'Fast custom websites and documentation-friendly web portals for B2B vendors and technology teams.'],
    ['name' => 'Ballard',          'tag' => 'Maritime & Craft',  'desc' => 'Brand-forward websites for specialty makers, local hospitality, and marine or industrial businesses.'],
    ['name' => 'Fremont',          'tag' => 'Creative & Health', 'desc' => 'Distinctive visual identity sites for independent studios, wellness clinics, and boutique firms.'],
    ['name' => 'Capitol Hill',     'tag' => 'Hospitality',       'desc' => 'Clean mobile-first sites for restaurants, clinics, and neighborhood businesses focused on fast info and bookings.'],
];

// 6 Seattle Industries with practical website requirements
$seattleIndustries = [
    [
        'icon'  => 'bi-cpu',
        'title' => 'Technology & SaaS',
        'desc'  => 'Clear product positioning, feature architecture, documentation links, and high-intent demo request flows built for fast evaluation.',
    ],
    [
        'icon'  => 'bi-heart-pulse',
        'title' => 'Healthcare & Biotech',
        'desc'  => 'Accessible, calm interface design with structured service pages, practitioner bios, patient resources, and clear appointment paths.',
    ],
    [
        'icon'  => 'bi-hammer',
        'title' => 'Construction & Home Services',
        'desc'  => 'Service-area pages across King County, license and review placement, photo galleries, and tap-to-call mobile quote forms.',
    ],
    [
        'icon'  => 'bi-bag-heart',
        'title' => 'Retail & Specialty Food',
        'desc'  => 'Mobile-first brand storytelling and storefront UX for coffee roasters, local makers, and online retailers.',
    ],
    [
        'icon'  => 'bi-briefcase',
        'title' => 'Legal, Finance & Consulting',
        'desc'  => 'Authoritative practice-area pages, team credentials, structured FAQs, and confidential consultation inquiry capture.',
    ],
    [
        'icon'  => 'bi-compass',
        'title' => 'Maritime, Logistics & B2B',
        'desc'  => 'Structured capability overviews, downloadable spec sheets, and direct RFP or quote forms for commercial buyers.',
    ],
];

// Transparent USD Packages (Exact verified $799 / $1,499 / Custom tiers from existing live offer)
$seattlePlans = [
    [
        'name'     => 'Starter',
        'price'    => '$799',
        'numPrice' => '799',
        'label'    => 'For small businesses going online',
        'bestFor'  => 'Best for sole proprietors, local Seattle service firms, and new businesses needing a credible 5-page website.',
        'popular'  => false,
        'features' => [
            'Up to 5 Custom-Structured Pages',
            'Mobile-First Responsive Design',
            'Contact Form + Google Maps',
            'On-Page SEO & Structured Schema',
            'Google Analytics 4 (GA4) Setup',
            'SSL Certificate Configuration',
            '1 Month Post-Launch Support',
        ],
    ],
    [
        'name'     => 'Growth',
        'price'    => '$1,499',
        'numPrice' => '1499',
        'label'    => 'Most popular for growing teams',
        'bestFor'  => 'Best for established Seattle and Eastside companies needing custom UI design, WordPress CMS, and deeper technical SEO.',
        'popular'  => true,
        'features' => [
            'Up to 15 Pages with Custom UI Design',
            'WordPress CMS & Blog Setup',
            'Technical SEO Audit & Implementation',
            'Speed & Core Web Vitals Optimization',
            'WCAG Accessibility Basics',
            'Google Search Console & XML Sitemap',
            '3 Months Post-Launch Support',
        ],
    ],
    [
        'name'     => 'Enterprise',
        'price'    => 'Custom Quote',
        'numPrice' => '',
        'label'    => 'For custom apps, portals & stores',
        'bestFor'  => 'Best for custom PHP/Laravel or Next.js web applications, Shopify/WooCommerce stores, and CRM or API integrations.',
        'popular'  => false,
        'features' => [
            'Tailored Page & Feature Scope',
            'Custom Web Application or Portal',
            'Shopify / WooCommerce Store Option',
            'CRM, Payment & API Integrations',
            'Cloud Hosting & Security Guidance',
            'Dedicated Project Point of Contact',
            '6 Months Post-Launch Support',
        ],
    ],
];

// 5-Step Process
$seattleSteps = [
    ['num' => '01', 'title' => 'Discovery & Scope',    'desc' => 'Pacific Time (PST/PDT) kickoff call to clarify your Seattle audience, sitemap, and fixed-scope USD quote.'],
    ['num' => '02', 'title' => 'Wireframes & UI',      'desc' => 'Custom desktop and mobile Figma layouts aligned to your brand and inquiry goals before coding begins.'],
    ['num' => '03', 'title' => 'Clean Development',    'desc' => 'Responsive WordPress, custom PHP/Laravel, React/Next.js, or Shopify build on a private staging link.'],
    ['num' => '04', 'title' => 'SEO & Device QA',      'desc' => 'Metadata, heading hierarchy, schema validation, form testing, and cross-device mobile verification.'],
    ['num' => '05', 'title' => 'Launch & Handover',    'desc' => 'Smooth DNS cutover, SSL and Search Console setup, full admin ownership, and walkthrough training.'],
];

// 5 FAQs — Single source of truth for visible accordion AND FAQPage JSON-LD
$seattleFaqs = [
    [
        'q' => 'How much does web design cost in Seattle?',
        'a' => 'Our fixed-scope Seattle web design packages start at $799 USD for a 5-page Starter website (including mobile-first design, contact form, on-page SEO, GA4, SSL setup, and 1 month of support) and $1,499 USD for a Growth website (up to 15 pages, custom UI design, WordPress CMS, technical SEO, and 3 months of support). Custom web applications, portals, and larger ecommerce stores are quoted individually under our Enterprise tier. Third-party domains, hosting, and paid software licenses remain separate under your own accounts.',
    ],
    [
        'q' => 'How long does it take to design and build a Seattle website?',
        'a' => 'Most 5-page Starter and up-to-15-page Growth websites take roughly 2 to 4 weeks from scope sign-off and content receipt, depending on page count, custom features, and feedback turnaround. Larger custom web applications or multi-integration builds follow an agreed written milestone schedule confirmed before work starts.',
    ],
    [
        'q' => 'How do you work with Seattle clients remotely?',
        'a' => 'Chulbul Design is headquartered in Gurugram, India and delivers all Seattle and Washington projects remotely — we do not operate a physical office in Seattle, Bellevue, or Kirkland. Discovery calls, Figma walkthroughs, and staging reviews are scheduled during Seattle Pacific Time (PST/PDT) via Zoom, Google Meet, email, or WhatsApp.',
    ],
    [
        'q' => 'Do you offer specialized WordPress, ecommerce, or contractor web design in Seattle?',
        'a' => 'Yes. Alongside general Seattle web design and custom web development, we maintain dedicated services for Seattle WordPress development, Seattle ecommerce stores (Shopify and WooCommerce), small business websites, and King County contractor websites — all linked directly from this page so you can explore the exact scope you need.',
    ],
    [
        'q' => 'Will our Seattle business own the website, code, and domain after launch?',
        'a' => 'Yes. Once final milestone payment is complete, you own your domain, brand assets, copy, and custom design files. On WordPress and custom PHP/Laravel or Next.js builds, you receive 100% ownership of the source code, database, and hosting logins; on hosted platforms like Shopify, you own your store account, data, domain, and custom theme code under your Shopify subscription.',
    ],
];

// Clean 5-Schema Graph (NO duplicate Organization, NO fake Seattle address/office/reviews)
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
    'name'        => 'Web Design Seattle',
    'serviceType' => 'Custom Website Design & Web Development',
    'url'         => $canonicalUrl,
    'description' => $metaDesc,
    'areaServed'  => [
        '@type'            => 'City',
        'name'             => 'Seattle',
        'containedInPlace' => [
            '@type'            => 'AdministrativeArea',
            'name'             => 'Washington',
            'containedInPlace' => [
                '@type' => 'Country',
                'name'  => 'United States',
            ],
        ],
    ],
    'provider'         => ['@id' => 'https://www.chulbuldesign.com/#organization'],
    'availableChannel' => [
        '@type'             => 'ServiceChannel',
        'serviceUrl'        => $canonicalUrl,
        'availableLanguage' => 'English',
    ],
    'hasOfferCatalog'  => [
        '@type'           => 'OfferCatalog',
        'name'            => 'Seattle Web Design & Development Packages',
        'itemListElement' => [
            [
                '@type'         => 'Offer',
                'name'          => 'Starter Website Package (Seattle)',
                'price'         => '799',
                'priceCurrency' => 'USD',
                'itemOffered'   => [
                    '@type'       => 'Service',
                    'name'        => 'Starter Website Design (Up to 5 Pages)',
                    'description' => 'Mobile-first responsive design, up to 5 pages, contact form and Google Maps, on-page SEO and schema, GA4, SSL setup, and 1 month support.',
                ],
            ],
            [
                '@type'         => 'Offer',
                'name'          => 'Growth Website Package (Seattle)',
                'price'         => '1499',
                'priceCurrency' => 'USD',
                'itemOffered'   => [
                    '@type'       => 'Service',
                    'name'        => 'Growth Website Design & WordPress CMS (Up to 15 Pages)',
                    'description' => 'Custom UI design, up to 15 pages, WordPress CMS and blog, technical SEO, speed optimization, WCAG basics, Search Console, and 3 months support.',
                ],
            ],
            [
                '@type'       => 'Offer',
                'name'        => 'Enterprise Custom Web Development (Seattle)',
                'itemOffered' => [
                    '@type'       => 'Service',
                    'name'        => 'Custom Web Application, Portal or Ecommerce Development',
                    'description' => 'Custom PHP/Laravel, React/Next.js, Shopify/WooCommerce, and API/CRM integrations quoted in USD.',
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
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Web Design Seattle', 'item' => $canonicalUrl],
    ],
];

$faqSchema = [
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(static fn(array $faq): array => [
        '@type'          => 'Question',
        'name'           => $faq['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
    ], $seattleFaqs),
];

// Header flags: single charset, single Organization, zero misleading Seattle geo coordinates, uses site-wide Xmind + Inter from header.php
$cbd_page_has_charset       = true;
$cbd_skip_global_org_schema = true;
$cbd_defer_custom_css       = true;
$cbd_skip_header_fonts      = false;
$page_robots                = 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1';
$page_styles                = ['/assets/css/city-seattle.css'];
$_geo_meta                  = null; // Never emit misleading physical Seattle office coordinates
$cbd_geo_page = [
    'url'         => $canonicalUrl,
    'name'        => $pageTitle,
    'description' => $metaDesc,
    'inLanguage'  => 'en-US',
    'about'       => [
        'Web Design Seattle',
        'Website Design Seattle',
        'Web Development Seattle',
        'Custom Web Development Seattle',
    ],
    'speakable'   => ['h1', '#sea-intro-summary', '.sea-summary-box', '#faq'],
];
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="utf-8">
    <title><?= $esc($pageTitle) ?></title>
    <meta name="description" content="<?= $esc($metaDesc) ?>">
    <link rel="canonical" href="<?= $esc($canonicalUrl) ?>">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_US">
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

    <!-- Structured Data: Organization + Service + BreadcrumbList + FAQPage (+ WebPage via header.php) -->
    <script type="application/ld+json"><?= json_encode($organizationSchema, $jf) ?></script>
    <script type="application/ld+json"><?= json_encode($serviceSchema, $jf) ?></script>
    <script type="application/ld+json"><?= json_encode($breadcrumbSchema, $jf) ?></script>
    <script type="application/ld+json"><?= json_encode($faqSchema, $jf) ?></script>

    <?php require __DIR__ . '/header.php'; ?>

<div class="sea-page">

    <!-- ═══════════════════════════════════════════════
         1. SEATTLE EMERALD CITY FLAGSHIP HERO + INSTANT QUOTE FORM
    ═══════════════════════════════════════════════ -->
    <section class="sea-hero" aria-labelledby="sea-h1">
        <div class="sea-glow-1" aria-hidden="true"></div>
        <div class="sea-glow-2" aria-hidden="true"></div>
        <div class="sea-glow-3" aria-hidden="true"></div>
        <div class="sea-grid-bg" aria-hidden="true"></div>

        <!-- Subtle Seattle Skyline (Space Needle + Mount Rainier + Puget Sound Wave) -->
        <svg class="sea-skyline-bg" viewBox="0 0 1440 240" preserveAspectRatio="xMidYMax slice" aria-hidden="true" focusable="false">
            <path d="M0 240 L0 178 Q190 124 380 164 Q560 90 730 146 Q920 118 1120 158 Q1290 128 1440 166 L1440 240 Z" fill="rgba(20,184,166,0.08)"/>
            <!-- Subtle Space Needle silhouette -->
            <g fill="rgba(255,255,255,0.09)">
                <rect x="268" y="34" width="3" height="24"/>
                <ellipse cx="269.5" cy="64" rx="34" ry="7"/>
                <ellipse cx="269.5" cy="70" rx="22" ry="4"/>
                <path d="M262 72 L254 195 L261 195 L267 72 Z M277 72 L285 195 L278 195 L272 72 Z M268 72 L268 195 L271 195 L271 72 Z"/>
            </g>
            <!-- Puget Sound subtle wave ribbon -->
            <path d="M0 205 C240 185 460 226 720 204 C980 182 1210 222 1440 198 L1440 240 L0 240 Z" fill="rgba(0,139,139,0.16)"/>
        </svg>

        <div class="sea-wrap">
            <div class="sea-hero-split">
                <!-- Left: Primary Seattle Web Design Value Proposition -->
                <div>
                    <nav class="sea-crumb" aria-label="Breadcrumb">
                        <a href="<?= $base ?>/">Home</a>
                        <span aria-hidden="true">/</span>
                        <span aria-current="page">Web Design Seattle</span>
                    </nav>

                    <div>
                        <span class="sea-live-pill">
                            <?= $renderUsFlag() ?>
                            <span>Seattle, WA · Remote</span>
                            <span aria-hidden="true">·</span>
                            <span class="sea-tz-clock" id="seaLiveClock">Seattle PT</span>
                        </span>
                    </div>

                    <h1 id="sea-h1" class="sea-h1">
                        Web Design Seattle – <span class="sea-h1-accent">Custom Websites &amp; Web Development from $799</span>
                    </h1>

                    <p class="sea-hero-lead">
                        Partner with a dedicated <strong>Seattle web design</strong> and <strong>custom web development</strong> team without local agency overhead. Headquartered in Gurugram, India, Chulbul Design builds mobile-first business websites, WordPress platforms, custom web apps, and online stores for companies across Seattle, Bellevue, and Kirkland — with clear USD packages starting from <strong>$799</strong> and scheduled reviews in Pacific Time (PST/PDT).
                    </p>

                    <div class="sea-hero-ctas">
                        <a href="#seattle-quote-form" class="sea-btn sea-btn-crimson">
                            <i class="bi bi-file-earmark-text-fill" aria-hidden="true"></i> Get a Free Seattle Quote
                        </a>
                        <a href="#pricing" class="sea-btn sea-btn-glass">
                            Compare USD Packages <i class="bi bi-arrow-down" aria-hidden="true"></i>
                        </a>
                    </div>

                    <ul class="sea-trust-list" aria-label="Seattle remote delivery commitments">
                        <li><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Remote delivery from Gurugram, India</li>
                        <li><i class="bi bi-clock-fill" aria-hidden="true"></i> Meetings in Pacific Time (PST/PDT)</li>
                        <li><i class="bi bi-shield-check" aria-hidden="true"></i> Written fixed-scope USD quote</li>
                    </ul>
                </div>

                <!-- Right: Instant Seattle Project Quote Card -->
                <div id="seattle-quote-form" class="sea-form-shell">
                    <div class="sea-form-card">
                        <div class="sea-form-head">
                            <span class="sea-form-kicker"><?= $renderUsFlag() ?> Free Written USD Proposal</span>
                            <div class="sea-form-title">Start Your Seattle Website Project</div>
                            <p class="sea-form-sub">Share your goals — we reply during Seattle Pacific Time with honest platform advice and a fixed USD quote.</p>
                        </div>

                        <form id="cityQuoteForm" action="<?= $base ?>/lead-submit.php" method="post" class="sea-form-stack">
                            <input type="text" name="_hp" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                            <input type="hidden" name="source" value="city-seattle-main">
                            <input type="hidden" name="city" value="Seattle">
                            <input type="hidden" name="page_url" value="<?= $esc($canonicalUrl) ?>">
                            <input type="hidden" name="form_version" value="city-seattle-v3">

                            <div class="sea-form-row">
                                <div class="sea-field">
                                    <label for="seaName">Your Name *</label>
                                    <input id="seaName" class="sea-input" type="text" name="name" autocomplete="name" required>
                                </div>
                                <div class="sea-field">
                                    <label for="seaBiz">Business Name *</label>
                                    <input id="seaBiz" class="sea-input" type="text" name="business" autocomplete="organization" maxlength="160" required>
                                </div>
                            </div>

                            <div class="sea-form-row">
                                <div class="sea-field">
                                    <label for="seaPhone">Phone / WhatsApp (+1) *</label>
                                    <input id="seaPhone" class="sea-input" type="tel" name="phone" autocomplete="tel" maxlength="24" required>
                                </div>
                                <div class="sea-field">
                                    <label for="seaEmail">Work Email</label>
                                    <input id="seaEmail" class="sea-input" type="email" name="email" autocomplete="email">
                                </div>
                            </div>

                            <div class="sea-field">
                                <label for="seattleServiceSelect">What are you looking to build?</label>
                                <select id="seattleServiceSelect" class="sea-input" name="service">
                                    <option value="Starter Website ($799)">Starter Business Website ($799 · up to 5 pages)</option>
                                    <option value="Growth Website ($1,499)">Growth Website + WordPress CMS ($1,499 · up to 15 pages)</option>
                                    <option value="Custom Web Development">Custom Web Development (PHP, Laravel, React, Next.js)</option>
                                    <option value="Seattle Ecommerce Store">Ecommerce Store (Shopify or WooCommerce)</option>
                                    <option value="Contractor / Home Services Website">Contractor &amp; Home Services Website</option>
                                    <option value="Website Redesign & SEO">Website Redesign &amp; Technical SEO</option>
                                </select>
                            </div>

                            <div class="sea-field">
                                <label for="seaMsg">Project details &amp; current URL (optional)</label>
                                <textarea id="seaMsg" class="sea-input" name="message" rows="2" maxlength="1000" placeholder="e.g. Seattle service firm or startup, ~8 pages, redesign or new launch, target timeframe"></textarea>
                            </div>

                            <button id="cityQuoteSubmit" type="submit" class="sea-btn sea-btn-crimson" style="width:100%;">
                                <i class="bi bi-send-fill" aria-hidden="true"></i> Request Free Seattle Quote
                            </button>
                            <div id="cityQuoteMessage" class="sea-form-msg" role="status" aria-live="polite" hidden></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         2. SEATTLE WEB DESIGN INTRO + EMERALD CHECKLIST + QUICK FACTS
    ═══════════════════════════════════════════════ -->
    <section class="sea-sec" aria-labelledby="sea-intro-h2">
        <div class="sea-wrap">
            <div class="sea-intro-grid">
                <div id="sea-intro-summary">
                    <span class="sea-kicker"><i class="bi bi-compass-fill" aria-hidden="true"></i> Web Design Company Serving Seattle</span>
                    <h2 id="sea-intro-h2" class="sea-h2">
                        Web Design and Website Development for <span class="sea-grad">Seattle Businesses</span>
                    </h2>
                    <div class="sea-prose">
                        <p>
                            Seattle buyers expect fast, clear, mobile-ready websites — whether they are evaluating a South Lake Union SaaS product, hiring an Eastside consultant, or requesting a quote from a local King County contractor. Outdated layouts, confusing navigation, and slow mobile pages quietly hand high-intent inquiries to competitors.
                        </p>
                        <p>
                            Our <strong>web design Seattle</strong> and <strong>website development Seattle</strong> services combine custom UI design, clean semantic code, and practical technical SEO in one accountable workflow. Chulbul Design is headquartered in Gurugram, India and serves Seattle, Bellevue, Kirkland, and Redmond remotely — we do not operate a physical Washington office, which keeps our USD packages lean starting from <strong>$799</strong> while giving you direct designer and developer access during Pacific Time (PST/PDT).
                        </p>
                        <p>
                            Looking for a focused specialist scope? Jump straight to our dedicated pages for <a href="<?= $base ?>/city/seattle/small-business-web-design">Seattle small business web design</a>, <a href="<?= $base ?>/city/seattle/wordpress-developer">Seattle WordPress development</a>, <a href="<?= $base ?>/city/seattle/ecommerce-development">Seattle ecommerce development</a>, or <a href="<?= $base ?>/city/seattle/contractor-web-design">Seattle contractor web design</a>.
                        </p>
                    </div>
                </div>

                <aside class="sea-checklist-card" aria-label="What defines our Seattle web design approach">
                    <div class="sea-pat-waves" aria-hidden="true"></div>
                    <span class="sea-kicker is-gold" style="margin-bottom:6px;">
                        Pacific Northwest Standards
                    </span>
                    <div class="sea-checklist-title">Built for speed, clarity, and long-term ownership.</div>
                    <p>Every Seattle website project is scoped cleanly in USD before a single mockup or line of code starts.</p>
                    <ul>
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>Transparent USD tiers: Starter $799 · Growth $1,499 · Enterprise</span></li>
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>Custom mobile-first Figma designs reviewed in Pacific Time</span></li>
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>Clean SEO headings, JSON-LD schema &amp; spam-safe inquiry forms</span></li>
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>Full client ownership of domain, website &amp; admin credentials</span></li>
                    </ul>
                </aside>
            </div>

            <!-- Quick Facts Box — Real USD Prices -->
            <div class="sea-summary-box" style="margin-top:38px;" aria-label="Quick facts: web design Seattle">
                <div class="sea-summary-kicker"><?= $renderUsFlag() ?> Quick Facts · Web Design &amp; Development in Seattle</div>
                <p class="sea-summary-text">
                    Chulbul Design provides custom website design and web development for Seattle, Bellevue, Kirkland, and King County businesses — delivered remotely from Gurugram, India with Pacific Time (PST/PDT) meetings and transparent USD packages starting at $799.
                </p>
                <div class="sea-summary-grid">
                    <div class="sea-summary-cell"><span>Pricing Range (USD)</span><strong>Starter $799 · Growth $1,499 · Custom</strong></div>
                    <div class="sea-summary-cell"><span>Typical Timeline</span><strong>~2 to 4 weeks (Starter / Growth)</strong></div>
                    <div class="sea-summary-cell"><span>Service Area</span><strong>Seattle, Bellevue, Kirkland, WA (Remote)</strong></div>
                    <div class="sea-summary-cell"><span>Delivery HQ</span><strong>Gurugram, India (Pacific Time calls)</strong></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         3. SEATTLE WEB DESIGN & DEVELOPMENT SERVICES (Concise Bento Linking to 4 Existing Subpages)
    ═══════════════════════════════════════════════ -->
    <section id="services" class="sea-sec sea-sec-mist" aria-labelledby="sea-services-h2">
        <div class="sea-wrap">
            <div class="sea-head">
                <span class="sea-kicker"><?= $renderUsFlag() ?> Broad Scope + Dedicated Subpages</span>
                <h2 id="sea-services-h2" class="sea-h2">
                    Web Design &amp; Development <span class="sea-grad">Services in Seattle</span>
                </h2>
                <p class="sea-lead">
                    Start with our broad Seattle website design overview below, or open any of our six dedicated Seattle service pages for deeper platform, UI/UX, and engineering details.
                </p>
            </div>

            <div class="sea-bento-grid">
                <?php foreach ($seattleServices as $svc): ?>
                <article class="sea-bento-card <?= $esc($svc['span']) ?><?= $svc['featured'] ? ' is-featured' : '' ?>">
                    <?php if ($svc['featured']): ?>
                    <div class="sea-pat-waves" aria-hidden="true"></div>
                    <?php endif; ?>
                    <div class="sea-bento-top">
                        <span class="sea-icon-box <?= $esc($svc['icClass']) ?>" aria-hidden="true"><i class="bi <?= $esc($svc['icon']) ?>"></i></span>
                        <span class="sea-bento-num"><?= $esc($svc['num']) ?></span>
                    </div>
                    <h3><?= $esc($svc['title']) ?></h3>
                    <p><?= $esc($svc['desc']) ?></p>
                    <a href="<?= $esc($base . $svc['href']) ?>" class="sea-bento-link">
                        <?= $esc($svc['link_label']) ?> <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         4. SEATTLE & EASTSIDE REMOTE SERVICE AREAS (Zero physical office claim)
    ═══════════════════════════════════════════════ -->
    <section id="areas" class="sea-sec" aria-labelledby="sea-areas-h2">
        <div class="sea-wrap">
            <div class="sea-head">
                <span class="sea-kicker"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Greater Seattle Remote Coverage</span>
                <h2 id="sea-areas-h2" class="sea-h2">
                    Serving Seattle, Bellevue, Kirkland &amp; <span class="sea-grad">King County Remotely</span>
                </h2>
                <p class="sea-lead">
                    All projects are delivered remotely by our Gurugram, India team (we do not maintain a physical office in Seattle or Washington). We tailor page structure, copy, and local SEO around the Puget Sound neighborhoods your business serves.
                </p>
            </div>

            <div class="sea-area-grid">
                <?php foreach ($seattleAreas as $area): ?>
                <article class="sea-area-card">
                    <div class="sea-area-top">
                        <h3><?= $esc($area['name']) ?></h3>
                        <span class="sea-area-tag"><?= $esc($area['tag']) ?></span>
                    </div>
                    <p><?= $esc($area['desc']) ?></p>
                    <?php if ($area['name'] === 'Kirkland'): ?>
                    <a href="<?= $base ?>/city/kirkland" style="display:inline-flex;align-items:center;gap:5px;margin-top:10px;font-size:.86rem;font-weight:700;color:#076666;text-decoration:underline;text-underline-offset:3px">Kirkland Web Design <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                    <?php endif; ?>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         5. INDUSTRIES WE SERVE IN SEATTLE (DARK PUGET NAVY BAND)
    ═══════════════════════════════════════════════ -->
    <section id="industries" class="sea-sec sea-sec-navy" aria-labelledby="sea-ind-h2">
        <div class="sea-pat-waves" aria-hidden="true"></div>
        <div class="sea-wrap">
            <div class="sea-head">
                <span class="sea-kicker is-gold"><i class="bi bi-buildings" aria-hidden="true"></i> Industry Experience</span>
                <h2 id="sea-ind-h2" class="sea-h2">
                    Industries We Build For Across <span class="sea-grad">Seattle &amp; Puget Sound</span>
                </h2>
                <p class="sea-lead">
                    We adapt layout hierarchy, trust signals, and inquiry workflows to match how buyers actually evaluate businesses in your sector.
                </p>
            </div>

            <div class="sea-ind-grid">
                <?php foreach ($seattleIndustries as $ind): ?>
                <article class="sea-ind-card">
                    <span class="sea-ind-icon" aria-hidden="true"><i class="bi <?= $esc($ind['icon']) ?>"></i></span>
                    <h3><?= $esc($ind['title']) ?></h3>
                    <p><?= $esc($ind['desc']) ?></p>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         6. 5-STEP INTERACTIVE SEATTLE WEB DESIGN PROCESS
    ═══════════════════════════════════════════════ -->
    <section id="process" class="sea-sec sea-sec-mist" aria-labelledby="sea-process-h2">
        <div class="sea-wrap">
            <div class="sea-head">
                <span class="sea-kicker"><i class="bi bi-diagram-3-fill" aria-hidden="true"></i> Clear Remote Workflow</span>
                <h2 id="sea-process-h2" class="sea-h2">
                    Our 5-Step Seattle <span class="sea-grad">Web Design &amp; Development Process</span>
                </h2>
                <p class="sea-lead">
                    Structured milestones with Figma approvals and private staging reviews in Pacific Time — typically 2 to 4 weeks for Starter and Growth websites once content is ready.
                </p>
            </div>

            <div class="sea-timeline" data-sea-timeline>
                <div class="sea-timeline-rail" aria-hidden="true">
                    <span class="sea-timeline-fill" data-sea-timeline-fill></span>
                </div>
                <?php foreach ($seattleSteps as $idx => $step): ?>
                <article class="sea-step-card<?= $idx === 0 ? ' is-active' : '' ?>" data-sea-step="<?= $idx ?>">
                    <span class="sea-step-num"><?= $esc($step['num']) ?></span>
                    <h3><?= $esc($step['title']) ?></h3>
                    <p><?= $esc($step['desc']) ?></p>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         7. SEATTLE WEB DESIGN PRICING & USD PACKAGES ($799 / $1,499 / Custom)
    ═══════════════════════════════════════════════ -->
    <section id="pricing" class="sea-sec" aria-labelledby="sea-pricing-h2">
        <div class="sea-wrap">
            <div class="sea-head">
                <span class="sea-kicker"><?= $renderUsFlag() ?> Transparent USD Pricing</span>
                <h2 id="sea-pricing-h2" class="sea-h2">
                    Seattle Web Design Pricing &amp; <span class="sea-grad">Transparent USD Packages</span>
                </h2>
                <p class="sea-lead">
                    Clear one-time project fees in US Dollars (USD) with written milestones — no hidden agency markups or surprise retainers.
                </p>
            </div>

            <div class="sea-pricing-grid">
                <?php foreach ($seattlePlans as $plan): ?>
                <article class="sea-price-card<?= $plan['popular'] ? ' is-popular' : '' ?>">
                    <?php if ($plan['popular']): ?>
                    <div class="sea-pat-waves" aria-hidden="true"></div>
                    <span class="sea-pop-badge">Most Popular</span>
                    <?php endif; ?>
                    <div class="sea-price-name"><?= $esc($plan['name']) ?></div>
                    <div class="sea-price-sub"><?= $esc($plan['label']) ?></div>
                    <div class="sea-price-val"><?= $esc($plan['price']) ?></div>
                    <p class="sea-best-for"><?= $esc($plan['bestFor']) ?></p>

                    <ul class="sea-price-list">
                        <?php foreach ($plan['features'] as $f): ?>
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span><?= $esc($f) ?></span></li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="sea-price-actions">
                        <a href="#seattle-quote-form"
                           class="sea-btn <?= $plan['popular'] ? 'sea-btn-crimson' : 'sea-btn-teal' ?>"
                           style="width:100%;"
                           data-sea-select-plan="<?= $esc($plan['name'] === 'Starter' ? 'Starter Website ($799)' : ($plan['name'] === 'Growth' ? 'Growth Website ($1,499)' : 'Custom Web Development')) ?>">
                            Request <?= $esc($plan['name']) ?> Quote
                        </a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>

            <div class="sea-pricing-note">
                <i class="bi bi-info-circle-fill" aria-hidden="true"></i>
                <div>
                    <strong>Transparent Third-Party Expenses:</strong> Domain registration, web hosting, business email, paid plugins, or Shopify monthly plans stay registered in your own business name and are billed directly by those providers — always outlined clearly in your written USD proposal.
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         8. HONEST LIVE PORTFOLIO SHOWCASE (NON-SEATTLE DISCLOSURE)
    ═══════════════════════════════════════════════ -->
    <div style="background:#ffffff;padding:12px 24px 0;">
        <div class="sea-proof-banner" role="note" aria-label="Portfolio project location disclosure">
            <i class="bi bi-info-circle-fill" aria-hidden="true"></i>
            <div>
                <strong>Verified Portfolio Disclosure:</strong> The live websites showcased below — including <strong>SSF Global</strong> (Next.js bilingual healthcare platform), <strong>Ayla Solutions</strong> (headless B2B consultancy), <strong>Brunswick Fur Food</strong> (Melbourne, Australia Shopify store), <strong>SandeshSetu</strong> (SaaS platform), and <strong>Pride &amp; Justice</strong> (legal firm website) — are genuine international and Australian client projects (not Seattle-based clients) included to demonstrate our design and engineering craft.
            </div>
        </div>
    </div>
    <?php
    require_once __DIR__ . '/portfolio-showcase.php';
    cbd_render_portfolio_showcase([
        'id'           => 'portfolio',
        'eyebrow'      => 'Selected Work',
        'title'        => 'Selected Website Design & Development Portfolio',
        'subtitle'     => 'Inspect live desktop and mobile websites across B2B, SaaS, professional services, and ecommerce — genuine non-Seattle client builds with zero fabricated metrics.',
        'start_slug'   => 'ssf-global',
        'only_slugs'   => ['ssf-global', 'ayla-solutions', 'sandeshsetu', 'prideandjustice', 'brunswick-fur-food', 'tuitionly'],
        'hide_metrics' => true,
        'note'         => 'Genuine international & Australian portfolio projects delivered remotely by Chulbul Design.',
    ]);
    ?>

    <!-- ═══════════════════════════════════════════════
         9. DEDICATED SEATTLE SUBPAGES & LOCAL PLANNING GUIDES
    ═══════════════════════════════════════════════ -->
    <section id="resources" class="sea-sec sea-sec-mist" aria-labelledby="sea-res-h2">
        <div class="sea-wrap">
            <div class="sea-head">
                <span class="sea-kicker"><i class="bi bi-journal-richtext" aria-hidden="true"></i> Specialized Pages &amp; Guides</span>
                <h2 id="sea-res-h2" class="sea-h2">
                    Explore Specialized Seattle Services &amp; <span class="sea-grad">Local Guides</span>
                </h2>
                <p class="sea-lead">
                    Review our dedicated Seattle service pages and Pacific Northwest planning guides to compare platforms, scope requirements, and budget accurately.
                </p>
            </div>

            <div class="sea-res-grid">
                <?php foreach ($seattleSubpages as $sp): ?>
                <a href="<?= $esc($base . $sp['href']) ?>" class="sea-res-card is-subpage">
                    <span class="sea-res-badge"><?= $esc($sp['tag']) ?></span>
                    <h3><?= $esc($sp['title']) ?></h3>
                    <p><?= $esc($sp['desc']) ?></p>
                    <span class="sea-res-cta"><?= $esc($sp['link_label']) ?> <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
                </a>
                <?php endforeach; ?>

                <?php foreach (array_slice($seattleBlogs, 0, 4) as $bl): ?>
                <a href="<?= $esc($base . (string)($bl['href'] ?? '')) ?>" class="sea-res-card">
                    <span class="sea-res-badge is-guide"><?= $esc((string)($bl['category'] ?? 'Seattle Guide')) ?></span>
                    <h3><?= $esc((string)($bl['title'] ?? '')) ?></h3>
                    <p><?= $esc((string)($bl['excerpt'] ?? '')) ?></p>
                    <span class="sea-res-cta">Read Guide <i class="bi bi-arrow-up-right" aria-hidden="true"></i></span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         10. SPLIT FAQ SECTION (SYNCED 1:1 WITH FAQPage JSON-LD)
    ═══════════════════════════════════════════════ -->
    <section id="faq" class="sea-sec" aria-labelledby="sea-faq-h2">
        <div class="sea-wrap">
            <div class="sea-faq-split">
                <div class="sea-faq-aside">
                    <span class="sea-kicker"><i class="bi bi-question-circle-fill" aria-hidden="true"></i> Straight Answers</span>
                    <h2 id="sea-faq-h2" class="sea-h2">
                        Web Design Seattle – <span class="sea-grad">Frequently Asked Questions</span>
                    </h2>
                    <p class="sea-lead" style="margin-bottom:22px;">
                        Honest answers on USD pricing, realistic timelines, remote Pacific Time collaboration, and full website ownership.
                    </p>
                    <a href="#seattle-quote-form" class="sea-btn sea-btn-teal">
                        Ask About Your Project <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="sea-faq-list">
                    <?php foreach ($seattleFaqs as $i => $faq): ?>
                    <details class="sea-faq-item"<?= $i === 0 ? ' open' : '' ?>>
                        <summary>
                            <h3 class="sea-faq-h3"><?= $esc($faq['q']) ?></h3>
                            <span class="sea-faq-plus" aria-hidden="true"><i class="bi bi-plus-lg"></i></span>
                        </summary>
                        <div class="sea-faq-body"><?= $esc($faq['a']) ?></div>
                    </details>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         11. EMERALD HARBOUR FINAL CTA PANEL + NEARBY US CITIES
    ═══════════════════════════════════════════════ -->
    <section class="sea-sec sea-sec-mist" style="padding-top:52px;" aria-labelledby="sea-cta-h2">
        <div class="sea-wrap">
            <div class="sea-cta-panel">
                <div class="sea-pat-waves" aria-hidden="true"></div>
                <div class="sea-cta-copy">
                    <span class="sea-kicker is-gold">
                        <?= $renderUsFlag() ?> Ready to Get Started?
                    </span>
                    <h2 id="sea-cta-h2">Get a Clear USD Quote for Your <span class="sea-h1-accent">Seattle Website Project</span></h2>
                    <p>
                        Share your business goals, approximate page count, or redesign URL — our Gurugram team will reply during Pacific Time (PST/PDT) with practical platform advice and a fixed-scope USD proposal.
                    </p>
                    <div class="sea-cta-checks">
                        <span><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Starter From $799 USD</span>
                        <span><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Pacific Time (PST/PDT) Calls</span>
                        <span><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Written Milestone Scope</span>
                        <span><i class="bi bi-check-circle-fill" aria-hidden="true"></i> 100% Client Ownership</span>
                    </div>
                </div>
                <div class="sea-cta-actions">
                    <a href="#seattle-quote-form" class="sea-btn sea-btn-crimson">
                        <i class="bi bi-file-earmark-text" aria-hidden="true"></i> Request Free Seattle Quote
                    </a>
                    <a href="https://wa.me/919990548795?text=Hi%20Chulbul%20Design%2C%20I%20would%20like%20a%20web%20design%20quote%20for%20my%20Seattle%20business."
                       target="_blank" rel="noopener noreferrer" class="sea-btn sea-btn-glass">
                        <i class="bi bi-whatsapp" aria-hidden="true"></i> WhatsApp Us
                    </a>
                </div>
            </div>

            <div class="sea-nearby-wrap">
                <div class="sea-nearby-label">Other US Cities We Serve Remotely</div>
                <div class="sea-nearby-pills">
                    <?php foreach ($relatedCities as $cname => $cslug): ?>
                    <a href="<?= $esc($base . '/city/' . $cslug) ?>" class="sea-nearby-pill">
                        <i class="bi bi-geo-alt-fill" aria-hidden="true"></i> <?= $esc($cname) ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

</div>

<script>
(() => {
    // 1. Live Seattle Pacific Time Clock (America/Los_Angeles — PST/PDT auto)
    const clockEl = document.getElementById('seaLiveClock');
    if (clockEl && typeof Intl !== 'undefined' && Intl.DateTimeFormat) {
        const tick = () => {
            try {
                const t = new Intl.DateTimeFormat('en-US', {
                    timeZone: 'America/Los_Angeles',
                    hour: 'numeric',
                    minute: '2-digit',
                    hour12: true,
                    timeZoneName: 'short'
                }).format(new Date());
                clockEl.textContent = 'Seattle ' + t;
            } catch (e) {}
        };
        tick();
        setInterval(tick, 60000);
    }

    // 2. Interactive 5-step process progress
    const tl = document.querySelector('[data-sea-timeline]');
    if (tl) {
        const steps = Array.from(tl.querySelectorAll('[data-sea-step]'));
        const fill = tl.querySelector('[data-sea-timeline-fill]');
        const setStep = (idx) => {
            steps.forEach((s, i) => s.classList.toggle('is-active', i <= idx));
            if (fill && steps.length > 1) {
                fill.style.width = ((idx / (steps.length - 1)) * 100) + '%';
            }
        };
        steps.forEach((s, i) => {
            s.addEventListener('mouseenter', () => setStep(i));
            s.addEventListener('click', () => setStep(i));
        });
    }

    // 3. Pricing card plan pre-selection
    document.querySelectorAll('[data-sea-select-plan]').forEach((el) => {
        el.addEventListener('click', () => {
            const sel = document.getElementById('seattleServiceSelect');
            const val = el.getAttribute('data-sea-select-plan');
            if (sel && val) {
                for (let i = 0; i < sel.options.length; i++) {
                    if (sel.options[i].value === val) {
                        sel.selectedIndex = i;
                        break;
                    }
                }
            }
        });
    });

    // 4. Seattle Lead Form AJAX Submission (lead-submit.php)
    const form = document.getElementById('cityQuoteForm');
    if (!form) return;
    const button = document.getElementById('cityQuoteSubmit');
    const status = document.getElementById('cityQuoteMessage');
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

            status.className = 'sea-form-msg is-success';
            status.append(document.createTextNode('Thank you! Your Seattle website inquiry has been received. We will reply during Pacific Time (PST/PDT) business hours.'));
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
            status.className = 'sea-form-msg is-error';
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
