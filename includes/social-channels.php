<?php
if (!function_exists('get_social_channels_data')) {
    function get_social_channels_data() {
        $main = [
            [
                'url' => 'https://www.threads.com/@mijdigital.my',
                'label' => 'Threads',
                'name' => '@mijdigital.my',
                'hover' => 'hover:border-black',
                'icon_html' => '<div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-black text-white flex items-center justify-center shrink-0 text-sm sm:text-lg group-hover:scale-105 transition"><i class="fa-solid fa-at"></i></div>',
            ],
            [
                'url' => 'https://www.facebook.com/profile.php?id=61585014656403',
                'label' => 'Facebook Page',
                'name' => 'MIJ Digital',
                'hover' => 'hover:border-[#1877F2]',
                'icon_html' => '<div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl overflow-hidden bg-white border border-gray-200 flex items-center justify-center shrink-0 group-hover:scale-105 transition"><img src="/assets/fb-logo.webp" alt="Facebook" width="44" height="44" loading="lazy" class="w-full h-full object-cover"></div>',
            ],
            [
                'url' => 'https://www.youtube.com/channel/UC5TjxMZDzCNqrgoaJs2qHkA',
                'label' => 'YouTube',
                'name' => 'MIJ Digital',
                'hover' => 'hover:border-[#FF0000]',
                'icon_html' => '<div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-[#FF0000] text-white flex items-center justify-center shrink-0 text-sm sm:text-lg group-hover:scale-105 transition"><i class="fab fa-youtube"></i></div>',
            ],
            [
                'url' => 'https://www.instagram.com/mijdigital2026/',
                'label' => 'Instagram',
                'name' => '@mijdigital2026',
                'hover' => 'hover:border-[#E4405F]',
                'icon_html' => '<div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-gradient-to-tr from-[#f58529] via-[#dd2a7b] to-[#8134af] text-white flex items-center justify-center shrink-0 text-sm sm:text-lg group-hover:scale-105 transition"><i class="fab fa-instagram"></i></div>',
            ],
            [
                'url' => 'https://share.google/6m5qfy7g6bOgKh0IL',
                'label' => 'Google Business',
                'name' => 'MIJ Digital ENT',
                'hover' => 'hover:border-orange-600',
                'icon_html' => '<div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl overflow-hidden bg-white border border-gray-200 flex items-center justify-center shrink-0 group-hover:scale-105 transition"><img src="/assets/gbp-logo.webp" alt="Google Business Profile" width="44" height="44" loading="lazy" class="w-full h-full object-cover"></div>',
            ],
            [
                'url' => 'https://www.tiktok.com/@mijdigital.my',
                'label' => 'TikTok',
                'name' => '@mijdigital.my',
                'hover' => 'hover:border-black',
                'icon_html' => '<div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-black text-white flex items-center justify-center shrink-0 text-sm sm:text-lg group-hover:scale-105 transition"><i class="fab fa-tiktok"></i></div>',
            ],
            [
                'url' => 'https://x.com/systemmij',
                'label' => 'X',
                'name' => '@systemmij',
                'hover' => 'hover:border-black',
                'icon_html' => '<div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl overflow-hidden bg-black border border-gray-200 flex items-center justify-center shrink-0 group-hover:scale-105 transition"><img src="/assets/x-logo.webp" alt="X" width="44" height="44" loading="lazy" class="w-full h-full object-cover"></div>',
            ],
            [
                'url' => 'https://whatsapp.com/channel/0029Vb8CDAN6xCST5lHdP60i',
                'label' => 'WhatsApp Channel',
                'name' => 'MIJ Digital',
                'hover' => 'hover:border-[#25D366]',
                'icon_html' => '<div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-[#25D366] text-white flex items-center justify-center shrink-0 text-sm sm:text-lg group-hover:scale-105 transition"><i class="fab fa-whatsapp"></i></div>',
            ],
        ];

        $extra = [
            [
                'url' => 'https://www.threads.com/@notabisnis_mij',
                'label' => 'Threads',
                'name' => '@notabisnis_mij',
                'hover' => 'hover:border-black',
                'icon_html' => '<div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-black text-white flex items-center justify-center shrink-0 text-sm sm:text-lg group-hover:scale-105 transition"><i class="fa-solid fa-at"></i></div>',
            ],
            [
                'url' => 'https://www.tiktok.com/@mijsystem',
                'label' => 'TikTok Quotes',
                'name' => '@mijsystem',
                'hover' => 'hover:border-black',
                'icon_html' => '<div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-black text-white flex items-center justify-center shrink-0 text-sm sm:text-lg group-hover:scale-105 transition"><i class="fab fa-tiktok"></i></div>',
            ],
            [
                'url' => 'https://www.tiktok.com/@mijdigital.my.web',
                'label' => 'TikTok Quotes',
                'name' => '@mijdigital.my.web',
                'hover' => 'hover:border-black',
                'icon_html' => '<div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-black text-white flex items-center justify-center shrink-0 text-sm sm:text-lg group-hover:scale-105 transition"><i class="fab fa-tiktok"></i></div>',
            ],
            [
                'url' => 'https://substack.com/@mijdigitalbranding',
                'label' => 'Substack',
                'name' => 'MIJ DIGITAL BRANDING',
                'hover' => 'hover:border-orange-600',
                'icon_html' => '<div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl overflow-hidden bg-white border border-gray-200 flex items-center justify-center shrink-0 group-hover:scale-105 transition"><img src="/assets/substack-logo.png" alt="Substack" width="44" height="44" loading="lazy" class="w-full h-full object-cover"></div>',
            ],
            [
                'url' => '/articles',
                'label' => 'RedNote / XHS',
                'name' => 'MIJ Digital',
                'hover' => 'hover:border-red-600',
                'external' => false,
                'icon_html' => '<div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl overflow-hidden bg-white border border-gray-200 flex items-center justify-center shrink-0 group-hover:scale-105 transition"><img src="/assets/xhs-logo.png" alt="RedNote Xiaohongshu" width="44" height="44" loading="lazy" class="w-full h-full object-cover"></div>',
            ],
            [
                'url' => '/articles',
                'label' => 'SEO &amp; Articles',
                'name' => 'mijdigital.my',
                'hover' => 'hover:border-orange-700',
                'external' => false,
                'icon_html' => '<div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-zinc-900 text-white flex items-center justify-center shrink-0 font-black text-xs sm:text-sm group-hover:scale-105 transition">SEO</div>',
            ],
        ];

        return ['main' => $main, 'extra' => $extra];
    }
}

