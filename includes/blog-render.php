<?php
/** Helpers that shape stored blog posts for the public pages. */

/**
 * Until this moment every page view also changed posts.updated_at, so older
 * values are view times, not edit times. Later values are real edits.
 */
const CBD_POST_UPDATED_AT_TRUSTED_FROM = '2026-12-31 23:59:59';

/** The real "last changed" date of a post, never earlier than its publish date. */
function cbd_post_modified_at(array $post): string
{
    static $knownEdits = null;
    $knownEdits ??= require __DIR__ . '/blog-known-edits.php';

    $published = (string)(($post['date'] ?? '') ?: ($post['created_at'] ?? ''));
    $updated = (string)($post['updated_at'] ?? '');
    if ($updated !== '' && $updated > CBD_POST_UPDATED_AT_TRUSTED_FROM) return $updated;

    $known = (string)($knownEdits[$post['slug'] ?? ''] ?? '');
    return $known > $published ? $known : $published;
}

/** Keep descriptions short enough for search results; hand-written text wins. */
function cbd_post_meta_description(string $slug, string $description): string
{
    static $overrides = null;
    $overrides ??= require __DIR__ . '/blog-meta-overrides.php';

    $description = trim($description);
    if (mb_strlen($description) <= 160) return $description;
    if (isset($overrides[$slug])) return $overrides[$slug];

    $short = mb_substr($description, 0, 157);
    if (preg_match('/^(.{80,}[.!?])\s/us', $short . ' ', $sentence)) return $sentence[1];
    return rtrim((string)preg_replace('/\s+\S*$/u', '', $short), ' ,;:-') . '…';
}

/** Give local images their real size, and load the first one straight away. */
function cbd_post_image_attributes(string $html): string
{
    $first = true;
    return preg_replace_callback('/<img\b[^>]*>/i', static function (array $match) use (&$first): string {
        $tag = $match[0];
        if ($first) {
            $first = false;
            $tag = preg_replace('/\sloading=(["\'])lazy\1/i', '', $tag) ?? $tag;
            if (stripos($tag, 'fetchpriority') === false) $tag = substr_replace($tag, '<img fetchpriority="high"', 0, 4);
        }
        if (preg_match('/\s(?:width|height)=/i', $tag)) return $tag;
        $prefix = cbd_base_path() . '/assets/';
        if (!preg_match('/\ssrc=(["\'])([^"\']+)\1/i', $tag, $src) || !str_starts_with($src[2], $prefix)) return $tag;
        $path = substr((string)strtok($src[2], '?#'), strlen(cbd_base_path()));
        if (str_contains($path, '..')) return $tag;
        $size = @getimagesize(dirname(__DIR__) . $path);
        return $size ? substr_replace($tag, '<img width="' . $size[0] . '" height="' . $size[1] . '"', 0, 4) : $tag;
    }, $html) ?? $html;
}

/** Add the table of contents on the server, so the article does not jump while loading. */
function cbd_post_table_of_contents(string $html): string
{
    if (str_contains($html, 'blog-toc') || preg_match_all('/<h2\b/i', $html) < 4) return $html;

    $items = [];
    $position = 0;
    $withIds = preg_replace_callback('/<h2\b([^>]*)>(.*?)<\/h2>/is', static function (array $match) use (&$items, &$position): string {
        $position++;
        $text = trim(html_entity_decode(strip_tags($match[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($text === '') return $match[0];
        if (preg_match('/\sid=(["\'])([^"\']+)\1/i', $match[1], $id)) {
            $items[] = [$id[2], $text];
            return $match[0];
        }
        $slug = substr(trim((string)preg_replace('/[^a-z0-9]+/', '-', strtolower($text)), '-'), 0, 40);
        $items[] = ['sec-' . $position . '-' . $slug, $text];
        return '<h2 id="sec-' . $position . '-' . $slug . '"' . $match[1] . '>' . $match[2] . '</h2>';
    }, $html);
    if ($withIds === null || count($items) < 4) return $html;

    $links = '';
    foreach ($items as [$id, $text]) {
        $links .= '<li><a href="#' . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($text, ENT_QUOTES, 'UTF-8') . '</a></li>';
    }
    $toc = '<div class="blog-toc" data-auto-toc>'
        . '<button type="button" class="blog-toc-head" aria-expanded="true">'
        . '<span><i class="bi bi-list-ul"></i> Table of Contents</span>'
        . '<i class="bi bi-chevron-up blog-toc-arrow"></i></button>'
        . '<ul class="blog-toc-list">' . $links . '</ul></div>';

    $start = (int)stripos($withIds, '<h2');
    return substr($withIds, 0, $start) . $toc . substr($withIds, $start);
}
