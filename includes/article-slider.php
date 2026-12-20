<?php
// Reusable Expandable Animated Article Card Slider (used in index.php & articles.php)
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
$sliderArticles = array_slice($sliderArticles, 0, 4);
?>

<?php if (!empty($sliderArticles)): ?>
<style>
.mij-game-section {
    padding: 56px 24px;
    max-width: 1280px;
    margin: 0 auto;
}
.mij-line-title {
    position: relative;
    width: min(400px, 100%);
    margin-bottom: 32px;
    padding-bottom: 14px;
    font-size: 22px;
    line-height: 28px;
    font-weight: 800;
    text-transform: capitalize;
    color: #111827;
}
.mij-line-title::before,
.mij-line-title::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;
    height: 4px;
    border-radius: 2px;
}
.mij-line-title::before {
    width: 100%;
    background: #f2f2f2;
}
.mij-line-title::after {
    width: 48px;
    background: #e73700;
}
.mij-carousel-track {
    display: flex;
    gap: 24px;
    overflow-x: auto;
    padding: 12px 4px 28px;
    scroll-snap-type: x proximity;
    scrollbar-width: thin;
    scrollbar-color: #ea580c #f3f4f6;
}
.mij-carousel-track::-webkit-scrollbar {
    height: 6px;
}
.mij-carousel-track::-webkit-scrollbar-thumb {
    background: #ea580c;
    border-radius: 9999px;
}
.mij-carousel-item {
    flex: 0 0 auto;
    width: 280px;
    height: 400px;
    display: flex;
    align-items: flex-end;
    background: #18181b no-repeat center center / cover;
    border-radius: 16px;
    overflow: hidden;
    position: relative;
    transition: all 0.4s ease-in-out;
    cursor: pointer;
    scroll-snap-align: start;
}
.mij-carousel-item.active {
    width: 460px;
    box-shadow: 12px 24px 36px rgba(0, 0, 0, 0.25);
}
.mij-carousel-item::after {
    content: "";
    display: block;
    position: absolute;
    inset: 0;
    background-image: linear-gradient(rgba(0, 0, 0, 0.05) 15%, rgba(0, 0, 0, 0.94) 90%);
}
.mij-carousel-desc {
    padding: 20px 22px 22px;
    color: #fff;
    position: relative;
    z-index: 1;
    width: 100%;
    box-sizing: border-box;
    transition: all 0.35s ease-in-out;
}
.mij-carousel-desc h3 {
    margin: 0 0 6px;
    font-size: 18px;
    line-height: 1.3;
    font-weight: 800;
    color: #fff;
}
.mij-carousel-desc p {
    display: none;
    font-size: 13px;
    line-height: 1.5;
    color: #e5e7eb;
    margin: 8px 0 12px;
}
.mij-carousel-item.active .mij-carousel-desc p {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.mij-carousel-read {
    display: none;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 700;
    color: #fb923c;
}
.mij-carousel-item.active .mij-carousel-read {
    display: inline-flex;
}
@media (max-width: 767px) {
    .mij-game-section {
        padding: 36px 16px;
    }
    .mij-carousel-item {
        width: 220px;
        height: 300px;
    }
    .mij-carousel-item.active {
        width: 300px;
    }
    .mij-carousel-desc {
        padding: 0 16px 14px;
        transform: translateY(calc(100% - 68px));
    }
    .mij-carousel-desc h3 {
        font-size: 16px;
    }
}
</style>

<section id="trending-articles" class="mij-game-section">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-2">
        <h2 class="mij-line-title font-modernica mb-0">Trending SEO &amp; Tech Insights</h2>
        <a href="/articles" class="text-xs font-bold uppercase tracking-wider text-orange-600 hover:text-orange-500 pb-4">
            View All Articles &rarr;
        </a>
    </div>

    <div class="mij-carousel-track" x-data="{ activeIdx: 0 }">
        <?php foreach ($sliderArticles as $idx => $art):
            $bgImg = !empty($art['cover_image']) ? $art['cover_image'] : '/hero.webp';
            $artUrl = '/articles/' . rawurlencode($art['slug']);
        ?>
        <div class="mij-carousel-item"
             :class="activeIdx === <?php echo $idx; ?> ? 'active' : ''"
             @mouseenter="activeIdx = <?php echo $idx; ?>"
             @click="if (activeIdx === <?php echo $idx; ?>) { window.location.href = <?php echo htmlspecialchars(json_encode($artUrl), ENT_QUOTES, 'UTF-8'); ?>; } else { activeIdx = <?php echo $idx; ?>; }"
             style="background-image: url('<?php echo htmlspecialchars($bgImg, ENT_QUOTES, 'UTF-8'); ?>');">
            <div class="mij-carousel-desc">
                <span class="inline-block text-[10px] font-bold uppercase tracking-widest text-orange-400 mb-1">
                    <?php echo htmlspecialchars($art['category'] ?? 'SEO'); ?>
                </span>
                <h3 class="font-modernica line-clamp-2"><?php echo htmlspecialchars($art['title']); ?></h3>
                <p class="line-clamp-3"><?php echo htmlspecialchars($art['meta_description'] ?? ''); ?></p>
                <a href="<?php echo htmlspecialchars($artUrl); ?>" class="mij-carousel-read" @click.stop>
                    Read Full Article &rarr;
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
