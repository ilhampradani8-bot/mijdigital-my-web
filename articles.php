<?php
$pageTitle = 'SEO & Digital Growth Articles | MIJ Digital ENT';
$pageDescription = 'Expert insights on custom web development, personal branding, corporate websites, business automation systems (POS/CRM), and SEO/GEO strategies in Malaysia.';
$pageKeywords = 'web development malaysia blog, seo tips malaysia, personal branding website, corporate website guide, business automation system, mij digital articles';
include 'header.php';

$articlesFile = __DIR__ . '/articles.json';
$articles = [];
if (file_exists($articlesFile)) {
    $decoded = json_decode(file_get_contents($articlesFile), true);
    if (is_array($decoded)) {
        $articles = array_values(array_filter($decoded, function ($a) {
            return empty($a['hidden']) && !empty($a['slug']) && !empty($a['title']);
        }));
    }
}

// Sort newest first
usort($articles, function ($a, $b) {
    return strtotime($b['published_at'] ?? '2026-01-01') <=> strtotime($a['published_at'] ?? '2026-01-01');
});

$categories = [];
foreach ($articles as $a) {
    if (!empty($a['category'])) {
        $categories[$a['category']] = true;
    }
}
$categoryList = array_keys($categories);
?>

<main class="min-h-screen bg-[#ffffff] text-gray-900 pt-24 sm:pt-32 pb-24">
    <!-- Top Expandable Animated Card Slider -->
    <?php include __DIR__ . '/includes/article-slider.php'; ?>

    <!-- Hero -->
    <section class="max-w-7xl mx-auto px-5 sm:px-6 mb-10 pt-4">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-orange-50 border border-orange-200 text-orange-700 text-xs font-bold uppercase tracking-wider mb-4">
            <span>Insights &amp; SEO Knowledge Hub</span>
        </div>
        <h1 class="font-modernica text-3xl sm:text-5xl font-black tracking-tight text-gray-900 leading-tight mb-4">
            Digital Growth, Web Engineering &amp; <span class="text-orange-600">SEO Insights</span>
        </h1>
        <p class="text-gray-600 text-sm sm:text-base max-w-2xl leading-relaxed">
            Actionable guides on high-converting personal branding, corporate web architecture, custom business systems, and AI-ready SEO/GEO strategies for modern businesses.
        </p>
    </section>

    <!-- Articles Grid -->
    <section class="max-w-7xl mx-auto px-5 sm:px-6" x-data="{ activeCat: 'ALL', q: '' }">
        <!-- Filter Bar -->
        <?php if (!empty($articles)): ?>
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
            <div class="flex flex-wrap items-center gap-2">
                <button type="button"
                        @click="activeCat = 'ALL'"
                        :class="activeCat === 'ALL' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                        class="px-4 py-2 rounded-full text-xs font-bold transition cursor-pointer">
                    All Topics (<?php echo count($articles); ?>)
                </button>
                <?php foreach ($categoryList as $cat): ?>
                <button type="button"
                        @click="activeCat = <?php echo htmlspecialchars(json_encode($cat), ENT_QUOTES, 'UTF-8'); ?>"
                        :class="activeCat === <?php echo htmlspecialchars(json_encode($cat), ENT_QUOTES, 'UTF-8'); ?> ? 'bg-orange-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                        class="px-4 py-2 rounded-full text-xs font-bold transition cursor-pointer">
                    <?php echo htmlspecialchars($cat); ?>
                </button>
                <?php endforeach; ?>
            </div>

            <div class="relative w-full md:w-72">
                <input type="text"
                       x-model="q"
                       placeholder="Search articles..."
                       aria-label="Search articles"
                       class="w-full pl-4 pr-10 py-2.5 rounded-full border border-gray-200 text-sm focus:outline-none focus:border-orange-500">
                <svg class="w-4 h-4 text-gray-400 absolute right-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
            </div>
        </div>
        <?php endif; ?>

        <?php if (empty($articles)): ?>
        <div class="rounded-3xl border border-gray-200 bg-gray-50 p-10 text-center">
            <h2 class="font-modernica text-xl font-bold text-gray-900 mb-2">No articles published yet</h2>
            <p class="text-sm text-gray-600 mb-6">Our automated SEO publishing pipeline is preparing fresh insights.</p>
            <a href="/audit" class="inline-flex items-center px-6 py-3 rounded-full bg-orange-600 text-white font-bold text-xs uppercase tracking-wider hover:bg-orange-500 transition">
                Try Free SEO &amp; GEO Audit &rarr;
            </a>
        </div>
        <?php else: ?>
        <?php
        // Render editorial card grid (Breweries style) with Alpine category/search filtering
        ?>
        <style>
        .mij-editorial-cards {
            max-width: 100%;
            margin: 0;
            padding: 0;
        }
        .mij-editorial-cards ul.mij-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
            grid-gap: 1.25rem;
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .mij-editorial-cards ul.mij-cards-grid > li {
            border: 1px solid #E2E2E2;
            border-radius: .5rem;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .mij-editorial-cards ul.mij-cards-grid > li:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.09);
        }
        .mij-editorial-cards ul.mij-cards-grid > li > figure {
            height: 220px;
            overflow: hidden;
            border-top-left-radius: .5rem;
            border-top-right-radius: .5rem;
            position: relative;
            margin: 0;
        }
        .mij-editorial-cards ul.mij-cards-grid > li > figure > img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.4s ease;
        }
        .mij-editorial-cards ul.mij-cards-grid > li:hover > figure > img {
            transform: scale(1.04);
        }
        .mij-editorial-cards ul.mij-cards-grid > li > figure > figcaption {
            position: absolute;
            bottom: 0;
            left: 0;
            background-color: rgba(0, 0, 0, .74);
            width: 100%;
        }
        .mij-editorial-cards ul.mij-cards-grid > li > figure > figcaption > h3 {
            font-family: 'Playfair Display', Georgia, serif;
            color: #ffffff;
            padding: .75rem .9rem;
            font-size: 1.2rem;
            line-height: 1.3;
            font-weight: 700;
            margin: 0;
        }
        .mij-editorial-cards ul.mij-cards-grid > li > p {
            font-size: 0.98rem;
            line-height: 1.5;
            padding: 1rem .9rem 0.5rem;
            color: #666666;
            margin: 0;
            flex: 1;
        }
        .mij-editorial-cards ul.mij-cards-grid > li > .mij-card-actions {
            padding: 0.5rem .9rem 0.9rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
        }
        .mij-editorial-cards ul.mij-cards-grid > li > .mij-card-actions > a.mij-card-btn {
            background-color: goldenrod;
            text-decoration: none;
            color: #ffffff;
            border-radius: .25rem;
            text-align: center;
            display: inline-block;
            padding: .5rem 1rem;
            font-size: 0.85rem;
            font-weight: 700;
            transition: opacity .3s ease;
        }
        .mij-editorial-cards ul.mij-cards-grid > li > .mij-card-actions > a.mij-card-btn:hover {
            opacity: .78;
        }
        .mij-editorial-cards ul.mij-cards-grid > li > .mij-card-actions > span.mij-card-cat {
            font-size: 0.75rem;
            font-weight: 700;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        </style>
        <div class="mij-editorial-cards">
            <ul class="mij-cards-grid">
                <?php foreach ($articles as $art):
                    $slug = htmlspecialchars($art['slug']);
                    $title = htmlspecialchars($art['title']);
                    $excerpt = htmlspecialchars($art['meta_description'] ?? $art['excerpt'] ?? '');
                    $cat = htmlspecialchars($art['category'] ?? 'Web Strategy');
                    $img = htmlspecialchars(!empty($art['cover_image']) ? $art['cover_image'] : '/hero.webp');
                    $searchBlob = strtolower(($art['title'] ?? '') . ' ' . ($art['meta_description'] ?? '') . ' ' . ($art['category'] ?? '') . ' ' . ($art['primary_keyword'] ?? ''));
                ?>
                <li x-show="(activeCat === 'ALL' || activeCat === <?php echo htmlspecialchars(json_encode($art['category'] ?? 'Web Strategy'), ENT_QUOTES, 'UTF-8'); ?>) && (!q.trim() || <?php echo htmlspecialchars(json_encode($searchBlob), ENT_QUOTES, 'UTF-8'); ?>.includes(q.trim().toLowerCase()))">
                    <figure>
                        <img src="<?php echo $img; ?>" alt="<?php echo $title; ?>" loading="lazy">
                        <figcaption><h3><?php echo $title; ?></h3></figcaption>
                    </figure>
                    <p><?php echo $excerpt; ?></p>
                    <div class="mij-card-actions">
                        <a href="/articles/<?php echo $slug; ?>" class="mij-card-btn">Read Article &rarr;</a>
                        <span class="mij-card-cat"><?php echo $cat; ?></span>
                    </div>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <!-- Conversion Banner -->
        <div class="mt-16 bg-[#09090b] text-white rounded-3xl p-8 sm:p-12 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8 relative overflow-hidden">
            <div class="absolute -top-24 -right-24 w-72 h-72 bg-orange-600/20 blur-[100px] rounded-full pointer-events-none"></div>
            <div class="relative z-10 max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-widest text-orange-400">Turn Traffic Into Clients</span>
                <h2 class="font-modernica text-2xl sm:text-3xl font-black mt-2 mb-3">Want a Fast, Custom Website Built to Rank?</h2>
                <p class="text-gray-300 text-sm leading-relaxed">
                    Test your current site with our free SEO, GEO &amp; AI readiness checker, or talk to our team about a custom-engineered website.
                </p>
            </div>
            <div class="relative z-10 flex flex-wrap gap-3 shrink-0">
                <a href="/audit" class="px-6 py-3 rounded-full bg-orange-600 hover:bg-orange-500 text-white font-bold text-xs uppercase tracking-wider transition">
                    Free SEO/GEO Audit &rarr;
                </a>
                <a href="/pricing" class="px-6 py-3 rounded-full bg-white/10 hover:bg-white/20 text-white font-bold text-xs uppercase tracking-wider transition">
                    View Pricing
                </a>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>
