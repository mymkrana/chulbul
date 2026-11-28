<?php
declare(strict_types=1);

/**
 * Shared Sydney Service Spoke Renderer
 * Renders dedicated /city/sydney/{service} spoke pages using the unified Sydney Flag + Harbour
 * visual system (matching /city/sydney/ecommerce-development & /city/sydney/small-business-web-design).
 * Expects $spokeConfig array loaded by the specific spoke file.
 */

if (!isset($spokeConfig) || !is_array($spokeConfig)) {
    http_response_code(500);
    exit;
}

$slug = (string)$spokeConfig['slug'];
if (cbd_is_direct_script_request('city-spoke.php')) {
    cbd_redirect_path('/city/sydney/' . $slug);
}

$base = cbd_base_path();
$esc  = static fn(mixed $v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');

// Crisp, complete, uncovered miniature Australian National Flag SVG (2:1 official ratio, PM&C compliant, unique clipPath IDs)
$auFlagIndex = 0;
$renderAuFlag = static function () use (&$auFlagIndex, $slug): string {
    $auFlagIndex++;
    $cid = 'auSpoke_' . preg_replace('/[^a-z0-9]/i', '', $slug) . '_' . $auFlagIndex;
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

$canonicalUrl  = 'https://www.chulbuldesign.com/city/sydney/' . $slug;
$pageTitle     = (string)$spokeConfig['title'];
$metaDesc      = (string)$spokeConfig['meta_desc'];
$shareImage    = (string)$spokeConfig['share_image'];
$shareImageAlt = (string)$spokeConfig['share_image_alt'];
$faqs          = $spokeConfig['faqs'];

// Clean 5-Schema Graph (NO duplicate Organization, NO fake Sydney office/address/reviews)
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
    'name'        => (string)$spokeConfig['schema_service_name'],
    'serviceType' => (string)$spokeConfig['schema_service_type'],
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
    'provider'         => ['@id' => 'https://www.chulbuldesign.com/#organization'],
    'availableChannel' => [
        '@type'             => 'ServiceChannel',
        'serviceUrl'        => $canonicalUrl,
        'availableLanguage' => 'English',
    ],
    'hasOfferCatalog'  => [
        '@type'           => 'OfferCatalog',
        'name'            => (string)$spokeConfig['schema_catalog_name'],
        'itemListElement' => array_map(
            static fn(array $o): array => [
                '@type'       => 'Offer',
                'itemOffered' => [
                    '@type' => 'Service',
                    'name'  => $o['name'],
                ],
            ],
            $spokeConfig['schema_offers']
        ),
    ],
];

$breadcrumbSchema = [
    '@context'        => 'https://schema.org',
    '@type'           => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://www.chulbuldesign.com/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Sydney Web Design', 'item' => 'https://www.chulbuldesign.com/city/sydney'],
        ['@type' => 'ListItem', 'position' => 3, 'name' => (string)$spokeConfig['breadcrumb_label'], 'item' => $canonicalUrl],
    ],
];

