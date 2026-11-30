<?php
declare(strict_types=1);

/**
 * Dedicated Chicago Service Subpages — Complete SEO, Content & GEO/AEO Definitions.
 *
 * Scoped strictly to the 6 Chicago service spokes:
 *  1. /city/chicago/ui-ux-design               — Primary: UI/UX Design Chicago
 *  2. /city/chicago/custom-web-development     — Primary: Custom Web Development Chicago
 *  3. /city/chicago/small-business-web-design  — Primary: Small Business Web Design Chicago
 *  4. /city/chicago/ecommerce-development      — Primary: Ecommerce Web Design Chicago
 *  5. /city/chicago/wordpress-developer        — Primary: WordPress Developer Chicago
 *  6. /city/chicago/b2b-web-design             — Primary: B2B Web Design Chicago
 *
 * Cannibalization Control:
 *  - Main hub /city/chicago owns broad "Website Design Chicago" / "Web Design Chicago".
 *  - Each spoke owns one distinct service intent with zero duplicate copy or mixed ecommerce leaks.
 *
 * Business Truthfulness:
 *  - Headquartered in Gurugram, India; serves Chicago, IL remotely in Central Time (CST/CDT).
 *  - Zero fake Chicago offices, staff, clients, reviews, or unverified metrics/compliance guarantees.
 *  - Qualified ownership wording (custom deliverables subject to third-party software/asset licenses).
 *  - Consistent USD packages: Starter $799 (up to 5 pages), Growth Business $1,499 (up to 15 pages,
 *    WordPress Gutenberg CMS or custom-coded build), Custom / Ecommerce / B2B quoted in writing.
 */
