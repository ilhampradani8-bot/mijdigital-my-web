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
                     { src: '/ornamen-3d/AB_Malaya.webp', title: 'AB Malaya' },
                     { src: '/ornamen-3d/BS_Kewangan.webp', title: 'BS Kewangan' },
                     { src: '/ornamen-3d/Naquiddin_Razak.webp', title: 'Naquiddin Razak' },
                     { src: '/ornamen-3d/Hafiz_Mazhanafi.webp', title: 'Hafiz Mazhanafi' }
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
                             alt="Portfolio 3D Showcase"
                             :alt="slide.title"
                             width="900"
                             height="1238"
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

<!-- Thin Marquee Strip Below Hero -->
<div class="w-full bg-zinc-800 text-white py-3 overflow-hidden border-y border-zinc-700 select-none mb-12 relative z-10">
    <div class="flex w-max whitespace-nowrap animate-marquee text-sm sm:text-base tracking-[0.2em] uppercase" style="font-family: Arial, Helvetica, sans-serif; font-weight: 900;">
        <span class="mx-7 text-white">Personal Branding</span>
        <span class="mx-7 text-transparent" style="-webkit-text-stroke: 1.5px #ea580c;">System Business</span>
        <span class="mx-7 text-white">Corporate Branding</span>
        <span class="mx-7 text-transparent" style="-webkit-text-stroke: 1.5px #ea580c;">SEO · AEO · GEO</span>
        <span class="mx-7 text-white">Personal Branding</span>
        <span class="mx-7 text-transparent" style="-webkit-text-stroke: 1.5px #ea580c;">System Business</span>
        <span class="mx-7 text-white">Corporate Branding</span>
        <span class="mx-7 text-transparent" style="-webkit-text-stroke: 1.5px #ea580c;">SEO · AEO · GEO</span>
    </div>
</div>

