<?php 
// Metadata SEO Khusus Halaman Portfolio
$pageTitle = 'Portfolio Projek Website & Sistem Perniagaan | MIJ Digital ENT'; 
$pageDescription = 'Koleksi portfolio dan hasil kerja pembinaan laman web profesional oleh MIJ Digital ENT: Abmalaya, Sistem TradingSafe, On-chain Web3 dApp, E-Commerce, dan Personal Branding di Malaysia.';
$pageKeywords = 'portfolio mij digital, hasil kerja web developer, portfolio projek website malaysia, bina website malaysia, web design kuala lumpur, abmalaya, tradingsafe, web3 portfolio';

include 'header.php'; 

// Server-Side Rendering (SSR) untuk Googlebot & Mesin Pencari
$dataFile = __DIR__ . '/data.json';
$portfolioItems = [];
if (file_exists($dataFile)) {
    $dataArr = json_decode(file_get_contents($dataFile), true);
    $rawItems = $dataArr['portfolio_items'] ?? [];
    $portfolioItems = array_values(array_filter($rawItems, static fn($it) => empty($it['hidden'])));
}
?>

<!-- Schema.org Structured Data (JSON-LD) for Portfolio Projects -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ItemList",
  "name": "Portfolio Projek MIJ Digital ENT",
  "description": "Senarai portfolio dan hasil kerja pembinaan laman web & sistem oleh MIJ Digital ENT.",
  "itemListElement": [
    <?php 
    $schemaItems = [];
    foreach ($portfolioItems as $idx => $it) {
        $schemaItems[] = json_encode([
            "@type" => "ListItem",
            "position" => $idx + 1,
            "item" => [
                "@type" => "CreativeWork",
                "name" => $it['name'] ?? '',
                "genre" => $it['role'] ?? '',
                "url" => $it['link'] ?? ''
            ]
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
    echo implode(",\n    ", $schemaItems);
    ?>
  ]
}
</script>

<section class="max-w-[1440px] mx-auto px-6 pt-36 sm:pt-44 pb-16 relative z-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
        
        <!-- Left: Portfolio Heading & Description -->
        <div class="lg:col-span-6 text-left">
            <div class="inline-flex items-center gap-2.5 mb-4">
                <span class="w-8 h-[2px] bg-orange-600 inline-block"></span>
                <span class="text-orange-600 font-bold tracking-[0.25em] text-xs uppercase">Portfolio</span>
            </div>
            <h1 class="font-modernica text-5xl sm:text-6xl xl:text-8xl font-black mb-5 text-black leading-[0.95] tracking-tight">
                <span x-html="text.port_title[lang]">KARYA <span class="text-orange-600">TERPILIH</span></span>
            </h1>
            <p class="text-gray-700 font-bold tracking-widest uppercase text-xs sm:text-sm max-w-xl leading-relaxed" x-text="text.port_sub[lang]">
                Hasil Nyata untuk Klien Nyata — Rekabentuk Web Berprestasi Tinggi
            </p>
        </div>

        <!-- Right: Plain Image Auto-Slider (< >) -->
        <div class="lg:col-span-6 flex justify-center lg:justify-end"
             x-data="{
                 current: 0,
                 paused: false,
                 slides: [
                     { src: '/ornamen-3d/AB_Malaya.jpg', title: 'AB Malaya' },
                     { src: '/ornamen-3d/BS_Kewangan.jpg', title: 'BS Kewangan' },
                     { src: '/ornamen-3d/Naquiddin_Razak.jpg', title: 'Naquiddin Razak' },
                     { src: '/ornamen-3d/Hafiz_Mazhanafi.jpg', title: 'Hafiz Mazhanafi' }
                 ],
                 next() { this.current = (this.current + 1) % this.slides.length; },
                 prev() { this.current = (this.current - 1 + this.slides.length) % this.slides.length; },
                 init() {
                     setInterval(() => { if (!this.paused) this.next(); }, 3500);
                 }
             }"
             @mouseenter="paused = true"
             @mouseleave="paused = false">

            <div class="relative w-full max-w-[420px]">
                <div class="relative aspect-[1653/2274] w-full overflow-hidden">
                    <template x-for="(slide, idx) in slides" :key="idx">
                        <img x-show="current === idx"
                             x-transition:enter="transition ease-out duration-500"
                             x-transition:enter-start="opacity-0"
                             x-transition:enter-end="opacity-100"
                             x-transition:leave="transition ease-in duration-300"
                             x-transition:leave-start="opacity-100"
                             x-transition:leave-end="opacity-0"
                             :src="slide.src"
                             :alt="slide.title"
                             width="1653"
                             height="2274"
                             class="absolute inset-0 w-full h-full object-contain">
                    </template>
                </div>

                <!-- Left < Button -->
                <button type="button"
                        @click="prev()"
                        aria-label="Slide sebelumnya"
                        class="absolute top-1/2 left-2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/50 hover:bg-orange-600 text-white flex items-center justify-center transition cursor-pointer z-20 font-bold text-lg">
                    &lt;
                </button>

                <!-- Right > Button -->
                <button type="button"
                        @click="next()"
                        aria-label="Slide seterusnya"
                        class="absolute top-1/2 right-2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/50 hover:bg-orange-600 text-white flex items-center justify-center transition cursor-pointer z-20 font-bold text-lg">
                    &gt;
                </button>
            </div>
        </div>

    </div>
</section>

<section class="max-w-[1440px] mx-auto px-6 pb-32">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <?php if (!empty($portfolioItems)): ?>
            <?php foreach ($portfolioItems as $index => $item): 
                $itemName = htmlspecialchars($item['name'] ?? 'Project');
                $itemRole = htmlspecialchars($item['role'] ?? 'Client Project');
                $itemLink = htmlspecialchars($item['link'] ?? '#');
                $itemImg = !empty($item['images'][0]) ? htmlspecialchars($item['images'][0]) : '';
            ?>
            <a href="<?= $itemLink ?>" target="_blank" rel="noopener noreferrer" class="group relative flex flex-col justify-between bg-white border-2 border-gray-200 hover:border-black p-4 transition-all duration-300 shadow-sm hover:shadow-2xl" data-aos="fade-up" data-aos-delay="<?= ($index % 4) * 100 ?>">
                
                <!-- Kotak Tajam (Sharp Rectangle) 16:9 agar gambar website utuh dan tidak terpotong sudutnya -->
                <div class="aspect-video w-full bg-gray-100 overflow-hidden relative mb-4 border border-gray-300">
                    
                    <?php if (!empty($itemImg)): ?>
                        <img src="<?= $itemImg ?>" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500" alt="Portfolio <?= $itemName ?> - <?= $itemRole ?>" loading="lazy">
                    <?php else: ?>
                        <div class="absolute inset-0 flex items-center justify-center bg-gray-50">
                            <svg class="w-16 h-16 text-gray-300 group-hover:text-orange-600 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    <?php endif; ?>
                    
                    <div class="absolute inset-0 bg-black/5 group-hover:bg-transparent transition"></div>
                    
                    <!-- Badge Kotak Tajam -->
                    <div class="absolute bottom-4 right-4 bg-black text-white px-4 py-2 text-xs font-black uppercase tracking-widest opacity-0 group-hover:opacity-100 transition transform translate-y-1 group-hover:translate-y-0 shadow-lg">
                        Visit Site ↗
                    </div>
                </div>
                
                <!-- Detail Card Kotak Tajam -->
                <div class="flex justify-between items-end px-1 pt-1 mt-auto">
                    <div class="pr-3 min-w-0">
                        <span class="text-orange-600 font-bold tracking-widest text-[11px] uppercase mb-1 block truncate"><?= $itemRole ?></span>
                        <h2 class="text-lg xl:text-xl font-display font-black leading-tight mb-1 group-hover:text-orange-600 transition text-black line-clamp-2"><?= $itemName ?></h2>
                        <p class="text-gray-500 font-medium text-xs truncate"><?= $itemRole ?></p>
                    </div>
                    
                    <!-- Tombol Arrow Kotak Tajam (Sharp Button) -->
                    <div class="w-10 h-10 border-2 border-black flex items-center justify-center shrink-0 group-hover:bg-black group-hover:text-white transition shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-full py-20 text-center bg-gray-50 border-2 border-dashed border-gray-300">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                <p class="text-gray-500 font-bold text-lg">Portfolio list is empty.</p>
                <p class="text-sm text-orange-600 mt-2">Please add projects via Admin Panel.</p>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php include 'footer.php'; ?>