function cbd_apply_chicago_spoke_overrides(
    array &$page,
    array &$content,
    array &$faqs,
    array &$proof,
    array &$siblingSpokes,
    array &$cityBlogs
): void {
    $slug = (string)($page['slug'] ?? '');

    $allChicagoSpokes = [
        'ui-ux-design' => [
            'slug'        => 'ui-ux-design',
            'label'       => 'UI/UX Design & Prototyping',
            'href'        => '/city/chicago/ui-ux-design',
            'description' => 'Figma wireframes, reusable design systems, mobile-first interfaces, and UX audits for Chicago websites and web apps.',
        ],
        'custom-web-development' => [
            'slug'        => 'custom-web-development',
            'label'       => 'Custom Web Development',
            'href'        => '/city/chicago/custom-web-development',
            'description' => 'Full-stack PHP, Laravel, React, and Next.js engineering, portals, and API/CRM integrations for Chicago teams.',
        ],
        'small-business-web-design' => [
            'slug'        => 'small-business-web-design',
            'label'       => 'Small Business Web Design',
            'href'        => '/city/chicago/small-business-web-design',
            'description' => 'Service websites, clear inquiry forms, mobile usability, and local SEO foundations for Chicago small businesses.',
        ],
        'ecommerce-development' => [
            'slug'        => 'ecommerce-development',
            'label'       => 'Ecommerce Web Design',
            'href'        => '/city/chicago/ecommerce-development',
            'description' => 'Shopify, WooCommerce, and custom online stores built around product catalogs, checkout UX, and shipping workflows.',
        ],
        'wordpress-developer' => [
            'slug'        => 'wordpress-developer',
            'label'       => 'WordPress Developer',
            'href'        => '/city/chicago/wordpress-developer',
            'description' => 'Custom WordPress Gutenberg block themes, plugin governance, speed improvements, and SEO-safe migrations.',
        ],
        'b2b-web-design' => [
            'slug'        => 'b2b-web-design',
            'label'       => 'B2B Web Design',
            'href'        => '/city/chicago/b2b-web-design',
            'description' => 'Corporate websites, capability pages, RFQ workflows, and CRM-connected lead generation for Chicago B2B firms.',
        ],
    ];

    $siblingSpokes = array_values(array_filter(
        $allChicagoSpokes,
        static fn(array $s): bool => $s['slug'] !== $slug
    ));

    $cityBlogs = [
        [
            'title'   => 'Chicago Web Design Costs & B2B Planning Guide (2026)',
            'href'    => '/blog/chicago-web-design-costs-b2b-financial-guide-2026',
            'excerpt' => 'Practical breakdown of website scoping, platform trade-offs, and deliverable planning for Chicago businesses.',
        ],
        [
            'title'   => 'Website Redesign & SEO Migration Checklist',
            'href'    => '/blog/website-redesign-seo-checklist-migration-guide',
            'excerpt' => 'Step-by-step checklist for inventorying URLs, mapping 301 redirects, and preserving organic search signals during a redesign.',
        ],
    ];

    $definitions = [
        /* ==================================================================
           TASK 1 — SMALL BUSINESS WEB DESIGN CHICAGO
           ================================================================== */
        'small-business-web-design' => [
            'page' => [
                'meta_title'          => 'Small Business Web Design Chicago | Custom Business Websites',
                'meta_description'    => 'Custom small business web design for Chicago companies from $799 USD. Clear service pages, mobile usability, tested quote forms & SEO foundations. Remote CST.',
                'heading_html'        => 'Small Business Web Design in <span>Chicago</span>',
                'eyebrow'             => 'Chicago, IL · Small Business Website Design (Remote CST/CDT)',
                'breadcrumb_label'    => 'Small Business Web Design',
                'hero_description'    => 'Give your small business a clear, mobile-friendly website that explains your services, answers buyer questions, and turns visits into calls and quote inquiries. Headquartered in Gurugram, India, Chulbul Design delivers fixed-scope USD packages starting at $799 with scheduled Central Time (CST/CDT) reviews.',
                'introduction'        => "Small businesses across Lincoln Park, Lakeview, River North, and greater Chicagoland do not need bloated agency software or confusing multi-layer templates—they need a dependable website that loads cleanly on mobile, explains what they do within seconds, and makes requesting a quote effortless.\n\nOur small business website design service focuses on practical page structure: dedicated service pages, readable pricing or process summaries, tested inquiry and click-to-call forms, and clean local SEO foundations so customers searching in Chicago and surrounding suburbs can evaluate your business with confidence.\n\nChulbul Design is headquartered in Gurugram, India and serves Chicago small businesses remotely—we do not operate a local Chicago office or on-site staff. You work directly with our designers and developers through scheduled Central Time reviews, written USD quotes, and clear client ownership of agreed custom deliverables.",
                'schema_service_name' => 'Small Business Web Design Chicago',
                'schema_service_type' => 'Small Business Website Design and Development',
                'cta_title'           => 'Request Your Small Business Website Quote',
                'cta_description'     => 'Tell us about your services, page count, and whether you are launching a first site or replacing an older layout. We will reply during Central Time with a written USD scope.',
            ],
            'content' => [
                'hero_icon'                => 'bi-shop-window',
                'hero_primary_cta'         => 'Get a Small Business Quote',
                'hero_secondary_cta'       => 'Explore Full Chicago Web Services',
                'hero_trust_items'         => [
                    ['icon' => 'bi-tag',       'text' => 'Starter websites from $799 USD (up to 5 pages)'],
                    ['icon' => 'bi-clock',     'text' => 'Scheduled Central Time (CST/CDT) reviews'],
                    ['icon' => 'bi-geo-alt',   'text' => 'Remote delivery from Gurugram, India'],
                ],
                'intro_label'              => 'Small business website strategy',
                'intro_title'              => 'Website Design for Chicago Small Businesses',
                'hub_link_intro'           => 'Looking for broader multi-service custom engineering across all platforms?',
                'hub_link_label'           => 'View our main Chicago web design and development hub',
                'platform_label'           => 'Platform choice',
                'platform_title'           => 'WordPress or Custom Website: Which Is Right for You?',
                'platform_intro'           => 'Most small businesses choose between an editable WordPress site and a lightweight custom-coded build. If selling products online is your main priority, our dedicated ecommerce service covers full online stores.',
                'platform_primary_label'   => 'Best fit',
                'platform_secondary_label' => 'Plan carefully for',
                'platforms'                => [
                    [
                        'name'       => 'Editable WordPress Business Website',
                        'icon'       => 'bi-wordpress',
                        'best_fit'   => 'Service businesses, clinics, and local offices that want to edit service copy, post updates, or publish guides in-house using clean Gutenberg blocks.',
                        'tradeoff'   => 'WordPress core, theme, and plugins need routine updates and reliable backups so the site stays maintainable over time.',
                        'href'       => '/city/chicago/wordpress-developer',
                        'link_label' => 'Explore WordPress development options',
                    ],
                    [
                        'name'       => 'Lightweight Custom-Coded Website',
                        'icon'       => 'bi-code-slash',
                        'best_fit'   => 'Small businesses with stable service offerings that prefer lean HTML/PHP markup, minimal third-party dependencies, and straightforward maintenance.',
                        'tradeoff'   => 'Layout expansions or new templates are handled by a developer unless paired with a simple admin or CMS layer.',
                        'href'       => '/web-development',
                        'link_label' => 'Explore custom web development',
                    ],
                    [
                        'name'       => 'Adding Online Sales Later (Ecommerce)',
                        'icon'       => 'bi-bag-check',
                        'best_fit'   => 'Local shops or product businesses that start with a service site and later need Shopify or WooCommerce checkout, shipping, and tax workflows.',
                        'tradeoff'   => 'Full product catalogs, shipping rules, and payment checkouts belong in a dedicated ecommerce scope rather than a basic brochure package.',
                        'href'       => '/city/chicago/ecommerce-development',
                        'link_label' => 'Explore dedicated ecommerce development',
                    ],
                ],
                'architecture_label'       => 'Conversion & site structure',
                'architecture_title'       => 'Service Pages, Contact Forms and Lead Generation',
                'architecture_intro'       => 'Every small business website is organized around what prospective buyers actually check before calling or submitting a form.',
                'architecture_items'       => [
                    [
                        'icon'        => 'bi-layout-text-window',
                        'title'       => 'Focused Service & Coverage Pages',
                        'description' => 'Structure each core service on a dedicated, scannable page with clear scope details, realistic expectations, and truthful service-area context instead of thin filler pages.',
                    ],
                    [
                        'icon'        => 'bi-telephone-outbound',
                        'title'       => 'Tested Contact, Call & Quote Forms',
                        'description' => 'Short, mobile-friendly quote forms with spam protection, accessible labels, clear confirmation messages, and prominent click-to-call or scheduling links.',
                    ],
                    [
                        'icon'        => 'bi-phone',
                        'title'       => 'Mobile-First Navigation & Readability',
                        'description' => 'Legible typography, balanced spacing, and tap-friendly buttons tested across mobile and desktop screens so visitors on phones can act without pinching or hunting.',
                    ],
                    [
                        'icon'        => 'bi-key',
                        'title'       => 'Clear Ownership & Maintenance Scope',
                        'description' => 'Domains and hosting stay in your own accounts, and agreed custom deliverables, custom source code, and design files transfer to you upon final payment—subject to third-party software and asset licenses.',
                    ],
                ],
                'process_label'            => 'Remote CST/CDT workflow',
                'process_title'            => 'Our Remote Website Design Process',
                'process_intro'            => 'A predictable five-step schedule keeps small business owners informed without pulling you away from daily operations.',
                'process'                  => [
                    ['step' => '01', 'title' => 'Discovery Call & Written Scope', 'description' => 'Scheduled Central Time discussion covering your services, customers, page list, and a written USD quote before work starts.'],
                    ['step' => '02', 'title' => 'Sitemap & Page Wireframes', 'description' => 'Clear page layout plan defining headlines, service sections, trust signals, and call-to-action placement.'],
                    ['step' => '03', 'title' => 'Custom Visual Design in Figma', 'description' => 'Desktop and mobile UI mockups tailored to your brand colors and typography for your review and feedback.'],
                    ['step' => '04', 'title' => 'Responsive Build & SEO Setup', 'description' => 'Clean WordPress or custom build on a private staging link with titles, meta descriptions, semantic headings, and tested inquiry forms.'],
                    ['step' => '05', 'title' => 'Launch, Search Console & Handoff', 'description' => 'DNS and SSL setup, XML sitemap submission, editor walkthrough, and handoff of agreed custom deliverables and login documentation.'],
                ],
                'operations_label'         => 'SEO & usability essentials',
                'operations_title'         => 'Mobile-Friendly Website Design and SEO Foundations',
                'operations_intro'         => 'Built-in technical fundamentals give your small business website a clean starting point for organic search and local discovery.',
                'operations_items'         => [
                    ['icon' => 'bi-search',         'title' => 'Clean On-Page SEO Structure', 'description' => 'Unique titles, meta descriptions, single H1 per page, logical H2–H3 hierarchy, and descriptive URLs aligned with each service you offer.'],
                    ['icon' => 'bi-diagram-3',      'title' => 'Accurate Structured Data', 'description' => 'Valid JSON-LD schema reflecting your real business details, service offerings, and visible FAQs—never fabricated addresses or reviews.'],
                    ['icon' => 'bi-bar-chart-line', 'title' => 'Analytics & Inquiry Tracking', 'description' => 'Google Analytics 4 and Search Console setup with form-submission tracking so you can see which pages bring genuine inquiries.'],
                    ['icon' => 'bi-arrow-repeat',   'title' => 'Redesign Redirect Planning', 'description' => 'If replacing an existing website, we inventory live URLs and map 301 redirects to help protect existing search equity.'],
                ],
                'pricing_label'            => 'Small business website costs',
                'pricing_title'            => 'Small Business Website Design Costs in Chicago',
                'pricing_intro'            => 'Transparent USD packages documented in writing so small business owners know what is included before committing.',
                'pricing_factors'          => [
                    ['title' => 'Starter Website — $799 USD', 'description' => 'Defined starter scope covering up to 5 custom responsive pages, mobile-first layout, tested inquiry/quote form, foundational on-page SEO, GA4 and SSL setup, and 1 month of post-launch support.'],
                    ['title' => 'Growth Business Website — $1,499 USD', 'description' => 'Up to 15 custom responsive pages, original Figma desktop and mobile UI, your choice of editable WordPress Gutenberg CMS or a custom-coded build, technical SEO with 301 redirect setup, CRM/booking wiring, and 3 months of support.'],
                    ['title' => 'Custom Scope — Written Quote', 'description' => 'Multi-location structures, custom calculators, booking portals, or online stores are scoped and quoted in writing after reviewing your requirements.'],
                ],
                'pricing_note'             => 'Typical turnaround is 2 to 4 weeks for Starter and Growth Business websites once scope and content are confirmed. Client ownership covers agreed custom deliverables, custom source code, and design files upon final payment, subject to third-party software, theme, plugin, font, and stock asset licenses. Domains and hosting remain in your own accounts.',
                'form_eyebrow'             => 'Small business website quote',
                'form_service'             => 'Small Business Web Design Chicago',
                'form_source'              => 'city-chicago-small-business-web-design-spoke',
                'form_success_message'     => 'Thank you. Your Chicago small business website inquiry has been received.',
                'form_message_label'       => 'Tell us about your small business website',
                'form_message_placeholder' => 'e.g. Local service business, ~5–10 pages, WordPress or custom build, current URL if any',
                'form_bullets'             => [
                    'Written USD quote starting at $799 (up to 5 pages)',
                    'Honest recommendation: WordPress vs. custom build',
                    'Scheduled Central Time (CST/CDT) discovery call',
                ],
                'related_label'            => 'Explore related Chicago services',
                'related_intro'            => 'Compare specialized Chicago service pages or review our planning guides for platform and redesign trade-offs.',
                'faq_label'                => 'Common questions',
                'faq_title'                => 'Small Business Web Design FAQs',
                'og_image'                 => 'https://www.chulbuldesign.com/assets/images/service-heroes/web-design-hero.webp',
                'schema_catalog_name'      => 'Small Business Web Design Chicago Services',
                'schema_offers'            => [
                    'Starter Small Business Website ($799 USD · up to 5 pages)',
                    'Growth Business Website ($1,499 USD · up to 15 pages)',
                    'Mobile-Friendly Service Page Design & Quote Forms',
                    'Small Business Website Redesign & Local SEO Foundations',
                ],
                '_geo_about_override'      => [
                    'Small Business Web Design Chicago',
                    'Small Business Website Design Chicago',
                    'Chicago Small Business Website Designer',
                    'Small Business Website Development Chicago',
                ],
            ],
            'proof' => [
                'eyebrow'       => 'Delivery standard example',
                'title'         => 'What a Launch-Ready Small Business Website Handover Includes',
                'location'      => 'Remote delivery from Gurugram, India · Serving Chicago, IL in Central Time (CST/CDT)',
                'context'       => 'Rather than publishing fabricated local testimonials or invented traffic numbers, we document the exact technical and usability checks completed before your small business website goes live.',
                'problem_label' => 'Common issue',
                'problem'       => 'Many small business websites rely on cluttered templates with slow mobile menus, broken contact forms, vague service descriptions, and vendor-locked hosting accounts.',
                'work_label'    => 'Our build checklist',
                'work'          => 'Dedicated service pages, tested desktop and mobile inquiry forms, clean H1–H3 structure, valid JSON-LD schema, GA4 and Search Console configuration, and documented admin handover.',
                'result_label'  => 'Client outcome',
                'result'        => 'A maintainable website registered under your own domain and hosting accounts with clear ownership of agreed custom deliverables and a straightforward path for customer inquiries.',
                'metrics'       => [
                    ['value' => '$799+',  'label' => 'Written USD starter scope'],
                    ['value' => '2–4 wks', 'label' => 'Typical launch window'],
                    ['value' => 'CST/CDT', 'label' => 'Scheduled review hours'],
                ],
                'source_href'   => '/#portfolio',
                'source_label'  => 'Browse cross-market portfolio',
            ],
            'faqs' => [
                [
                    'question' => 'How much does small business web design cost in Chicago with Chulbul Design?',
                    'answer'   => 'Our Starter website package is $799 USD for up to 5 custom responsive pages, a tested inquiry form, foundational on-page SEO, GA4 and SSL setup, and 1 month of post-launch support. Our Growth Business website package is $1,499 USD for up to 15 custom responsive pages, original Figma UI design, your choice of an editable WordPress Gutenberg CMS or a custom-coded build, technical SEO with 301 redirect setup, CRM or booking integration, and 3 months of support. Larger custom scopes are quoted in writing.',
                ],
                [
                    'question' => 'Should my small business choose WordPress or a custom-coded website?',
                    'answer'   => 'Choose WordPress if your team wants to edit text, add service pages, or publish blog articles regularly in-house. Choose a lightweight custom-coded build if your pages change infrequently and you prefer minimal plugin maintenance. Both options are available in our $1,499 Growth Business package, and we help you weigh the trade-offs during discovery.',
                ],
                [
                    'question' => 'Can I add online ordering or an ecommerce store later?',
                    'answer'   => 'Yes. A small business service site can start with clear quote or booking forms and expand later, or—if selling physical or digital products online is central to your revenue right now—we recommend starting with our dedicated Chicago Ecommerce Web Design service built on Shopify or WooCommerce.',
                ],
                [
                    'question' => 'Who owns the website, domain, and files after launch?',
                    'answer'   => 'Your domain and hosting stay registered directly under your own accounts. Once final milestone payment is complete, you receive ownership of the agreed custom deliverables—including custom-written source code, database content, and editable Figma design files—subject to the license terms of any third-party software, CMS, themes, plugins, fonts, or stock assets used.',
                ],
                [
                    'question' => 'Do you have a physical office in Chicago for small business meetings?',
                    'answer'   => 'No. Chulbul Design is headquartered in Gurugram, India and serves Chicago and Illinois businesses remotely. We schedule discovery calls, Figma design walkthroughs, and staging reviews during Central Time (CST/CDT) via Zoom, Google Meet, email, or WhatsApp.',
                ],
            ],
        ],

        /* ==================================================================
           TASK 2 — ECOMMERCE DEVELOPMENT CHICAGO
           ================================================================== */
        'ecommerce-development' => [
            'page' => [
                'meta_title'          => 'Ecommerce Web Design Chicago | Shopify & WooCommerce',
                'meta_description'    => 'Shopify, WooCommerce & B2B ecommerce web design for Chicago brands. Catalog architecture, checkout UX, shipping/tax workflows & SEO migrations.',
                'heading_html'        => 'Ecommerce Web Design in <span>Chicago</span>',
                'eyebrow'             => 'Chicago, IL · Shopify, WooCommerce & B2B Ecommerce (Remote CST/CDT)',
                'breadcrumb_label'    => 'Ecommerce Web Design',
                'hero_description'    => 'Build a conversion-ready Shopify, Shopify Plus, WooCommerce, or custom storefront engineered around clean product catalogs, intuitive filtering, friction-reduced checkout UX, and dependable shipping, tax, and fulfillment workflows. Delivered remotely from Gurugram, India with scheduled Central Time (CST/CDT) reviews.',
                'introduction'        => "Online stores serving Chicago and nationwide buyers succeed or stall on operational fundamentals: how cleanly products and variants are organized, how fast shoppers filter and find the right SKU on mobile, and how reliably cart, tax, shipping, and payment gateways behave at checkout.\n\nOur ecommerce web design and development service builds Shopify, Shopify Plus, WooCommerce, and custom storefronts tailored for both direct-to-consumer brands and B2B wholesale sellers. We focus on maintainable catalog structure, staged store migrations with 301 redirect mapping, and verified GA4 ecommerce tracking—without promising unrealistic speed or checkout conversion guarantees.\n\nChulbul Design operates from Gurugram, India and partners with Chicago commerce teams remotely via scheduled Central Time calls, staging QA environments, and written milestone quotes.",
                'schema_service_name' => 'Ecommerce Web Design Chicago',
                'schema_service_type' => 'Shopify, WooCommerce, and Custom Ecommerce Website Development',
                'cta_title'           => 'Scope Your Chicago Ecommerce Store Build',
                'cta_description'     => 'Share your SKU count, current platform, shipping or wholesale rules, and target launch window. We will review your catalog requirements and send a written USD estimate.',
            ],
            'content' => [
                'hero_icon'                => 'bi-bag-check',
                'hero_primary_cta'         => 'Request an Ecommerce Quote',
                'hero_secondary_cta'       => 'Explore Full Chicago Web Services',
                'hero_trust_items'         => [
                    ['icon' => 'bi-shop',            'text' => 'Shopify, Shopify Plus & WooCommerce'],
                    ['icon' => 'bi-truck',           'text' => 'Catalog, checkout, tax & shipping workflows'],
                    ['icon' => 'bi-clock',           'text' => 'Remote Gurugram team · CST/CDT reviews'],
                ],
                'intro_label'              => 'Ecommerce store architecture',
                'intro_title'              => 'Ecommerce Website Architecture and Product Catalogs',
                'hub_link_intro'           => 'Need a non-ecommerce corporate or multi-service website instead of an online store?',
                'hub_link_label'           => 'Explore our broader Chicago web design services',
                'platform_label'           => 'Platform selection',
                'platform_title'           => 'Shopify and WooCommerce Store Development',
                'platform_intro'           => 'We help you select the right commerce platform based on catalog complexity, checkout customization needs, B2B pricing rules, and internal team workflows.',
                'platform_primary_label'   => 'Best fit',
                'platform_secondary_label' => 'Plan carefully for',
                'platforms'                => [
                    [
                        'name'       => 'Shopify & Shopify Plus',
                        'icon'       => 'bi-bag-heart',
                        'best_fit'   => 'D2C and wholesale brands wanting hosted infrastructure, reliable payment checkouts (Shop Pay, Apple Pay, Stripe), clean Liquid theme customization, and B2B catalogs on Plus.',
                        'tradeoff'   => 'Monthly platform fees, app subscriptions, and checkout extensibility rules depend on your Shopify plan tier and should be budgeted up front.',
                        'href'       => '/shopify-development',
                        'link_label' => 'Explore Shopify development',
                    ],
                    [
                        'name'       => 'WooCommerce on WordPress',
                        'icon'       => 'bi-wordpress',
                        'best_fit'   => 'Content-heavy stores or merchants who want full database access, flexible shipping/wholesale plugins, and editorial publishing inside one WordPress installation.',
                        'tradeoff'   => 'Store performance and checkout reliability depend on quality hosting, disciplined plugin selection, caching rules, and staged updates before production changes.',
                        'href'       => '/woocommerce-development',
                        'link_label' => 'Explore WooCommerce development',
                    ],
                    [
                        'name'       => 'B2B Wholesale & Custom Storefronts',
                        'icon'       => 'bi-boxes',
                        'best_fit'   => 'Distributors and manufacturers requiring account-gated catalogs, tiered price lists, minimum order quantities, purchase-order/invoice workflows, or ERP/inventory API sync.',
                        'tradeoff'   => 'Custom integrations and middleware depend on third-party ERP/API documentation, sandbox testing, and clearly scoped data-sync ownership.',
                        'href'       => '/city/chicago/b2b-web-design',
                        'link_label' => 'Explore Chicago B2B web design',
                    ],
                ],
                'architecture_label'       => 'Conversion & commerce workflows',
                'architecture_title'       => 'Product Discovery, Cart, Checkout & Fulfillment UX',
                'architecture_intro'       => 'Every storefront is structured to reduce shopper friction from collection browsing through order confirmation.',
                'architecture_items'       => [
                    [
                        'icon'        => 'bi-funnel',
                        'title'       => 'Product Catalog, Variants & Filtering',
                        'description' => 'Structured collections, variant selectors (size, finish, pack quantity), faceted filtering, and clean canonical handling so search engines index priority category and product URLs cleanly.',
                    ],
                    [
                        'icon'        => 'bi-credit-card',
                        'title'       => 'Cart, Checkout & Payment Gateways',
                        'description' => 'Clear cart drawers, transparent shipping and tax visibility, and sandbox-tested payment gateways such as Stripe, PayPal, Shopify Payments, Apple Pay, and Google Pay where supported.',
                    ],
                    [
                        'icon'        => 'bi-truck',
                        'title'       => 'Shipping, Tax & Fulfillment Integrations',
                        'description' => 'Configuration of carrier shipping rates, zone rules, tax calculation settings (or supported tax apps such as Avalara/TaxJar when licensed by the client), and fulfillment webhook routing.',
                    ],
                    [
                        'icon'        => 'bi-building-check',
                        'title'       => 'B2B Wholesale Capabilities',
                        'description' => 'Customer-group pricing, quote-to-order forms, net-terms invoicing workflows, and bulk SKU ordering configured on Shopify Plus, WooCommerce B2B extensions, or custom builds.',
                    ],
                ],
                'process_label'            => 'Structured store delivery',
                'process_title'            => 'Our Ecommerce Project Process',
                'process_intro'            => 'Staged testing and clear milestone sign-offs reduce launch risk when migrating products, URLs, and checkout flows.',
                'process'                  => [
                    ['step' => '01', 'title' => 'Catalog, Rules & Migration Audit', 'description' => 'Document SKU/variant structure, payment gateways, shipping zones, tax settings, ERP/CRM touchpoints, and existing URLs to redirect.'],
                    ['step' => '02', 'title' => 'Storefront & Product Page Figma UI', 'description' => 'Design mobile-first collection pages, filters, product detail templates, and cart flows around clear product information.'],
                    ['step' => '03', 'title' => 'Theme, Checkout & Integration Build', 'description' => 'Develop Shopify Liquid or lean WooCommerce templates, configure payment/shipping apps, and build any scoped wholesale or API workflows.'],
                    ['step' => '04', 'title' => 'Data Import, Redirects & Order QA', 'description' => 'Import products and collections on staging, map 301 redirects, run test orders/refunds in sandbox mode, and verify GA4 ecommerce events.'],
                    ['step' => '05', 'title' => 'Staged Cutover & Team Handover', 'description' => 'Coordinate DNS cutover during a low-traffic window to minimize disruption, verify live checkout and tracking, and deliver store management documentation.'],
                ],
                'operations_label'         => 'Migrations & measurement',
                'operations_title'         => 'Ecommerce Store Migration, SEO Redirects & Analytics',
                'operations_intro'         => 'Protecting organic traffic and accurate revenue reporting is built into every replatforming or new store launch.',
                'operations_items'         => [
                    ['icon' => 'bi-signpost-split', 'title' => 'URL Mapping & 301 Redirects', 'description' => 'Full inventory of legacy product, category, and blog URLs mapped to their new destinations before launch to protect organic search rankings.'],
                    ['icon' => 'bi-database-check', 'title' => 'Realistic Platform Data Migration', 'description' => 'Products, categories, customer records, and supported order history are migrated via validated exports/APIs. Because encrypted customer passwords generally cannot be transferred across different platforms (such as Magento to Shopify), we plan clear account-activation/password-reset emails for returning buyers.'],
                    ['icon' => 'bi-graph-up-arrow', 'title' => 'GA4 Ecommerce Event Tracking', 'description' => 'Structured tracking for view_item, add_to_cart, begin_checkout, and purchase events so your marketing team measures real revenue attribution.'],
                    ['icon' => 'bi-code-square',    'title' => 'Product Schema & Technical Hygiene', 'description' => 'Clean product structured data, image optimization, and restrained app usage to support fast page rendering—noting real-world speed also depends on hosting, CDN, and third-party scripts.'],
                ],
                'pricing_label'            => 'Ecommerce scoping & pricing',
                'pricing_title'            => 'Ecommerce Website Development Costs in Chicago',
                'pricing_intro'            => 'Every store is quoted in writing based on platform, catalog size, integrations, and migration scope rather than guesswork.',
                'pricing_factors'          => [
                    ['title' => 'Catalog & Migration Scope', 'description' => 'SKU count, variant attributes, product data cleanup, image processing, and legacy platform migration complexity (such as WooCommerce, Magento, or BigCommerce).'],
                    ['title' => 'Storefront Design & UX Complexity', 'description' => 'Custom Figma product/collection templates, advanced filtering, bundle/subscription flows, or B2B wholesale account views.'],
                    ['title' => 'Payment, Shipping, Tax & ERP Sync', 'description' => 'Third-party shipping carriers, automated tax services, CRM/email marketing tools, and inventory or accounting integrations.'],
                ],
                'pricing_note'             => 'Full ecommerce stores and B2B wholesale builds are quoted in writing after reviewing your catalog and workflow requirements (our standard $799 Starter and $1,499 Growth Business packages cover non-ecommerce brochure/service sites). Upon final payment, client ownership covers agreed custom deliverables, custom theme/source code, and design files—subject to Shopify, WooCommerce, plugin, font, and third-party license terms.',
                'form_eyebrow'             => 'Ecommerce store quote',
                'form_service'             => 'Ecommerce Web Design Chicago',
                'form_source'              => 'city-chicago-ecommerce-development-spoke',
                'form_success_message'     => 'Thank you. Your Chicago ecommerce project inquiry has been received.',
                'form_message_label'       => 'Tell us about your online store',
                'form_message_placeholder' => 'e.g. Shopify or WooCommerce, approximate SKU count, migration from existing store, B2B or D2C',
                'form_bullets'             => [
                    'Honest platform guidance: Shopify vs. WooCommerce',
                    'Written USD scope covering catalog, UX & redirects',
                    'Scheduled Central Time (CST/CDT) discovery call',
                ],
                'related_label'            => 'Explore related Chicago services',
                'related_intro'            => 'Need a brochure site, WordPress publishing platform, or corporate B2B site instead? Explore our dedicated Chicago pages below.',
                'faq_label'                => 'Ecommerce questions',
                'faq_title'                => 'Ecommerce Development FAQs',
                'og_image'                 => 'https://www.chulbuldesign.com/assets/images/service-heroes/ecommerce-website-development-hero.webp',
                'schema_catalog_name'      => 'Ecommerce Web Design Chicago Services',
                'schema_offers'            => [
                    'Shopify & Shopify Plus Store Design and Development',
                    'WooCommerce Store Development on WordPress',
                    'B2B Wholesale Ecommerce & Custom Storefronts',
                    'Staged Ecommerce Migration, 301 Redirects & GA4 Tracking',
                ],
                '_geo_about_override'      => [
                    'Ecommerce Web Design Chicago',
                    'Ecommerce Website Development Chicago',
                    'Shopify Development Chicago',
                    'WooCommerce Development Chicago',
                    'B2B Ecommerce Development Chicago',
                ],
            ],
            'proof' => [
                'eyebrow'       => 'Commerce QA standard',
                'title'         => 'Pre-Launch Ecommerce QA Checklist We Run Before Cutover',
                'location'      => 'Remote delivery from Gurugram, India · Serving Chicago, IL in Central Time (CST/CDT)',
                'context'       => 'Every storefront is verified on staging before launch—without claiming guaranteed speed, uptime, or conversion results.',
                'problem_label' => 'Common store risks',
                'problem'       => 'Rushed store launches frequently break mobile variant selectors, drop legacy product URLs without 301 redirects, miscalculate shipping/tax rules, or miss GA4 purchase events.',
                'work_label'    => 'Our pre-launch verification',
                'work'          => 'End-to-end sandbox test orders, mobile cart and filter checks, shipping/tax rule testing, 301 redirect verification, and GA4 ecommerce event validation on staging.',
                'result_label'  => 'Client outcome',
                'result'        => 'A cleanly documented Shopify, WooCommerce, or custom store launched in a coordinated cutover window under your own store, payment, and hosting accounts.',
                'metrics'       => [
                    ['value' => 'Written', 'label' => 'Milestone USD scope'],
                    ['value' => 'Sandbox', 'label' => 'End-to-end order QA'],
                    ['value' => 'CST/CDT', 'label' => 'Scheduled review calls'],
                ],
                'source_href'   => '/#portfolio',
                'source_label'  => 'Inspect cross-market store builds',
            ],
            'faqs' => [
                [
                    'question' => 'How much does ecommerce web design cost in Chicago?',
                    'answer'   => 'Online stores are quoted in writing after reviewing your platform choice, catalog and variant complexity, custom UX templates, shipping/tax rules, and any ERP or migration work. While our $799 Starter and $1,499 Growth Business packages cover brochure and service websites, full ecommerce projects require custom scoping so checkout, catalog, and tracking QA are properly budgeted.',
                ],
                [
                    'question' => 'Should we build our store on Shopify or WooCommerce?',
                    'answer'   => 'Shopify is typically the stronger fit for brands that want hosted infrastructure, streamlined checkout, and predictable operational maintenance. WooCommerce fits teams already invested in WordPress content publishing or requiring custom database and plugin flexibility. We review your SKU structure, apps, and total ownership cost before recommending either platform.',
                ],
                [
                    'question' => 'Can you migrate our store from Magento, WooCommerce, or another platform without losing SEO?',
                    'answer'   => 'We migrate product catalogs, collections, and customer records via structured exports and APIs, map legacy URLs with 301 redirects, and run DNS cutover during a low-traffic window to minimize disruption. Note that encrypted customer passwords generally cannot be migrated between different ecommerce platforms, so we prepare an account-activation or password-reset flow for returning customers. No migration can guarantee unchanged rankings, as search engines re-evaluate new templates.',
                ],
                [
                    'question' => 'Do you support B2B wholesale ecommerce features?',
                    'answer'   => 'Yes. Depending on your platform (Shopify Plus, WooCommerce with vetted wholesale extensions, or custom development), we can configure login-gated pricing, customer-tier price lists, minimum order quantities, RFQ forms, and invoice/purchase-order workflows scoped in writing.',
                ],
                [
                    'question' => 'Who owns our store account, data, and custom theme code?',
                    'answer'   => 'Your Shopify account, domain, hosting, payment gateways, and store data remain registered directly in your business name. Once final payment is complete, you own the agreed custom deliverables—including custom theme or source code and Figma design files—subject to the license terms of Shopify, WooCommerce, third-party apps, plugins, fonts, and licensed stock assets.',
                ],
            ],
        ],

        /* ==================================================================
           TASK 3 — WORDPRESS DEVELOPER CHICAGO
           ================================================================== */
        'wordpress-developer' => [
            'page' => [
                'meta_title'          => 'WordPress Developer Chicago | Custom WordPress Websites',
                'meta_description'    => 'Hire a remote WordPress developer serving Chicago, IL. Custom Gutenberg block themes, plugin governance, speed tuning & SEO migrations. CST reviews.',
                'heading_html'        => 'WordPress Developer in <span>Chicago</span>',
                'eyebrow'             => 'Chicago, IL · Custom WordPress & Gutenberg Development (Remote CST/CDT)',
                'breadcrumb_label'    => 'WordPress Developer',
                'hero_description'    => 'Replace slow, plugin-heavy templates with a clean, custom WordPress website your team can edit without breaking layouts. Headquartered in Gurugram, India, Chulbul Design builds custom Gutenberg block themes, structured post types, URL-safe migrations, and maintainable WordPress sites for Chicago businesses with scheduled Central Time (CST/CDT) reviews.',
                'introduction'        => "Many Chicago businesses run on WordPress because their marketing and operations staff need to publish pages, updates, and resources without waiting on a developer. Problems start when a site is assembled from a generic multipurpose theme stacked with dozens of overlapping page-builder plugins that slow pages down and break during updates.\n\nOur WordPress development service focuses on clean architecture: lightweight Gutenberg block themes, custom post types and reusable block patterns, disciplined plugin governance, technical speed improvements, and carefully planned website migrations. Where online selling is needed inside WordPress, we also support WooCommerce as a related capability alongside our dedicated ecommerce service.\n\nChulbul Design operates remotely from Gurugram, India—we do not maintain a local Chicago office. Every WordPress build includes scheduled Central Time walkthroughs, staging previews, clear maintenance boundaries, and documented client ownership of agreed custom deliverables.",
                'schema_service_name' => 'WordPress Developer Chicago',
                'schema_service_type' => 'Custom WordPress Development, Gutenberg Block Themes, and WordPress Maintenance',
                'cta_title'           => 'Discuss Your Chicago WordPress Project',
                'cta_description'     => 'Share your current WordPress URL, editing workflow, or redesign goals. We will audit your theme/plugin footprint and send a written USD scope.',
            ],
            'content' => [
                'hero_icon'                => 'bi-wordpress',
                'hero_primary_cta'         => 'Request a WordPress Quote',
                'hero_secondary_cta'       => 'Explore Full Chicago Web Services',
                'hero_trust_items'         => [
                    ['icon' => 'bi-grid-1x2',    'text' => 'Custom Gutenberg themes & reusable blocks'],
                    ['icon' => 'bi-plug',        'text' => 'Disciplined plugin governance & SEO migrations'],
                    ['icon' => 'bi-clock',       'text' => 'Remote Gurugram team · CST/CDT reviews'],
                ],
                'intro_label'              => 'WordPress engineering',
                'intro_title'              => 'Custom WordPress Website Development',
                'hub_link_intro'           => 'Comparing WordPress against non-WordPress frameworks or a broader company website strategy?',
                'hub_link_label'           => 'Review our main Chicago web design and development services',
                'platform_label'           => 'Custom vs. generic themes',
                'platform_title'           => 'Gutenberg Themes and Content Editing',
                'platform_intro'           => 'Understanding how a custom WordPress build differs from a generic pre-built theme helps you avoid long-term bloat and editing headaches.',
                'platform_primary_label'   => 'Best fit',
                'platform_secondary_label' => 'Plan carefully for',
                'platforms'                => [
                    [
                        'name'       => 'Custom Gutenberg Block Theme',
                        'icon'       => 'bi-bricks',
                        'best_fit'   => 'Teams that want bespoke Figma design fidelity, lean PHP/block markup, locked brand typography, and reusable block patterns editors can assemble safely.',
                        'tradeoff'   => 'Takes deliberate upfront component planning compared to installing an off-the-shelf theme, but eliminates heavy page-builder bloat and fragile overrides.',
                        'href'       => '/wordpress-development',
                        'link_label' => 'Explore WordPress development',
                    ],
                    [
                        'name'       => 'Custom Post Types & Structured Fields',
                        'icon'       => 'bi-collection',
                        'best_fit'   => 'Businesses publishing repeatable content—services, team bios, locations, FAQs, or case summaries—that must stay visually consistent across every entry.',
                        'tradeoff'   => 'Field schemas should be modeled cleanly up front so editors never paste raw HTML or duplicate layout formatting page by page.',
                        'href'       => '/cms-development',
                        'link_label' => 'Explore CMS architecture',
                    ],
                    [
                        'name'       => 'WooCommerce as a Related Capability',
                        'icon'       => 'bi-bag-check',
                        'best_fit'   => 'Content-led WordPress sites that need a compact product catalog or digital checkout inside the same admin dashboard.',
                        'tradeoff'   => 'Full multi-category stores, complex shipping/tax rules, and B2B wholesale catalogs are better scoped through our dedicated ecommerce service.',
                        'href'       => '/city/chicago/ecommerce-development',
                        'link_label' => 'Explore Chicago ecommerce development',
                    ],
                ],
                'architecture_label'       => 'Plugins & migrations',
                'architecture_title'       => 'WordPress Plugin Integration, Management & SEO Migrations',
                'architecture_intro'       => 'Most WordPress performance and security issues trace back to unmanaged plugins and rushed redesign launches.',
                'architecture_items'       => [
                    [
                        'icon'        => 'bi-plugin',
                        'title'       => 'Plugin Selection & Governance',
                        'description' => 'We audit existing plugins, remove redundant or abandoned add-ons, build lightweight functionality natively where sensible, and document every retained plugin and its license.',
                    ],
                    [
                        'icon'        => 'bi-signpost-split',
                        'title'       => 'Website Migrations & 301 Redirect Planning',
                        'description' => 'Full URL inventory from your existing WordPress, Wix, Squarespace, or legacy site with tested 301 redirects, staging validation, and coordinated DNS cutover to minimize downtime.',
                    ],
                    [
                        'icon'        => 'bi-search',
                        'title'       => 'Clean Technical SEO Configuration',
                        'description' => 'Logical permalink structure, XML sitemaps, canonical URLs, clean heading hierarchy, and valid JSON-LD schema—without conflicting SEO plugins fighting over metadata.',
                    ],
                    [
                        'icon'        => 'bi-person-gear',
                        'title'       => 'Role Permissions & Editor Training',
                        'description' => 'Least-privilege user roles separating administrators from content editors, paired with a recorded handover walkthrough so your staff publishes confidently.',
                    ],
                ],
                'process_label'            => 'WordPress delivery workflow',
                'process_title'            => 'Our Remote WordPress Development Process',
                'process_intro'            => 'Structured staging reviews in Central Time ensure your WordPress site is fast, editable, and thoroughly tested before replacing your live domain.',
                'process'                  => [
                    ['step' => '01', 'title' => 'Content, Plugin & SEO Audit', 'description' => 'Review your existing site (if any), editing workflows, required integrations, and URL inventory to confirm a written USD scope.'],
                    ['step' => '02', 'title' => 'Sitemap & Block Architecture', 'description' => 'Define templates, custom post types, reusable Gutenberg blocks, and brand design tokens in Figma.'],
                    ['step' => '03', 'title' => 'Lean WordPress Theme Engineering', 'description' => 'Build clean templates on a private staging server using native Gutenberg blocks and vetted, minimal plugins.'],
                    ['step' => '04', 'title' => 'Speed, Security & Redirect QA', 'description' => 'Optimize assets and caching, test forms and mobile layouts, verify 301 redirects, and apply baseline security hardening.'],
                    ['step' => '05', 'title' => 'Coordinated Launch & Handover', 'description' => 'Switch DNS in a planned window, confirm SSL and backups, walk editors through publishing, and transfer full admin and repository access.'],
                ],
                'operations_label'         => 'Performance & care',
                'operations_title'         => 'WordPress Performance, Security and Maintenance Scope',
                'operations_intro'         => 'Practical engineering practices that keep WordPress dependable—without promising guaranteed PageSpeed scores or unbreakable security.',
                'operations_items'         => [
                    ['icon' => 'bi-speedometer2', 'title' => 'Asset & Script Optimization', 'description' => 'Modern WebP image sizing, deferred non-critical scripts, clean CSS, and server/page caching configuration. Real-world load speed also depends on hosting tier and third-party tags.'],
                    ['icon' => 'bi-shield-check', 'title' => 'Baseline Security Hardening', 'description' => 'Least-privilege roles, disabled file editing in admin, updated PHP/WordPress versions, automated off-site backup setup, and login protection—paired with clear ongoing update practices.'],
                    ['icon' => 'bi-wrench',       'title' => 'Staged Update & Maintenance Options', 'description' => 'Documented checklist for testing WordPress core and plugin updates on staging before applying to production, with optional post-launch support retainers if needed.'],
                    ['icon' => 'bi-bar-chart',    'title' => 'Forms & Conversion Measurement', 'description' => 'Reliable SMTP mail delivery, spam protection, GA4 event tracking, and CRM webhook connections where scoped.'],
                ],
                'pricing_label'            => 'WordPress development costs',
                'pricing_title'            => 'WordPress Development Costs in Chicago',
                'pricing_intro'            => 'Clear fixed-scope packages for standard WordPress builds and written estimates for custom migrations or complex integrations.',
                'pricing_factors'          => [
                    ['title' => 'Starter WordPress Website — $799 USD', 'description' => 'Defined 5-page starter scope with responsive layout, tested inquiry form, foundational on-page SEO, GA4/SSL setup, and 1 month of post-launch support.'],
                    ['title' => 'Growth WordPress Website — $1,499 USD', 'description' => 'Up to 15 responsive pages, original Figma UI, custom Gutenberg block templates, technical SEO with 301 redirect mapping, CRM/booking integration, and 3 months of support.'],
                    ['title' => 'Custom Themes, Portals & Migrations — Written Quote', 'description' => 'Complex legacy migrations, large custom post-type libraries, membership portals, or custom REST API/WooCommerce builds are scoped in writing.'],
                ],
                'pricing_note'             => 'Standard Starter and Growth WordPress builds typically take 2 to 4 weeks from scope sign-off and content delivery. Client ownership covers your agreed custom theme code, custom deliverables, database content, and Figma files upon final payment, subject to the GPL license of WordPress core and third-party plugin, theme, font, and stock asset license terms.',
                'form_eyebrow'             => 'WordPress development quote',
                'form_service'             => 'WordPress Developer Chicago',
                'form_source'              => 'city-chicago-wordpress-developer-spoke',
                'form_success_message'     => 'Thank you. Your Chicago WordPress development inquiry has been received.',
                'form_message_label'       => 'Tell us about your WordPress project',
                'form_message_placeholder' => 'e.g. New Gutenberg site, replacing Elementor/Divi, speed optimization, or site migration',
                'form_bullets'             => [
                    'Lean Gutenberg builds without heavy page-builder bloat',
                    'Written USD scope starting at $799 (Starter) / $1,499 (Growth)',
                    'Scheduled Central Time (CST/CDT) staging reviews',
                ],
                'related_label'            => 'Explore related Chicago services',
                'related_intro'            => 'Compare our small business, ecommerce, and B2B Chicago service pages or read our redesign checklist.',
                'faq_label'                => 'WordPress questions',
                'faq_title'                => 'WordPress Developer FAQs',
                'og_image'                 => 'https://www.chulbuldesign.com/assets/images/service-heroes/wordpress-development-hero.webp',
                'schema_catalog_name'      => 'WordPress Developer Chicago Services',
                'schema_offers'            => [
                    'Custom WordPress Gutenberg Block Theme Development',
                    'Custom Post Types, Reusable Blocks & Plugin Governance',
                    'WordPress Website Redesign, Migration & 301 Redirects',
                    'WordPress Speed Optimization & Baseline Security Hardening',
                ],
                '_geo_about_override'      => [
                    'WordPress Developer Chicago',
                    'WordPress Web Design Chicago',
                    'Custom WordPress Development Chicago',
                    'WordPress Website Design Chicago',
                ],
            ],
            'proof' => [
                'eyebrow'       => 'WordPress quality standard',
                'title'         => 'Custom WordPress Handover Checklist for Marketing Teams',
                'location'      => 'Remote delivery from Gurugram, India · Serving Chicago, IL in Central Time (CST/CDT)',
                'context'       => 'Every WordPress site we deliver is built to stay editable and clean months after launch—without locking your team into a proprietary agency setup.',
                'problem_label' => 'Common WordPress pain',
                'problem'       => 'Generic multipurpose themes and stacked page builders often ship megabytes of unused CSS/JS, break layouts when edited, and create plugin update conflicts.',
                'work_label'    => 'Our engineering standard',
                'work'          => 'Native Gutenberg block patterns, minimal vetted plugins, structured custom fields, staging-tested 301 redirects, SMTP form verification, and editor documentation.',
                'result_label'  => 'Client outcome',
                'result'        => 'Full WordPress administrator access on your own hosting account, clean editing workflows for staff, and clear ownership of agreed custom theme deliverables.',
                'metrics'       => [
                    ['value' => '$799+',  'label' => 'Starter / $1,499 Growth'],
                    ['value' => 'Native', 'label' => 'Gutenberg block builds'],
                    ['value' => 'CST/CDT', 'label' => 'Scheduled review calls'],
                ],
                'source_href'   => '/#portfolio',
                'source_label'  => 'Explore cross-market portfolio',
            ],
            'faqs' => [
                [
                    'question' => 'How much does a WordPress website cost in Chicago with Chulbul Design?',
                    'answer'   => 'Our fixed-scope WordPress packages start at $799 USD for a 5-page Starter site and $1,499 USD for a Growth Business site (up to 15 responsive pages, original Figma UI, custom Gutenberg block setup, technical SEO with 301 redirect mapping, CRM/booking integration, and 3 months of support). Complex migrations, custom post-type portals, or WooCommerce stores are quoted in writing.',
                ],
                [
                    'question' => 'What is the difference between a custom WordPress build and a generic pre-built theme?',
                    'answer'   => 'A generic pre-built theme bundles dozens of unused layouts, scripts, and page-builder modules that slow pages down and limit layout consistency. A custom Gutenberg WordPress build includes only the templates, blocks, and styles your site needs—making editing simpler and long-term maintenance cleaner.',
                ],
                [
                    'question' => 'Can you migrate or redesign our existing WordPress site without hurting SEO?',
                    'answer'   => 'We audit all live URLs, preserve high-performing slugs where possible, configure 301 redirects for any changed URLs, verify metadata and sitemaps on staging, and cut over DNS during a low-traffic window to minimize disruption. While no developer can guarantee search rankings or zero fluctuation during a redesign, disciplined redirect and technical SEO planning protects your site foundation.',
                ],
                [
                    'question' => 'Will we own full WordPress admin access, hosting, and custom theme code?',
                    'answer'   => 'Yes. Your domain and WordPress hosting stay in your own accounts with full administrator access. Once final milestone payment is complete, you receive ownership of the agreed custom theme code, custom deliverables, database content, and Figma files—subject to WordPress core’s GPL license and any third-party plugin, theme, font, or stock asset licenses.',
                ],
                [
                    'question' => 'How does remote WordPress collaboration work across time zones?',
                    'answer'   => 'Chulbul Design is headquartered in Gurugram, India and serves Chicago clients remotely. We schedule discovery calls, Figma reviews, and WordPress staging walkthroughs during Central Time (CST/CDT), backed by written milestone updates and recorded editor training.',
                ],
            ],
        ],

        /* ==================================================================
           TASK 4 — B2B WEB DESIGN CHICAGO
           ================================================================== */
        'b2b-web-design' => [
            'page' => [
                'meta_title'          => 'B2B Web Design Chicago | Corporate Website Development',
                'meta_description'    => 'Corporate & B2B web design for Chicago companies. Buyer-journey architecture, capability pages, RFQ forms, CRM webhooks & CST reviews. Written quote.',
                'heading_html'        => 'B2B Web Design in <span>Chicago</span>',
                'eyebrow'             => 'Chicago, IL · Corporate & B2B Website Development (Remote CST/CDT)',
                'breadcrumb_label'    => 'B2B Web Design',
                'hero_description'    => 'Structure your corporate website around how B2B buying committees actually evaluate vendors—clear capability and industry pages, technical documentation, qualified RFQ and consultation forms, and clean CRM or webhook lead routing. Delivered remotely from Gurugram, India with scheduled Central Time (CST/CDT) stakeholder reviews.',
                'introduction'        => "B2B buyers in Chicago’s Loop, Fulton Market, River North, and industrial corridors around O’Hare rarely buy on impulse. Procurement teams, executives, and technical evaluators compare multiple vendors across desktop and mobile before ever submitting an RFQ or booking a consultation.\n\nOur B2B web design and corporate website development service organizes complex offerings into clear solution, industry, and capability hubs supported by resource templates, structured RFQ forms, and sales-enablement paths. For regulated sectors such as financial, advisory, or healthcare organizations, we build clean semantic markup, high-contrast readable layouts, and clear disclosure placement so your own legal and compliance reviewers can sign off smoothly—without claiming third-party legal or regulatory certification.\n\nHeadquartered in Gurugram, India, Chulbul Design works remotely with Chicago B2B leadership and marketing teams through scheduled Central Time calls, Figma prototypes, and written USD scopes.",
                'schema_service_name' => 'B2B Web Design Chicago',
                'schema_service_type' => 'Corporate and B2B Website Design and Development',
                'cta_title'           => 'Plan Your Chicago B2B Website Project',
                'cta_description'     => 'Share your service lines, sales workflow, CRM or form routing goals, and target timeline. We will prepare a structured sitemap recommendation and written USD scope.',
            ],
            'content' => [
                'hero_icon'                => 'bi-building',
                'hero_primary_cta'         => 'Request a B2B Website Quote',
                'hero_secondary_cta'       => 'Explore Full Chicago Web Services',
                'hero_trust_items'         => [
                    ['icon' => 'bi-diagram-3',    'text' => 'Capability, industry & RFQ architecture'],
                    ['icon' => 'bi-funnel',       'text' => 'Lead routing & supported CRM webhooks'],
                    ['icon' => 'bi-clock',        'text' => 'Remote Gurugram team · CST/CDT reviews'],
                ],
                'intro_label'              => 'Corporate & B2B strategy',
                'intro_title'              => 'Corporate Website Design for B2B Companies',
                'hub_link_intro'           => 'Looking for general custom website design or smaller brochure scopes in Chicago?',
                'hub_link_label'           => 'View our main Chicago web design and development hub',
                'platform_label'           => 'B2B technology stack',
                'platform_title'           => 'Website Architecture for Complex Buyer Journeys',
                'platform_intro'           => 'We match your corporate website stack to your content publishing cadence, lead-routing systems, and internal IT governance.',
                'platform_primary_label'   => 'Best fit',
                'platform_secondary_label' => 'Plan carefully for',
                'platforms'                => [
                    [
                        'name'       => 'Structured WordPress B2B CMS',
                        'icon'       => 'bi-wordpress',
                        'best_fit'   => 'B2B marketing teams publishing solution pages, whitepapers, industry briefs, and case summaries in-house via structured Gutenberg blocks.',
                        'tradeoff'   => 'Requires disciplined role permissions, staging reviews, and routine core/plugin maintenance to stay secure and fast.',
                        'href'       => '/city/chicago/wordpress-developer',
                        'link_label' => 'Explore Chicago WordPress development',
                    ],
                    [
                        'name'       => 'Custom PHP, Laravel or Next.js Site',
                        'icon'       => 'bi-layers',
                        'best_fit'   => 'Enterprise or technical B2B firms needing custom interactive spec tables, client portals, multi-step RFQ estimators, or tightly controlled front-end code.',
                        'tradeoff'   => 'Content updates should be scoped with either a clean headless CMS or developer workflow so marketing is never bottlenecked.',
                        'href'       => '/web-development',
                        'link_label' => 'Explore custom web development',
                    ],
                    [
                        'name'       => 'B2B Wholesale Ordering & Portals',
                        'icon'       => 'bi-boxes',
                        'best_fit'   => 'Distributors and manufacturers that need account-based wholesale ordering, SKU catalogs, and invoice workflows alongside corporate pages.',
                        'tradeoff'   => 'Transactional ordering, shipping rules, and ERP inventory sync belong in a dedicated ecommerce scope.',
                        'href'       => '/city/chicago/ecommerce-development',
                        'link_label' => 'Explore Chicago ecommerce development',
                    ],
                ],
                'architecture_label'       => 'Lead capture & capability hubs',
                'architecture_title'       => 'RFQ Forms, Industry Pages & CRM Workflow Integrations',
                'architecture_intro'       => 'Built around how multi-stakeholder B2B buyers verify technical fit and initiate a commercial conversation.',
                'architecture_items'       => [
                    [
                        'icon'        => 'bi-grid-3x3-gap',
                        'title'       => 'Industry, Product & Capability Pages',
                        'description' => 'Dedicated landing pages mapping your services, technical capabilities, and target verticals so executives and engineers quickly confirm fit.',
                    ],
                    [
                        'icon'        => 'bi-ui-checks-grid',
                        'title'       => 'RFQ & Consultation Forms With Qualification',
                        'description' => 'Structured request-for-quote and consultation forms capturing project scope, company details, and service category—routed cleanly to the right internal inbox or pipeline.',
                    ],
                    [
                        'icon'        => 'bi-arrow-left-right',
                        'title'       => 'CRM & Marketing Workflow Integrations',
                        'description' => 'Where supported by your active CRM accounts and APIs (such as HubSpot, Salesforce, Zoho, or webhook/Zapier endpoints), we connect form submissions, hidden UTM attribution fields, and scheduling embeds—scoped and tested against your sandbox or live account.',
                    ],
                    [
                        'icon'        => 'bi-file-earmark-richtext',
                        'title'       => 'Resource, Disclosure & Case-Study Templates',
                        'description' => 'Scalable layouts for whitepapers, technical guides, permissioned client case studies, and prominent legal or regulatory disclosure pages reviewed by your compliance team.',
                    ],
                ],
                'process_label'            => 'Stakeholder-ready workflow',
                'process_title'            => 'Our Remote B2B Website Design Process',
                'process_intro'            => 'Clear documentation and milestone checkpoints help marketing, sales, and executive stakeholders review efficiently in Central Time.',
                'process'                  => [
                    ['step' => '01', 'title' => 'Buyer-Journey & Sales Discovery', 'description' => 'Align on target verticals, buying-committee questions, CRM lead fields, and existing SEO assets before finalizing the written USD scope.'],
                    ['step' => '02', 'title' => 'Sitemap & Content Architecture', 'description' => 'Map corporate navigation, capability hubs, industry pages, resource templates, and RFQ conversion paths.'],
                    ['step' => '03', 'title' => 'Figma UI System & Stakeholder Review', 'description' => 'Design desktop and mobile layouts with clear visual hierarchy and high-contrast typography for structured stakeholder sign-off.'],
                    ['step' => '04', 'title' => 'Development, Form & CRM Wiring', 'description' => 'Engineer responsive templates, build RFQ forms, connect scoped CRM/webhook integrations, and configure GA4 conversion events.'],
                    ['step' => '05', 'title' => 'QA, Redirects & Controlled Launch', 'description' => 'Verify mobile usability, keyboard navigation, semantic markup, and 301 redirects on staging before DNS launch and handover.'],
                ],
                'operations_label'         => 'Sales enablement & usability',
                'operations_title'         => 'Sales Enablement, Accessibility Care & Mobile Usability',
                'operations_intro'         => 'Practical technical standards supporting modern B2B marketing teams and regulated-industry review processes.',
                'operations_items'         => [
                    ['icon' => 'bi-briefcase',      'title' => 'Sales-Enablement Page Paths', 'description' => 'Clean downloadable spec-sheet links, clear next-step CTAs, and scannable summaries sales reps can share directly with prospects during evaluations.'],
                    ['icon' => 'bi-universal-access', 'title' => 'Accessible Markup & Contrast Practices', 'description' => 'Semantic HTML landmarks, keyboard focus states, descriptive form labels, and high-contrast color pairings designed to support accessibility goals. Formal WCAG/ADA or industry regulatory sign-off (such as FINRA review) remains with your legal or accessibility auditor.'],
                    ['icon' => 'bi-phone',          'title' => 'Mobile Usability for Business Buyers', 'description' => 'Readable capability tables, responsive diagrams, and friction-free mobile RFQ forms for executives reviewing vendors between meetings.'],
                    ['icon' => 'bi-search',         'title' => 'Commercial B2B SEO & Migration Hygiene', 'description' => 'Logical URL structure, clean metadata, valid JSON-LD schema, and 301 redirect mapping for corporate website redesigns.'],
                ],
                'pricing_label'            => 'B2B website investment',
                'pricing_title'            => 'B2B Website Development Costs in Chicago',
                'pricing_intro'            => 'Transparent USD tiers for defined business websites and written milestone quotes for larger corporate architectures.',
                'pricing_factors'          => [
                    ['title' => 'Growth B2B Website — $1,499 USD', 'description' => 'Up to 15 bespoke responsive pages, original Figma UI, your choice of editable WordPress Gutenberg CMS or custom-coded build, technical SEO with 301 redirects, CRM/booking form integration, and 3 months of support. (Defined 5-page Starter sites begin at $799 USD.)'],
                    ['title' => 'Multi-Vertical Corporate Sites — Written Quote', 'description' => 'Larger sitemaps (20+ pages), multi-division capability hubs, resource libraries, and multi-stage stakeholder review cycles.'],
                    ['title' => 'CRM, API & Custom Portal Integrations — Written Quote', 'description' => 'Custom RFQ calculators, authenticated partner/client portals, or custom REST API / ERP / CRM routing scoped after technical review.'],
                ],
                'pricing_note'             => 'Defined Growth B2B builds typically take 2 to 4 weeks once content and scope are signed off; larger corporate redesigns follow an agreed milestone schedule. Upon final payment, client ownership covers agreed custom deliverables, custom source code, and design files—subject to third-party software, CMS, theme, plugin, font, and stock asset license terms.',
                'form_eyebrow'             => 'B2B website consultation',
                'form_service'             => 'B2B Web Design Chicago',
                'form_source'              => 'city-chicago-b2b-web-design-spoke',
                'form_success_message'     => 'Thank you. Your Chicago B2B website inquiry has been received.',
                'form_message_label'       => 'Tell us about your B2B website goals',
                'form_message_placeholder' => 'e.g. Corporate redesign, ~15–25 pages, RFQ forms, CRM integration, target launch window',
                'form_bullets'             => [
                    'Sitemap & buyer-journey review before coding',
                    'Written USD milestones (Growth $1,499 or custom quote)',
                    'Scheduled Central Time (CST/CDT) stakeholder calls',
                ],
                'related_label'            => 'Explore related Chicago services',
                'related_intro'            => 'Need a compact small-business site, dedicated WordPress build, or B2B wholesale store? Compare our Chicago pages below.',
                'faq_label'                => 'B2B website questions',
                'faq_title'                => 'B2B Web Design FAQs',
                'og_image'                 => 'https://www.chulbuldesign.com/assets/images/service-heroes/web-design-hero.webp',
                'schema_catalog_name'      => 'B2B Web Design Chicago Services',
                'schema_offers'            => [
                    'Corporate & B2B Website Design and Architecture',
                    'Industry, Product & Capability Hub Pages',
                    'RFQ Lead-Generation Forms & Supported CRM Routing',
                    'B2B Website Redesign, SEO Redirects & CMS Handover',
                ],
                '_geo_about_override'      => [
                    'B2B Web Design Chicago',
                    'B2B Website Design Chicago',
                    'B2B Website Development Chicago',
                    'Corporate Website Design Chicago',
                    'B2B Lead Generation Website Design',
                ],
            ],
            'proof' => [
                'eyebrow'       => 'B2B delivery standard',
                'title'         => 'What Every Corporate & B2B Website Handover Covers',
                'location'      => 'Remote delivery from Gurugram, India · Serving Chicago, IL in Central Time (CST/CDT)',
                'context'       => 'Built for real stakeholder sign-off—without claiming unverified certifications, guaranteed lead volumes, or fabricated enterprise logos.',
                'problem_label' => 'Common B2B bottleneck',
                'problem'       => 'Outdated corporate websites bury core capabilities under generic marketing copy, route RFQs to unmonitored inboxes, and make publishing new case studies slow for marketing teams.',
                'work_label'    => 'Our B2B architecture',
                'work'          => 'Clear capability and industry navigation, qualified RFQ forms with UTM capture and tested CRM/webhook routing, reusable resource templates, and clean semantic HTML.',
                'result_label'  => 'Client outcome',
                'result'        => 'A credible corporate website under your own domain and hosting accounts, ready for marketing edits, sales sharing, and your internal compliance or legal review.',
                'metrics'       => [
                    ['value' => '$1,499+', 'label' => 'Growth / custom written quote'],
                    ['value' => 'CST/CDT', 'label' => 'Stakeholder review calls'],
                    ['value' => 'Owned',   'label' => 'Custom code & design files'],
                ],
                'source_href'   => '/#portfolio',
                'source_label'  => 'Inspect cross-market B2B builds',
            ],
            'faqs' => [
                [
                    'question' => 'How much does B2B web design cost in Chicago with Chulbul Design?',
                    'answer'   => 'Our Growth Business website package is $1,499 USD for up to 15 bespoke responsive pages, original Figma UI, your choice of editable WordPress Gutenberg CMS or a custom-coded build, technical SEO with 301 redirect setup, CRM/booking form wiring, and 3 months of post-launch support (5-page Starter brochure sites begin at $799 USD). Larger multi-vertical corporate sites, custom portals, and advanced API integrations are quoted in writing.',
                ],
                [
                    'question' => 'Do you work with financial services, advisory, or regulated B2B firms?',
                    'answer'   => 'Yes. We design clean, credibility-focused corporate websites with clear service explanations, readable contrast, accessible markup practices, and dedicated disclosure/legal page templates. We do not issue legal, FINRA, or formal WCAG/ADA compliance certifications—final regulatory and legal sign-off always stays with your internal compliance or legal reviewers.',
                ],
                [
                    'question' => 'Can you connect our RFQ forms to HubSpot, Salesforce, or another CRM?',
                    'answer'   => 'Where your active CRM account supports native embeds, webhooks, or standard API endpoints (including HubSpot, Salesforce, Zoho, or middleware such as Zapier), we scope, configure, and test lead routing and UTM field capture against your account. We do not claim official third-party CRM partner certifications, and any paid CRM tiers or connector licenses remain in your accounts.',
                ],
                [
                    'question' => 'How do you handle SEO when redesigning an existing corporate website?',
                    'answer'   => 'Before development, we inventory live URLs, map 301 redirects for any restructured paths, verify titles, canonicals, heading hierarchy, and JSON-LD schema on staging, and test mobile responsiveness before DNS cutover. While no agency can guarantee search rankings, structured migration QA protects existing organic signals.',
                ],
                [
                    'question' => 'Who owns the website codebase, design files, and accounts after launch?',
                    'answer'   => 'Your domain, hosting, analytics, and CRM accounts stay registered under your company name. Once final milestone payment is complete, you receive ownership of the agreed custom deliverables—including custom-written source code, database content, and editable Figma design files—subject to the license terms of any third-party software, CMS, themes, plugins, fonts, or stock assets used.',
                ],
            ],
        ],

        /* ==================================================================
           TASK 5 — UI/UX DESIGN & PROTOTYPING CHICAGO
           ================================================================== */
        'ui-ux-design' => [
            'page' => [
                'meta_title'          => 'UI/UX Design Chicago | Figma Prototyping & Interface UX',
                'meta_description'    => 'Custom UI/UX design & Figma prototyping for Chicago websites and web apps. Wireframes, design systems, usability flows & CST reviews. Written quote.',
                'heading_html'        => 'UI/UX Design &amp; Prototyping in <span>Chicago</span>',
                'eyebrow'             => 'Chicago, IL · Custom Figma UI/UX & Interface Design (Remote CST/CDT)',
                'breadcrumb_label'    => 'UI/UX Design',
                'hero_description'    => 'Turn complex websites, SaaS dashboards, and conversion journeys into clear, intuitive Figma interfaces before a single line of code is written. Headquartered in Gurugram, India, Chulbul Design delivers custom wireframes, interactive prototypes, and developer-ready design systems for Chicago teams with scheduled Central Time (CST/CDT) design walkthroughs.',
                'introduction'        => "Whether you are refreshing an outdated business website, designing a SaaS application in River North or Fulton Market, or simplifying multi-step quote and checkout flows, clear UI/UX design prevents expensive engineering rewrites later.\n\nOur UI/UX design service starts with user flows and information architecture, progresses to clickable Figma wireframes, and finishes with documented component libraries covering desktop and mobile states, typography scales, contrast-checked color tokens, and developer handoff specs. You can take the finished Figma files to your own developers or pair them seamlessly with our custom web development or WordPress engineering teams.\n\nChulbul Design operates remotely from Gurugram, India—we do not maintain a physical Chicago studio. Every design milestone is reviewed on live Central Time calls or annotated Figma links with written USD quotes up front.",
                'schema_service_name' => 'UI/UX Design Chicago',
                'schema_service_type' => 'Custom UI/UX Design, Figma Prototyping, and Design Systems',
                'cta_title'           => 'Request a Chicago UI/UX Design Scope',
                'cta_description'     => 'Share your website URL, product screens, or user-flow goals. We will outline recommended wireframe and Figma deliverables with a written USD quote.',
            ],
            'content' => [
                'hero_icon'                => 'bi-palette2',
                'hero_primary_cta'         => 'Request a UI/UX Quote',
                'hero_secondary_cta'       => 'Explore Full Chicago Web Services',
                'hero_trust_items'         => [
                    ['icon' => 'bi-vector-pen',  'text' => 'Original Figma wireframes & design systems'],
                    ['icon' => 'bi-phone',       'text' => 'Desktop & mobile responsive UI states'],
                    ['icon' => 'bi-clock',       'text' => 'Remote Gurugram team · CST/CDT reviews'],
                ],
                'intro_label'              => 'User-centered interface design',
                'intro_title'              => 'Custom UI/UX Design Built for Real User Flows',
                'hub_link_intro'           => 'Looking for an end-to-end website design and build package instead of standalone UI/UX?',
                'hub_link_label'           => 'Explore our main Chicago web design and development hub',
                'platform_label'           => 'UI/UX deliverables',
                'platform_title'           => 'Wireframes, Figma Prototypes & Reusable Design Systems',
                'platform_intro'           => 'Choose standalone Figma UI/UX files for your internal engineering team or pair design directly with our front-end and full-stack build.',
                'platform_primary_label'   => 'Best fit',
                'platform_secondary_label' => 'Plan carefully for',
                'platforms'                => [
                    [
                        'name'       => 'Website UI/UX Redesign in Figma',
                        'icon'       => 'bi-layout-wtf',
                        'best_fit'   => 'Marketing and leadership teams replacing dated templates with clear visual hierarchy, mobile-first grids, and conversion-focused page layouts.',
                        'tradeoff'   => 'Copy outlines and core messaging priorities should be aligned during wireframing so visual polish reflects real content length.',
                        'href'       => '/city/chicago/small-business-web-design',
                        'link_label' => 'Explore small business web design',
                    ],
                    [
                        'name'       => 'SaaS, Portal & Web App Interface UX',
                        'icon'       => 'bi-window-stack',
                        'best_fit'   => 'Software and B2B teams designing dashboards, onboarding flows, filterable tables, empty states, and multi-step forms in Figma before sprint work.',
                        'tradeoff'   => 'Interactive prototypes should account for edge cases—validation errors, loading states, permissions, and narrow viewports—early in design.',
                        'href'       => '/city/chicago/custom-web-development',
                        'link_label' => 'Explore custom web development',
                    ],
                    [
                        'name'       => 'Component Library & Dev Handoff',
                        'icon'       => 'bi-grid-3x2-gap',
                        'best_fit'   => 'Growing companies whose developers need consistent Figma tokens (colors, spacing, typography, buttons, forms) to ship new pages cleanly.',
                        'tradeoff'   => 'Design systems stay useful only when component naming matches front-end code structure and governance is clear.',
                        'href'       => '/city/chicago/b2b-web-design',
                        'link_label' => 'Explore B2B corporate web design',
                    ],
                ],
                'architecture_label'       => 'Usability & clarity',
                'architecture_title'       => 'Information Architecture, Accessibility Care & Conversion UX',
                'architecture_intro'       => 'Strong UI/UX removes guesswork for visitors and developers alike.',
                'architecture_items'       => [
                    [
                        'icon'        => 'bi-diagram-2',
                        'title'       => 'Navigation & Information Architecture',
                        'description' => 'Logical page menus, scannable section grouping, and clear content hierarchy so visitors find answers and next actions without hunting.',
                    ],
                    [
                        'icon'        => 'bi-cursor',
                        'title'       => 'Interactive Clickable Figma Prototypes',
                        'description' => 'Review real page flows, navigation menus, and form transitions interactively in your browser before committing engineering hours.',
                    ],
                    [
                        'icon'        => 'bi-universal-access',
                        'title'       => 'High-Contrast & Readable UI Foundations',
                        'description' => 'Legible type scales, clear button focus indicators, accessible color-contrast ratios, and clean form labeling built into the Figma tokens (formal legal accessibility audits remain with your chosen auditor).',
                    ],
                    [
                        'icon'        => 'bi-file-earmark-code',
                        'title'       => 'Developer-Ready Specs & Editable Files',
                        'description' => 'Auto-layout Figma frames, exported SVG/icon kits, and documented spacing/breakpoint specs ready for either your in-house developers or our build team.',
                    ],
                ],
                'process_label'            => 'Collaborative Figma process',
                'process_title'            => 'Our Remote UI/UX Design Process',
                'process_intro'            => 'Structured feedback checkpoints in Central Time keep design decisions moving without endless revision loops.',
                'process'                  => [
                    ['step' => '01', 'title' => 'UX Discovery & Heuristic Review', 'description' => 'Review your current site or product, user personas, friction points, and screen list to confirm a written USD design scope.'],
                    ['step' => '02', 'title' => 'User Flows & Low-Fidelity Wireframes', 'description' => 'Map navigation, page hierarchy, and key interaction steps before locking visual styling.'],
                    ['step' => '03', 'title' => 'Visual Direction & UI System', 'description' => 'Establish color palette, typography, card/form components, and mobile breakpoints in Figma.'],
                    ['step' => '04', 'title' => 'Full Screen Design & Prototype Review', 'description' => 'Design desktop and mobile screens across all scoped templates with interactive prototype walkthroughs in Central Time.'],
                    ['step' => '05', 'title' => 'Design Handoff or Development Build', 'description' => 'Deliver organized, editable Figma source files and asset exports—or move directly into development with our engineering team.'],
                ],
                'operations_label'         => 'Design quality checks',
                'operations_title'         => 'What Every Figma UI/UX Handoff Includes',
                'operations_intro'         => 'Clean documentation makes implementation faster and prevents visual drift after launch.',
                'operations_items'         => [
                    ['icon' => 'bi-laptop',       'title' => 'Desktop & Mobile Breakpoints', 'description' => 'Key templates designed explicitly for both desktop and mobile screens so responsive stacking is intentional, not improvised in CSS.'],
                    ['icon' => 'bi-ui-radios',    'title' => 'Interactive Component States', 'description' => 'Default, hover, focus, active, empty, and error states documented for forms, cards, navigation, and CTAs.'],
                    ['icon' => 'bi-palette',      'title' => 'Design Tokens & Style Guide', 'description' => 'Clean Figma styles for colors, text sizes, border radii, and spacing grids ready for CSS variables or Tailwind tokens.'],
                    ['icon' => 'bi-check2-all',   'title' => 'Optional Front-End Design QA', 'description' => 'When paired with development, our designers inspect staging builds against the approved Figma frames before launch.'],
                ],
                'pricing_label'            => 'UI/UX design scoping',
                'pricing_title'            => 'UI/UX Design Costs in Chicago',
                'pricing_intro'            => 'Original Figma UI is included inside our $1,499 Growth Business website package, or quoted in writing for standalone UI/UX and web-app design sprints.',
                'pricing_factors'          => [
                    ['title' => 'Design + Build Package — $1,499 USD (Growth)', 'description' => 'Includes original desktop and mobile Figma UI design plus responsive development for up to 15 pages (WordPress Gutenberg CMS or custom build) and 3 months of support.'],
                    ['title' => 'Standalone Website UI/UX in Figma — Written Quote', 'description' => 'Quoted by unique template count, responsive breakpoint coverage, and prototype depth when your internal developers handle coding.'],
                    ['title' => 'SaaS & Web App Design Systems — Written Quote', 'description' => 'Scoped around application workflows, dashboard modules, component library size, and iterative usability review rounds.'],
                ],
                'pricing_note'             => 'All UI/UX scopes, screen lists, and revision rounds are confirmed in writing before work starts. Upon final milestone payment, you receive ownership of the agreed custom Figma design files and custom visual deliverables, subject to third-party font, icon, and stock-media license terms.',
                'form_eyebrow'             => 'UI/UX design consultation',
                'form_service'             => 'UI/UX Design Chicago',
                'form_source'              => 'city-chicago-ui-ux-design-spoke',
                'form_success_message'     => 'Thank you. Your Chicago UI/UX design inquiry has been received.',
                'form_message_label'       => 'Tell us about your UI/UX project',
                'form_message_placeholder' => 'e.g. Website redesign in Figma, SaaS dashboard UX, ~10 unique templates, design-only or design + build',
                'form_bullets'             => [
                    'Editable Figma source files & responsive layouts',
                    'Standalone UI/UX or combined design + development',
                    'Scheduled Central Time (CST/CDT) walkthroughs',
                ],
                'related_label'            => 'Explore related Chicago services',
                'related_intro'            => 'Pair your Figma design with custom web development, WordPress, ecommerce, or B2B website engineering.',
                'faq_label'                => 'UI/UX design questions',
                'faq_title'                => 'UI/UX Design FAQs',
                'og_image'                 => 'https://www.chulbuldesign.com/assets/images/service-heroes/web-design-hero.webp',
                'schema_catalog_name'      => 'UI/UX Design Chicago Services',
                'schema_offers'            => [
                    'Website Wireframing & Information Architecture',
                    'Original Figma Desktop & Mobile UI Design',
                    'Interactive Clickable Prototypes & UX Audits',
                    'Reusable Figma Component Libraries & Dev Handoff',
                ],
                '_geo_about_override'      => [
                    'UI/UX Design Chicago',
                    'UI UX Design Agency Chicago',
                    'Figma Website Design Chicago',
                    'UX Design Services Chicago',
                ],
            ],
            'proof' => [
                'eyebrow'       => 'Design handoff standard',
                'title'         => 'What a Developer-Ready Figma Handoff Includes',
                'location'      => 'Remote delivery from Gurugram, India · Serving Chicago, IL in Central Time (CST/CDT)',
                'context'       => 'Every UI/UX engagement focuses on practical usability and build-ready Figma documentation—without fabricated conversion promises.',
                'problem_label' => 'Common design gap',
                'problem'       => 'Static mockups without mobile states, form errors, or consistent spacing tokens force developers to guess during coding, causing bloated CSS and uneven layouts.',
                'work_label'    => 'Our Figma structure',
                'work'          => 'Auto-layout desktop and mobile frames, named color/typography tokens, interactive prototype links, form state specs, and clean SVG exports.',
                'result_label'  => 'Client outcome',
                'result'        => 'Editable Figma source files your team owns upon final payment (subject to third-party font/stock licenses), ready for smooth handoff to any developer.',
                'metrics'       => [
                    ['value' => 'Figma',   'label' => 'Editable component files'],
                    ['value' => 'Mobile',  'label' => 'Responsive states mapped'],
                    ['value' => 'CST/CDT', 'label' => 'Live design walkthroughs'],
                ],
                'source_href'   => '/#portfolio',
                'source_label'  => 'Preview live UI/UX builds',
            ],
            'faqs' => [
                [
                    'question' => 'Can we hire Chulbul Design for Figma UI/UX design only, without development?',
                    'answer'   => 'Yes. You can engage us for standalone wireframes, interactive Figma prototypes, and component design systems handed off to your internal developers, or combine UI/UX design with our custom development, WordPress, or ecommerce build.',
                ],
                [
                    'question' => 'How much does UI/UX design cost for a Chicago website or web app?',
                    'answer'   => 'Original desktop and mobile Figma UI design is included inside our $1,499 USD Growth Business website package (up to 15 pages plus development and 3 months of support). Standalone Figma UI/UX sprints, SaaS dashboards, and multi-template design systems are quoted in writing based on screen count and workflow complexity.',
                ],
                [
                    'question' => 'Do we receive editable Figma source files once the project is complete?',
                    'answer'   => 'Yes. Once final milestone payment is complete, you receive full access and ownership of the agreed custom Figma files and custom design deliverables—subject to the license terms of any third-party fonts, icon sets, or stock assets used.',
                ],
                [
                    'question' => 'Do you design both desktop and mobile layouts?',
                    'answer'   => 'Yes. Every website and interface scope explicitly covers desktop and mobile responsive layouts, navigation drawers, and touch-friendly interactive states so mobile usability is planned rather than left as an afterthought.',
                ],
                [
                    'question' => 'How are UI/UX reviews handled remotely with Chicago teams?',
                    'answer'   => 'Chulbul Design is headquartered in Gurugram, India and collaborates remotely with Chicago teams. We share interactive Figma links for asynchronous comments and run live design walkthroughs during Central Time (CST/CDT) business hours.',
                ],
            ],
        ],

        /* ==================================================================
           TASK 6 — CUSTOM WEB DEVELOPMENT CHICAGO
           ================================================================== */
        'custom-web-development' => [
            'page' => [
                'meta_title'          => 'Custom Web Development Chicago | PHP, Laravel & Next.js',
                'meta_description'    => 'Custom web development for Chicago businesses in PHP, Laravel, React & Next.js. Portals, API integrations, clean code & CST reviews. Written quote.',
                'heading_html'        => 'Custom Web Development in <span>Chicago</span>',
                'eyebrow'             => 'Chicago, IL · Full-Stack PHP, Laravel, React & Next.js (Remote CST/CDT)',
                'breadcrumb_label'    => 'Custom Web Development',
                'hero_description'    => 'Engineer custom websites, client portals, interactive tools, and API-connected web applications tailored to your exact business logic—without forcing your workflow into rigid templates. Headquartered in Gurugram, India, Chulbul Design delivers clean PHP, Laravel, React, and Next.js engineering for Chicago organizations with scheduled Central Time (CST/CDT) sprint reviews.',
                'introduction'        => "When off-the-shelf themes or stacked CMS plugins cannot support your quoting logic, customer portal, database workflows, or third-party integrations, custom web development gives your team clean, maintainable architecture built around real operational requirements.\n\nOur full-stack engineering team builds custom PHP, Laravel, React, Next.js, and headless web solutions with structured relational databases, tested REST API and CRM webhook integrations, accessible semantic HTML, and clean technical SEO foundations. Every project is developed on a private staging environment with Git version control so your team can inspect real working code at every milestone.\n\nChulbul Design operates remotely from Gurugram, India—we do not operate a physical Chicago office. You collaborate directly with the engineers writing your code through scheduled Central Time calls, written specifications, and clear ownership of agreed custom source code.",
                'schema_service_name' => 'Custom Web Development Chicago',
                'schema_service_type' => 'Custom Full-Stack Web Development in PHP, Laravel, React, and Next.js',
                'cta_title'           => 'Scope Your Custom Web Development Project',
                'cta_description'     => 'Share your functional requirements, preferred tech stack, API or database needs, and target timeline. We will prepare a technical approach and written USD estimate.',
            ],
            'content' => [
                'hero_icon'                => 'bi-code-slash',
                'hero_primary_cta'         => 'Request a Dev Quote',
                'hero_secondary_cta'       => 'Explore Full Chicago Web Services',
                'hero_trust_items'         => [
                    ['icon' => 'bi-terminal',     'text' => 'PHP, Laravel, React, Next.js & MySQL'],
                    ['icon' => 'bi-git',          'text' => 'Git version control & staging QA'],
                    ['icon' => 'bi-clock',        'text' => 'Remote Gurugram team · CST/CDT reviews'],
                ],
                'intro_label'              => 'Full-stack engineering',
                'intro_title'              => 'Custom Web Development Built for Maintainability',
                'hub_link_intro'           => 'Looking for general Chicago website design packages or comparing custom code against WordPress?',
                'hub_link_label'           => 'Review our main Chicago web design and development hub',
                'platform_label'           => 'Technology stacks',
                'platform_title'           => 'PHP, Laravel, React & Next.js Engineering Options',
                'platform_intro'           => 'We recommend proven, widely supported frameworks so your application remains straightforward to host, extend, and maintain long term.',
                'platform_primary_label'   => 'Best fit',
                'platform_secondary_label' => 'Plan carefully for',
                'platforms'                => [
                    [
                        'name'       => 'Custom PHP & Laravel Applications',
                        'icon'       => 'bi-server',
                        'best_fit'   => 'Business websites, multi-role client portals, internal dashboards, quote calculators, and database-driven platforms needing dependable server-rendered performance.',
                        'tradeoff'   => 'Database schema design, role permissions, and automated backup schedules should be defined clearly before sprint one.',
                        'href'       => '/web-development',
                        'link_label' => 'Explore web development services',
                    ],
                    [
                        'name'       => 'React & Next.js Front-End / Headless',
                        'icon'       => 'bi-filetype-jsx',
                        'best_fit'   => 'Interactive web apps, SaaS marketing sites, and headless front ends requiring server-side rendering (SSR/SSG), snappy client interactions, and API orchestration.',
                        'tradeoff'   => 'Hosting setup (Node/edge), SEO metadata rendering, and CMS content workflows should be verified early so editorial teams stay independent.',
                        'href'       => '/city/chicago/b2b-web-design',
                        'link_label' => 'Explore Chicago B2B web design',
                    ],
                    [
                        'name'       => 'API, Webhook & Database Integrations',
                        'icon'       => 'bi-diagram-3',
                        'best_fit'   => 'Connecting custom web forms, portals, or storefronts with supported CRM, ERP, booking, payment, or reporting APIs.',
                        'tradeoff'   => 'Third-party API rate limits, authentication scopes, and webhook retry/error logging must be tested against sandbox credentials before launch.',
                        'href'       => '/city/chicago/ui-ux-design',
                        'link_label' => 'Explore Chicago UI/UX design',
                    ],
                ],
                'architecture_label'       => 'Engineering practices',
                'architecture_title'       => 'Clean Architecture, Security Hygiene & Technical SEO',
                'architecture_intro'       => 'Practical engineering discipline prevents brittle codebases and deployment surprises.',
                'architecture_items'       => [
                    [
                        'icon'        => 'bi-database',
                        'title'       => 'Structured Database & Backend Logic',
                        'description' => 'Normalized relational schemas (MySQL/PostgreSQL), parameterized queries, clean validation layers, and predictable API response contracts.',
                    ],
                    [
                        'icon'        => 'bi-shield-lock',
                        'title'       => 'Baseline Application Security Practices',
                        'description' => 'Server-side input validation, CSRF protection, output escaping, HTTPS enforcement, environment-based secrets, and least-privilege roles—without promising unbreakable security.',
                    ],
                    [
                        'icon'        => 'bi-speedometer',
                        'title'       => 'Clean Front-End & Technical SEO',
                        'description' => 'Server-rendered semantic HTML, lean CSS/JS bundles, clean URL routing, XML sitemaps, canonical headers, and valid JSON-LD structured data.',
                    ],
                    [
                        'icon'        => 'bi-git',
                        'title'       => 'Git Repositories & Staging Workflow',
                        'description' => 'All custom code tracked in Git with staging previews for stakeholder acceptance testing before deploying to your production server.',
                    ],
                ],
                'process_label'            => 'Milestone engineering',
                'process_title'            => 'Our Remote Custom Development Process',
                'process_intro'            => 'Written functional specs and milestone staging builds keep complex web projects transparent from kickoff to repository handoff.',
                'process'                  => [
                    ['step' => '01', 'title' => 'Technical Discovery & Architecture Spec', 'description' => 'Document user roles, data models, API integrations, hosting target, and written USD milestones before coding starts.'],
                    ['step' => '02', 'title' => 'UI/UX Prototypes & Endpoint Plan', 'description' => 'Finalize Figma screens (or ingest your existing designs) alongside database schemas and API contracts.'],
                    ['step' => '03', 'title' => 'Iterative Full-Stack Engineering', 'description' => 'Build front-end and back-end modules in Git with regular staging link demos during Central Time review calls.'],
                    ['step' => '04', 'title' => 'Functional, Form, Security & Device QA', 'description' => 'Test edge cases, form/API error states, responsive layouts, 301 redirects (for redesigns), and browser console cleanliness.'],
                    ['step' => '05', 'title' => 'Deployment & Repository Handover', 'description' => 'Deploy to your hosting/cloud environment, verify SSL and logs, and hand over Git repositories, setup notes, and agreed custom source code.'],
                ],
                'operations_label'         => 'Post-launch readiness',
                'operations_title'         => 'Maintainable Code, Documentation & Ownership',
                'operations_intro'         => 'Built so your internal developers—or our team—can confidently maintain and expand the application later.',
                'operations_items'         => [
                    ['icon' => 'bi-journal-code',  'title' => 'Readable Code & Environment Docs', 'description' => 'Clear folder structure, `.env` variable documentation, and deployment instructions so nothing is hidden inside undocumented server tweaks.'],
                    ['icon' => 'bi-arrow-repeat',  'title' => 'URL-Safe Legacy Migrations', 'description' => 'Structured data imports and 301 redirect maps when replacing an older custom site or CMS platform.'],
                    ['icon' => 'bi-bar-chart',     'title' => 'Analytics & Event Instrumentation', 'description' => 'Clean GA4 pageview and custom conversion-event wiring verified without bloating client-side scripts.'],
                    ['icon' => 'bi-key',           'title' => 'Clear Source-Code Ownership', 'description' => 'Your hosting, cloud, domain, and Git accounts stay under your control; custom-written source code transfers upon final payment, subject to open-source and third-party library licenses.'],
                ],
                'pricing_label'            => 'Development scoping',
                'pricing_title'            => 'Custom Web Development Costs in Chicago',
                'pricing_intro'            => 'Defined custom-coded marketing sites fit our Growth package, while custom portals, web apps, and API-heavy builds are quoted in writing by milestone.',
                'pricing_factors'          => [
                    ['title' => 'Custom-Coded Growth Website — $1,499 USD', 'description' => 'Up to 15 bespoke responsive pages with original Figma UI, clean custom HTML/PHP build (or WordPress Gutenberg), technical SEO, CRM/booking wiring, and 3 months of support. (Defined 5-page Starter sites begin at $799 USD.)'],
                    ['title' => 'Web Apps, Portals & Calculators — Written Quote', 'description' => 'Scoped by user roles, database complexity, interactive front-end views, and admin/reporting dashboards.'],
                    ['title' => 'Third-Party API & Legacy Migrations — Written Quote', 'description' => 'Quoted after inspecting API documentation, sandbox access, data migration volume, and error-handling requirements.'],
                ],
                'pricing_note'             => 'Standard custom marketing sites typically launch in 2 to 4 weeks; custom web applications and portals follow an agreed milestone schedule documented in writing. Upon final milestone payment, client ownership covers agreed custom-written source code, database schemas/content, and custom deliverables—subject to open-source framework (e.g. Laravel, React, Next.js) and third-party software/asset license terms.',
                'form_eyebrow'             => 'Custom development quote',
                'form_service'             => 'Custom Web Development Chicago',
                'form_source'              => 'city-chicago-custom-web-development-spoke',
                'form_success_message'     => 'Thank you. Your Chicago custom web development inquiry has been received.',
                'form_message_label'       => 'Tell us about your technical requirements',
                'form_message_placeholder' => 'e.g. PHP/Laravel portal, Next.js marketing site, CRM/API integration, or custom rebuild of existing site',
                'form_bullets'             => [
                    'Direct communication with full-stack engineers',
                    'Git-tracked code, staging QA & written USD milestones',
                    'Scheduled Central Time (CST/CDT) sprint walkthroughs',
                ],
                'related_label'            => 'Explore related Chicago services',
                'related_intro'            => 'Compare custom development against WordPress, ecommerce, B2B websites, or UI/UX prototyping in Chicago.',
                'faq_label'                => 'Development questions',
                'faq_title'                => 'Custom Web Development FAQs',
                'og_image'                 => 'https://www.chulbuldesign.com/assets/images/service-heroes/web-development-hero.webp',
                'schema_catalog_name'      => 'Custom Web Development Chicago Services',
                'schema_offers'            => [
                    'Custom PHP & Laravel Web Application Development',
                    'React & Next.js Front-End and Headless Engineering',
                    'Custom Client Portals, Quote Tools & Databases',
                    'REST API, Webhook & CRM Integration Engineering',
                ],
                '_geo_about_override'      => [
                    'Custom Web Development Chicago',
                    'Custom Website Development Chicago',
                    'Web Application Development Chicago',
                    'Full Stack Web Developer Chicago',
                ],
            ],
            'proof' => [
                'eyebrow'       => 'Engineering standard',
                'title'         => 'Pre-Launch Custom Web Engineering QA Checklist',
                'location'      => 'Remote delivery from Gurugram, India · Serving Chicago, IL in Central Time (CST/CDT)',
                'context'       => 'Every custom codebase is verified on staging before production deployment—with clean Git history and zero hidden vendor lock-in.',
                'problem_label' => 'Common technical debt',
                'problem'       => 'Over-customized CMS templates and undocumented scripts break during hosting upgrades, expose unvalidated form endpoints, and block internal teams from scaling features.',
                'work_label'    => 'Our engineering QA',
                'work'          => 'Git-tracked PHP/Laravel or React/Next.js modules, server-side input validation, tested API/form error paths, responsive device checks, and documented environment setup.',
                'result_label'  => 'Client outcome',
                'result'        => 'A clean, maintainable custom web application deployed on your own hosting or cloud account with clear ownership of agreed custom source code.',
                'metrics'       => [
                    ['value' => 'Git',     'label' => 'Version-controlled code'],
                    ['value' => 'Staging', 'label' => 'Pre-launch QA link'],
                    ['value' => 'CST/CDT', 'label' => 'Scheduled sprint reviews'],
                ],
                'source_href'   => '/#portfolio',
                'source_label'  => 'Inspect cross-market engineering builds',
            ],
            'faqs' => [
                [
                    'question' => 'When should a Chicago business choose custom web development over WordPress?',
                    'answer'   => 'Choose custom development when your site requires tailored user portals, custom quoting or booking workflows, specialized database logic, headless Next.js rendering, or tight control over front-end code without plugin overhead. If frequent in-house blog and page publishing is your primary need, our custom Gutenberg WordPress build is often more practical.',
                ],
                [
                    'question' => 'Which programming languages and frameworks do you develop in?',
                    'answer'   => 'Our primary custom web stack covers modern PHP, Laravel, JavaScript/TypeScript, React, Next.js, HTML5/CSS3, and MySQL/PostgreSQL databases, along with REST API and webhook integrations.',
                ],
                [
                    'question' => 'How much does custom web development cost in Chicago?',
                    'answer'   => 'A custom-coded marketing website up to 15 responsive pages fits our $1,499 USD Growth Business package (5-page Starter sites start at $799 USD). Custom web applications, multi-role portals, and complex API integrations are scoped and quoted in writing by milestone after reviewing technical requirements.',
                ],
                [
                    'question' => 'Will we own the Git repository and custom source code?',
                    'answer'   => 'Yes. Once final milestone payment is complete, you receive full ownership of the agreed custom-written source code, database schemas/content, and project documentation deployed to your own hosting or cloud accounts—subject to the standard open-source licenses of underlying frameworks (such as Laravel, React, or Next.js) and any third-party libraries or assets used.',
                ],
                [
                    'question' => 'How do remote development sprints work with Chicago teams?',
                    'answer'   => 'Chulbul Design is headquartered in Gurugram, India and delivers remotely for Chicago clients. You review working staging links and discuss milestones directly with our engineering team on scheduled Central Time (CST/CDT) calls backed by written progress updates.',
                ],
            ],
        ],
    ];

    if (!isset($definitions[$slug])) {
        return;
    }

    $def = $definitions[$slug];
    foreach ($def['page'] as $k => $v) {
        $page[$k] = $v;
    }
    foreach ($def['content'] as $k => $v) {
        $content[$k] = $v;
    }
    $faqs  = $def['faqs'];
    $proof = $def['proof'];
}
