<?php
$slug = trim($_GET['slug'] ?? '');
$articlesFile = __DIR__ . '/articles.json';
$articles = [];
$article = null;
$issueNumber = 1;

if (file_exists($articlesFile)) {
    $decoded = json_decode(file_get_contents($articlesFile), true);
    if (is_array($decoded)) {
        $articles = array_values(array_filter($decoded, function ($a) {
            return empty($a['hidden']) && !empty($a['slug']) && !empty($a['title']);
        }));
        $totalArticles = count($articles);
        foreach ($articles as $idx => $a) {
            if ($a['slug'] === $slug) {
                $article = $a;
                $issueNumber = max(1, $totalArticles - $idx);
                break;
            }
        }
    }
}

if (!$article) {
    http_response_code(404);
    include __DIR__ . '/404.php';
    exit;
}

$coverImage = !empty($article['cover_image']) ? $article['cover_image'] : '/hero.webp';
$pageTitle = ($article['meta_title'] ?? $article['title']) . ' | MIJ Digital ENT';
$pageDescription = $article['meta_description'] ?? $article['excerpt'] ?? '';
$pageKeywords = $article['meta_keywords'] ?? ($article['primary_keyword'] ?? 'mij digital, web development malaysia, seo');
$pageOgType = 'article';
$pageImage = strpos($coverImage, 'http') === 0 ? $coverImage : ('https://mijdigital.my' . $coverImage);
include 'header.php';

$publishedIso = !empty($article['published_at']) ? date('c', strtotime($article['published_at'])) : date('c');
$publishedLabel = !empty($article['published_at']) ? date('l, d F, Y', strtotime($article['published_at'])) : date('l, d F, Y');
$articleUrl = 'https://mijdigital.my/articles/' . rawurlencode($article['slug']);

// Other articles for newspaper grid & sidebar
$others = array_values(array_filter($articles, function ($a) use ($slug) {
    return $a['slug'] !== $slug;
}));
usort($others, function ($a, $b) {
    return strtotime($b['published_at'] ?? '2026-01-01') <=> strtotime($a['published_at'] ?? '2026-01-01');
});

$sections = is_array($article['sections'] ?? null) ? $article['sections'] : [];
$faqs = is_array($article['faqs'] ?? null) ? $article['faqs'] : [];
?>

<!-- Google Fonts for Editorial Newspaper Reading Mode -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..700;1,400..700&family=Manrope:wght@500;700;800&family=Playfair+Display+SC:wght@700;900&family=Playfair+Display:ital,wght@0,600;0,800;1,600;1,800&display=swap" rel="stylesheet">

<!-- Article Structured Data (BlogPosting) -->
<script type="application/ld+json">
<?php
$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'BlogPosting',
    'headline' => $article['title'],
    'description' => $pageDescription,
    'datePublished' => $publishedIso,
    'dateModified' => $publishedIso,
    'mainEntityOfPage' => [
        '@type' => 'WebPage',
        '@id' => $articleUrl,
    ],
    'author' => [
        '@type' => 'Organization',
        'name' => 'MIJ Digital ENT',
        'url' => 'https://mijdigital.my',
    ],
    'publisher' => [
        '@type' => 'Organization',
        'name' => 'MIJ Digital ENT',
        'logo' => [
            '@type' => 'ImageObject',
            'url' => 'https://mijdigital.my/mij-logo.webp',
        ],
    ],
    'image' => strpos($coverImage, 'http') === 0 ? $coverImage : ('https://mijdigital.my' . $coverImage),
];
echo json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>
</script>

<?php if (!empty($faqs)): ?>
<!-- FAQ Structured Data -->
<script type="application/ld+json">
<?php
$faqEntities = [];
foreach ($faqs as $fq) {
    if (!empty($fq['q']) && !empty($fq['a'])) {
        $faqEntities[] = [
            '@type' => 'Question',
            'name' => $fq['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $fq['a'],
            ],
        ];
    }
}
echo json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => $faqEntities,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>
</script>
<?php endif; ?>

