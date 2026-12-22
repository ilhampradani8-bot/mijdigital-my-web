<?php 
// Metadata SEO Khusus Halaman Services
$pageTitle = 'Perkhidmatan Bina Website & Pembangunan Sistem | MIJ Digital ENT'; 
$pageDescription = 'Servis profesional pembangunan laman web: Personal Branding, Corporate Identity, Business System (CRM, POS, Booking), dan integrasi sistem custom di Malaysia.';
$pageKeywords = 'servis bina website, perkhidmatan web developer, corporate web design malaysia, pembangunan sistem perniagaan, pos rental sistem kuala lumpur';

include 'header.php'; 
?>

<style>
    @keyframes float-slow { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
    .animate-float { animation: float-slow 4s ease-in-out infinite; }
    
    @keyframes orbit { from { transform: rotate(0deg) translateX(30px) rotate(0deg); } to { transform: rotate(360deg) translateX(30px) rotate(-360deg); } }
    .animate-orbit { animation: orbit 8s linear infinite; }

    @keyframes grow-bar { 0%, 100% { transform: scaleY(0.3); } 50% { transform: scaleY(1); } }
    .animate-grow-1 { animation: grow-bar 2s ease-in-out infinite; transform-origin: bottom; }
    .animate-grow-2 { animation: grow-bar 2s ease-in-out infinite 0.5s; transform-origin: bottom; }
    .animate-grow-3 { animation: grow-bar 2s ease-in-out infinite 1s; transform-origin: bottom; }

    @keyframes spin-gear { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
    .animate-spin-slow { animation: spin-gear 10s linear infinite; transform-origin: center; }
</style>

<section class="pt-28 sm:pt-40 pb-12 sm:pb-20 bg-[#ffffff] relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
            <div class="lg:col-span-7 text-left">
                <span class="inline-block py-1 px-4 rounded-full bg-orange-100 text-orange-600 text-xs font-bold tracking-widest uppercase mb-4 sm:mb-6" data-aos="fade-up">
                    <span x-text="text.serv_tag[lang]">KEPAKARAN SAYA</span>
                </span>
                <h1 class="font-modernica text-4xl sm:text-6xl md:text-8xl font-black mb-4 sm:mb-6 tracking-tighter text-black leading-[0.95]" data-aos="fade-up" data-aos-delay="100">
                    <span x-show="lang === 'ENG'">OUR <span class="text-orange-600">SERVICES</span></span>
                    <span x-show="lang === 'BM'" style="display: none;">SERVIS <span class="text-orange-600">KAMI</span></span>
                </h1>
                <p class="text-sm sm:text-xl text-gray-600 max-w-2xl font-medium leading-relaxed" data-aos="fade-up" data-aos-delay="200" x-text="text.serv_sub[lang]">Solusi digital khusus yang direka untuk meningkatkan autoriti jenama dan melancarkan operasi perniagaan anda.</p>
            </div>
            <div class="lg:col-span-5 flex justify-center lg:justify-end" data-aos="fade-left">
                <img src="/assets/customWeb.webp"
                     alt="Custom Web & System Development MIJ Digital"
                     width="640"
                     height="640"
                     class="w-full max-w-[280px] sm:max-w-[420px] h-auto object-contain">
            </div>
        </div>
    </div>
</section>

<!-- Thin Marquee Strip Below Hero -->
<div class="w-full bg-zinc-800 text-white py-3 overflow-hidden border-y border-zinc-700 select-none relative z-10">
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

<!-- Section 1: Personal Branding -->
<section id="personal-branding" class="py-12 sm:py-24 bg-[#ffffff] border-t border-gray-200 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-6 text-left" data-aos="fade-right">
                <div class="flex items-center gap-2.5 mb-2.5">
                    <span class="w-8 h-[2px] bg-orange-600 inline-block"></span>
                    <span class="text-orange-600 font-bold tracking-[0.25em] text-xs uppercase">01 &middot; Personal Branding</span>
                </div>
                <h2 class="font-modernica text-2xl sm:text-4xl lg:text-5xl font-black mb-3 sm:mb-4 leading-tight text-gray-900" x-text="text.s1_title[lang]">Personal Branding</h2>
                <p class="text-gray-600 text-sm sm:text-lg leading-relaxed font-medium mb-6 sm:mb-8 max-w-xl" x-text="text.s1_desc[lang]">Laman web profil profesional dengan penukaran tinggi.</p>
                <div class="flex flex-col sm:flex-row flex-wrap gap-3">
                    <a href="https://wa.me/601155886905?text=Saya%20berminat%20dengan%20servis%20Personal%20Branding" target="_blank" rel="noopener noreferrer" class="px-7 py-3.5 rounded-full bg-orange-600 hover:bg-orange-500 text-white font-modernica font-bold text-xs uppercase tracking-wider shadow-lg transition text-center w-full sm:w-auto">
                        <span x-text="text.btn_wa ? text.btn_wa[lang] : 'WhatsApp Sekarang'">WhatsApp Sekarang</span> &rarr;
                    </a>
                    <a href="/portfolio" class="px-7 py-3.5 rounded-full bg-white border-2 border-gray-200 hover:border-black text-gray-900 font-modernica font-bold text-xs uppercase tracking-wider transition text-center w-full sm:w-auto">
                        <span x-text="text.nav_portfolio ? text.nav_portfolio[lang] : 'Portfolio'">Portfolio</span>
                    </a>
                </div>
            </div>
            <div class="lg:col-span-6 flex justify-center lg:justify-end" data-aos="fade-left">
                <img src="/ornamen-3d/Personal_Branding.avif"
                     alt="Personal Branding Website MIJ Digital ENT"
                     width="1824"
                     height="2100"
                     loading="lazy"
                     class="w-full max-w-[300px] sm:max-w-[500px] h-auto object-contain">
            </div>
        </div>
    </div>
</section>

<!-- Section 2: Corporate Branding -->
<section id="corporate-branding" class="py-12 sm:py-24 bg-[#ffffff] border-t border-gray-200 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-6 text-left" data-aos="fade-right">
                <div class="flex items-center gap-2.5 mb-2.5">
                    <span class="w-8 h-[2px] bg-orange-600 inline-block"></span>
                    <span class="text-orange-600 font-bold tracking-[0.25em] text-xs uppercase">02 &middot; Corporate Branding</span>
                </div>
                <h2 class="font-modernica text-2xl sm:text-4xl lg:text-5xl font-black mb-3 sm:mb-4 leading-tight text-gray-900" x-text="text.s2_title[lang]">Corporate Branding</h2>
                <p class="text-gray-600 text-sm sm:text-lg leading-relaxed font-medium mb-6 sm:mb-8 max-w-xl" x-text="text.s2_desc[lang]">Pembentukan identiti digital korporat.</p>
                <div class="flex flex-col sm:flex-row flex-wrap gap-3">
                    <a href="https://wa.me/601155886905?text=Saya%20berminat%20dengan%20servis%20Corporate%20Branding" target="_blank" rel="noopener noreferrer" class="px-7 py-3.5 rounded-full bg-orange-600 hover:bg-orange-500 text-white font-modernica font-bold text-xs uppercase tracking-wider shadow-lg transition text-center w-full sm:w-auto">
                        <span x-text="text.btn_wa ? text.btn_wa[lang] : 'WhatsApp Sekarang'">WhatsApp Sekarang</span> &rarr;
                    </a>
                    <a href="/pricing" class="px-7 py-3.5 rounded-full bg-white border-2 border-gray-200 hover:border-black text-gray-900 font-modernica font-bold text-xs uppercase tracking-wider transition text-center w-full sm:w-auto">
                        <span x-text="text.price_badge ? text.price_badge[lang] : 'Price List'">Price List</span>
                    </a>
                </div>
            </div>
            <div class="lg:col-span-6 flex justify-center lg:justify-end" data-aos="fade-left">
                <img src="/ornamen-3d/Corporate_Branding.avif"
                     alt="Corporate Branding Website MIJ Digital ENT"
                     width="1824"
                     height="2100"
                     loading="lazy"
                     class="w-full max-w-[300px] sm:max-w-[500px] h-auto object-contain">
            </div>
        </div>
    </div>
</section>

<!-- Section 3: Business System (Seamless White #ffffff Matching Image BG) -->
<section id="business-system" class="py-12 sm:py-24 bg-[#ffffff] border-t border-gray-200 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-6 text-left" data-aos="fade-right">
                <div class="flex items-center gap-2.5 mb-2.5">
                    <span class="w-8 h-[2px] bg-orange-600 inline-block"></span>
                    <span class="text-orange-600 font-bold tracking-[0.25em] text-xs uppercase">03 &middot; Business System</span>
                </div>
                <h2 class="font-modernica text-2xl sm:text-4xl lg:text-5xl font-black mb-3 sm:mb-4 leading-tight text-gray-900" x-text="text.s3_title[lang]">Business System</h2>
                <p class="text-gray-600 text-sm sm:text-lg leading-relaxed font-medium mb-5 sm:mb-6 max-w-xl" x-text="text.s3_desc[lang]">Sistem Pengurusan untuk Sewaan, Klinik, Agensi.</p>
                <ul class="space-y-2 text-xs sm:text-base text-gray-700 font-medium mb-6 sm:mb-8">
                    <li class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-orange-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <span x-text="text.lms_feat_1 ? text.lms_feat_1[lang] : 'CRM, POS, Jualan &amp; Bayaran'">CRM, POS, Jualan &amp; Bayaran</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-orange-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <span x-text="text.lms_feat_2 ? text.lms_feat_2[lang] : 'Tempahan &amp; Sewaan'">Tempahan &amp; Sewaan</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-orange-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <span x-text="text.lms_feat_3 ? text.lms_feat_3[lang] : 'Kehadiran &amp; Laporan'">Kehadiran &amp; Laporan</span>
                    </li>
                </ul>
                <div class="flex flex-col sm:flex-row flex-wrap gap-3">
                    <a href="https://wa.me/601155886905?text=Saya%20berminat%20dengan%20servis%20Business%20System" target="_blank" rel="noopener noreferrer" class="px-7 py-3.5 rounded-full bg-orange-600 hover:bg-orange-500 text-white font-modernica font-bold text-xs uppercase tracking-wider shadow-lg transition text-center w-full sm:w-auto">
                        <span x-text="text.btn_wa ? text.btn_wa[lang] : 'WhatsApp Sekarang'">WhatsApp Sekarang</span> &rarr;
                    </a>
                    <a href="/portfolio" class="px-7 py-3.5 rounded-full bg-white border-2 border-gray-200 hover:border-black text-gray-900 font-modernica font-bold text-xs uppercase tracking-wider transition text-center w-full sm:w-auto">
                        <span x-text="text.nav_portfolio ? text.nav_portfolio[lang] : 'Portfolio'">Portfolio</span>
                    </a>
                </div>
            </div>
            <div class="lg:col-span-6 flex justify-center lg:justify-end" data-aos="fade-left">
                <img src="/ornamen-3d/Business_System.webp"
                     alt="Business System Development MIJ Digital ENT"
                     width="1000"
                     height="1151"
                     loading="lazy"
                     class="w-full max-w-[300px] sm:max-w-[500px] h-auto object-contain">
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/tools/_partials/tools-section.php'; ?>

<?php include 'footer.php'; ?>