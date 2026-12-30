<?php
require_once __DIR__ . '/database.php';

function cbd_published_blog_posts(): array
{
    $pdo = cbd_database();
    if (!$pdo) return [];

    try {
        $posts = $pdo->query(
            "SELECT id, slug, title, meta_title, meta_desc, category, date, read_time,
                    excerpt, content, status, created_at, updated_at, COALESCE(views, 0) AS views
             FROM posts
             WHERE status = 'published' AND deleted_at IS NULL
             ORDER BY date DESC, created_at DESC, id DESC"
        )->fetchAll();
    } catch (Throwable $error) {
        // Compatibility with a posts table that predates the views column.
        try {
            $posts = $pdo->query(
                "SELECT id, slug, title, meta_title, meta_desc, category, date, read_time,
                        excerpt, content, status, created_at, created_at AS updated_at, 0 AS views
                 FROM posts WHERE status = 'published' AND deleted_at IS NULL
                 ORDER BY date DESC, created_at DESC, id DESC"
            )->fetchAll();
        } catch (Throwable $fallbackError) {
            // Final fallback for the original schema without views/deleted_at.
            try {
                $posts = $pdo->query(
                    "SELECT id, slug, title, meta_title, meta_desc, category, date, read_time,
                            excerpt, content, status, created_at, created_at AS updated_at, 0 AS views
                     FROM posts WHERE status = 'published'
                     ORDER BY date DESC, created_at DESC, id DESC"
                )->fetchAll();
            } catch (Throwable $legacyError) {
                error_log('Blog repository unavailable: ' . $legacyError->getMessage());
                return [];
            }
        }
    }

    foreach ($posts as &$post) $post['tags'] = [];
    unset($post);
    if (!$posts) return [];

    try {
        $ids = array_map('intval', array_column($posts, 'id'));
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $statement = $pdo->prepare(
            "SELECT pt.post_id, t.id AS tag_id, t.name, t.slug
             FROM post_tags pt
             INNER JOIN tags t ON t.id = pt.tag_id
             WHERE pt.post_id IN ($placeholders)
             ORDER BY t.name"
        );
        $statement->execute($ids);
        $tagMap = [];
        foreach ($statement->fetchAll() as $tag) {
            $tagMap[(int)$tag['post_id']][] = [
                'id' => (int)$tag['tag_id'],
                'name' => $tag['name'],
                'slug' => $tag['slug'],
            ];
        }
        foreach ($posts as &$post) $post['tags'] = $tagMap[(int)$post['id']] ?? [];
        unset($post);
    } catch (Throwable $error) {
        error_log('Blog tags unavailable: ' . $error->getMessage());
    }

    return $posts;
}

/** Topic words of a post title, used to compare posts. */
function cbd_blog_title_terms(array $post): array
{
    static $ignore = ['the', 'and', 'for', 'with', 'your', 'you', 'how', 'what', 'why', 'when', 'from',
        'guide', 'complete', 'best', 'vs', 'new', 'into', 'that', 'this', 'are', 'is', 'can', 'before',
        'website', 'websites', 'web', 'design', 'development', 'cost', 'costs', 'business'];
    $words = preg_split('/[^a-z0-9]+/', strtolower((string)$post['title'] . ' ' . str_replace('-', ' ', (string)$post['slug'])));
    $words = array_filter($words, static fn(string $word): bool =>
        strlen($word) > 2 && !ctype_digit($word) && !in_array($word, $ignore, true));
    return array_values(array_unique($words));
}

/** Posts whose address now redirects (see blog/.htaccess; sitemap.php skips them too). */
function cbd_redirected_blog_slugs(): array
{
    return [
        'shopify-vs-woocommerce',
        'web-development-seattle',
        'web-design-leeds',
        'the-ultimate-guide-to-web-design-in-leeds-649-speed-local-seo',
        'latest-figma-updates',
        'figma-new-features-may-2026',
        'figma-updates-explained',
        'figma-june-2026-updates',
        'travel-website-development',
        'figma-latest-updates-august-2026',
        'how-to-create-an-ecommerce-website',
        'best-web-design-development-company-india',
        'website-development-cost-in-india',
        'website-redesign-checklist-2026',
        'business-website-features-2026',
        'how-to-rank-in-google-ai-overviews-amp-ai-mode-in-2026-a-practical-guide-for-small-businesses',
        'birmingham-jewellery-website-design-guide',
        'financial-services-web-design-chicago-guide',
    ];
}

/**
 * Related posts for one article: the closest matches by topic, plus one slot that
 * walks through every post in topic order. That last slot gives each published post
 * at least one link from another article, so older posts are not left unlinked.
 */
function cbd_related_blog_posts(array $post, array $posts, int $limit = 3): array
{
    $redirected = cbd_redirected_blog_slugs();
    $posts = array_values(array_filter($posts, static fn(array $candidate): bool =>
        !in_array($candidate['slug'], $redirected, true)));

    $features = [];
    $frequency = [];
    foreach ($posts as $candidate) {
        $terms = cbd_blog_title_terms($candidate);
        foreach ($candidate['tags'] ?? [] as $tag) $terms[] = '#' . $tag['slug'];
        $features[$candidate['slug']] = $terms;
        foreach ($terms as $term) $frequency[$term] = ($frequency[$term] ?? 0) + 1;
    }
    if (!isset($features[$post['slug']]) || count($posts) < 2 || $limit < 1) return [];

    // A term shared by few posts says more about the topic than a common one.
    $total = count($posts);
    $scores = [];
    $bySlug = [];
    foreach ($posts as $candidate) {
        $bySlug[$candidate['slug']] = $candidate;
        if ($candidate['slug'] === $post['slug']) continue;
        $score = 0.0;
        foreach (array_intersect($features[$post['slug']], $features[$candidate['slug']]) as $term) {
            $score += log($total / $frequency[$term]);
        }
        if (($post['category'] ?? '') !== '' && ($candidate['category'] ?? '') === $post['category']) $score += 0.5;
        $scores[$candidate['slug']] = $score;
    }
    arsort($scores); // Stable: equal scores keep newest-first order.

    $ring = $posts;
    usort($ring, static fn(array $a, array $b): int =>
        [(string)$a['category'], (string)($a['tags'][0]['slug'] ?? ''), (int)$a['id']]
        <=> [(string)$b['category'], (string)($b['tags'][0]['slug'] ?? ''), (int)$b['id']]);
    $position = array_search($post['slug'], array_column($ring, 'slug'), true);
    $next = $ring[($position + 1) % $total]['slug'];

    $slugs = array_slice(array_values(array_diff(array_keys($scores), [$next])), 0, $limit - 1);
    $slugs[] = $next;
    return array_map(static fn(string $slug): array => $bySlug[$slug], $slugs);
}