$faqSchema = [
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(static fn(array $faq): array => [
        '@type'          => 'Question',
        'name'           => $faq['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
    ], $faqs),
];

// Header flags: single charset, single Organization, zero misleading geo.* meta, optimal CSS loading
$cbd_page_has_charset       = true;
$cbd_skip_global_org_schema = true;
$cbd_defer_custom_css       = true;
$cbd_skip_header_fonts      = true;
$page_robots                = 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1';
$page_styles                = ['/assets/css/city-sydney-small-business.css'];
$_geo_meta                  = null; // Never emit misleading Sydney office coordinates
$cbd_geo_page = [
    'url'         => $canonicalUrl,
    'name'        => $pageTitle,
    'description' => $metaDesc,
    'inLanguage'  => 'en-AU',
    'about'       => $spokeConfig['schema_about'],
    'speakable'   => ['h1', '#sydsb-intro-summary', '#faq'],
];

$heroStates = $spokeConfig['hero_preview']['states'];
$firstKey   = array_key_first($heroStates);
$firstState = $heroStates[$firstKey];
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
         1. SYDNEY SPOKE HERO + SERVICE-SPECIFIC INTERACTIVE PREVIEW
    ═══════════════════════════════════════════════ -->
    <section class="sydsb-hero" aria-labelledby="sydsb-h1">
        <div class="sydsb-glow-1" aria-hidden="true"></div>
        <div class="sydsb-glow-2" aria-hidden="true"></div>
        <div class="sydsb-glow-3" aria-hidden="true"></div>
        <div class="sydsb-hero-grid-bg" aria-hidden="true"></div>

        <div class="sydsb-wrap">
            <div class="sydsb-hero-split">
                <div>
                    <nav class="sydsb-crumb" aria-label="Breadcrumb">
                        <a href="<?= $base ?>/">Home</a>
                        <span aria-hidden="true">/</span>
                        <a href="<?= $base ?>/city/sydney">Sydney Web Design</a>
                        <span aria-hidden="true">/</span>
                        <span aria-current="page"><?= $esc($spokeConfig['breadcrumb_label']) ?></span>
                    </nav>

                    <div>
                        <span class="sydsb-live-pill">
                            <?= $renderAuFlag() ?>
                            <span><?= $esc($spokeConfig['hero_pill']) ?></span>
                            <span aria-hidden="true">·</span>
                            <span class="sydsb-tz-clock" id="sydsbLiveClock">Sydney AEST/AEDT</span>
                        </span>
                    </div>

                    <h1 id="sydsb-h1" class="sydsb-h1">
                        <?= $esc($spokeConfig['h1_main']) ?> <span class="sydsb-h1-accent"><?= $esc($spokeConfig['h1_accent']) ?></span>
                    </h1>

                    <p class="sydsb-hero-lead"><?= $spokeConfig['hero_lead_html'] ?></p>

                    <div class="sydsb-hero-ctas">
                        <a href="#project-enquiry" class="sydsb-btn sydsb-btn-red">
                            <i class="bi <?= $esc($spokeConfig['cta_icon']) ?>" aria-hidden="true"></i> <?= $esc($spokeConfig['primary_cta']) ?>
                        </a>
                        <a href="<?= $base ?>/city/sydney" class="sydsb-btn sydsb-btn-glass">
                            <?= $esc($spokeConfig['secondary_cta']) ?> <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>

                    <ul class="sydsb-trust-list" aria-label="Delivery commitments">
                        <li><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Remote delivery from Gurugram, India</li>
                        <li><i class="bi bi-clock-fill" aria-hidden="true"></i> Sydney local time (AEST/AEDT) calls</li>
                        <li><i class="bi bi-file-earmark-check-fill" aria-hidden="true"></i> <?= $esc($spokeConfig['trust_third']) ?></li>
                    </ul>
                </div>

                <!-- Right: Service-Specific Sleek Dark Glass Interactive Preview -->
                <div class="sydsb-mock-shell" data-sydsb-preview>
                    <div class="sydsb-mock-window">
                        <div class="sydsb-mock-bar">
                            <span class="sydsb-mock-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                            <span class="sydsb-mock-url" data-sydsb-url><?= $esc($firstState['url']) ?></span>
                            <span style="font-size:11px;font-weight:700;color:#F0BA19;"><?= $esc($spokeConfig['hero_preview']['bar_tag']) ?></span>
                        </div>

                        <div class="sydsb-mock-tabs" role="tablist" aria-label="<?= $esc($spokeConfig['hero_preview']['tablist_label']) ?>">
                            <?php foreach ($heroStates as $k => $st): ?>
                            <button type="button"
                                    class="sydsb-mock-tab<?= $k === $firstKey ? ' is-active' : '' ?>"
                                    role="tab"
                                    aria-selected="<?= $k === $firstKey ? 'true' : 'false' ?>"
                                    data-sydsb-tab="<?= $esc($k) ?>"><?= $esc($st['tab']) ?></button>
                            <?php endforeach; ?>
                        </div>

                        <div class="sydsb-mock-body">
                            <div class="sydsb-preview-grid">
                                <div class="sydsb-site-card">
                                    <div class="sydsb-site-visual">
                                        <div>
                                            <span class="sydsb-tag-chip" data-sydsb-badge><?= $esc($firstState['badge']) ?></span>
                                            <div style="font-size:11px;color:#e0f2fe;margin-top:6px;" data-sydsb-sub><?= $esc($firstState['sub']) ?></div>
                                        </div>
                                        <i class="bi <?= $esc($spokeConfig['hero_preview']['visual_icon']) ?>" style="font-size:25px;color:#F0BA19;" aria-hidden="true"></i>
                                    </div>
                                    <div class="sydsb-site-title" data-sydsb-title><?= $esc($firstState['title']) ?></div>
                                    <div class="sydsb-pills-mini" data-sydsb-chips>
                                        <?php foreach ($firstState['chips'] as $ci => $ch): ?>
                                        <span<?= $ci === 0 ? ' class="is-on"' : '' ?>><?= $esc($ch) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                    <div style="font-size:11px;color:rgba(226,232,240,0.8);" data-sydsb-note><?= $esc($firstState['note']) ?></div>
                                </div>

                                <div class="sydsb-lead-card">
                                    <div class="sydsb-lead-head">
                                        <span><i class="bi <?= $esc($spokeConfig['hero_preview']['right_icon']) ?>" aria-hidden="true"></i> <?= $esc($spokeConfig['hero_preview']['right_title']) ?></span>
                                        <span data-sydsb-zone><?= $esc($firstState['zone']) ?></span>
                                    </div>
                                    <div class="sydsb-lead-rows">
                                        <div class="sydsb-lead-row"><span><?= $esc($spokeConfig['hero_preview']['row_labels'][0]) ?></span><span data-sydsb-r1><?= $esc($firstState['r1']) ?></span></div>
                                        <div class="sydsb-lead-row"><span><?= $esc($spokeConfig['hero_preview']['row_labels'][1]) ?></span><span data-sydsb-r2><?= $esc($firstState['r2']) ?></span></div>
                                        <div class="sydsb-lead-row"><span><?= $esc($spokeConfig['hero_preview']['row_labels'][2]) ?></span><span><?= $esc($spokeConfig['hero_preview']['row_static'][0]) ?></span></div>
                                        <div class="sydsb-lead-row"><span><?= $esc($spokeConfig['hero_preview']['row_labels'][3]) ?></span><span><?= $esc($spokeConfig['hero_preview']['row_static'][1]) ?></span></div>
                                    </div>
                                    <a href="#project-enquiry" class="sydsb-preview-cta">
                                        <?= $esc($spokeConfig['primary_cta']) ?> <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="sydsb-stack-strip">
                                <div class="sydsb-stack-label">
                                    <span><?= $esc($spokeConfig['hero_preview']['strip_label']) ?></span>
                                    <span style="color:#F0BA19;"><?= $esc($spokeConfig['hero_preview']['strip_right']) ?></span>
                                </div>
                                <div class="sydsb-stack-pills">
                                    <?php foreach ($spokeConfig['hero_preview']['strip_pills'] as $sp): ?>
                                    <span><?= $esc($sp) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         2. STRATEGY INTRO + NAVY CHECKLIST + QUICK FACTS
    ═══════════════════════════════════════════════ -->
    <section class="sydsb-sec" aria-labelledby="sydsb-intro-h2">
        <div class="sydsb-wrap">
            <div class="sydsb-intro-grid">
                <div id="sydsb-intro-summary">
                    <span class="sydsb-kicker"><i class="bi bi-compass-fill" aria-hidden="true"></i> <?= $esc($spokeConfig['intro']['kicker']) ?></span>
                    <h2 id="sydsb-intro-h2" class="sydsb-h2">
                        <?= $esc($spokeConfig['intro']['h2_main']) ?> <span class="sydsb-grad"><?= $esc($spokeConfig['intro']['h2_accent']) ?></span>
                    </h2>
                    <div class="sydsb-prose">
                        <?php foreach ($spokeConfig['intro']['paragraphs_html'] as $paraHtml): ?>
                        <p><?= $paraHtml ?></p>
                        <?php endforeach; ?>
                    </div>
                </div>

                <aside class="sydsb-checklist-card" aria-label="<?= $esc($spokeConfig['checklist']['aria_label']) ?>">
                    <div class="sydsb-pat-stars" aria-hidden="true"></div>
                    <span class="sydsb-kicker" style="color:#F0BA19;background:rgba(240,186,25,0.14);border-color:rgba(240,186,25,0.34);margin-bottom:6px;">
                        <?= $esc($spokeConfig['checklist']['kicker']) ?>
                    </span>
                    <div class="sydsb-checklist-title"><?= $esc($spokeConfig['checklist']['title']) ?></div>
                    <p><?= $esc($spokeConfig['checklist']['desc']) ?></p>
                    <ul>
                        <?php foreach ($spokeConfig['checklist']['items'] as $ci): ?>
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i><span><?= $esc($ci) ?></span></li>
                        <?php endforeach; ?>
                    </ul>
                </aside>
            </div>

            <div class="sydsb-summary-box" style="margin-top:38px;" aria-label="Quick facts summary">
                <div class="sydsb-summary-kicker"><?= $renderAuFlag() ?> Quick Facts · <?= $esc($spokeConfig['breadcrumb_label']) ?> Sydney</div>
                <p class="sydsb-summary-text"><?= $esc($spokeConfig['quick_facts']['summary']) ?></p>
                <div class="sydsb-summary-grid">
                    <?php foreach ($spokeConfig['quick_facts']['cells'] as $lbl => $val): ?>
                    <div class="sydsb-summary-cell"><span><?= $esc($lbl) ?></span><strong><?= $esc($val) ?></strong></div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         3. APPROACH / PLATFORM COMPARISON (3 H3 CARDS)
    ═══════════════════════════════════════════════ -->
    <section id="services" class="sydsb-sec sydsb-sec-sand" aria-labelledby="sydsb-services-h2">
        <div class="sydsb-wrap">
            <div class="sydsb-head">
                <span class="sydsb-kicker"><?= $renderAuFlag() ?> <?= $esc($spokeConfig['approaches']['kicker']) ?></span>
                <h2 id="sydsb-services-h2" class="sydsb-h2">
                    <?= $esc($spokeConfig['approaches']['h2_main']) ?> <span class="sydsb-grad"><?= $esc($spokeConfig['approaches']['h2_accent']) ?></span>
                </h2>
                <p class="sydsb-lead"><?= $spokeConfig['approaches']['lead_html'] ?></p>
            </div>

            <div class="sydsb-platform-grid">
                <?php foreach ($spokeConfig['approaches']['cards'] as $item): ?>
                <article class="sydsb-plat-card<?= !empty($item['popular']) ? ' is-popular' : '' ?>">
                    <?php if (!empty($item['popular'])): ?>
                    <div class="sydsb-pat-stars" aria-hidden="true"></div>
                    <?php endif; ?>
                    <div class="sydsb-plat-icon" aria-hidden="true"><i class="bi <?= $esc($item['icon']) ?>"></i></div>
                    <h3><?= $esc($item['heading']) ?></h3>
                    <p class="sydsb-plat-block"><strong>Best fit:</strong> <?= $esc($item['best_for']) ?></p>
                    <p class="sydsb-plat-block"><strong>Watch for:</strong> <?= $esc($item['watch_for']) ?></p>
                    <p class="sydsb-plat-block"><strong>Ownership &amp; handover:</strong> <?= $esc($item['ownership']) ?></p>
                    <a href="<?= $esc($base . $item['href']) ?>" class="sydsb-plat-link">
                        <?= $esc($item['link_label']) ?> <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         4. CORE ARCHITECTURE & CAPABILITIES (STICKY SPLIT + 4 H3 CARDS)
    ═══════════════════════════════════════════════ -->
    <section id="architecture" class="sydsb-sec" aria-labelledby="sydsb-arch-h2">
        <div class="sydsb-wrap">
            <div class="sydsb-arch-split">
                <div class="sydsb-arch-aside">
                    <span class="sydsb-kicker"><i class="bi bi-cpu-fill" aria-hidden="true"></i> <?= $esc($spokeConfig['architecture']['kicker']) ?></span>
                    <h2 id="sydsb-arch-h2" class="sydsb-h2">
                        <?= $esc($spokeConfig['architecture']['h2_main']) ?> <span class="sydsb-grad"><?= $esc($spokeConfig['architecture']['h2_accent']) ?></span>
                    </h2>
                    <p class="sydsb-lead" style="margin-bottom:22px;"><?= $spokeConfig['architecture']['lead_html'] ?></p>
                    <a href="#project-enquiry" class="sydsb-btn sydsb-btn-blue">
                        <?= $esc($spokeConfig['primary_cta']) ?> <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="sydsb-arch-grid">
                    <?php foreach ($spokeConfig['architecture']['cards'] as $feat): ?>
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
         5. SIX-STAGE DELIVERY PROCESS (6 H3 STAGES)
    ═══════════════════════════════════════════════ -->
    <section id="process" class="sydsb-sec sydsb-sec-sand" aria-labelledby="sydsb-process-h2">
        <div class="sydsb-wrap">
            <div class="sydsb-head">
                <span class="sydsb-kicker"><i class="bi bi-diagram-3-fill" aria-hidden="true"></i> Structured Delivery</span>
                <h2 id="sydsb-process-h2" class="sydsb-h2">
                    <?= $esc($spokeConfig['process']['h2_main']) ?> <span class="sydsb-grad"><?= $esc($spokeConfig['process']['h2_accent']) ?></span>
                </h2>
                <p class="sydsb-lead"><?= $esc($spokeConfig['process']['lead']) ?></p>
            </div>

            <div class="sydsb-process-grid">
                <?php foreach ($spokeConfig['process']['stages'] as $stage): ?>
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
         6. DARK SYDNEY HARBOUR DELIVERABLES BAND (6 H3 CARDS)
    ═══════════════════════════════════════════════ -->
    <section id="deliverables" class="sydsb-sec sydsb-sec-cosmic" aria-labelledby="sydsb-deliv-h2">
        <div class="sydsb-pat-stars" aria-hidden="true"></div>
        <div class="sydsb-wrap">
            <div class="sydsb-head">
                <span class="sydsb-kicker"><i class="bi bi-stars" aria-hidden="true"></i> <?= $esc($spokeConfig['deliverables']['kicker']) ?></span>
                <h2 id="sydsb-deliv-h2" class="sydsb-h2">
                    <?= $esc($spokeConfig['deliverables']['h2_main']) ?> <span class="sydsb-grad"><?= $esc($spokeConfig['deliverables']['h2_accent']) ?></span>
                </h2>
                <p class="sydsb-lead"><?= $esc($spokeConfig['deliverables']['lead']) ?></p>
            </div>

            <div class="sydsb-cap-grid">
                <?php foreach ($spokeConfig['deliverables']['cards'] as $cap): ?>
                <article class="sydsb-cap-card">
                    <span class="sydsb-cap-icon" aria-hidden="true"><i class="bi <?= $esc($cap['icon']) ?>"></i></span>
                    <h3><?= $esc($cap['heading']) ?></h3>
                    <p><?= $esc($cap['description']) ?></p>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         7. PRICING FACTORS (4 H3 CARDS)
    ═══════════════════════════════════════════════ -->
    <section id="pricing" class="sydsb-sec" aria-labelledby="sydsb-pricing-h2">
        <div class="sydsb-wrap">
            <div class="sydsb-head">
                <span class="sydsb-kicker"><?= $renderAuFlag() ?> Transparent AUD Scoping</span>
                <h2 id="sydsb-pricing-h2" class="sydsb-h2">
                    <?= $esc($spokeConfig['pricing']['h2_main']) ?> <span class="sydsb-grad"><?= $esc($spokeConfig['pricing']['h2_accent']) ?></span>
                </h2>
                <p class="sydsb-lead"><?= $esc($spokeConfig['pricing']['lead']) ?></p>
            </div>

            <div class="sydsb-factors-grid">
                <?php foreach ($spokeConfig['pricing']['factors'] as $factor): ?>
                <article class="sydsb-factor-card">
                    <h3><?= $esc($factor['heading']) ?></h3>
                    <p><?= $esc($factor['description']) ?></p>
                </article>
                <?php endforeach; ?>
            </div>

            <div class="sydsb-pricing-note">
                <i class="bi bi-info-circle-fill" aria-hidden="true"></i>
                <div><?= $spokeConfig['pricing']['note_html'] ?></div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         8. HONEST LIVE PORTFOLIO SHOWCASE (NON-SYDNEY DISCLOSURE)
    ═══════════════════════════════════════════════ -->
    <div style="background:#ffffff;padding:24px 24px 0;">
        <div class="sydsb-proof-banner" role="note" aria-label="Portfolio project location disclosure">
            <i class="bi bi-info-circle-fill" aria-hidden="true"></i>
            <div><?= $spokeConfig['portfolio']['disclosure_html'] ?></div>
        </div>
    </div>
    <?php
    require_once __DIR__ . '/portfolio-showcase.php';
    cbd_render_portfolio_showcase([
        'id'           => 'portfolio',
        'eyebrow'      => 'Selected Live Builds',
        'title'        => (string)$spokeConfig['portfolio']['title'],
        'subtitle'     => (string)$spokeConfig['portfolio']['subtitle'],
        'start_slug'   => (string)$spokeConfig['portfolio']['start_slug'],
        'only_slugs'   => $spokeConfig['portfolio']['only_slugs'],
        'hide_metrics' => true,
        'note'         => 'Genuine non-Sydney portfolio projects delivered remotely by Chulbul Design.',
    ]);
    ?>

    <!-- ═══════════════════════════════════════════════
         9. RELATED SYDNEY SERVICES & HUB LINKS
    ═══════════════════════════════════════════════ -->
    <section id="related" class="sydsb-sec sydsb-sec-sand" aria-label="Related Sydney services">
        <div class="sydsb-wrap">
            <div class="sydsb-head" style="margin-bottom:34px;">
                <span class="sydsb-kicker"><i class="bi bi-journal-richtext" aria-hidden="true"></i> Related Sydney Services</span>
                <div class="sydsb-rel-heading">Explore More <span class="sydsb-grad">Sydney Web Services</span></div>
            </div>

            <div class="sydsb-res-grid">
                <?php foreach ($spokeConfig['related_links'] as $res): ?>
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
         10. SPLIT FAQ SECTION (SYNCED 1:1 WITH FAQPage JSON-LD)
    ═══════════════════════════════════════════════ -->
    <section id="faq" class="sydsb-sec" aria-labelledby="sydsb-faq-h2">
        <div class="sydsb-wrap">
            <div class="sydsb-faq-split">
                <div class="sydsb-faq-aside">
                    <span class="sydsb-kicker"><i class="bi bi-question-circle-fill" aria-hidden="true"></i> Straight Answers</span>
                    <h2 id="sydsb-faq-h2" class="sydsb-h2">
                        <?= $esc($spokeConfig['faq_h2_main']) ?> <span class="sydsb-grad">FAQs</span>
                    </h2>
                    <p class="sydsb-lead" style="margin-bottom:22px;"><?= $esc($spokeConfig['faq_lead']) ?></p>
                    <a href="#project-enquiry" class="sydsb-btn sydsb-btn-blue">
                        <?= $esc($spokeConfig['primary_cta']) ?> <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="sydsb-faq-list">
                    <?php foreach ($faqs as $i => $faq): ?>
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
         11. SYDNEY ENQUIRY PANEL (UNIFIED ACROSS ALL SYDNEY SPOKES)
    ═══════════════════════════════════════════════ -->
    <section id="project-enquiry" class="sydsb-sec" style="padding-top:20px;" aria-labelledby="sydsb-cta-h2">
        <div class="sydsb-wrap">
            <div class="sydsb-enquiry-panel">
                <div class="sydsb-pat-stars" aria-hidden="true"></div>
                <div class="sydsb-enquiry-grid">
                    <div class="sydsb-enquiry-copy">
                        <span class="sydsb-kicker" style="color:#F0BA19;background:rgba(240,186,25,0.14);border-color:rgba(240,186,25,0.34);">
                            <?= $renderAuFlag() ?> <?= $esc($spokeConfig['enquiry']['kicker']) ?>
                        </span>
                        <h2 id="sydsb-cta-h2"><?= $esc($spokeConfig['enquiry']['h2_main']) ?> <span class="sydsb-h1-accent"><?= $esc($spokeConfig['enquiry']['h2_accent']) ?></span></h2>
                        <p><?= $esc($spokeConfig['enquiry']['lead']) ?></p>
                        <ul class="sydsb-enquiry-bullets">
                            <?php foreach ($spokeConfig['enquiry']['bullets'] as $eb): ?>
                            <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> <?= $esc($eb) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <a href="https://wa.me/919990548795?text=<?= rawurlencode((string)$spokeConfig['enquiry']['whatsapp_text']) ?>"
                           target="_blank" rel="noopener noreferrer" class="sydsb-btn sydsb-btn-glass">
                            <i class="bi bi-whatsapp" aria-hidden="true"></i> Chat Directly on WhatsApp
                        </a>
                    </div>

                    <div class="sydsb-form-box">
                        <form id="cbdSpokeQuoteForm" action="<?= $base ?>/lead-submit.php" method="post" style="display:flex;flex-direction:column;gap:12px;">
                            <input type="text" name="_hp" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                            <input type="hidden" name="source" value="city-sydney-<?= $esc($slug) ?>-spoke">
                            <input type="hidden" name="city" value="Sydney">
                            <input type="hidden" name="service" value="<?= $esc($spokeConfig['form_service']) ?>">
                            <input type="hidden" name="page_url" value="<?= $esc($canonicalUrl) ?>">
                            <input type="hidden" name="form_version" value="city-sydney-spoke-v1">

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
                                <label for="sydsbMsg"><?= $esc($spokeConfig['enquiry']['msg_label']) ?></label>
                                <textarea id="sydsbMsg" class="sydsb-input" name="message" rows="3" maxlength="1000" placeholder="<?= $esc($spokeConfig['enquiry']['msg_placeholder']) ?>"></textarea>
                            </div>

                            <div class="sydsb-form-row">
                                <div class="sydsb-field">
                                    <label for="sydsbBudget">Budget range in AUD (optional)</label>
                                    <input id="sydsbBudget" class="sydsb-input" type="text" name="budget" maxlength="100" placeholder="<?= $esc($spokeConfig['enquiry']['budget_placeholder']) ?>">
                                </div>
                                <div class="sydsb-field">
                                    <label for="sydsbTime">Target launch window (optional)</label>
                                    <input id="sydsbTime" class="sydsb-input" type="text" name="timeline" maxlength="100" placeholder="e.g. Next month or Exploring">
                                </div>
                            </div>

                            <button id="cbdSpokeQuoteSubmit" type="submit" class="sydsb-btn sydsb-btn-red" style="width:100%;margin-top:4px;">
                                <i class="bi bi-send-fill" aria-hidden="true"></i> <?= $esc($spokeConfig['primary_cta']) ?>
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

    const preview = document.querySelector('[data-sydsb-preview]');
    if (preview) {
        const states = <?= json_encode($heroStates, $jf) ?>;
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
            if (chipsBox && Array.isArray(s.chips)) {
                chipsBox.innerHTML = s.chips.map((v, i) => '<span' + (i === 0 ? ' class="is-on"' : '') + '>' + v + '</span>').join('');
            }
        };
        tabs.forEach((b) => b.addEventListener('click', () => setTab(b.getAttribute('data-sydsb-tab'))));
    }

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
            status.append(document.createTextNode(<?= json_encode((string)$spokeConfig['enquiry']['success_msg'], $jf) ?>));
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
