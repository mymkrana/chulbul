<?php
declare(strict_types=1);

/**
 * City page consolidation (December 2026).
 *
 * Near-duplicate "city + service" pages with no clicks were merged into their
 * city hub. To bring one back, remove its city from the list below. To let
 * Google index a city hub again, remove it from cbd_city_noindex_slugs().
 */
function cbd_retired_city_spokes(): array
{
    return [
        'ecommerce-development' => [
            'ahmedabad', 'bangalore', 'boston', 'bristol', 'chennai', 'dallas', 'delhi', 'dubai',
            'gurgaon', 'houston', 'hyderabad', 'johannesburg', 'kolkata', 'leeds', 'los-angeles',
            'manchester', 'miami', 'montreal', 'mumbai', 'new-york', 'noida', 'perth', 'pune',
            'san-francisco',
        ],
        'small-business-web-design' => [
            'abu-dhabi', 'ahmedabad', 'amritsar', 'bangalore', 'bhubaneswar', 'birmingham', 'boston',
            'cape-town', 'chandigarh', 'chennai', 'coimbatore', 'dallas', 'delhi', 'dubai', 'durban',
            'edinburgh', 'gurgaon', 'houston', 'hyderabad', 'jaipur', 'johannesburg', 'kolkata',
            'leeds', 'london', 'los-angeles', 'manchester', 'meerut', 'miami', 'mohali', 'montreal',
            'mumbai', 'new-york', 'noida', 'ottawa', 'pune', 'saharanpur', 'san-francisco', 'sharjah',
            'toronto', 'vancouver',
        ],
    ];
}

/** City hubs kept online but out of Google until their content is rewritten. */
function cbd_city_noindex_slugs(): array
{
    return [
        'ahmedabad', 'amritsar', 'chandigarh', 'chennai', 'coimbatore',
        'jaipur', 'mohali', 'pune', 'saharanpur', 'sharjah',
    ];
}

function cbd_city_is_noindex(string $citySlug): bool
{
    return in_array(strtolower(trim($citySlug)), cbd_city_noindex_slugs(), true);
}

/** Return the replacement path for a retired city service page, or null when it is still live. */
function cbd_retired_city_spoke_target(string $citySlug, string $spokeSlug): ?string
{
    $citySlug = strtolower(trim($citySlug));
    $spokeSlug = strtolower(trim($spokeSlug));
    if (!in_array($citySlug, cbd_retired_city_spokes()[$spokeSlug] ?? [], true)) {
        return null;
    }
    // A noindexed hub is a weak destination, so those visitors get the main service page.
    if (cbd_city_is_noindex($citySlug)) {
        return $spokeSlug === 'ecommerce-development' ? '/ecommerce-development' : '/web-design';
    }
    return '/city/' . $citySlug;
}

/** Swap an internal link to a retired page for its replacement; leave every other link alone. */
function cbd_resolve_city_path(string $href): string
{
    if (preg_match('~^/city/([a-z0-9-]+)/([a-z0-9-]+)/?(?:[?#].*)?$~i', $href, $m)) {
        return cbd_retired_city_spoke_target($m[1], $m[2]) ?? $href;
    }
    return $href;
}

/** The UK five-page starter costs £649; some small business pages still store the old £999. */
function cbd_current_uk_starter_price(string $spokeSlug, array $row): array
{
    if ($spokeSlug !== 'small-business-web-design') {
        return $row;
    }
    return array_map(
        static fn(mixed $value): mixed => is_string($value)
            ? str_replace(['£999', '&pound;999', '\u00a3999'], ['£649', '&pound;649', '\u00a3649'], $value)
            : $value,
        $row
    );
}