<style>
.prophet-reading-shell {
    --font: "EB Garamond", Georgia, serif;
    --font-title: "Playfair Display", Georgia, serif;
    --font-sans-serif: "Manrope", sans-serif;
    --black: #1c1f33;
    --black--acc: #222;
    --gray: #eee;
    font-size: 1.12rem;
    font-family: var(--font);
    color: var(--black);
    background-color: #f3ede2;
    background-image:
        radial-gradient(rgba(28, 31, 51, 0.045) 1px, transparent 0),
        linear-gradient(180deg, rgba(255,255,255,0.22), rgba(214,202,182,0.25));
    background-size: 18px 18px, 100% 100%;
    padding: 7.5rem 1.25rem 4.5rem;
    line-height: 1.45;
    text-align: justify;
}
.prophet-reading-shell .main__wrapper {
    max-width: 1135px;
    margin: auto;
}
.prophet-reading-shell .prophet-topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.75rem;
    font-family: var(--font-sans-serif);
    font-size: 0.78rem;
    font-weight: 700;
    margin-bottom: 1.25rem;
    text-transform: uppercase;
    letter-spacing: 0.06em;
}
.prophet-reading-shell .prophet-topbar a {
    color: var(--black);
    border-bottom: 1px dashed var(--black);
}
.prophet-reading-shell .prophet-topbar a:hover {
    color: #c2410c;
    border-color: #c2410c;
}
.prophet-reading-shell h1.prophet-masthead {
    font: 900 44px/1 "Playfair Display SC", serif;
    text-align: center;
    color: var(--black);
    margin: 0 0 0.75rem;
    letter-spacing: 0.03em;
}
@media (min-width: 700px) {
    .prophet-reading-shell h1.prophet-masthead {
        font-size: 68px;
    }
}
.prophet-reading-shell aside.prophet-meta-bar {
    text-align: center;
    padding: 3px 0;
    border: solid var(--black);
    border-width: 2px 0;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-family: var(--font-sans-serif);
    font-size: 0.75rem;
    font-weight: 700;
    margin: 1rem 0 1.5rem;
}
.prophet-reading-shell aside.prophet-meta-bar > div {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    border: solid var(--black);
    border-width: 1px 0;
}
.prophet-reading-shell aside.prophet-meta-bar > div > div {
    flex: 1 1 160px;
    padding: 8px;
}
.prophet-reading-shell main.prophet-grid {
    display: block;
}
@media (min-width: 700px) {
    .prophet-reading-shell main.prophet-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr) 25%;
        grid-gap: 1.4rem;
        align-items: start;
    }
    .prophet-reading-shell .prophet-masthead,
    .prophet-reading-shell .prophet-meta-bar {
        grid-column: 1 / -1;
    }
    .prophet-reading-shell .main-title {
        grid-column: 1 / -2;
    }
    .prophet-reading-shell .main-text {
        grid-column: 1 / 3;
    }
    .prophet-reading-shell .terrarium {
        grid-column: 3 / 5;
    }
    .prophet-reading-shell .prophet-article-body {
        grid-column: 1 / 5;
    }
    .prophet-reading-shell .sidebar {
        grid-column: 5 / 6;
        grid-row: 3 / span 12;
        border-left: 1px solid var(--black);
        padding-left: 1.25rem;
    }
}
@media (min-width: 700px) and (max-width: 1023px) {
    .prophet-reading-shell .main-title,
    .prophet-reading-shell .main-text,
    .prophet-reading-shell .terrarium,
    .prophet-reading-shell .prophet-article-body,
    .prophet-reading-shell .sidebar {
        grid-column: 1 / -1;
        grid-row: auto;
        border-left: 0;
        padding-left: 0;
    }
}
.prophet-reading-shell .title--large {
    font-family: var(--font-title);
    font-size: 32px;
    font-style: italic;
    font-weight: 800;
    line-height: 1.12;
    text-align: left;
    margin-bottom: 0.75rem;
    color: var(--black);
}
@media (min-width: 700px) {
    .prophet-reading-shell .title--large {
        font-size: 42px;
    }
}
.prophet-reading-shell .multi-column p {
    margin-bottom: 0.85rem;
}
@media (min-width: 700px) {
    .prophet-reading-shell .multi-column {
        column-count: 2;
        column-gap: 1.4rem;
    }
}
.prophet-reading-shell .prophet-img {
    width: 100%;
    filter: grayscale(85%) contrast(1.05);
    border: 1px solid var(--black);
    transition: filter 0.35s ease;
    display: block;
}
.prophet-reading-shell .terrarium:hover .prophet-img,
.prophet-reading-shell .prophet-card:hover .prophet-img {
    filter: grayscale(0%);
}
.prophet-reading-shell figcaption {
    font-style: italic;
    font-size: 0.88rem;
    margin-top: 0.4rem;
    text-align: left;
}
.prophet-reading-shell .prophet-section {
    border-top: 1px solid var(--black);
    padding-top: 1.1rem;
    margin-top: 1.4rem;
}
.prophet-reading-shell .prophet-table-wrap {
    margin: 18px 0 24px;
    overflow-x: auto;
    border: 1px solid #d4cfc7;
    background: #ffffff;
}
.prophet-reading-shell .prophet-table-caption {
    padding: 10px 14px;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: #3f3b35;
    background: #f3f0ea;
    border-bottom: 1px solid #d4cfc7;
}
.prophet-reading-shell table.prophet-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.92rem;
    line-height: 1.5;
}
.prophet-reading-shell table.prophet-table th,
.prophet-reading-shell table.prophet-table td {
    padding: 10px 14px;
    text-align: left;
    border-bottom: 1px solid #e7e3dc;
    vertical-align: top;
}
.prophet-reading-shell table.prophet-table th {
    background: #faf8f5;
    color: #1c1917;
    font-weight: 700;
    border-bottom: 2px solid #d4cfc7;
}
.prophet-reading-shell table.prophet-table tbody tr:last-child td {
    border-bottom: none;
}
.prophet-reading-shell .prophet-section h2 {
    font-family: var(--font-title);
    font-size: 1.55rem;
    font-weight: 800;
    line-height: 1.2;
    text-align: left;
    margin-bottom: 0.75rem;
    color: var(--black);
}
.prophet-reading-shell .prophet-bullets {
    margin: 0.85rem 0;
    padding: 0.85rem 1.1rem;
    border: 1px solid var(--black);
    background: rgba(255, 255, 255, 0.35);
    list-style: none;
}
.prophet-reading-shell .prophet-bullets li {
    margin-bottom: 0.45rem;
    text-align: left;
}
.prophet-reading-shell .prophet-callout {
    margin-top: 0.85rem;
    padding: 0.75rem 1rem;
    border-left: 4px solid var(--black);
    background: rgba(28, 31, 51, 0.06);
    font-style: italic;
    text-align: left;
}
.prophet-reading-shell .double-box {
    border: 2px solid transparent;
    outline: 3px solid var(--black);
    box-shadow: inset 0 0 0 1px var(--black);
    background: rgba(255, 255, 255, 0.45);
    margin: 1.5rem 0;
}
.prophet-reading-shell .double-box__title {
    font: 800 18px/1.2 var(--font-sans-serif);
    text-transform: uppercase;
    background: var(--black);
    color: var(--gray);
    padding: 0.75rem 1rem;
    text-align: center;
}
.prophet-reading-shell .double-box__body {
    padding: 1rem;
    text-align: center;
}
.prophet-reading-shell .sidebar h3.title--big {
    font: italic 700 22px/1.2 var(--font-title);
    margin-bottom: 1rem;
    border-bottom: 2px solid var(--black);
    padding-bottom: 0.4rem;
    text-align: left;
}
.prophet-reading-shell .sidebar-item {
    display: block;
    border-top: 1px solid var(--black);
    padding: 1rem 0;
    text-align: left;
    color: var(--black);
}
.prophet-reading-shell .sidebar-item h5 {
    font: 700 18px/1.2 var(--font);
    padding: 0.35rem 0.4rem;
    transition: 0.25s ease;
}
.prophet-reading-shell .sidebar-item:hover h5 {
    background: var(--black);
    color: #fff;
}
.prophet-reading-shell .sidebar-item p {
    font-size: 0.95rem;
    margin-top: 0.4rem;
}
.prophet-reading-shell .prophet-btn {
    display: inline-block;
    margin: 0.35rem;
    padding: 0.55rem 1.1rem;
    background: var(--black);
    color: #fff !important;
    font-family: var(--font-sans-serif);
    font-size: 0.75rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    border: 1px solid var(--black);
    transition: 0.2s ease;
}
.prophet-reading-shell .prophet-btn:hover {
    background: #c2410c;
    border-color: #c2410c;
}
.prophet-reading-shell .prophet-code {
    margin: 0.9rem 0 1.1rem;
    padding: 1rem 1.15rem;
    background: #141418;
    color: #e5e7eb;
    border-left: 4px solid #c2410c;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 0.78rem;
    line-height: 1.55;
    overflow-x: auto;
    white-space: pre;
    break-inside: avoid;
    column-span: all;
}
.prophet-reading-shell .prophet-sources {
    margin-top: 1.5rem;
    padding-top: 1rem;
    border-top: 1px solid var(--black);
}
.prophet-reading-shell .prophet-sources ol {
    margin: 0.6rem 0 0 1.2rem;
    padding: 0;
    font-family: var(--font-sans-serif);
    font-size: 0.85rem;
    line-height: 1.6;
}
.prophet-reading-shell .prophet-sources li {
    margin-bottom: 0.4rem;
}
.prophet-reading-shell .prophet-sources a {
    color: #c2410c;
    text-decoration: underline;
    word-break: break-word;
}
</style>

