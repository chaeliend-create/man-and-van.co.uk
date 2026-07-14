<?php
/**
 * Central Blog — hybrid listing.
 * Renders the site's existing static blog listing (index.html, byte-unchanged)
 * and injects the newest Supabase posts at the top of the main post grid,
 * reusing the existing card markup so they look native.
 */
declare(strict_types=1);
require __DIR__ . '/config.php';

$html = file_get_contents(__DIR__ . '/index.html');
if ($html === false) {
    http_response_code(500);
    exit;
}

$hh = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$posts = supa_get('blogs', [
    'select'   => 'title,slug,meta_description,featured_image,category,published_at,content',
    'site_key' => 'eq.' . SITE_KEY,
    'status'   => 'eq.published',
    'order'    => 'published_at.desc.nullslast',
    'limit'    => 30,
]);

if (!empty($posts)) {
    // The main blog-posts grid — uniquely identified by its inline grid-template
    // style (the "Moving Guides" grid on the page carries no such style).
    $needle = '<div class="card-grid" style="grid-template-columns:repeat(auto-fill,minmax(300px,1fr))">';
    $pos    = strpos($html, $needle);

    if ($pos !== false) {
        $cards = '';
        foreach ($posts as $p) {
            $slug = (string) ($p['slug'] ?? '');
            if ($slug === '') {
                continue;
            }
            $title = (string) ($p['title'] ?? '');
            $cat   = trim((string) ($p['category'] ?? ''));

            // Excerpt: prefer meta_description, else strip content.
            $excerpt = trim((string) ($p['meta_description'] ?? ''));
            if ($excerpt === '') {
                $excerpt = trim(preg_replace('/\s+/', ' ', strip_tags((string) ($p['content'] ?? ''))));
            }
            if (mb_strlen($excerpt) > 140) {
                $excerpt = rtrim(mb_substr($excerpt, 0, 140)) . '…';
            }

            // Read time from content word count.
            $words   = str_word_count(strip_tags((string) ($p['content'] ?? '')));
            $minutes = max(1, (int) round($words / 200));

            $label = $cat !== '' ? $cat . ' · ' . $minutes . ' min read' : $minutes . ' min read';
            $href  = 'post.php?slug=' . rawurlencode($slug);

            $cards .= '
      <div class="card" style="display:flex;flex-direction:column">
        <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;color:#f59e0b;margin-bottom:8px">' . $hh($label) . '</div>
        <h3 style="font-size:1.05rem;margin-bottom:10px">' . $hh($title) . '</h3>
        <p style="flex:1">' . $hh($excerpt) . '</p>
        <a href="' . $hh($href) . '" style="margin-top:16px;font-weight:700;color:#0f172a">Read guide →</a>
      </div>';
        }

        if ($cards !== '') {
            $insertAt = $pos + strlen($needle);
            $html     = substr_replace($html, $cards, $insertAt, 0);
        }
    }
}

echo $html;
