<?php
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/city-consolidation.php';

const CBD_CANONICAL_ORIGIN = 'https://www.chulbuldesign.com';

/**
 * Return the set of live published "city/spoke" keys (DB + file-backed flagship spokes),
 * or null if the database is unavailable so callers fail open without altering valid links.
 */
function cbd_published_city_spokes(): ?array
{
    static $loaded = false;
    static $spokes = null;

    if ($loaded) {
        return $spokes;
    }
    $loaded = true;

    $pdo = cbd_database();
    if (!$pdo) {
        return $spokes = null;
    }

    $map = [];
    try {
        $stmt = $pdo->query(
            "SELECT ci.slug AS city_slug, sp.slug AS spoke_slug
             FROM city_spokes sp
             INNER JOIN cities ci ON ci.id = sp.city_id
             INNER JOIN countries co ON co.id = ci.country_id
             WHERE sp.status = 'published'
               AND ci.status = 'published'
               AND co.status = 'published'"
        );
        if ($stmt) {
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $city = strtolower(trim((string)($row['city_slug'] ?? '')));
                $spoke = strtolower(trim((string)($row['spoke_slug'] ?? '')));
                if ($city !== '' && $spoke !== '') {
                    $map[$city . '/' . $spoke] = true;
                }
            }
        }
    } catch (Throwable $e) {
        error_log('Published city spokes lookup failed: ' . $e->getMessage());
        return $spokes = null;
    }

    // Merge file-backed flagship spokes handled directly in city-spoke.php.
    $fileBacked = [
        'sydney'   => ['ecommerce-development', 'small-business-web-design', 'website-development', 'wordpress-development', 'shopify-development', 'ui-ux-design', 'seo-services'],
        'seattle'  => ['ui-ux-design', 'custom-web-development', 'ecommerce-development', 'small-business-web-design', 'wordpress-developer', 'contractor-web-design'],
        'kirkland' => ['custom-web-development', 'wordpress-developer', 'small-business-web-design', 'ecommerce-development', 'contractor-web-design'],
        'chicago'  => ['ui-ux-design', 'custom-web-development', 'small-business-web-design', 'ecommerce-development', 'wordpress-developer', 'b2b-web-design'],
    ];
    foreach ($fileBacked as $city => $slugs) {
        foreach ($slugs as $spoke) {
            $map[$city . '/' . $spoke] = true;
        }
    }

    return $spokes = $map;
}