<div class="prophet-reading-shell">
    <div class="main__wrapper">
        <div class="prophet-topbar">
            <div>
                <a href="/">&larr; Home</a> &nbsp;/&nbsp;
                <a href="/articles">All Articles</a>
            </div>
            <div>Category: <?php echo htmlspecialchars($article['category'] ?? 'Digital Strategy'); ?></div>
        </div>

        <main class="prophet-grid">
            <h1 class="prophet-masthead">The Digital Prophet</h1>

            <aside class="prophet-meta-bar">
                <div>
                    <div class="issue1">Issue #<?php echo $issueNumber; ?></div>
                    <div class="date"><?php echo htmlspecialchars($publishedLabel); ?></div>
                    <div class="cost"><?php echo htmlspecialchars($article['read_time'] ?? '5 min read'); ?></div>
                </div>
            </aside>

            <h2 class="title--large main-title">
                <?php echo htmlspecialchars($article['title']); ?>
            </h2>

            <div class="main-text multi-column">
                <?php if (!empty($article['intro'])): ?>
                    <?php foreach (preg_split('/\n{2,}/', trim($article['intro'])) as $p): ?>
                        <p><?php echo nl2br(htmlspecialchars(trim($p))); ?></p>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p><?php echo htmlspecialchars($pageDescription); ?></p>
                <?php endif; ?>
            </div>

            <div class="terrarium">
                <figure>
                    <img class="prophet-img"
                         src="<?php echo htmlspecialchars($coverImage); ?>"
                         alt="<?php echo htmlspecialchars($article['title']); ?>"
                         style="aspect-ratio: 16/10; object-fit: cover;">
                    <figcaption>
                        MIJ Digital ENT Editorial &mdash; <?php echo htmlspecialchars($article['primary_keyword'] ?? $article['title']); ?>
                    </figcaption>
                </figure>
            </div>

            <div class="prophet-article-body">
                <?php
                if (!function_exists('renderProphetInlineText')) {
                    function renderProphetInlineText($text) {
                        $safe = htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
                        return preg_replace('/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $safe);
                    }
                }
                if (!function_exists('renderProphetTable')) {
                    function renderProphetTable($headers, $rows, $caption = '') {
                        if (empty($headers) && empty($rows)) {
                            return;
                        }
                        echo '<div class="prophet-table-wrap">';
                        if (is_string($caption) && trim($caption) !== '') {
                            echo '<div class="prophet-table-caption">' . renderProphetInlineText(trim($caption)) . '</div>';
                        }
                        echo '<table class="prophet-table">';
                        if (!empty($headers) && is_array($headers)) {
                            echo '<thead><tr>';
                            foreach ($headers as $h) {
                                echo '<th>' . renderProphetInlineText($h) . '</th>';
                            }
                            echo '</tr></thead>';
                        }
                        if (!empty($rows) && is_array($rows)) {
                            echo '<tbody>';
                            foreach ($rows as $row) {
                                if (!is_array($row)) {
                                    continue;
                                }
                                echo '<tr>';
                                foreach ($row as $cell) {
                                    echo '<td>' . renderProphetInlineText($cell) . '</td>';
                                }
                                echo '</tr>';
                            }
                            echo '</tbody>';
                        }
                        echo '</table></div>';
                    }
                }
                if (!function_exists('renderProphetTextOrPipeTable')) {
                    function renderProphetTextOrPipeTable($text) {
                        $lines = preg_split("/\r\n|\n|\r/", (string)$text);
                        $buffer = [];
                        $i = 0;
                        $n = count($lines);
                        while ($i < $n) {
                            $line = trim($lines[$i]);
                            $next = isset($lines[$i + 1]) ? trim($lines[$i + 1]) : '';
                            if (strpos($line, '|') !== false && preg_match('/^\|?[\s:\-|\+]+\|?$/', $next) && strpos($next, '-') !== false) {
                                if (!empty($buffer)) {
                                    $p = trim(implode("\n", $buffer));
                                    if ($p !== '') {
                                        echo '<p>' . renderProphetInlineText($p) . '</p>';
                                    }
                                    $buffer = [];
                                }
                                $splitRow = function ($raw) {
                                    $trimmed = trim($raw);
                                    $trimmed = trim($trimmed, '|');
                                    return array_map('trim', explode('|', $trimmed));
                                };
                                $headers = $splitRow($line);
                                $i += 2;
                                $rows = [];
                                while ($i < $n) {
                                    $rLine = trim($lines[$i]);
                                    if ($rLine === '' || strpos($rLine, '|') === false) {
                                        break;
                                    }
                                    $rows[] = $splitRow($rLine);
                                    $i++;
                                }
                                renderProphetTable($headers, $rows);
                                continue;
                            }
                            $buffer[] = $lines[$i];
                            $i++;
                        }
                        if (!empty($buffer)) {
                            $p = trim(implode("\n", $buffer));
                            if ($p !== '') {
                                echo '<p>' . renderProphetInlineText($p) . '</p>';
                            }
                        }
                    }
                }
                if (!function_exists('renderProphetParagraph')) {
                    function renderProphetParagraph($para) {
                        $pattern = '/```([a-zA-Z0-9_-]*)\n([\s\S]*?)```/';
                        if (!preg_match($pattern, $para)) {
                            renderProphetTextOrPipeTable($para);
                            return;
                        }
                        $parts = preg_split($pattern, $para, -1, PREG_SPLIT_DELIM_CAPTURE);
                        // preg_split with 2 capturing groups: [text, lang, code, text, lang, code, ...]
                        for ($i = 0; $i < count($parts); $i += 3) {
                            $txt = trim($parts[$i] ?? '');
                            if ($txt !== '') {
                                renderProphetTextOrPipeTable($txt);
                            }
                            if (isset($parts[$i + 2])) {
                                $code = trim($parts[$i + 2]);
                                echo '<pre class="prophet-code"><code>' . htmlspecialchars($code) . '</code></pre>';
                            }
                        }
                    }
                }
                ?>
                <?php foreach ($sections as $sec): ?>
                <section class="prophet-section">
                    <h2><?php echo htmlspecialchars($sec['heading'] ?? ''); ?></h2>

                    <?php if (!empty($sec['paragraphs']) && is_array($sec['paragraphs'])): ?>
                    <div class="multi-column">
                        <?php foreach ($sec['paragraphs'] as $para): ?>
                        <?php renderProphetParagraph($para); ?>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($sec['table']) && is_array($sec['table'])): ?>
                    <?php
                        renderProphetTable(
                            $sec['table']['headers'] ?? [],
                            $sec['table']['rows'] ?? [],
                            $sec['table']['caption'] ?? ''
                        );
                    ?>
                    <?php endif; ?>

                    <?php if (!empty($sec['bullets']) && is_array($sec['bullets'])): ?>
                    <ul class="prophet-bullets">
                        <?php foreach ($sec['bullets'] as $b): ?>
                        <li><strong>&diams;</strong> <?php echo renderProphetInlineText($b); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>

                    <?php if (!empty($sec['callout'])): ?>
                    <div class="prophet-callout">
                        <strong>Editor's Note:</strong> <?php echo htmlspecialchars($sec['callout']); ?>
                    </div>
                    <?php endif; ?>
                </section>
                <?php endforeach; ?>

                <!-- Editorial Conversion Box -->
                <div class="double-box">
                    <div class="double-box__title">
                        <?php echo htmlspecialchars($article['cta_headline'] ?? 'Upgrade Your Website Speed, SEO & Conversions'); ?>
                    </div>
                    <div class="double-box__body">
                        <p style="margin-bottom: 0.9rem;">
                            <?php echo htmlspecialchars($article['cta_body'] ?? 'Test your site on our Free SEO & GEO Checker or explore custom-engineered web packages built without bloated templates.'); ?>
                        </p>
                        <a href="/audit" class="prophet-btn">Run Free SEO/GEO Audit &rarr;</a>
                        <a href="/pricing" class="prophet-btn">View Packages</a>
                        <a href="https://wa.me/601155886905" target="_blank" class="prophet-btn">WhatsApp Consultation</a>
                    </div>
                </div>

                <?php if (!empty($faqs)): ?>
                <section class="prophet-section">
                    <h2>Frequently Asked Questions</h2>
                    <div class="multi-column">
                        <?php foreach ($faqs as $fq): ?>
                        <div style="break-inside: avoid; margin-bottom: 1rem;">
                            <p><strong><?php echo htmlspecialchars($fq['q'] ?? ''); ?></strong><br>
                            <?php echo htmlspecialchars($fq['a'] ?? ''); ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </section>
                <?php endif; ?>

                <?php
                $articleSources = (!empty($article['sources']) && is_array($article['sources']))
                    ? $article['sources']
                    : [
                        ['title' => 'Google Search Central — Structured Data & Search Essentials', 'url' => 'https://developers.google.com/search/docs/appearance/structured-data/intro-structured-data'],
                        ['title' => 'Schema.org — Official Vocabulary & JSON-LD Specification', 'url' => 'https://schema.org/docs/gs.html'],
                        ['title' => 'web.dev — Core Web Vitals & Page Experience Benchmarks', 'url' => 'https://web.dev/articles/vitals'],
                        ['title' => 'MIJ Digital ENT — Custom Web & GEO Engineering Standards', 'url' => 'https://mijdigital.my/audit'],
                    ];
                ?>
                <section class="prophet-sources">
                    <h2 style="font-size: 1.25rem; border-bottom: none; margin-bottom: 0.25rem;">Sources &amp; References</h2>
                    <ol>
                        <?php foreach ($articleSources as $src): ?>
                        <li>
                            <strong><?php echo htmlspecialchars($src['title'] ?? 'Reference'); ?></strong>
                            <?php if (!empty($src['url'])): ?>
                            &mdash; <a href="<?php echo htmlspecialchars($src['url']); ?>" target="_blank" rel="noopener noreferrer"><?php echo htmlspecialchars($src['url']); ?></a>
                            <?php endif; ?>
                        </li>
                        <?php endforeach; ?>
                    </ol>
                </section>
            </div>

            <!-- Newspaper Sidebar -->
            <div class="sidebar">
                <h3 class="title--big">Hot Insights!</h3>

                <div class="double-box" style="margin-top: 0;">
                    <div class="double-box__title" style="font-size: 14px;">Free SEO &amp; GEO Check</div>
                    <div class="double-box__body" style="font-size: 0.95rem;">
                        <p style="margin-bottom: 0.7rem;">See how Google, ChatGPT &amp; Perplexity read your site in seconds.</p>
                        <a href="/audit" class="prophet-btn" style="display: block;">Scan Now &rarr;</a>
                    </div>
                </div>

                <?php foreach (array_slice($others, 0, 4) as $rel): ?>
                <a href="/articles/<?php echo htmlspecialchars($rel['slug']); ?>" class="sidebar-item prophet-card">
                    <?php if (!empty($rel['cover_image'])): ?>
                    <img class="prophet-img"
                         src="<?php echo htmlspecialchars($rel['cover_image']); ?>"
                         alt="<?php echo htmlspecialchars($rel['title']); ?>"
                         style="aspect-ratio: 16/9; object-fit: cover; margin-bottom: 0.5rem;">
                    <?php endif; ?>
                    <h5><?php echo htmlspecialchars($rel['title']); ?></h5>
                    <p><?php echo htmlspecialchars($rel['meta_description'] ?? ''); ?></p>
                </a>
                <?php endforeach; ?>

                <a href="/services#personal-branding" class="sidebar-item">
                    <h5>Personal Branding Sites</h5>
                    <p>Fast custom profile sites for advisors, lecturers &amp; executives.</p>
                </a>
                <a href="/services#business-system" class="sidebar-item">
                    <h5>Custom POS &amp; CRM Systems</h5>
                    <p>Automated business workflows engineered for Malaysian SMEs.</p>
                </a>
            </div>
        </main>
    </div>

    <?php
    // Recommended / similar articles (full-width breweries grid outside main__wrapper)
    $currentCat = $article['category'] ?? '';
    $recommended = $others;
    usort($recommended, function ($a, $b) use ($currentCat) {
        $aMatch = (($a['category'] ?? '') === $currentCat) ? 1 : 0;
        $bMatch = (($b['category'] ?? '') === $currentCat) ? 1 : 0;
        if ($aMatch !== $bMatch) {
            return $bMatch <=> $aMatch;
        }
        return strtotime($b['published_at'] ?? '2026-01-01') <=> strtotime($a['published_at'] ?? '2026-01-01');
    });
    $gridArticles = array_slice($recommended, 0, 3);
    $gridHeading = 'Recommended & Related Articles';
    if (!empty($gridArticles)) {
        include __DIR__ . '/includes/article-cards-grid.php';
    }
    ?>
</div>

<?php include 'footer.php'; ?>
