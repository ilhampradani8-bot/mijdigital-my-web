<?php
// Top 3 Trending SEO & Tech Insights (No Horizontal Scroll)
$sliderArticlesFile = dirname(__DIR__) . '/articles.json';
$sliderArticles = [];
if (file_exists($sliderArticlesFile)) {
    $decoded = json_decode(file_get_contents($sliderArticlesFile), true);
    if (is_array($decoded)) {
        $sliderArticles = array_values(array_filter($decoded, function ($a) {
            return empty($a['hidden']) && !empty($a['slug']) && !empty($a['title']);
        }));
    }
}
usort($sliderArticles, function ($a, $b) {
    return strtotime($b['published_at'] ?? '2026-01-01') <=> strtotime($a['published_at'] ?? '2026-01-01');
});
$sliderArticles = array_slice($sliderArticles, 0, 3);
?>

<?php if (!empty($sliderArticles)): ?>
<section id="trending-articles" class="py-14 sm:py-16 px-4 sm:px-6 max-w-7xl mx-auto">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-8 pb-4 border-b border-zinc-200">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-orange-700 mb-1">
                <span x-show="lang === 'ENG'">Top 3 Insights</span>
                <span x-show="lang === 'BM'" style="display: none;">3 Artikel Pilihan</span>
            </p>
            <h2 class="font-modernica text-2xl sm:text-3xl font-black text-zinc-900">
                <span x-show="lang === 'ENG'">Trending SEO &amp; Tech Insights</span>
                <span x-show="lang === 'BM'" style="display: none;">Artikel SEO &amp; Teknologi Terkini</span>
            </h2>
        </div>
        <a href="/articles" class="inline-flex items-center min-h-[44px] text-xs font-bold uppercase tracking-wider text-orange-700 hover:text-orange-800 underline-offset-4 hover:underline">
            <span x-show="lang === 'ENG'">View All Articles &rarr;</span>
            <span x-show="lang === 'BM'" style="display: none;">Lihat Semua Artikel &rarr;</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach ($sliderArticles as $art):
            $bgImg = !empty($art['cover_image']) ? $art['cover_image'] : '/hero.webp';
            $artUrl = '/articles/' . rawurlencode($art['slug']);
            $pubRaw = $art['published_at'] ?? '';
            $pubFormatted = '';
            if (!empty($pubRaw)) {
                $ts = strtotime($pubRaw);
                if ($ts !== false) {
                    $pubFormatted = date('d M Y', $ts);
                }
            }
        ?>
        <a href="<?php echo htmlspecialchars($artUrl); ?>"
           class="group bg-white border border-zinc-200 hover:border-orange-700 rounded-xl overflow-hidden flex flex-col justify-between transition">
            <div>
                <div class="aspect-[16/10] w-full overflow-hidden bg-zinc-100">
                    <img src="<?php echo htmlspecialchars($bgImg); ?>"
                         alt="<?php echo htmlspecialchars($art['title']); ?>"
                         width="640"
                         height="400"
                         loading="lazy"
                         decoding="async"
                         class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="inline-block text-[11px] font-bold uppercase tracking-wider text-orange-700">
                            <?php echo htmlspecialchars($art['category'] ?? 'SEO'); ?>
                        </span>
                        <?php if ($pubFormatted !== ''): ?>
                        <time datetime="<?php echo htmlspecialchars($pubRaw); ?>" class="text-[11px] font-medium text-zinc-600">
                            <?php echo htmlspecialchars($pubFormatted); ?>
                        </time>
                        <?php endif; ?>
                    </div>
                    <h3 class="font-modernica text-lg font-black text-zinc-900 leading-snug mb-2 line-clamp-2 group-hover:text-orange-700 transition-colors">
                        <?php echo htmlspecialchars($art['title']); ?>
                    </h3>
                    <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed line-clamp-3">
                        <?php echo htmlspecialchars($art['meta_description'] ?? ''); ?>
                    </p>
                </div>
            </div>
            <div class="px-5 pb-5 pt-2 text-xs font-bold text-orange-700">
                <span x-show="lang === 'ENG'">Read Full Article &rarr;</span>
                <span x-show="lang === 'BM'" style="display: none;">Baca Artikel Penuh &rarr;</span>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
