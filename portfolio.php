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
            <p class="text-gray-700 font-bold tracking-widest uppercase text-xs sm:text-sm max-w-xl leading-relaxed mb-7" x-text="text.port_sub[lang]">
                Hasil Nyata untuk Klien Nyata — Rekabentuk Web Berprestasi Tinggi
            </p>
            <div class="flex flex-wrap items-center gap-4">
                <a href="https://wa.me/601155886905" target="_blank" rel="noopener noreferrer"
                   class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 sm:px-7 sm:py-3.5 rounded-full bg-gradient-to-r from-[#e2e8f0] via-[#f8fafc] to-[#cbd5e1] text-slate-800 hover:text-orange-600 font-modernica font-black text-xs sm:text-sm uppercase tracking-wider border border-white/90 shadow-[6px_6px_14px_#d1d5db,-6px_-6px_14px_#ffffff] hover:shadow-[inset_3px_3px_6px_#cbd5e1,inset_-3px_-3px_6px_#ffffff] transition-all duration-200 active:scale-95">
                    <span x-show="lang === 'ENG'">Start Project</span>
                    <span x-show="lang === 'BM'" style="display: none;">Mula Projek</span>
                </a>
            </div>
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

<section id="portfolio-showcase"
         class="w-full pb-20"
         x-data="{ activeTab: 'cards' }"
         @set-port-tab.window="activeTab = $event.detail">

    <!-- Left / Right Neumorphic Tab Switcher (Default: List Card, Right: 3D Live Demo) -->
    <div class="w-full max-w-2xl mx-auto px-3 sm:px-6 mb-8 sm:mb-12">
        <div class="grid grid-cols-2 gap-2 sm:gap-4 p-1.5 sm:p-2 rounded-full bg-[#eef2f6] border border-white shadow-[inset_4px_4px_10px_#d1d5db,inset_-4px_-4px_10px_#ffffff]">
            <!-- Left Tab (Default): List Card -->
            <button type="button"
                    @click="activeTab = 'cards'"
                    :class="activeTab === 'cards'
                        ? 'bg-gradient-to-r from-[#f8fafc] via-[#ffffff] to-[#e2e8f0] text-orange-600 shadow-[inset_3px_3px_7px_#cbd5e1,inset_-3px_-3px_7px_#ffffff]'
                        : 'bg-gradient-to-r from-[#e2e8f0] via-[#f8fafc] to-[#cbd5e1] text-slate-700 hover:text-orange-600 shadow-[5px_5px_12px_#cbd5e1,-5px_-5px_12px_#ffffff]'"
                    class="w-full py-2 sm:py-3.5 px-2 sm:px-6 rounded-full border border-white/90 font-modernica font-black text-[11px] sm:text-sm uppercase tracking-wider transition-all duration-200 flex items-center justify-center gap-1.5 sm:gap-2 cursor-pointer active:scale-95 whitespace-nowrap">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 shrink-0" :class="activeTab === 'cards' ? 'text-orange-600' : 'text-slate-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/>
                </svg>
                <span x-show="lang === 'ENG'">Project List</span>
                <span x-show="lang === 'BM'" style="display: none;">Senarai Projek</span>
            </button>

            <!-- Right Tab: 3D Live Demo (Videos) -->
            <button type="button"
                    @click="activeTab = 'demos'; $nextTick(() => window.initPortfolioDemos && window.initPortfolioDemos())"
                    :class="activeTab === 'demos'
                        ? 'bg-gradient-to-r from-[#f8fafc] via-[#ffffff] to-[#e2e8f0] text-orange-600 shadow-[inset_3px_3px_7px_#cbd5e1,inset_-3px_-3px_7px_#ffffff]'
                        : 'bg-gradient-to-r from-[#e2e8f0] via-[#f8fafc] to-[#cbd5e1] text-slate-700 hover:text-orange-600 shadow-[5px_5px_12px_#cbd5e1,-5px_-5px_12px_#ffffff]'"
                    class="w-full py-2 sm:py-3.5 px-2 sm:px-6 rounded-full border border-white/90 font-modernica font-black text-[11px] sm:text-sm uppercase tracking-wider transition-all duration-200 flex items-center justify-center gap-1.5 sm:gap-2 cursor-pointer active:scale-95 whitespace-nowrap">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 shrink-0" :class="activeTab === 'demos' ? 'text-orange-600' : 'text-slate-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.348a1.125 1.125 0 010 1.971l-11.54 6.347a1.125 1.125 0 01-1.667-.985V5.653z"/>
                </svg>
                <span x-show="lang === 'ENG'">3D Live Demo</span>
                <span x-show="lang === 'BM'" style="display: none;">Demo 3D</span>
            </button>
        </div>
    </div>

    <!-- TAB 1 (RIGHT TAB): Full-Width Auto-Play on View Video Showcase (Animated WebP HD) -->
    <div id="video-showcase" x-show="activeTab === 'demos'" x-cloak x-transition.opacity.duration.250ms class="w-full">
        <div class="w-full space-y-6 sm:space-y-10">
            <div class="relative w-full overflow-hidden bg-gray-100 min-h-[200px] sm:min-h-[360px]" x-data="{ loaded: false }">
                <div x-show="!loaded" class="absolute inset-0 flex items-center justify-center text-gray-400 text-xs font-bold uppercase tracking-widest gap-2">
                    <svg class="w-5 h-5 animate-spin text-orange-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg>
                    <span>Loading HD Demo 1...</span>
                </div>
                <img data-autoplay-webp="/assets/demo-portfolio-1.webp"
                     src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1920 960'%3E%3C/svg%3E"
                     @load="if ($el.getAttribute('src') && !$el.getAttribute('src').startsWith('data:')) loaded = true"
                     alt="Portfolio Demo Showcase 1 — MIJ Digital ENT"
                     width="1920"
                     height="960"
                     class="relative z-10 w-full h-auto block object-cover">
            </div>
            <div class="relative w-full overflow-hidden bg-gray-100 min-h-[200px] sm:min-h-[360px]" x-data="{ loaded: false }">
                <div x-show="!loaded" class="absolute inset-0 flex items-center justify-center text-gray-400 text-xs font-bold uppercase tracking-widest gap-2">
                    <svg class="w-5 h-5 animate-spin text-orange-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg>
                    <span>Loading HD Demo 2...</span>
                </div>
                <img data-autoplay-webp="/assets/demo-portfolio-2.webp"
                     src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1920 960'%3E%3C/svg%3E"
                     @load="if ($el.getAttribute('src') && !$el.getAttribute('src').startsWith('data:')) loaded = true"
                     alt="Portfolio Demo Showcase 2 — MIJ Digital ENT"
                     width="1920"
                     height="960"
                     class="relative z-10 w-full h-auto block object-cover">
            </div>
        </div>
    </div>

    <!-- TAB 2 (LEFT TAB - DEFAULT): Material Cards Grid -->
    <div x-show="activeTab === 'cards'" x-transition.opacity.duration.250ms class="max-w-[1440px] mx-auto px-6">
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
    </div>

    <script>
        window.initPortfolioDemos = function() {
            var items = document.querySelectorAll('img[data-autoplay-webp]');
            if (!items.length) return;
            var loadEl = function(el) {
                var src = el.getAttribute('data-autoplay-webp');
                if (src && el.getAttribute('src') !== src) {
                    el.setAttribute('src', src);
                }
            };
            if ('IntersectionObserver' in window) {
                var io = new IntersectionObserver(function(entries, observer) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            loadEl(entry.target);
                            observer.unobserve(entry.target);
                        }
                    });
                }, { rootMargin: '250px 0px', threshold: 0.01 });
                items.forEach(function(el) {
                    var rect = el.getBoundingClientRect();
                    if (rect.width > 0 && rect.top < window.innerHeight + 250) {
                        loadEl(el);
                    } else {
                        io.observe(el);
                    }
                });
            } else {
                items.forEach(loadEl);
            }
        };
    </script>
</section>

<?php include 'footer.php'; ?>