<style>
    .fa-spin-fast {
        animation: mc-spin-fast 0.2s infinite linear;
    }
    @keyframes mc-spin-fast {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(359deg); }
    }
    .material-card {
        position: relative;
        height: 0;
        padding-bottom: 58%;
        margin-bottom: 5.5em;
        font-family: 'Outfit', 'Inter', sans-serif;
        transition: padding-bottom 0.3s ease;
    }
    .material-card.mc-active {
        padding-bottom: 92%;
    }
    .material-card h2 {
        position: absolute;
        top: calc(100% - 16px);
        left: 0;
        width: 100%;
        padding: 10px 16px;
        color: #fff;
        font-size: 1.1rem;
        line-height: 1.4;
        margin: 0;
        z-index: 10;
        transition: all 0.3s ease;
    }
    .material-card h2 span {
        display: block;
        font-weight: 800;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .material-card h2 strong {
        font-weight: 500;
        display: block;
        font-size: 0.78rem;
        opacity: 0.92;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .material-card h2::before,
    .material-card h2::after {
        content: ' ';
        position: absolute;
        left: 0;
        top: -16px;
        width: 0;
        border: 8px solid;
        transition: all 0.3s ease;
    }
    .material-card h2::after {
        top: auto;
        bottom: 0;
    }
    .material-card.mc-active h2 {
        top: 0;
        padding: 10px 16px 10px 80px;
    }
    .material-card.mc-active h2::before {
        top: 0;
    }
    .material-card.mc-active h2::after {
        bottom: -16px;
    }
    @media screen and (max-width: 767px) {
        .material-card.mc-active {
            padding-bottom: 0;
            height: auto;
        }
    }
    .material-card .mc-content {
        position: absolute;
        right: 0;
        top: 0;
        bottom: 16px;
        left: 16px;
        background: #fff;
        box-shadow: 0 12px 30px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }
    .material-card .mc-btn-action {
        position: absolute;
        right: 14px;
        top: 14px;
        border-radius: 50%;
        border: 4px solid #fff;
        width: 48px;
        height: 48px;
        line-height: 40px;
        text-align: center;
        color: #fff;
        cursor: pointer;
        z-index: 20;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .material-card.mc-active .mc-btn-action {
        top: 54px;
    }
    .material-card .mc-description {
        position: absolute;
        top: 100%;
        right: 22px;
        left: 22px;
        bottom: 44px;
        overflow: hidden;
        opacity: 0;
        font-size: 0.85rem;
        line-height: 1.5;
        color: #374151;
        transition: all 0.8s ease;
    }
    .material-card .mc-footer {
        height: 0;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    .material-card .img-container {
        overflow: hidden;
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        z-index: 3;
        background: #ffffff;
        transition: all 0.3s ease;
    }
    .material-card .img-container img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center;
    }
    .material-card.mc-active .img-container img {
        object-fit: cover;
        object-position: top;
    }
    .material-card.mc-active .img-container {
        border-radius: 50%;
        left: 0;
        top: 10px;
        width: 56px;
        height: 56px;
        z-index: 20;
        border: 2px solid #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    .material-card.mc-active .mc-content {
        padding-top: 5em;
    }
    @media screen and (max-width: 767px) {
        .material-card.mc-active .mc-content {
            position: relative;
            margin-right: 16px;
            min-height: 220px;
        }
    }
    .material-card.mc-active .mc-description {
        top: 44px;
        padding-top: 4.2em;
        opacity: 1;
    }
    @media screen and (max-width: 767px) {
        .material-card.mc-active .mc-description {
            position: relative;
            top: auto;
            right: auto;
            left: auto;
            padding: 36px 22px 54px 22px;
            bottom: 0;
        }
    }
    .material-card.mc-active .mc-footer {
        overflow: visible;
        position: absolute;
        top: calc(100% - 16px);
        left: 16px;
        right: 0;
        height: 68px;
        padding: 12px 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 15;
    }

    /* Color Palettes */
    .mc-theme-0 h2, .mc-theme-0 .mc-btn-action { background-color: #ea580c; }
    .mc-theme-0 .mc-btn-action:hover, .mc-theme-0 .mc-direct-btn { background-color: #9a3412; }
    .mc-theme-0 h2::after { border-top-color: #ea580c; border-right-color: #ea580c; border-bottom-color: transparent; border-left-color: transparent; }
    .mc-theme-0 h2::before { border-top-color: transparent; border-right-color: #9a3412; border-bottom-color: #9a3412; border-left-color: transparent; }
    .mc-theme-0.mc-active h2::before { border-right-color: #ea580c; border-bottom-color: #ea580c; }
    .mc-theme-0.mc-active h2::after { border-top-color: #9a3412; border-right-color: #9a3412; }
    .mc-theme-0.mc-active .mc-content { background-color: #fff7ed; }
    .mc-theme-0.mc-active .mc-footer { background-color: #ffedd5; }
    .mc-theme-0.mc-active .mc-btn-action { border-color: #fff7ed; }

    .mc-theme-1 h2, .mc-theme-1 .mc-btn-action { background-color: #1e293b; }
    .mc-theme-1 .mc-btn-action:hover, .mc-theme-1 .mc-direct-btn { background-color: #09090b; }
    .mc-theme-1 h2::after { border-top-color: #1e293b; border-right-color: #1e293b; border-bottom-color: transparent; border-left-color: transparent; }
    .mc-theme-1 h2::before { border-top-color: transparent; border-right-color: #09090b; border-bottom-color: #09090b; border-left-color: transparent; }
    .mc-theme-1.mc-active h2::before { border-right-color: #1e293b; border-bottom-color: #1e293b; }
    .mc-theme-1.mc-active h2::after { border-top-color: #09090b; border-right-color: #09090b; }
    .mc-theme-1.mc-active .mc-content { background-color: #f8fafc; }
    .mc-theme-1.mc-active .mc-footer { background-color: #e2e8f0; }
    .mc-theme-1.mc-active .mc-btn-action { border-color: #f8fafc; }

    .mc-theme-2 h2, .mc-theme-2 .mc-btn-action { background-color: #f4511e; }
    .mc-theme-2 .mc-btn-action:hover, .mc-theme-2 .mc-direct-btn { background-color: #bf360c; }
    .mc-theme-2 h2::after { border-top-color: #f4511e; border-right-color: #f4511e; border-bottom-color: transparent; border-left-color: transparent; }
    .mc-theme-2 h2::before { border-top-color: transparent; border-right-color: #bf360c; border-bottom-color: #bf360c; border-left-color: transparent; }
    .mc-theme-2.mc-active h2::before { border-right-color: #f4511e; border-bottom-color: #f4511e; }
    .mc-theme-2.mc-active h2::after { border-top-color: #bf360c; border-right-color: #bf360c; }
    .mc-theme-2.mc-active .mc-content { background-color: #fbe9e7; }
    .mc-theme-2.mc-active .mc-footer { background-color: #ffccbc; }
    .mc-theme-2.mc-active .mc-btn-action { border-color: #fbe9e7; }

    .mc-theme-3 h2, .mc-theme-3 .mc-btn-action { background-color: #00897b; }
    .mc-theme-3 .mc-btn-action:hover, .mc-theme-3 .mc-direct-btn { background-color: #004d40; }
    .mc-theme-3 h2::after { border-top-color: #00897b; border-right-color: #00897b; border-bottom-color: transparent; border-left-color: transparent; }
    .mc-theme-3 h2::before { border-top-color: transparent; border-right-color: #004d40; border-bottom-color: #004d40; border-left-color: transparent; }
    .mc-theme-3.mc-active h2::before { border-right-color: #00897b; border-bottom-color: #00897b; }
    .mc-theme-3.mc-active h2::after { border-top-color: #004d40; border-right-color: #004d40; }
    .mc-theme-3.mc-active .mc-content { background-color: #e0f2f1; }
    .mc-theme-3.mc-active .mc-footer { background-color: #b2dfdb; }
    .mc-theme-3.mc-active .mc-btn-action { border-color: #e0f2f1; }
</style>

<section class="max-w-[1440px] mx-auto px-6 pb-32">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        
        <?php if (!empty($portfolioItems)): ?>
            <?php foreach ($portfolioItems as $index => $item): 
                $itemName = htmlspecialchars($item['name'] ?? 'Project');
                $itemRole = htmlspecialchars($item['role'] ?? 'Client Project');
                $itemLink = htmlspecialchars($item['link'] ?? '#');
                $itemImg = !empty($item['images'][0]) ? htmlspecialchars($item['images'][0]) : '';
                $themeClass = 'mc-theme-' . ($index % 4);
            ?>
            <div x-data="{ open: false, spinning: false }" data-aos="fade-up" data-aos-delay="<?= ($index % 4) * 100 ?>">
                <article class="material-card <?= $themeClass ?>" :class="{ 'mc-active': open }">
                    <h2>
                        <span><?= $itemName ?></span>
                        <strong>
                            <i class="fas fa-star text-xs mr-1"></i>
                            <?= $itemRole ?>
                        </strong>
                    </h2>
                    <div class="mc-content">
                        <div class="img-container">
                            <?php if (!empty($itemImg)): ?>
                                <img src="<?= $itemImg ?>" width="1366" height="768" alt="Portfolio <?= $itemName ?> - <?= $itemRole ?>" loading="lazy">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center bg-gray-100">
                                    <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="mc-description">
                            <p class="font-bold text-gray-900 mb-1"><?= $itemName ?></p>
                            <p class="text-xs text-gray-600 mb-3">Kategori: <?= $itemRole ?></p>
                            <p class="text-xs text-gray-500">Dibina khas oleh MIJ Digital ENT dengan rekaan moden &amp; prestasi tinggi.</p>
                        </div>
                    </div>
                    <button type="button"
                            aria-label="Toggle detail <?= $itemName ?>"
                            @click="spinning = true; open = !open; setTimeout(() => spinning = false, 450)"
                            class="mc-btn-action">
                        <i class="fas" :class="[open ? 'fa-arrow-left' : 'fa-bars', spinning ? 'fa-spin-fast' : '']"></i>
                    </button>
                    <div class="mc-footer">
                        <a href="<?= $itemLink ?>" target="_blank" rel="noopener noreferrer"
                           class="mc-direct-btn w-full py-2.5 px-4 rounded-full text-white text-xs font-bold uppercase tracking-wider text-center transition hover:opacity-90 flex items-center justify-center gap-2 shadow">
                            <span>Visit Site</span>
                            <i class="fas fa-external-link-alt text-[11px]"></i>
                        </a>
                    </div>
                </article>
            </div>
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
