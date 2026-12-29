<?php
declare(strict_types=1);

/**
 * Hand-written content for the city hubs with the most Google impressions.
 *
 * These values replace the matching database fields when a page is rendered, so
 * editing the same field in admin/city-edit.php has no effect for these cities.
 * Remove a city (or a single key) here to go back to the database text.
 *
 * Content rules: Chulbul Design works remotely from Gurugram, India. No local
 * offices, invented clients, rankings, or unsourced market figures.
 */
function cbd_city_section(string $placement, string $layout, string $key, string $icon, string $title, string $text, string $label = '', string $href = '', string $eyebrow = '', array $bullets = []): array
{
    return [
        'key' => $key, 'placement' => $placement, 'layout' => $layout, 'eyebrow' => $eyebrow,
        'title' => $title, 'description' => $text, 'bullets' => $bullets, 'icon' => $icon,
        'primary_link' => ['label' => $label, 'href' => $href],
        'secondary_link' => ['label' => '', 'href' => ''],
    ];
}

function cbd_city_content_overrides(): array
{
    static $data = null;
    if ($data !== null) {
        return $data;
    }
    $card = static fn(string $key, string $icon, string $title, string $text, string $label, string $href): array
        => cbd_city_section('after_services', 'compact', $key, $icon, $title, $text, $label, $href);
    $feature = static fn(string $key, string $eyebrow, string $title, string $text, array $bullets, string $label, string $href): array
        => cbd_city_section('after_services', 'feature', $key, 'bi-layout-text-window', $title, $text, $label, $href, $eyebrow, $bullets);
    $regional = static fn(string $key, string $eyebrow, string $title, string $text): array
        => cbd_city_section('after_areas', 'regional', $key, 'bi-geo-alt', $title, $text, '', '', $eyebrow);

    return $data = [
        'dallas' => [
            'meta_title' => "Dallas Web Design & B2B Website Development | From $799",
            'meta_desc' => "Dallas web design for B2B companies, contractors and local firms. Clear service pages, quote forms, WordPress or custom builds. Websites from $799.",
            'h1' => "Dallas Web Design <span class=\"text-[#EE483D]\">for B2B, Contractors and Local Companies</span>",
            'hero_desc' => "Your website should help a buyer understand what you sell and ask for a price without a long phone call. We design and build websites for Dallas companies around real sales questions, with review calls in Central Time and a written scope before work begins.",
            'intro' => "Many Dallas companies sell to other businesses: distributors, manufacturers, contractors, consultants and service firms. Their visitors are not browsing for fun. They want to check capability, coverage and response time, and then send a request. We plan the website around that visit, with one page for each main service, proof you can stand behind, and a form that reaches the right person on your team.",
            'why_local' => "We are a remote team in Gurugram, India, and we say so clearly. Dallas clients get scheduled Central Time calls, one contact person, and written notes after each review. You see the page plan first, then the design, then a working test site. Nothing goes live until you approve it, and the domain, content and website files stay in your company's name.",
            'market_insight' => "Dallas and Fort Worth buyers often compare several suppliers on the same day. The pages that help most are plain: what you do, which parts of the metroplex you serve, how a quote works, what happens after the form is sent, and who will reply. If your company serves Plano, Frisco or Irving as well, say it on the relevant service page instead of making a copied page for every suburb.",
            'faq' => [
                ['q' => "How much does web design cost in Dallas with Chulbul Design?", 'a' => "Our starter website is $799 for up to five pages. The growth package is $1,499 for up to fifteen pages with a blog or editable content. Online stores, customer portals and system integrations are priced in writing after we understand the work."],
                ['q' => "Do you design B2B websites for Dallas companies?", 'a' => "Yes. A B2B website usually needs capability pages, industry pages, downloads, and a request-for-quote form that collects useful details. We agree with your sales team what a good enquiry looks like before we design the form."],
                ['q' => "Can you build a website for a Dallas contractor?", 'a' => "Yes. Contractor websites need project photos with real details, a page for each trade, a service area, license or insurance information where it applies, and a quote form that accepts photos. We use your own job photos, not stock images presented as your work."],
                ['q' => "Should I use a website builder or hire a web designer?", 'a' => "A website builder can work for a new business with a few simple pages and time to manage it. Hire a designer when you need separate service pages, better control over search and speed, migration from an old site, or forms connected to your sales process."],
                ['q' => "Can you redesign our current website without losing useful pages?", 'a' => "Yes. We list your current pages and check which ones bring visits or enquiries. Useful addresses stay the same where possible, and changed ones are redirected. Search positions can still move after a redesign, so we check them after launch."],
                ['q' => "Do you have an office in Dallas?", 'a' => "No. We work remotely from Gurugram, India. Calls are booked in Central Time, and designs, feedback and approvals are shared online."],
                ['q' => "How long does a Dallas website project take?", 'a' => "A small website is typically two to four weeks once we have your text, photos and feedback. Larger B2B websites and stores take longer. The written scope shows each step and what we need from you."],
            ],
            'query_sections' => [
                $regional('dallas-coverage', 'Dallas–Fort Worth coverage', 'One clear page structure for Dallas, Plano, Frisco and Irving', "Most companies in the metroplex serve several cities from one location. We start with strong service pages, then add a location page only when you have something real to put on it, such as completed jobs, a branch, delivery times or a local contact.\n\nYour address, phone number and service area should match your Google Business Profile. We check these details before launch."),
                $feature('dallas-website-development', 'From brief to launch', 'Website design and development for Dallas companies', "We begin with your sales process. Which work do you want more of? Which questions come up on every call? Which enquiries waste time? The answers decide the page list and the form fields.\n\nThe design is then built with your real content, on phone screens as well as desktop. WordPress suits teams that update services, articles or projects often. Custom development suits pricing tools, portals or connections to an existing system.\n\nBefore launch we test every form, check redirects from the old website and hand over the accounts.", ['Service and capability pages', 'Request-for-quote forms', 'Industry and project pages', 'WordPress or custom build', 'CRM and email routing', 'Redirects from old pages', 'Speed and mobile checks', 'Account handover'], 'See our web development service', '/web-development'),
                $card('dallas-b2b-web-design', 'bi-buildings', 'B2B website design', "Business buyers look for fit, proof and a simple way to start. We plan pages by industry, product group or problem, and give each one a clear next step.\n\nForms can ask for quantity, timeline and drawings, so your team can reply with something useful the first time.", 'Dallas B2B web design', '/city/dallas/b2b-web-design'),
                $card('dallas-contractor-websites', 'bi-bricks', 'Contractor and construction websites', "Show finished jobs with the scope, area and materials. Give roofing, concrete, remodeling or commercial work its own page, and let customers send photos with a quote request.\n\nThe phone number stays easy to tap on every page.", 'Contractor web design', '/industry/construction-contractors'),
                $card('dallas-ecommerce', 'bi-cart-check', 'Ecommerce websites', "Stores for retail and trade customers on Shopify, WooCommerce or a custom setup. We plan product options, shipping rules, account pricing and checkout before choosing the platform.\n\nTax settings and policies are approved by your business or accountant.", 'Ecommerce development', '/ecommerce-development'),
                $card('dallas-redesign', 'bi-arrow-repeat', 'Website redesign', "Sometimes the problem is not the look. It may be slow pages, unclear services or a form nobody receives. We review the current website first and keep what works.\n\nYou get a list of pages to keep, improve, merge or remove.", 'Website redesign', '/website-redesign'),
                $card('dallas-small-business', 'bi-shop', 'Affordable small business websites', "The $799 starter covers up to five pages, a mobile-friendly design and a contact form. It suits a local service, clinic or shop that needs a clear, professional start.\n\nMore pages can be added later without rebuilding.", 'Compare web design options', '/web-design'),
                $card('dallas-brief', 'bi-file-earmark-text', 'Plan your brief first', "Not ready for a quote? Use our free Dallas guide to list your services, sales questions, content and handover needs.\n\nA clear brief makes quotes from any agency easier to compare.", 'Read the Dallas brief guide', '/blog/dallas-b2b-website-brief-sales-handover'),
            ],
        ],

        'atlanta' => [
            'meta_title' => "Atlanta & Dacula Web Design for Small Business | From $799",
            'meta_desc' => "Web design for small businesses in Atlanta, Dacula and Gwinnett County. Service websites and online stores from $799, with Eastern Time calls and clear scope.",
            'h1' => "Atlanta Web Design <span class=\"text-[#EE483D]\">for Small Businesses, from Midtown to Dacula</span>",
            'hero_desc' => "We build service websites and online stores for small businesses in Atlanta, Dacula and across Gwinnett County. You get clear pages, a fixed written scope and Eastern Time calls. Starter websites cost $799.",
            'intro' => "A small business website has a simple job: show what you do, where you do it and how to get in touch. In a large metro area like Atlanta, the 'where' matters. A customer in Dacula wants to know you will come to Dacula. A shopper in Midtown wants to know about pickup or delivery. We write and design pages that answer those local questions directly, without filling the site with repeated city names.",
            'why_local' => "Chulbul Design is based in Gurugram, India and works with Atlanta businesses online. We book calls in Eastern Time, share designs through a private link and write down every decision. That keeps costs lower than hiring a local office, and it also means we do not visit your premises. Photos come from you or a local photographer.",
            'market_insight' => "Metro Atlanta covers many separate communities, and people often search by the name of their own town. If you work in Dacula, Lawrenceville, Duluth or Buford, name your real service area clearly on your main pages and keep your Google Business Profile accurate. One strong page with local details usually helps customers more than ten short pages that say the same thing.",
            'areas' => ['Midtown', 'Buckhead', 'Decatur', 'Sandy Springs', 'Marietta', 'Alpharetta', 'Dacula', 'Lawrenceville', 'Duluth', 'Gwinnett County'],
            'faq' => [
                ['q' => "How much does a small business website cost in Atlanta?", 'a' => "Our starter website costs $799 for up to five pages. The growth package costs $1,499 for up to fifteen pages with a blog or editable content. Online stores and custom features are quoted in writing after a short call."],
                ['q' => "Do you offer web design in Dacula, GA?", 'a' => "Yes. We work remotely with businesses in Dacula and nearby parts of Gwinnett County, including Lawrenceville and Duluth. We plan service area information, contact details and local search basics around where you really work."],
                ['q' => "Can you help a Dacula or Gwinnett business with local SEO?", 'a' => "Yes. We can improve page titles, service content, internal links, speed and the match between your website and Google Business Profile. Reviews, distance and competition also affect local results, so we do not promise a set position."],
                ['q' => "Do you build ecommerce websites for Atlanta businesses?", 'a' => "Yes. We build Shopify, WooCommerce and custom stores. We plan the homepage, product pages, delivery or pickup options and checkout around how you sell, and test orders before launch."],
                ['q' => "What do you need from me to start?", 'a' => "A list of services, your service area, your logo, some real photos and two or three websites you like. If you do not have text ready, we can draft it from a call and you approve it."],
                ['q' => "Are you a local Atlanta agency?", 'a' => "No. We are a remote web design company in Gurugram, India. We work with Atlanta businesses through Eastern Time calls and shared online reviews, and we do not claim a Georgia office."],
                ['q' => "Can I update the website myself?", 'a' => "Yes, if we build it with an editor such as WordPress or Shopify. We show you how to change text, photos, prices and hours. Ongoing support is optional and priced separately."],
            ],
            'query_sections' => [
                $regional('atlanta-dacula-gwinnett', 'Dacula and Gwinnett County', 'Web design for Dacula, Lawrenceville and Duluth businesses', "Local services in northeast metro Atlanta, such as home repair, cleaning, dental care, tutoring or landscaping, often need a small website that brings calls. We usually suggest a home page, one page for each main service, an about page with real people, and a contact page that states the towns you cover.\n\nIf you already have a website, send us the address. We will tell you which pages are worth keeping before we suggest a new one. You can also read our Dacula and Atlanta small business guide, linked further down this page."),
                $feature('atlanta-small-business', 'Small business websites', 'What an Atlanta small business website includes', "We keep the first version focused. Each page has one purpose, and each service explains who it is for, what is included and how to book or ask for a price.\n\nWe use your own photos and reviews you have permission to share. If you have no photos yet, we give you a short list of shots to take on a phone.\n\nAfter launch, you can add services, articles or a store when the business is ready.", ['Up to 5 pages in the starter', 'Tap-to-call and enquiry form', 'Service area details', 'Mobile-friendly design', 'Page titles and descriptions', 'Map and opening hours', 'Basic speed checks', 'Handover of all accounts'], 'Small business web design in Atlanta', '/city/atlanta/small-business-web-design'),
                $card('atlanta-ecommerce', 'bi-cart-check', 'Ecommerce website design', "Your store homepage should guide people to the right products fast. We plan categories, featured products, search and trust details, then design product pages that answer questions on size, delivery and returns.\n\nAvailable on Shopify, WooCommerce or a custom build.", 'Atlanta ecommerce design', '/city/atlanta/ecommerce-development'),
                $card('atlanta-local-seo', 'bi-geo', 'Local SEO basics', "Good local search starts with accurate details: business name, address or service area, phone number, hours and services.\n\nWe match these across your website and Google profile, and write a useful page for each service you want to be found for.", 'Local SEO services', '/local-seo-services'),
                $card('atlanta-redesign', 'bi-arrow-repeat', 'Redesign an older website', "If your website is hard to use on a phone or still shows old services, a redesign may be enough. We keep helpful pages, fix confusing ones and redirect old addresses.\n\nForms and phone links are tested before the switch.", 'Website redesign', '/website-redesign'),
                $card('atlanta-care', 'bi-tools', 'Care after launch', "Choose monthly help with updates, backups, small content changes and form checks, or manage the website yourself after a short walkthrough.\n\nYou are not locked in. The accounts belong to you.", 'Website maintenance', '/website-maintenance'),
            ],
        ],

        'manchester' => [
            'meta_title' => "Web Design & Development Manchester | Websites from £649",
            'meta_desc' => "Web design and development for Manchester businesses: responsive websites, WordPress, ecommerce and custom builds from £649. Remote team, UK-time reviews.",
            'h1' => "Web Design and Development <span class=\"text-[#EE483D]\">for Manchester Businesses</span>",
            'hero_desc' => "Need a web development team that explains things clearly and writes the scope down? We design and build responsive websites, WordPress sites, online stores and custom web tools for Manchester businesses. Websites start from £649.",
            'intro' => "People looking for web development in Manchester usually need one of three things: a new company website, a better version of the one they have, or a feature their current website cannot handle. The right answer is different for each. We start by finding out which one you need, then recommend the simplest build that will do the job and leave room to grow.",
            'why_local' => "Our team works from Gurugram, India and does not have a Manchester office. We agree UK-time calls, share work on a private test site and keep feedback in one place. You will know who is designing, who is developing and who to ask. The proposal lists what is included, what is not, and what your team needs to provide.",
            'market_insight' => "Manchester has plenty of good agencies, from small studios to large development companies, so a cheap quote alone should not decide it. Ask every supplier the same questions. Who owns the code? What happens to old page addresses? How is the site tested on phones? What does support cost after launch? We are happy to answer these in writing before you commit.",
            'faq' => [
                ['q' => "How much does a website cost in Manchester?", 'a' => "Our starter website is £649 for up to five pages, and the growth package is £1,199 for up to fifteen pages with a blog or editable content. Ecommerce, integrations and custom web applications are quoted separately in writing."],
                ['q' => "What is the difference between web design and web development?", 'a' => "Web design covers layout, content order, colours and how a visitor moves through the site. Web development turns that design into working pages, forms, databases and connections. We handle both, so nothing is lost between two suppliers."],
                ['q' => "Will my website be responsive?", 'a' => "Yes. We design for phones, tablets and desktop from the beginning and test menus, forms, tables and images at different sizes. Responsive design is part of every package, not an extra."],
                ['q' => "Can your developers work on our existing website?", 'a' => "Often, yes. We first review the platform, code, plugins and access. Then we tell you whether fixing, extending or rebuilding makes more sense, with the reasons and a price."],
                ['q' => "Do you build ecommerce websites for Manchester retailers?", 'a' => "Yes. We build on Shopify, WooCommerce and custom platforms. We plan products, delivery, returns, payments and stock with you, then test real order journeys before launch."],
                ['q' => "Do you handle cookies and privacy for UK websites?", 'a' => "We can set up a consent banner that keeps non-essential cookies off until a visitor agrees, keep forms short and link to your privacy notice. Your business or adviser approves the legal wording."],
                ['q' => "Is Chulbul Design based in Manchester?", 'a' => "No. We are based in Gurugram, India and work with Manchester businesses remotely, with calls at agreed UK times."],
            ],
            'query_sections' => [
                $regional('manchester-coverage', 'Greater Manchester', 'Working with businesses across Greater Manchester', "We work online with companies in the city centre, Salford, Stockport, Altrincham and beyond. Distance does not change the process: a discovery call, a page plan, design reviews, a test site and launch.\n\nIf you have more than one branch, each can have a page with its own address, team, hours and services. If you have one location, one strong contact page is enough."),
                $feature('manchester-web-development', 'Web development', 'Web development for Manchester companies: what we build', "Some projects need only well-made pages. Others need logins, booking rules, calculators, stock data or a connection to software your team already uses. We separate these early, because they need different budgets and testing.\n\nFor content-led websites we often suggest WordPress. For custom tools we use PHP, Laravel or JavaScript frameworks where they fit the work and can be maintained by other developers later.\n\nEvery build includes a test site, a launch checklist and a clear handover.", ['Company and service websites', 'WordPress development', 'Custom web applications', 'Booking and quote tools', 'API and CRM connections', 'Fixes for existing websites', 'Testing on phones and desktop', 'Code and account handover'], 'Web development services', '/web-development'),
                $card('manchester-responsive', 'bi-phone', 'Responsive web design', "We plan the phone version first: a short menu, readable text, large buttons and forms that are easy to finish with one hand.\n\nThe desktop version then uses the extra space for comparison, images and detail.", 'Web design services', '/web-design'),
                $card('manchester-ecommerce', 'bi-bag-check', 'Ecommerce website design', "From a first Shopify store to a larger catalogue on WooCommerce. We look at product data, delivery prices, returns and payment options before choosing a platform.\n\nYou can add trade pricing or subscriptions later if the business needs them.", 'Ecommerce development', '/ecommerce-development'),
                $card('manchester-small-business', 'bi-shop', 'Small business websites', "For trades, clinics, cafés, consultants and local shops. The £649 starter covers up to five pages, a contact form, a map and basic on-page SEO.\n\nWe help you decide which pages matter most.", 'Ask about a small business site', '/contact-us'),
                $card('manchester-redesign', 'bi-arrow-repeat', 'Website redesign', "Keep the pages customers use, fix the ones they leave and remove what is out of date. We map old addresses to new ones so visitors and Google can find them.\n\nThe new site is checked before the old one is switched off.", 'Website redesign', '/website-redesign'),
                $card('manchester-platform-guide', 'bi-signpost-split', 'Not sure which platform?', "Shopify, WooCommerce and custom development all have strong points and running costs. Our UK guide compares them in plain language.\n\nRead it before you ask for quotes.", 'Compare UK ecommerce platforms', '/blog/uk-ecommerce-platforms-comparison-guide'),
                $card('manchester-support', 'bi-life-preserver', 'Support after launch', "Website software needs updates, backups and regular checks. We offer a maintenance plan with an agreed list of tasks and response times.\n\nIf your own team will manage it, we provide a short guide.", 'Website maintenance', '/website-maintenance'),
            ],
        ],

        'toronto' => [
            'meta_title' => "Toronto Web Design & B2B Website Development | C$699",
            'meta_desc' => "Web design for Toronto and GTA companies: B2B websites, custom development, redesigns and online stores from C$699. Eastern Time calls and a written scope.",
            'h1' => "Toronto Web Design <span class=\"text-[#EE483D]\">for B2B and Growing GTA Companies</span>",
            'hero_desc' => "We plan, design and develop websites for Toronto and GTA companies that need clearer services, better enquiries or a proper redesign. Work with one remote team, in Eastern Time, with a written scope and prices from C$699.",
            'intro' => "Choosing a web design agency in Toronto can be difficult because quotes rarely describe the same work. One includes content and redirects, another does not. We make this easier by listing every page, feature, review round and responsibility before you decide. You can compare our proposal line by line with any other, and take our free quote template to other agencies as well.",
            'why_local' => "Chulbul Design is a remote team based in Gurugram, India. We do not have a Toronto office. Projects run through Eastern Time calls, shared design files and a private test site. For companies with several decision makers, we collect feedback in one list and confirm the final version with one named approver, which prevents most delays.",
            'market_insight' => "Business buyers across the GTA often read a supplier's website before they agree to a call. They look for relevant experience, a clear process, security or accessibility information and a real contact person. If you serve customers in English and French, or another language, plan that at the start. Translating a finished website later usually costs more and leaves some pages behind.",
            'faq' => [
                ['q' => "How much does web design cost in Toronto?", 'a' => "Our starter website is C$699 for up to five pages and the growth package is C$1,299 for up to fifteen pages. B2B websites with integrations, online stores and custom development are quoted in writing. Taxes, hosting and paid licences are listed separately."],
                ['q' => "Do you design B2B websites in Toronto?", 'a' => "Yes. We plan B2B websites around the buying process: services, industries, proof, documents and a request form. We agree with your sales team which details they need to qualify an enquiry."],
                ['q' => "Does my Ontario website have to be accessible?", 'a' => "Ontario's accessibility rules require public websites of businesses and non-profits with 50 or more employees to meet WCAG 2.0 Level AA, with some exceptions. Smaller companies also benefit from accessible design. We can build and test towards agreed criteria, and your adviser can confirm what applies to you."],
                ['q' => "Can you build a bilingual English and French website?", 'a' => "Yes. We set up separate pages for each language, a clear language switch and matching navigation. Your business provides or approves the translation so that product names and legal text are right."],
                ['q' => "Can you redesign our website and keep our search traffic?", 'a' => "We protect what we can. We list current pages, keep useful addresses, set up redirects and compare search data after launch. Some movement is normal after a redesign, so we do not guarantee positions."],
                ['q' => "What is custom web development, and do I need it?", 'a' => "Custom development means building features around your process, such as a customer portal, pricing calculator or link to internal software. If a standard platform already does the job well, we will tell you."],
                ['q' => "Are you a Toronto web design company?", 'a' => "We serve Toronto companies but we are based in Gurugram, India. All meetings, reviews and handovers take place online in Eastern Time."],
            ],
            'query_sections' => [
                $regional('toronto-gta', 'Toronto and the GTA', 'Websites for companies in Toronto, Mississauga, Markham and Brampton', "GTA companies often serve several cities from one office or warehouse. Your website should state that clearly: where you are, where you deliver or travel, and how response times differ.\n\nWe create location pages when you have a branch, team or service that is different there. Otherwise we strengthen the service pages, which is better for visitors and easier for you to maintain."),
                $feature('toronto-b2b-web-design', 'B2B web design', 'B2B web design for Toronto companies', "B2B visitors rarely decide in one visit. A manager may find you, a technical colleague may check details, and someone else may approve the budget. Each needs different information, so we plan pages for all three.\n\nWe help you turn existing sales documents into clear service pages, comparison tables and short downloads. Then we connect the enquiry form to the person or CRM that should receive it.\n\nThe result is easier to update, because your team works with a small set of flexible page layouts.", ['Service and solution pages', 'Industry pages', 'Case study layouts', 'Quote and demo requests', 'CRM connection', 'Accessible page templates', 'English and French options', 'Search and analytics setup'], 'Talk about a B2B website', '/contact-us'),
                $card('toronto-redesign', 'bi-arrow-repeat', 'Website redesign', "We review your current pages, forms, speed and search data before drawing anything new. You receive a simple list: keep, improve, merge or remove.\n\nOld addresses are redirected and checked at launch.", 'Website redesign', '/website-redesign'),
                $card('toronto-quote-template', 'bi-file-earmark-check', 'Free agency quote template', "Use our Toronto redesign brief and quote template to ask every agency for the same information.\n\nIt covers pages, content, redirects, ownership and support, so you can compare prices fairly.", 'Get the quote template', '/blog/toronto-website-redesign-rfp-agency-quote-template'),
                $card('toronto-custom-development', 'bi-code-slash', 'Custom web development', "Portals, calculators, booking rules and connections to your internal tools. We start with the smallest useful version and test it with the people who will use it.\n\nYou receive the source code and documentation listed in the scope.", 'Web development services', '/web-development'),
                $card('toronto-ecommerce', 'bi-cart-check', 'Ecommerce websites', "Shopify, WooCommerce and custom stores with Canadian dollar pricing, shipping rules and tax settings approved by your business.\n\nWe test product options, discounts, checkout and order emails before opening.", 'Toronto ecommerce design', '/city/toronto/ecommerce-development'),
                $card('toronto-small-business', 'bi-shop', 'Small business websites', "A clear five-page website from C$699 for consultants, clinics, trades and shops. It includes a mobile-friendly design, enquiry form and basic on-page SEO.\n\nAdd pages when you need them.", 'Compare web design options', '/web-design'),
                $card('toronto-accessibility', 'bi-universal-access', 'Accessible design', "Readable contrast, keyboard access, labelled forms and sensible headings help every visitor.\n\nIf your organisation must meet WCAG criteria, we write them into the scope and test the agreed pages.", 'UI and UX design', '/ui-ux-design'),
            ],
        ],

        'san-francisco' => [
            'meta_title' => "San Francisco Web Design & WordPress Websites | $799",
            'meta_desc' => "San Francisco web design for startups and small teams: WordPress websites, product pages, redesigns and custom builds from $799. Pacific Time calls.",
            'h1' => "San Francisco Web Design <span class=\"text-[#EE483D]\">and WordPress Websites for Small Teams</span>",
            'hero_desc' => "Launch a clear website without hiring a full team. We design and build WordPress sites, startup websites and product pages for San Francisco businesses, with Pacific Time calls and starter prices from $799.",
            'intro' => "Early teams change their message often. A website that needs a developer for every edit soon falls behind the product. We build websites with a small set of flexible sections, so you can change a headline, add a feature page or publish a post yourself. When you outgrow it, the content and code are organised well enough to extend instead of starting again.",
            'why_local' => "We work remotely from Gurugram, India, and overlap with Pacific Time for planned calls. The rest runs through comments on designs and a private test site, so you can review at your own time. We are a good fit for founders and small marketing teams that want a clear scope and a steady pace, not a large on-site agency.",
            'market_insight' => "Bay Area visitors see many polished startup websites, so clear beats clever. In the first screen, say who the product is for, what it replaces and what to do next. Show the real product, publish honest pricing or explain how pricing works, and keep pages fast. Fancy animation cannot fix a message that a visitor does not understand.",
            'faq' => [
                ['q' => "How much does a WordPress website cost in San Francisco?", 'a' => "With our remote team, a starter website is $799 for up to five pages and the growth package is $1,499 for up to fifteen pages with a WordPress editor. Paid plugins, hosting, complex integrations and stores are listed separately."],
                ['q' => "Do you design WordPress websites or only install themes?", 'a' => "We design the pages around your content and build reusable blocks for them. We avoid heavy theme bundles with features you will never use, because they slow the site and make updates harder."],
                ['q' => "Can you help with WordPress hosting?", 'a' => "We do not sell hosting on this page. We help you choose a suitable host, set up the account in your name, move the website and check backups, SSL and speed after the move."],
                ['q' => "Do you build websites for startups?", 'a' => "Yes. A startup website often needs a home page, product or feature pages, pricing, an about page and a way to book a demo. We can launch these first and add documentation, a blog or customer stories later."],
                ['q' => "Can you take over an existing WordPress website?", 'a' => "Usually. We check the theme, plugins, access, backups and known problems first. Then we suggest maintenance, a cleanup or a rebuild, with a written price for each option."],
                ['q' => "Can you connect the website to HubSpot or another CRM?", 'a' => "Yes, when the CRM offers a supported form or API. We agree which fields are sent, who is notified and what happens if the connection fails, and test it before launch."],
                ['q' => "Do you have a San Francisco office?", 'a' => "No. We are based in Gurugram, India and work with San Francisco clients online, with calls booked in Pacific Time."],
            ],
            'query_sections' => [
                $regional('sf-bay-area', 'Bay Area teams', 'Web design for San Francisco, Oakland and San Jose teams', "Bay Area companies are often remote or spread across several offices, so an online process fits well. Your team can comment on designs, approve pages and test forms without meeting in one place.\n\nIf you run a local business, such as a clinic, restaurant or studio, we focus on different things: location, hours, booking and an accurate Google Business Profile."),
                $feature('sf-wordpress-web-design', 'WordPress web design', 'WordPress web design and development in San Francisco', "WordPress is still a practical choice for marketing sites, blogs and service businesses. It works best when the design is planned first and the editor is kept simple.\n\nWe create a small library of page sections, such as features, pricing, team and questions, and set rules so that pages stay consistent. Your team can then build a new landing page without breaking the design.\n\nWe also keep plugins to a short list, record why each one is there and show you how updates and backups work.", ['Custom block-based design', 'Landing page sections', 'Blog and resource pages', 'Migration from other platforms', 'Hosting setup in your name', 'Speed and image checks', 'CRM and form connection', 'Editor training'], 'San Francisco WordPress design', '/city/san-francisco/wordpress-developer'),
                $card('sf-startup-websites', 'bi-rocket-takeoff', 'Startup websites', "A clear home page, product story, pricing and demo request. We help you decide what to launch now and what can wait.\n\nPages are easy to change as your product and message develop.", 'Startup and SaaS web design', '/industry/startup'),
                $card('sf-wordpress-hosting', 'bi-hdd-network', 'WordPress hosting and migration', "Moving hosts is mostly about preparation. We copy the site, test it privately, plan the domain change and check forms, email and SSL afterwards.\n\nThe hosting account stays in your name.", 'WordPress development', '/wordpress-development'),
                $card('sf-landing-pages', 'bi-window', 'Landing pages for campaigns', "One offer, one audience and one action. We write and design pages for ads, launches or events, and make sure the form result reaches your team.\n\nTracking is agreed before the campaign begins.", 'Landing page design', '/landing-page-design'),
                $card('sf-ecommerce', 'bi-cart-check', 'Online stores', "Shopify or WooCommerce stores for direct-to-customer brands and local shops. We plan product pages, subscriptions, shipping and returns before design.\n\nCheckout and order emails are tested on phones.", 'Ecommerce development', '/ecommerce-development'),
                $card('sf-small-business', 'bi-shop', 'Small business websites', "Five clear pages from $799 for studios, clinics, restaurants and consultants. Includes a mobile-friendly design, contact form and basic on-page SEO.\n\nYou can edit text and photos yourself.", 'Compare web design options', '/web-design'),
                $card('sf-cost-guide', 'bi-calculator', 'WordPress cost guide', "See what changes the price of a WordPress website, from page count and content to plugins and support.\n\nUse it to plan a budget before you speak to any agency.", 'Read the San Francisco guide', '/blog/web-design-san-francisco-wordpress-startup-pricing-guide-2026'),
            ],
        ],

        // Bristol already has its own written sections in the database. This only
        // fixes the old £999 price, repeated questions and the search listing.
        'bristol' => [
            'meta_title' => "Web Design Bristol | Affordable Websites from £649",
            'meta_desc' => "Web design and development for Bristol businesses: company websites, WordPress and online stores from £649. Clear written scope and UK-time reviews.",
            'market_insight' => "Bristol buyers have many studios and freelancers to choose from, so compare the scope as well as the price. Our packages start from £649 for up to five pages and £1,199 for up to fifteen. A useful quote should also state who writes the content, how old page addresses are handled, what support costs after launch and who owns the finished website.",
            'faq_replace' => [
                "How much does a website cost for a Bristol business?" => ['q' => "What is included in the £649 and £1,199 Bristol packages?", 'a' => "The £649 starter covers up to five pages, responsive design, a contact form and basic on-page SEO. The £1,199 growth package covers up to fifteen pages with a WordPress blog or editable content. Online stores and custom features are quoted separately."],
            ],
            'query_sections_add' => [
                $card('bristol-affordable-websites', 'bi-shop', 'Affordable websites for small Bristol businesses', "A small budget works best with a short page list. For a trade, studio, café or consultant we usually suggest a home page, services, about, contact and one page that answers common questions.\n\nThe £649 starter covers these five pages. We tell you early if your idea needs more, and you can add pages, bookings or a store later without starting again.", 'Compare web design options', '/web-design'),
            ],
        ],

        // Only one answer changes here: the old one promised first-page rankings.
        'noida' => [
            'faq_replace' => [
                "Do you provide SEO services in Noida?" => ['q' => "Do you provide SEO services in Noida?", 'a' => "Yes. We offer local and national SEO, Google Business Profile management and content marketing for Noida businesses. We start by fixing page titles, service content, speed and internal links, then review your Search Console data with you. Results depend on competition and your current website, so we do not promise a fixed position or date."],
            ],
        ],
    ];
}

/** Apply the hand-written content for one city, if there is any. */
function cbd_apply_city_content_override(string $slug, array &$city, string &$marketInsight, array &$querySections): void
{
    $override = cbd_city_content_overrides()[$slug] ?? null;
    if ($override === null) {
        return;
    }
    foreach (['meta_title', 'meta_desc', 'h1', 'hero_desc', 'intro', 'why_local', 'areas', 'faq'] as $field) {
        if (isset($override[$field])) {
            $city[$field] = $override[$field];
        }
    }
    if (isset($override['faq_replace'])) {
        $city['faq'] = array_map(
            static fn(array $faq): array => $override['faq_replace'][$faq['q']] ?? $faq,
            $city['faq']
        );
    }
    $marketInsight = $override['market_insight'] ?? $marketInsight;
    $querySections = $override['query_sections'] ?? $querySections;
    array_push($querySections, ...($override['query_sections_add'] ?? []));
}
