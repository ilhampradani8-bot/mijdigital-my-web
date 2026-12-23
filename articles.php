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
$featuredArticle = !empty($articles) ? $articles[0] : null;
$gridList = !empty($articles) ? array_slice($articles, 1) : [];
?>

<main class="min-h-screen bg-white text-zinc-900 pt-28 sm:pt-36 pb-24">
    <!-- Asymmetric Editorial Brief -->
    <section class="max-w-7xl mx-auto px-5 sm:px-6 pb-10 border-b border-zinc-200">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end">
            <div class="lg:col-span-8">
                <p class="font-mono text-xs font-bold uppercase tracking-widest text-orange-700 mb-3">
                    MIJ Digital Editorial &middot; <?php echo count($articles); ?> Published Guides
                </p>
                <h1 class="font-modernica text-3xl sm:text-5xl font-black tracking-tight text-zinc-900 leading-[1.08]">
                    Web Engineering, Business Systems &amp; <span class="text-orange-600">SEO Insights</span>
                </h1>
            </div>
            <div class="lg:col-span-4">
                <p class="text-sm text-zinc-600 leading-relaxed">
                    Practical engineering notes on high-converting Malaysian corporate websites, custom POS/CRM workflows, and AI-ready SEO/GEO architecture.
                </p>
            </div>
        </div>
    </section>

    <?php if (empty($articles)): ?>
    <section class="max-w-7xl mx-auto px-5 sm:px-6 pt-12">
        <div class="rounded-xl border border-zinc-200 bg-zinc-50 p-10 text-center">
            <h2 class="font-modernica text-xl font-bold text-zinc-900 mb-2">No articles published yet</h2>
            <p class="text-sm text-zinc-600 mb-6">Our editorial publishing pipeline is preparing fresh insights.</p>
            <a href="/audit" class="inline-flex items-center px-5 py-3 rounded-md bg-orange-700 hover:bg-orange-800 text-white font-bold text-xs uppercase tracking-wider transition-colors">
                Try Free SEO &amp; GEO Audit
            </a>
        </div>
    </section>
    <?php else: ?>
    <!-- Featured Latest Article (Rhythm Variation before Catalog) -->
    <?php if ($featuredArticle):
        $fSlug = rawurlencode($featuredArticle['slug']);
        $fTitle = htmlspecialchars($featuredArticle['title']);
        $fDesc = htmlspecialchars($featuredArticle['meta_description'] ?? $featuredArticle['excerpt'] ?? '');
        $fCat = htmlspecialchars($featuredArticle['category'] ?? 'Web Strategy');
        $fImg = htmlspecialchars(!empty($featuredArticle['cover_image']) ? $featuredArticle['cover_image'] : '/hero.webp');
        $fPubRaw = $featuredArticle['published_at'] ?? '';
        $fPubLabel = !empty($fPubRaw) && strtotime($fPubRaw) ? date('d M Y', strtotime($fPubRaw)) : '';
        $fReadTime = htmlspecialchars($featuredArticle['read_time'] ?? '5 min read');
    ?>
    <section class="max-w-7xl mx-auto px-5 sm:px-6 py-10 border-b border-zinc-200" aria-label="Latest Featured Article">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <a href="/articles/<?php echo $fSlug; ?>" class="lg:col-span-7 block aspect-[16/10] overflow-hidden rounded-xl border border-zinc-200 bg-zinc-100 group">
                <img src="<?php echo $fImg; ?>"
                     alt="<?php echo $fTitle; ?>"
                     width="960"
                     height="600"
                     decoding="async"
                     class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
            </a>
            <div class="lg:col-span-5 flex flex-col justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mb-3 font-mono text-xs">
                        <span class="font-bold uppercase tracking-wider text-orange-700"><?php echo $fCat; ?></span>
                        <?php if ($fPubLabel !== ''): ?>
                        <span class="text-zinc-400" aria-hidden="true">/</span>
                        <time datetime="<?php echo htmlspecialchars($fPubRaw); ?>" class="text-zinc-600 tabular-nums"><?php echo htmlspecialchars($fPubLabel); ?></time>
                        <?php endif; ?>
                        <span class="text-zinc-400" aria-hidden="true">/</span>
                        <span class="text-zinc-600"><?php echo $fReadTime; ?></span>
                    </div>
                    <h2 class="font-modernica text-2xl sm:text-3xl font-black text-zinc-900 leading-tight mb-4">
                        <a href="/articles/<?php echo $fSlug; ?>" class="hover:text-orange-700 transition-colors">
                            <?php echo $fTitle; ?>
                        </a>
                    </h2>
                    <p class="text-sm sm:text-base text-zinc-600 leading-relaxed mb-6">
                        <?php echo $fDesc; ?>
                    </p>
                </div>
                <div>
                    <a href="/articles/<?php echo $fSlug; ?>"
                       class="inline-flex items-center min-h-[44px] px-5 py-2.5 rounded-md bg-orange-700 hover:bg-orange-800 text-white font-bold text-xs uppercase tracking-wider transition-colors">
                        Read Featured Guide &rarr;
                    </a>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Filterable Archive Grid -->
    <section class="max-w-7xl mx-auto px-5 sm:px-6 pt-10" x-data="{ activeCat: 'ALL', q: '' }">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div class="flex flex-wrap items-center gap-2">
                <button type="button"
                        @click="activeCat = 'ALL'"
                        :class="activeCat === 'ALL' ? 'bg-zinc-900 text-white border-zinc-900' : 'bg-white text-zinc-700 border-zinc-300 hover:border-zinc-900'"
                        class="min-h-[40px] px-3.5 py-2 rounded-md border text-xs font-bold transition-colors cursor-pointer">
                    All Topics (<?php echo count($articles); ?>)
                </button>
                <?php foreach ($categoryList as $cat): ?>
                <button type="button"
                        @click="activeCat = <?php echo htmlspecialchars(json_encode($cat), ENT_QUOTES, 'UTF-8'); ?>"
                        :class="activeCat === <?php echo htmlspecialchars(json_encode($cat), ENT_QUOTES, 'UTF-8'); ?> ? 'bg-orange-700 text-white border-orange-700' : 'bg-white text-zinc-700 border-zinc-300 hover:border-zinc-900'"
                        class="min-h-[40px] px-3.5 py-2 rounded-md border text-xs font-bold transition-colors cursor-pointer">
                    <?php echo htmlspecialchars($cat); ?>
                </button>
                <?php endforeach; ?>
            </div>

            <div class="relative w-full md:w-72">
                <input type="text"
                       x-model="q"
                       placeholder="Search articles..."
                       aria-label="Search articles"
                       class="w-full min-h-[42px] pl-3.5 pr-10 py-2 rounded-lg border border-zinc-300 text-sm text-zinc-900 placeholder:text-zinc-500 focus:outline-none focus:border-orange-700 focus:ring-2 focus:ring-orange-700/20">
                <svg class="w-4 h-4 text-zinc-600 absolute right-3.5 top-3 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php
            // Show all articles when filtering/searching, or skip #1 when viewing unfiltered ALL so it isn't duplicated
            foreach ($articles as $idx => $art):
                $slug = rawurlencode($art['slug']);
                $title = htmlspecialchars($art['title']);
                $excerpt = htmlspecialchars($art['meta_description'] ?? $art['excerpt'] ?? '');
                $catRaw = $art['category'] ?? 'Web Strategy';
                $cat = htmlspecialchars($catRaw);
                $img = htmlspecialchars(!empty($art['cover_image']) ? $art['cover_image'] : '/hero.webp');
                $pubRaw = $art['published_at'] ?? '';
                $pubLabel = !empty($pubRaw) && strtotime($pubRaw) ? date('d M Y', strtotime($pubRaw)) : '';
                $searchBlob = strtolower(($art['title'] ?? '') . ' ' . ($art['meta_description'] ?? '') . ' ' . $catRaw . ' ' . ($art['primary_keyword'] ?? ''));
                $isFeaturedFirst = ($idx === 0);
            ?>
            <article x-show="(activeCat === 'ALL' || activeCat === <?php echo htmlspecialchars(json_encode($catRaw), ENT_QUOTES, 'UTF-8'); ?>) && (!q.trim() || <?php echo htmlspecialchars(json_encode($searchBlob), ENT_QUOTES, 'UTF-8'); ?>.includes(q.trim().toLowerCase()))<?php echo $isFeaturedFirst ? ' && (activeCat !== \'ALL\' || q.trim() !== \'\')' : ''; ?>"
                     class="group bg-white border border-zinc-200 hover:border-orange-700 rounded-xl overflow-hidden flex flex-col justify-between transition-colors">
                <div>
                    <a href="/articles/<?php echo $slug; ?>" class="block aspect-[16/10] w-full overflow-hidden bg-zinc-100">
                        <img src="<?php echo $img; ?>"
                             alt="<?php echo $title; ?>"
                             width="640"
                             height="400"
                             loading="lazy"
                             decoding="async"
                             class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
                    </a>
                    <div class="p-5">
                        <div class="flex items-center justify-between gap-2 mb-2.5">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-orange-700">
                                <?php echo $cat; ?>
                            </span>
                            <?php if ($pubLabel !== ''): ?>
                            <time datetime="<?php echo htmlspecialchars($pubRaw); ?>" class="font-mono text-[11px] text-zinc-600 tabular-nums">
                                <?php echo htmlspecialchars($pubLabel); ?>
                            </time>
                            <?php endif; ?>
                        </div>
                        <h3 class="font-modernica text-lg font-black text-zinc-900 leading-snug mb-2 line-clamp-2">
                            <a href="/articles/<?php echo $slug; ?>" class="hover:text-orange-700 transition-colors">
                                <?php echo $title; ?>
                            </a>
                        </h3>
                        <p class="text-sm text-zinc-600 leading-relaxed line-clamp-3">
                            <?php echo $excerpt; ?>
                        </p>
                    </div>
                </div>
                <div class="px-5 pb-5 pt-2">
                    <a href="/articles/<?php echo $slug; ?>"
                       class="inline-flex items-center text-xs font-bold uppercase tracking-wider text-orange-700 hover:text-orange-800 underline-offset-4 hover:underline">
                        Read Article &rarr;
                    </a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <!-- Dark Ledger Conversion Panel -->
        <div class="mt-16 bg-[#09090B] text-white rounded-xl p-8 sm:p-12 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8 border border-zinc-800">
            <div class="max-w-2xl">
                <p class="font-mono text-xs font-bold uppercase tracking-widest text-orange-400 mb-2">
                    Performance &amp; Search Audit
                </p>
                <h2 class="font-modernica text-2xl sm:text-3xl font-black text-white mb-3">
                    Want a Fast, Custom Website Built to Rank?
                </h2>
                <p class="text-zinc-300 text-sm leading-relaxed">
                    Test your current site with our free SEO, GEO &amp; AI readiness checker, or review our custom-engineered website packages.
                </p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                <a href="/audit" class="inline-flex items-center min-h-[44px] px-5 py-2.5 rounded-md bg-orange-700 hover:bg-orange-600 text-white font-bold text-xs uppercase tracking-wider transition-colors">
                    Free SEO/GEO Audit
                </a>
                <a href="/pricing" class="inline-flex items-center min-h-[44px] px-5 py-2.5 rounded-md border border-zinc-700 hover:border-white text-white font-bold text-xs uppercase tracking-wider transition-colors">
                    View Pricing
                </a>
            </div>
        </div>
    </section>
    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>
