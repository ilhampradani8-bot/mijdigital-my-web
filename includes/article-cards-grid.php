<?php
/**
 * Reusable Editorial Article Grid (Antislop / Ledger Precision)
 * Expects $gridArticles (array) and optional $gridHeading (string).
 */
if (!empty($gridArticles)):
?>
<section class="max-w-7xl mx-auto px-5 sm:px-6 pt-14 pb-6 border-t border-zinc-200"
         aria-label="<?php echo htmlspecialchars($gridHeading ?? 'Recommended Articles'); ?>">
    <?php if (!empty($gridHeading)): ?>
    <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
        <h2 class="font-modernica text-2xl sm:text-3xl font-black text-zinc-900 tracking-tight">
            <?php echo htmlspecialchars($gridHeading); ?>
        </h2>
        <a href="/articles" class="text-xs font-bold uppercase tracking-wider text-orange-700 hover:text-orange-800 underline-offset-4 hover:underline">
            All Articles &rarr;
        </a>
    </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($gridArticles as $ga):
            $gSlug = rawurlencode($ga['slug']);
            $gTitle = htmlspecialchars($ga['title']);
            $gDesc = htmlspecialchars($ga['meta_description'] ?? $ga['excerpt'] ?? '');
            $gCat = htmlspecialchars($ga['category'] ?? 'Insights');
            $gImg = htmlspecialchars(!empty($ga['cover_image']) ? $ga['cover_image'] : '/hero.webp');
            $gPubRaw = $ga['published_at'] ?? '';
            $gPubLabel = !empty($gPubRaw) && strtotime($gPubRaw) ? date('d M Y', strtotime($gPubRaw)) : '';
        ?>
        <article class="group bg-white border border-zinc-200 hover:border-orange-700 rounded-xl overflow-hidden flex flex-col justify-between transition-colors">
            <div>
                <a href="/articles/<?php echo $gSlug; ?>" class="block aspect-[16/10] w-full overflow-hidden bg-zinc-100">
                    <img src="<?php echo $gImg; ?>"
                         alt="<?php echo $gTitle; ?>"
                         width="640"
                         height="400"
                         loading="lazy"
                         decoding="async"
                         class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
                </a>
                <div class="p-5">
                    <div class="flex items-center justify-between gap-2 mb-2.5">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-orange-700">
                            <?php echo $gCat; ?>
                        </span>
                        <?php if ($gPubLabel !== ''): ?>
                        <time datetime="<?php echo htmlspecialchars($gPubRaw); ?>" class="font-mono text-[11px] text-zinc-600 tabular-nums">
                            <?php echo htmlspecialchars($gPubLabel); ?>
                        </time>
                        <?php endif; ?>
                    </div>
                    <h3 class="font-modernica text-lg font-black text-zinc-900 leading-snug mb-2 line-clamp-2">
                        <a href="/articles/<?php echo $gSlug; ?>" class="hover:text-orange-700 transition-colors">
                            <?php echo $gTitle; ?>
                        </a>
                    </h3>
                    <p class="text-sm text-zinc-600 leading-relaxed line-clamp-3">
                        <?php echo $gDesc; ?>
                    </p>
                </div>
            </div>
            <div class="px-5 pb-5 pt-2">
                <a href="/articles/<?php echo $gSlug; ?>"
                   class="inline-flex items-center text-xs font-bold uppercase tracking-wider text-orange-700 hover:text-orange-800 underline-offset-4 hover:underline">
                    Read Article &rarr;
                </a>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