/** Resolve known historical editorial links and unbuilt city-spoke links without touching other sites. */
function cbd_editorial_links(string $html, ?array $publishedSpokesOverride = null): string
{
    // Stored posts also use ../page links, which resolve to the site root.
    $origin = '(?:https?://(?:www\.)?chulbuldesign\.com|\.\.)?';

    $staticRewrites = [
        '~(\bhref=["\x27])' . $origin . '/ecommerce-website-design(?:\.php)?/?(?=["\x27?#])~i' => '$1/ecommerce-website-development',
        '~(\bhref=["\x27])' . $origin . '/ecommerce-solutions(?:\.php)?/?(?=["\x27?#])~i' => '$1/ecommerce-website-development',
        // Generated picture that was never saved to the site.
        '~<p>\s*<img[^>]+api/blog-image/b603e9750b1cec73\.jpg[^>]*>\s*</p>~i' => '',
        '~(\bhref=["\x27])' . $origin . '/custom-website-design(?:\.php)?/?(?=["\x27?#])~i'    => '$1/web-design',
        '~(\bhref=["\x27])' . $origin . '/web-design\.php(?=["\x27?#])~i'                      => '$1/web-design',
        '~(\bhref=["\x27])' . $origin . '/contact-us\.php(?=["\x27?#])~i'                      => '$1/contact-us',
        '~(\bhref=["\x27])' . $origin . '/about-us(?:\.php)?/?(?=["\x27?#])~i'                 => '$1/about',
        '~(\bhref=["\x27])' . $origin . '/gurgaon/?(?=["\x27?#])~i'                            => '$1/city/gurgaon',
        '~(\bhref=["\x27])' . $origin . '/delhi/?(?=["\x27?#])~i'                              => '$1/city/delhi',
        '~(\bhref=["\x27])' . $origin . '/mumbai/?(?=["\x27?#])~i'                             => '$1/city/mumbai',
        '~(\bhref=["\x27])' . $origin . '/blog/birmingham-jewellery-website-design-guide/?(?=["\x27?#])~i' => '$1/blog/birmingham-web-design-jewellery-quarter-guide-2026',
        '~(\bhref=["\x27])' . $origin . '/blog(?=["\x27?])~i'                                  => '$1/blog/',
    ];
    foreach ($staticRewrites as $pattern => $replacement) {
        $html = preg_replace($pattern, $replacement, $html) ?? $html;
    }

    // Dynamically protect against unbuilt /city/{city}/{spoke} links that would otherwise 404.
    if (stripos($html, '/city/') !== false) {
        $publishedSpokes = $publishedSpokesOverride ?? cbd_published_city_spokes();
        if (is_array($publishedSpokes)) {
            $html = preg_replace_callback(
                '~(\bhref=["\x27])' . $origin . '/city/([a-z0-9-]+)/([a-z0-9-]+)/?(?=["\x27?#])~i',
                static function (array $m) use ($publishedSpokes): string {
                    $prefix = $m[1];
                    $city = strtolower($m[2]);
                    $spoke = strtolower($m[3]);
                    $key = $city . '/' . $spoke;

                    $retiredTarget = cbd_retired_city_spoke_target($city, $spoke);
                    if ($retiredTarget !== null) {
                        return $prefix . $retiredTarget;
                    }

                    if (isset($publishedSpokes[$key])) {
                        return $m[0];
                    }

                    if ($spoke === 'wordpress-developer' || $spoke === 'wordpress-development') {
                        return $prefix . '/wordpress-development';
                    }
                    if ($spoke === 'contractor-web-design') {
                        if (isset($publishedSpokes[$city . '/small-business-web-design'])) {
                            return $prefix . '/city/' . $city . '/small-business-web-design';
                        }
                        return $prefix . '/city/' . $city;
                    }
                    if ($spoke === 'ecommerce-development') {
                        return $prefix . '/ecommerce-website-development';
                    }
                    if ($spoke === 'website-redesign') {
                        return $prefix . '/website-redesign';
                    }
                    if ($spoke === 'shopify-development') {
                        return $prefix . '/shopify-development';
                    }
                    if ($spoke === 'magento-development') {
                        return $prefix . '/magento-development';
                    }
                    if ($spoke === 'seo-services') {
                        return $prefix . '/local-seo-services';
                    }

                    return $prefix . '/city/' . $city;
                },
                $html
            ) ?? $html;
        }
    }

    return $html;
}

function cbd_canonical_url(string $path = '/'): string
{
    $path = '/' . ltrim($path, '/');
    return CBD_CANONICAL_ORIGIN . ($path === '/' ? '/' : rtrim($path, '/'));
}

/** Convert a stored image/path into a valid absolute public URL for meta/schema. */
function cbd_public_url(string $value, string $fallback = ''): string
{
    $value = trim(html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    if ($value === '') $value = $fallback;
    if ($value === '') return '';

    if (str_starts_with($value, '//')) return 'https:' . $value;
    if (preg_match('#^https?://#i', $value)) {
        return str_replace('https://chulbuldesign.com', CBD_CANONICAL_ORIGIN, $value);
    }
    if (preg_match('#^[a-z][a-z0-9+.-]*:#i', $value)) return '';

    $path = preg_replace('#^(?:\.\./|\./)+#', '', str_replace('\\', '/', $value));
    $path = '/' . ltrim((string)$path, '/');
    $base = cbd_base_path();
    if ($base !== '' && str_starts_with($path, $base . '/')) {
        $path = substr($path, strlen($base));
    }

    return CBD_CANONICAL_ORIGIN . $path;
}

/** Normalize canonical-host URLs recursively inside decoded JSON-LD data. */
function cbd_normalize_schema_urls(mixed $value): mixed
{
    if (is_array($value)) {
        foreach ($value as $key => $item) $value[$key] = cbd_normalize_schema_urls($item);
        return $value;
    }
    if (is_string($value)) {
        return str_replace('https://chulbuldesign.com', CBD_CANONICAL_ORIGIN, $value);
    }
    return $value;
}

function cbd_json_ld(array $schema): string
{
    return json_encode(
        cbd_normalize_schema_urls($schema),
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
    ) ?: '{}';
}

/** Escape plain CMS text once, even when older rows already contain HTML entities. */
function cbd_escape_text(mixed $value): string
{
    return htmlspecialchars(
        html_entity_decode((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}