if (!function_exists('get_social_channels_count')) {
    function get_social_channels_count() {
        $data = get_social_channels_data();
        return count($data['main']) + count($data['extra']);
    }
}

if (!function_exists('render_social_channels')) {
    /**
     * Render MIJ Digital ENT verified social channels.
     *
     * @param bool $showAll True on /contact (all channels), false on Home (main accounts only).
     */
    function render_social_channels($showAll = true) {
        $data = get_social_channels_data();
        $items = $showAll ? array_merge($data['main'], $data['extra']) : $data['main'];
        ?>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <?php foreach ($items as $ch):
                $isExternal = $ch['external'] ?? true;
            ?>
                <a href="<?php echo htmlspecialchars($ch['url']); ?>"
                   <?php echo $isExternal ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
                   class="group flex items-center gap-2.5 sm:gap-4 p-3 sm:p-4 rounded-2xl bg-gray-50 hover:bg-white border border-gray-200 <?php echo $ch['hover']; ?> shadow-sm hover:shadow-lg transition-all duration-300">
                    <?php echo $ch['icon_html']; ?>
                    <div class="min-w-0">
                        <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-gray-500"><?php echo $ch['label']; ?></div>
                        <div class="font-bold text-xs sm:text-base text-gray-900 truncate"><?php echo htmlspecialchars($ch['name']); ?></div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        <?php
    }
}
