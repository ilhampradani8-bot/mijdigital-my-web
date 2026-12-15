<?php 
// Metadata SEO Khusus Halaman Utama (Homepage)
$pageTitle = 'MIJ Digital ENT | Pembinaan Website & Sistem Perniagaan Malaysia'; 
$pageDescription = 'Pakar pembinaan website profesional, personal branding, corporate profile & sistem perniagaan khas di Malaysia. Percuma 1 tahun domain & cloud hosting.';
$pageKeywords = 'bina website malaysia, web developer kuala lumpur, personal branding website, corporate website malaysia, sistem perniagaan, web design, mij digital';

// Memanggil bagian atas website (Meta tag, CSS, Menu Navigasi)
include 'header.php'; 
?>

<section class="relative w-full min-h-[100vh] flex flex-col lg:flex-row items-stretch bg-[#FFFBF5] overflow-hidden" id="home"
         x-data="{ 
             scrollY: 0, 
             cursorDetected: false,
             init() {
                 let reveal = () => { this.cursorDetected = true; };
                 // Di layar sentuh/mobile, langsung tampil tanpa tunggu gerakan kursor
                 if (window.innerWidth < 768 || ('ontouchstart' in window) || (navigator.maxTouchPoints && navigator.maxTouchPoints > 0)) {
                     reveal();
                 } else {
                     window.addEventListener('mousemove', reveal, { once: true });
                     window.addEventListener('pointermove', reveal, { once: true });
                     window.addEventListener('touchstart', reveal, { once: true });
                     setTimeout(reveal, 1800);
                 }
             }
         }"
         @scroll.window.passive="scrollY = window.scrollY">
    
    <!-- Hero Image with Smooth Parallax Depth (Optimized High-Res WebP) -->
    <div class="relative w-full lg:w-5/12 order-2 lg:order-1 flex-1 min-h-[350px] sm:min-h-[420px] lg:min-h-full z-10 overflow-hidden bg-[#FFFBF5]">
         <div class="hidden lg:block absolute top-20 bottom-20 -right-32 w-64 bg-black/30 blur-[120px] -z-10 pointer-events-none"></div>
         <div class="w-full h-full bg-[#FFFBF5] overflow-hidden group relative z-10 min-h-[350px] sm:min-h-[420px] lg:min-h-full">
            <picture>
                <source srcset="hero.webp" type="image/webp">
                <img src="hero.jpg" alt="Profile" 
                     width="900" height="1200"
                     class="w-full h-full lg:h-[120%] top-0 lg:-top-[10%] relative object-cover object-top sm:object-center transition-transform duration-100 ease-out will-change-transform group-hover:scale-105"
                     :style="window.innerWidth >= 1024 ? `transform: translateY(${Math.min(scrollY * 0.22, 140)}px)` : 'transform: none'"
                     fetchpriority="high">
            </picture>
            <!-- Bottom subtle gradient to blend smoothly into the next dark section on mobile -->
            <div class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-[#09090b] via-transparent to-transparent opacity-80 lg:hidden"></div>
         </div>
    </div>

    <!-- Hero Content with Cursor Detection & Parallax -->
    <div class="w-full lg:w-7/12 flex flex-col justify-center px-6 sm:px-12 pt-32 sm:pt-40 lg:pt-36 pb-16 lg:pb-20 z-20 order-1 lg:order-2 text-left relative text-gray-900 transition-transform duration-100 ease-out will-change-transform"
         :style="`transform: translateY(${Math.min(scrollY * 0.08, 50)}px)`">
        
        <div class="mx-auto max-w-3xl w-full flex flex-col justify-center transition-all duration-700 ease-out"
             :class="cursorDetected ? 'opacity-100 translate-y-0 filter-none' : 'opacity-0 translate-y-6 blur-sm pointer-events-none'">

            <div class="mb-4 flex items-center"> 
                <p class="text-orange-600 font-display font-bold tracking-[0.25em] uppercase text-[10px] sm:text-xs flex items-center gap-3">
                    <span class="w-8 h-[2px] bg-orange-600 inline-block"></span>
                    <span x-text="text.hero_badge[lang]">Tentang Saya</span>
                </p>
            </div>

            <p class="font-modernica text-xl sm:text-2xl lg:text-3xl font-bold text-gray-500 mb-2 leading-tight tracking-wide flex items-center" 
                x-text="text.hero_sub[lang]">
                SAYA MENDAKI. SAYA BERLARI.
            </p>
            
            <h1 class="font-modernica text-3xl sm:text-5xl lg:text-6xl xl:text-7xl font-black leading-[1.05] mb-6 tracking-tighter text-gray-900">
                <span class="sr-only">MIJ Digital ENT — Pakar Pembinaan Website Profesional &amp; Sistem Perniagaan Malaysia: </span>
                <span class="block" x-text="text.hero_and[lang]">DAN</span>
                <span class="block text-gray-900" x-text="text.hero_build[lang]">SAYA BOLEH BINA</span>
                <span class="block">
                    <span class="text-gray-900" x-text="text.hero_a[lang]">SEBUAH </span>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-600 via-orange-500 to-yellow-500" x-text="text.hero_beautiful[lang]">LAMAN WEB MENARIK</span>
                </span>
                <span class="block text-gray-900" x-text="text.hero_foryou[lang]">UNTUK ANDA.</span>
            </h1>

            <div class="mb-8 pl-5 border-l-4 border-orange-600 flex items-center pr-4">
                <p class="text-xs sm:text-sm md:text-base text-gray-600 font-sans font-medium leading-relaxed max-w-xl" x-text="text.hero_desc[lang]">
                    Disiplin aktiviti luar diterapkan dalam kod yang sempurna. Saya membina aset digital berprestasi tinggi khusus untuk anda.
                </p>
            </div>

            <div class="flex flex-wrap gap-4 justify-start items-center pb-2">
                <a href="#pricing" class="px-8 py-4 bg-gradient-to-r from-[#e2e8f0] via-[#f8fafc] to-[#cbd5e1] text-slate-800 font-modernica font-black text-xs tracking-[0.2em] uppercase rounded-full border border-white/90 shadow-[8px_8px_18px_#d9dfd5,-8px_-8px_18px_#ffffff] hover:shadow-[inset_3px_3px_6px_#cbd5e1,inset_-3px_-3px_6px_#ffffff] hover:text-orange-600 transition-all duration-300 flex items-center gap-3 whitespace-nowrap group active:scale-95">
                    <span x-text="text.btn_start[lang]">Bina Website Anda</span>
                    <svg class="w-4 h-4 text-orange-600 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
                
                <a href="/portfolio" class="group px-8 py-4 bg-white border-2 border-gray-200 text-black font-modernica font-bold text-xs tracking-[0.2em] uppercase hover:border-black transition rounded-full flex items-center gap-2 whitespace-nowrap hover:shadow-lg">
                    <span x-text="text.nav_portfolio[lang]">Portfolio</span>
                </a>
            </div>

        </div>
    </div>
</section>


<section id="testimonials" class="py-16 md:py-20 text-white relative overflow-hidden border-t border-gray-900"
         style="background-color: #111114; background-image: linear-gradient(27deg, #17171b 5px, transparent 5px), linear-gradient(207deg, #17171b 5px, transparent 5px), linear-gradient(27deg, #1f1f24 5px, transparent 5px), linear-gradient(207deg, #1f1f24 5px, transparent 5px), linear-gradient(90deg, #141418 10px, transparent 10px), linear-gradient(#141418 25%, #121216 25%, #121216 50%, transparent 50%, transparent 75%, #19191e 75%, #19191e); background-size: 20px 20px; background-position: 0 0, 10px 0, 0 10px, 10px 10px, 0 0, 0 0;">
    
    <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-transparent to-black/50 pointer-events-none"></div>
    <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-orange-600/10 blur-[120px] rounded-full pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[300px] h-[300px] bg-orange-500/5 blur-[100px] rounded-full pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-6 relative z-10">
        
        <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-5 text-left" data-aos="fade-up">
            <div>
                <div class="flex items-center gap-2.5 mb-2">
                    <span class="w-8 h-[2px] bg-white inline-block"></span>
                    <span class="text-orange-500 font-bold tracking-[0.25em] text-xs uppercase" x-text="text.testi_badge[lang]">Testimoni</span>
                </div>
                <h2 class="font-modernica text-3xl sm:text-4xl md:text-5xl font-black text-white uppercase tracking-tight leading-tight max-w-3xl" x-text="text.testi_head[lang]">Apa kata mereka tentang website kami.</h2>
            </div>

            <a href="https://share.google/6m5qfy7g6bOgKh0IL"
               target="_blank"
               rel="noopener noreferrer"
               aria-label="Lihat ulasan Google Business Profile MIJ Digital ENT"
               class="inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-full bg-white text-gray-900 hover:bg-orange-600 hover:text-white font-modernica font-bold text-xs uppercase tracking-wider shadow-lg transition shrink-0 w-full sm:w-auto group">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
                <span>Google Reviews (GBP) ↗</span>
            </a>
        </div>

        <div class="swiper testimonialSwiper !pt-0 !pb-10" data-aos="fade-up" data-aos-delay="100">
            <div class="swiper-wrapper">
                
                <div class="swiper-slide h-auto">
                    <div class="bg-[#121215] border border-gray-800/80 p-6 rounded-2xl h-full flex flex-col relative hover:border-orange-500/50 hover:shadow-xl hover:shadow-orange-500/10 transition-all duration-300 group">
                        <div class="flex items-center justify-between mb-3 pb-3 border-b border-gray-800/60">
                            <div class="flex items-center gap-1.5">
                                <div class="flex text-amber-400 text-xs tracking-tighter">
                                    ★★★★★
                                </div>
                                <span class="text-xs font-bold text-gray-300 ml-1">5.0</span>
                            </div>
                            <div class="flex items-center gap-1.5 text-xs text-gray-400">
                                <span>Google Review</span>
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                                </svg>
                            </div>
                        </div>

                        <p class="text-gray-300 text-sm leading-relaxed mb-5 italic flex-grow">
                            <span x-show="lang === 'ENG'">"The response was incredibly fast! The website creation was lightning speed and I felt very safe handing over my data."</span>
                            <span x-show="lang === 'BM'">"Respon sangat cepat sekali! Pembuatannya kilat dan rasa sangat aman serahkan data pada mereka."</span>
                        </p>

                        <div class="mt-auto pt-3 border-t border-gray-800/80 flex items-center justify-between">
                            <div>
                                <h3 class="font-bold text-white text-sm tracking-wide">Ahmad Zulfikar</h3>
                                <p class="text-xs text-orange-500 font-semibold tracking-wide">Financial Consultant</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide h-auto">
                    <div class="bg-[#121215] border border-gray-800/80 p-6 rounded-2xl h-full flex flex-col relative hover:border-orange-500/50 hover:shadow-xl hover:shadow-orange-500/10 transition-all duration-300 group">
                        <div class="flex items-center justify-between mb-3 pb-3 border-b border-gray-800/60">
                            <div class="flex items-center gap-1.5">
                                <div class="flex text-amber-400 text-xs tracking-tighter">
                                    ★★★★★
                                </div>
                                <span class="text-xs font-bold text-gray-300 ml-1">5.0</span>
                            </div>
                            <div class="flex items-center gap-1.5 text-xs text-gray-400">
                                <span>Google Review</span>
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                                </svg>
                            </div>
                        </div>

                        <p class="text-gray-300 text-sm leading-relaxed mb-5 italic flex-grow">
                            <span x-show="lang === 'ENG'">"Secure and fast. I was worried about my customer data, but MIJ's security setup is top notch. Highly recommended!"</span>
                            <span x-show="lang === 'BM'">"Cepat dan selamat. Mula-mula risau pasal data pelanggan, tapi sekuriti MIJ memang terbaik. Sangat rekomen!"</span>
                        </p>

                        <div class="mt-auto pt-3 border-t border-gray-800/80 flex items-center justify-between">
                            <div>
                                <h3 class="font-bold text-white text-sm tracking-wide">Sarah Kamilia</h3>
                                <p class="text-xs text-orange-500 font-semibold tracking-wide">Founder Hijab Brand</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide h-auto">
                    <div class="bg-[#121215] border border-gray-800/80 p-6 rounded-2xl h-full flex flex-col relative hover:border-orange-500/50 hover:shadow-xl hover:shadow-orange-500/10 transition-all duration-300 group">
                        <div class="flex items-center justify-between mb-3 pb-3 border-b border-gray-800/60">
                            <div class="flex items-center gap-1.5">
                                <div class="flex text-amber-400 text-xs tracking-tighter">
                                    ★★★★★
                                </div>
                                <span class="text-xs font-bold text-gray-300 ml-1">5.0</span>
                            </div>
                            <div class="flex items-center gap-1.5 text-xs text-gray-400">
                                <span>Google Review</span>
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                                </svg>
                            </div>
                        </div>

                        <p class="text-gray-300 text-sm leading-relaxed mb-5 italic flex-grow">
                            <span x-show="lang === 'ENG'">"Professional, safe, and fast delivery. I don't worry about hackers because MIJ handles everything perfectly."</span>
                            <span x-show="lang === 'BM'">"Profesional, selamat, dan siap cepat. Saya tak risau pasal hacker sebab MIJ uruskan semuanya dengan sempurna."</span>
                        </p>

                        <div class="mt-auto pt-3 border-t border-gray-800/80 flex items-center justify-between">
                            <div>
                                <h3 class="font-bold text-white text-sm tracking-wide">Dr. Razak</h3>
                                <p class="text-xs text-orange-500 font-semibold tracking-wide">Dental Clinic Owner</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide h-auto">
                    <div class="bg-[#121215] border border-gray-800/80 p-6 rounded-2xl h-full flex flex-col relative hover:border-orange-500/50 hover:shadow-xl hover:shadow-orange-500/10 transition-all duration-300 group">
                        <div class="flex items-center justify-between mb-3 pb-3 border-b border-gray-800/60">
                            <div class="flex items-center gap-1.5">
                                <div class="flex text-amber-400 text-xs tracking-tighter">
                                    ★★★★★
                                </div>
                                <span class="text-xs font-bold text-gray-300 ml-1">5.0</span>
                            </div>
                            <div class="flex items-center gap-1.5 text-xs text-gray-400">
                                <span>Google Review</span>
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                                </svg>
                            </div>
                        </div>

                        <p class="text-gray-300 text-sm leading-relaxed mb-5 italic flex-grow">
                            <span x-show="lang === 'ENG'">"The fastest developer I've worked with. The system is stable and the admin panel is very secure."</span>
                            <span x-show="lang === 'BM'">"Developer paling laju saya pernah jumpa. Sistem stabil dan panel admin sangat selamat (secure)."</span>
                        </p>

                        <div class="mt-auto pt-3 border-t border-gray-800/80 flex items-center justify-between">
                            <div>
                                <h3 class="font-bold text-white text-sm tracking-wide">Maya R.</h3>
                                <p class="text-xs text-orange-500 font-semibold tracking-wide">Agency Owner</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide h-auto">
                    <div class="bg-[#121215] border border-gray-800/80 p-6 rounded-2xl h-full flex flex-col relative hover:border-orange-500/50 hover:shadow-xl hover:shadow-orange-500/10 transition-all duration-300 group">
                        <div class="flex items-center justify-between mb-3 pb-3 border-b border-gray-800/60">
                            <div class="flex items-center gap-1.5">
                                <div class="flex text-amber-400 text-xs tracking-tighter">
                                    ★★★★★
                                </div>
                                <span class="text-xs font-bold text-gray-300 ml-1">5.0</span>
                            </div>
                            <div class="flex items-center gap-1.5 text-xs text-gray-400">
                                <span>Google Review</span>
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                                </svg>
                            </div>
                        </div>

                        <p class="text-gray-300 text-sm leading-relaxed mb-5 italic flex-grow">
                            <span x-show="lang === 'ENG'">"Trustworthy service. Handed over my login details and they set up everything securely within 48 hours."</span>
                            <span x-show="lang === 'BM'">"Servis yang boleh dipercayai. Saya bagi login detail dan mereka setup semua dengan selamat dalam 48 jam."</span>
                        </p>

                        <div class="mt-auto pt-3 border-t border-gray-800/80 flex items-center justify-between">
                            <div>
                                <h3 class="font-bold text-white text-sm tracking-wide">Khairul A.</h3>
                                <p class="text-xs text-orange-500 font-semibold tracking-wide">Property Agent</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide h-auto">
                    <div class="bg-[#121215] border border-gray-800/80 p-6 rounded-2xl h-full flex flex-col relative hover:border-orange-500/50 hover:shadow-xl hover:shadow-orange-500/10 transition-all duration-300 group">
                        <div class="flex items-center justify-between mb-3 pb-3 border-b border-gray-800/60">
                            <div class="flex items-center gap-1.5">
                                <div class="flex text-amber-400 text-xs tracking-tighter">
                                    ★★★★★
                                </div>
                                <span class="text-xs font-bold text-gray-300 ml-1">5.0</span>
                            </div>
                            <div class="flex items-center gap-1.5 text-xs text-gray-400">
                                <span>Google Review</span>
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                                </svg>
                            </div>
                        </div>

                        <p class="text-gray-300 text-sm leading-relaxed mb-5 italic flex-grow">
                            <span x-show="lang === 'ENG'">"Super responsive support! Whenever I have a question, they reply instantly. The site is running perfectly."</span>
                            <span x-show="lang === 'BM'">"Support sangat responsif! Bila tanya soalan, terus jawab. Website berjalan lancar tanpa masalah."</span>
                        </p>

                        <div class="mt-auto pt-3 border-t border-gray-800/80 flex items-center justify-between">
                            <div>
                                <h3 class="font-bold text-white text-sm tracking-wide">Fatima H.</h3>
                                <p class="text-xs text-orange-500 font-semibold tracking-wide">Entrepreneur</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="swiper-pagination"></div>
        </div>

    </div>
</section>

<!-- Thin Marquee Strip Below Google Reviews -->
<div class="w-full bg-zinc-800 text-white py-3 overflow-hidden border-y border-zinc-700 select-none">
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

<section id="our-work" class="py-20 md:py-24 bg-[#fdfcfb] text-gray-900 relative overflow-hidden border-t border-gray-200">

    <div class="max-w-[1440px] mx-auto px-6 lg:px-10 py-6 relative z-10">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-5 flex flex-col justify-center text-left" data-aos="fade-right">
                
                <div class="flex items-center gap-2.5 mb-3">
                    <span class="w-8 h-[2px] bg-orange-600 inline-block"></span>
                    <span class="text-orange-600 font-bold tracking-[0.25em] text-xs uppercase" x-text="text.work_badge ? text.work_badge[lang] : 'PORTFOLIO'">PORTFOLIO</span>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
                    <h2 class="font-modernica text-4xl sm:text-5xl lg:text-6xl font-black text-gray-900 uppercase tracking-tight leading-none" x-text="text.work_head[lang]">Karya Terbaik Kami</h2>
                    
                    <a href="/portfolio" aria-label="Lihat Semua Portfolio" class="inline-flex items-center gap-2.5 px-6 py-3 bg-gradient-to-r from-[#e2e8f0] via-[#f8fafc] to-[#cbd5e1] text-slate-800 hover:text-orange-600 font-modernica font-black text-xs tracking-[0.15em] uppercase rounded-full border border-white/90 shadow-[6px_6px_14px_#d1d5db,-6px_-6px_14px_#ffffff] hover:shadow-[inset_3px_3px_6px_#cbd5e1,inset_-3px_-3px_6px_#ffffff] transition-all duration-300 group whitespace-nowrap active:scale-95">
                        <span x-text="text.nav_portfolio ? text.nav_portfolio[lang] : 'PORTFOLIO'">Portfolio</span>
                        <svg class="w-4 h-4 text-orange-600 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </a>
                </div>

                <p class="text-gray-600 font-medium text-sm sm:text-base lg:text-lg leading-relaxed max-w-lg" x-text="text.work_desc[lang]">Kami bukan sekadar bina web. Kami bina Aset yang menjana nilai.</p>
            </div>

            <div class="lg:col-span-7 flex justify-center lg:justify-end" data-aos="fade-left">
                <a href="/portfolio" aria-label="Portfolio Showcase MIJ Digital" class="block w-full max-w-[560px]">
                    <img src="/ornamen-3d/Portfolio_Hero_Orange.webp"
                         alt="Portfolio Showcase MIJ Digital ENT"
                         width="1000"
                         height="1189"
                         loading="lazy"
                         class="w-full h-auto object-contain rounded-3xl">
                </a>
            </div>

        </div>

    </div>
</section>

<!-- Services Showcase Section (3D Seamless Trio) -->
<section id="services" class="py-16 sm:py-24 bg-[#ffffff] text-gray-900 relative overflow-hidden border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 relative z-10">

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 sm:mb-14" data-aos="fade-up">
            <div>
                <div class="inline-flex items-center gap-2.5 mb-3">
                    <span class="w-8 h-[2px] bg-orange-600 inline-block"></span>
                    <span class="text-orange-600 font-bold tracking-[0.25em] text-xs uppercase" x-text="text.nav_services ? text.nav_services[lang] : 'Services'">Services</span>
                </div>
                <h2 class="font-modernica text-3xl sm:text-4xl md:text-5xl font-black text-gray-900 uppercase tracking-tight leading-tight">
                    <span x-show="lang === 'ENG'">3 Core <span class="text-orange-600">Digital Solutions</span></span>
                    <span x-show="lang === 'BM'" style="display: none;">3 Solusi <span class="text-orange-600">Digital Utama</span></span>
                </h2>
            </div>
            <a href="/services" class="inline-flex items-center gap-2.5 px-6 py-3 bg-gradient-to-r from-[#e2e8f0] via-[#f8fafc] to-[#cbd5e1] text-slate-800 hover:text-orange-600 font-modernica font-black text-xs tracking-[0.15em] uppercase rounded-full border border-white/90 shadow-[6px_6px_14px_#d1d5db,-6px_-6px_14px_#ffffff] hover:shadow-[inset_3px_3px_6px_#cbd5e1,inset_-3px_-3px_6px_#ffffff] transition-all duration-300 group whitespace-nowrap self-start md:self-auto active:scale-95">
                <span x-text="text.nav_services ? text.nav_services[lang] : 'Explore Services'">Explore Services</span>
                <svg class="w-4 h-4 text-orange-600 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </a>
        </div>

        <style>
            .services-3d-stage { perspective: 1400px; }
            .service-3d-item {
                transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
                will-change: transform;
            }
            @media (min-width: 768px) {
                .service-3d-left { transform: rotateY(7deg) scale(0.97); }
                .service-3d-center { transform: translateZ(20px) scale(1.03); }
                .service-3d-right { transform: rotateY(-7deg) scale(0.97); }
                .service-3d-item:hover { transform: rotateY(0deg) translateY(-8px) scale(1.04); }
            }
        </style>

        <div class="services-3d-stage grid grid-cols-3 gap-2 sm:gap-6 md:gap-8 items-center">
            <!-- 1. Personal Branding -->
            <a href="/services#personal-branding" class="service-3d-item service-3d-left group block text-center" data-aos="fade-up" data-aos-delay="50">
                <img src="/ornamen-3d/Personal_Branding.avif"
                     alt="Personal Branding Website"
                     loading="lazy"
                     decoding="async"
                     class="w-full h-auto max-w-[320px] mx-auto block select-none">
                <h3 class="mt-2 sm:mt-4 font-modernica font-black text-[11px] sm:text-base md:text-lg text-gray-900 group-hover:text-orange-600 transition uppercase tracking-tight" x-text="text.s1_title ? text.s1_title[lang] : 'Personal Branding'">Personal Branding</h3>
                <p class="hidden sm:block text-xs text-gray-500 mt-1">
                    <span x-show="lang === 'ENG'">High-converting profile websites</span>
                    <span x-show="lang === 'BM'" style="display: none;">Laman web profil profesional berkonversi tinggi</span>
                </p>
            </a>

            <!-- 2. Corporate Branding -->
            <a href="/services#corporate-branding" class="service-3d-item service-3d-center group block text-center" data-aos="fade-up" data-aos-delay="120">
                <img src="/ornamen-3d/Corporate_Branding.avif"
                     alt="Corporate Branding Website"
                     loading="lazy"
                     decoding="async"
                     class="w-full h-auto max-w-[340px] mx-auto block select-none">
                <h3 class="mt-2 sm:mt-4 font-modernica font-black text-[11px] sm:text-base md:text-lg text-gray-900 group-hover:text-orange-600 transition uppercase tracking-tight" x-text="text.s2_title ? text.s2_title[lang] : 'Corporate Branding'">Corporate Branding</h3>
                <p class="hidden sm:block text-xs text-gray-500 mt-1">
                    <span x-show="lang === 'ENG'">Corporate digital identity</span>
                    <span x-show="lang === 'BM'" style="display: none;">Identiti digital korporat profesional</span>
                </p>
            </a>

            <!-- 3. Business System -->
            <a href="/services#business-system" class="service-3d-item service-3d-right group block text-center" data-aos="fade-up" data-aos-delay="190">
                <img src="/ornamen-3d/Business_System.webp"
                     alt="Business System Application"
                     loading="lazy"
                     decoding="async"
                     class="w-full h-auto max-w-[320px] mx-auto block select-none">
                <h3 class="mt-2 sm:mt-4 font-modernica font-black text-[11px] sm:text-base md:text-lg text-gray-900 group-hover:text-orange-600 transition uppercase tracking-tight" x-text="text.s3_title ? text.s3_title[lang] : 'Business System'">Business System</h3>
                <p class="hidden sm:block text-xs text-gray-500 mt-1">
                    <span x-show="lang === 'ENG'">Custom management systems</span>
                    <span x-show="lang === 'BM'" style="display: none;">Sistem pengurusan khas perniagaan</span>
                </p>
            </a>
        </div>

    </div>
</section>

<section id="your-concerns" class="py-24 bg-black text-white relative overflow-hidden"
         style="background-image: linear-gradient(rgba(9, 9, 11, 0.80), rgba(9, 9, 11, 0.88)), url('https://media.istockphoto.com/id/466842820/id/foto/menara-petronas.jpg?s=612x612&w=0&k=20&c=Yyk3BNxChU-5g_Qm7dajxC1XggTLgaeTT34tg9OoU60='); background-size: cover; background-position: center; background-attachment: fixed;">
    
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-orange-600/10 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-6 relative z-10 text-center">
        
        <div class="mb-8" data-aos="fade-down">
            <span class="text-orange-600 font-bold tracking-widest text-xs uppercase mb-3 block" x-text="text.doubt_badge[lang]">Kenapa Pilih Kami</span>
            <h2 class="text-4xl md:text-6xl font-display font-black uppercase tracking-tighter" x-text="text.doubt_head[lang]">KERAGUAN ANDA, TERJAWAB.</h2>
        </div>

        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                
                <!-- Set 1 -->
                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d1_q[lang]">LEGIT KE NI?</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d1_a[lang]">100% legit. Saya cuba buat yang terbaik tunai permintaan anda.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d2_q[lang]">"Saya buta IT."</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d2_a[lang]">Tak perlu coding. Kami uruskan domain, hosting, dan design untuk anda.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1559526324-4b87b5e36e44?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d3_q[lang]">"Boleh bayar ansuran?"</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d3_a[lang]">Ya! Deposit 50% untuk mula, baki 50% hanya selepas siap.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1581092921461-eab62e97a780?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766l6.182-1.854a.75.75 0 00.32-1.258l-3.32-3.32a.75.75 0 00-1.258.32l-1.854 6.182c-.14.468-.382.891-.766 1.208l-3.03 2.496zm0 0l-2.784 2.784a2.25 2.25 0 01-3.182 0l-2.88-2.88a2.25 2.25 0 010-3.182l2.784-2.784m0 0l3.03-2.496c.384-.317.807-.559 1.275-.699l6.182-1.854a.75.75 0 011.002 1.002l-1.854 6.182c-.14.468-.382.891-.766 1.208l-2.496 3.03z" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d4_q[lang]">"Kalau website rosak?"</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d4_a[lang]">Tenang. Anda dapat 1 Tahun Maintenance &amp; Support Percuma.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d5_q[lang]">"Tiada idea nak tulis apa."</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d5_a[lang]">Bagi poin ringkas. Kami susun ayat copywriting profesional untuk anda.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1517976487492-5750f3195933?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.631 8.41m5.96 5.96a14.926 14.926 0 01-5.841 2.58m-.119-8.54a6 6 0 00-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 00-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 01-2.448-2.448 14.9 14.9 0 01.06-.312m-2.24 2.24a6 6 0 00-2.091 4.14M6.75 19.5a4.5 4.5 0 01-1.41-3.09M21 3.75h-.008v.008H21V3.75z" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d6_q[lang]">"Berapa lama boleh siap?"</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d6_a[lang]">Pantas. Web personal siap 3-7 hari, Korporat dalam 7-14 hari.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Set 2 (Duplicated for Seamless Continuous Loop) -->
                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d1_q[lang]">LEGIT KE NI?</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d1_a[lang]">100% legit. Saya cuba buat yang terbaik tunai permintaan anda.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d2_q[lang]">"Saya buta IT."</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d2_a[lang]">Tak perlu coding. Kami uruskan domain, hosting, dan design untuk anda.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1559526324-4b87b5e36e44?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d3_q[lang]">"Boleh bayar ansuran?"</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d3_a[lang]">Ya! Deposit 50% untuk mula, baki 50% hanya selepas siap.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1581092921461-eab62e97a780?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766l6.182-1.854a.75.75 0 00.32-1.258l-3.32-3.32a.75.75 0 00-1.258.32l-1.854 6.182c-.14.468-.382.891-.766 1.208l-3.03 2.496zm0 0l-2.784 2.784a2.25 2.25 0 01-3.182 0l-2.88-2.88a2.25 2.25 0 010-3.182l2.784-2.784m0 0l3.03-2.496c.384-.317.807-.559 1.275-.699l6.182-1.854a.75.75 0 011.002 1.002l-1.854 6.182c-.14.468-.382.891-.766 1.208l-2.496 3.03z" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d4_q[lang]">"Kalau website rosak?"</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d4_a[lang]">Tenang. Anda dapat 1 Tahun Maintenance &amp; Support Percuma.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d5_q[lang]">"Tiada idea nak tulis apa."</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d5_a[lang]">Bagi poin ringkas. Kami susun ayat copywriting profesional untuk anda.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1517976487492-5750f3195933?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.631 8.41m5.96 5.96a14.926 14.926 0 01-5.841 2.58m-.119-8.54a6 6 0 00-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 00-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 01-2.448-2.448 14.9 14.9 0 01.06-.312m-2.24 2.24a6 6 0 00-2.091 4.14M6.75 19.5a4.5 4.5 0 01-1.41-3.09M21 3.75h-.008v.008H21V3.75z" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d6_q[lang]">"Berapa lama boleh siap?"</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d6_a[lang]">Pantas. Web personal siap 3-7 hari, Korporat dalam 7-14 hari.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="swiper-pagination"></div>
        </div>

    </div>
</section>

    <!-- The Design Difference: 3D Left vs Right Comparison Section -->
    <section id="design-difference" class="py-16 sm:py-24 bg-[#ffffff] border-t border-gray-100 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 relative z-10">

            <!-- Header -->
            <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14" data-aos="fade-up">
                <div class="inline-flex items-center gap-2.5 mb-3">
                    <span class="w-8 h-[2px] bg-orange-600 inline-block"></span>
                    <span class="text-orange-600 font-bold tracking-[0.25em] text-xs uppercase">
                        <span x-show="lang === 'ENG'">The Design Difference</span>
                        <span x-show="lang === 'BM'" style="display: none;">Perbezaan Rekaan</span>
                    </span>
                    <span class="w-8 h-[2px] bg-orange-600 inline-block"></span>
                </div>
                <h2 class="font-modernica text-xl sm:text-3xl md:text-5xl font-black text-gray-900 uppercase tracking-tight leading-tight mb-3">
                    <span class="relative inline-block text-gray-400 px-1">
                        <span x-show="lang === 'ENG'">Old Template</span>
                        <span x-show="lang === 'BM'" style="display: none;">Template Lama</span>
                        <span aria-hidden="true" class="pointer-events-none absolute -left-1 -right-1 top-1/2 h-[3px] sm:h-[4px] bg-red-500/90 -rotate-3 rounded-full"></span>
                    </span>
                    <span class="text-gray-400 mx-1">vs.</span>
                    <span class="text-orange-600">MIJ Digital.</span>
                </h2>
                <p class="text-gray-600 text-xs sm:text-base leading-relaxed">
                    <span x-show="lang === 'ENG'">Engineered on the proven <strong>A.I.D.A.</strong> framework to turn visitors into customers.</span>
                    <span x-show="lang === 'BM'" style="display: none;">Dibina dengan rangka kerja <strong>A.I.D.A.</strong> terbukti untuk menukar pelawat menjadi pelanggan.</span>
                </p>
            </div>

            <!-- 3D Comparison Grid -->
            <style>
                .diff-stage { perspective: 1400px; }
                .diff-card-left, .diff-card-right {
                    transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
                    will-change: transform;
                }
                @media (min-width: 1024px) {
                    .diff-card-left { transform: rotateY(4deg) rotateX(1deg); }
                    .diff-card-left:hover { transform: rotateY(0deg) rotateX(0deg) translateY(-6px); }
                    .diff-card-right { transform: rotateY(-4deg) rotateX(1deg); }
                    .diff-card-right:hover { transform: rotateY(0deg) rotateX(0deg) translateY(-6px); }
                }
            </style>

            <div class="diff-stage grid grid-cols-2 lg:grid-cols-11 gap-3 sm:gap-6 items-center relative">

                <!-- LEFT IMAGE: Generic Template Website -->
                <div class="lg:col-span-5 diff-card-left flex items-center justify-center min-w-0" data-aos="fade-right">
                    <img
                        src="/ornamen-3d/Card_Template_Generik.webp"
                        alt="Generic Template Website — Looks like everyone else, converts like no one"
                        width="912"
                        height="1050"
                        loading="lazy"
                        decoding="async"
                        class="w-full h-auto max-w-[460px] mx-auto block select-none"
                    >
                </div>

                <!-- CENTER VS BADGE -->
                <div class="lg:col-span-1 flex items-center justify-center absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 z-20 lg:static lg:translate-x-0 lg:translate-y-0 pointer-events-none">
                    <div class="w-10 h-10 sm:w-14 sm:h-14 rounded-full bg-gray-900 text-white font-modernica font-black text-xs sm:text-base flex items-center justify-center shadow-2xl border-2 sm:border-4 border-white ring-2 ring-orange-500">
                        VS
                    </div>
                </div>

                <!-- RIGHT IMAGE: Built by MIJ Digital ENT -->
                <div class="lg:col-span-5 diff-card-right flex items-center justify-center min-w-0" data-aos="fade-left">
                    <img
                        src="/ornamen-3d/Card_Website_Custom.webp"
                        alt="Built by MIJ Digital — A.I.D.A. conversion architecture, 24/7 sales engine"
                        width="912"
                        height="1050"
                        loading="lazy"
                        decoding="async"
                        class="w-full h-auto max-w-[460px] mx-auto block select-none"
                    >
                </div>

            </div>
        </div>
    </section>

    <!-- Pricing Section (Jamal Hassouni 3D Gradient Cards Design) -->
    <section id="pricing" class="py-24 bg-[#FFFBF5] relative overflow-hidden border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            
            <!-- Left-Aligned Section Header -->
            <div class="text-left mb-14" data-aos="fade-right">
                <div class="flex items-center gap-2.5 mb-3">
                    <span class="w-8 h-[2px] bg-orange-600 inline-block"></span>
                    <span class="text-orange-600 font-bold tracking-[0.25em] text-xs uppercase" x-text="text.price_badge ? text.price_badge[lang] : 'Price List'">Price List</span>
                </div>
                <h2 class="font-modernica text-4xl sm:text-5xl md:text-7xl font-black text-gray-900 uppercase tracking-tight leading-none">
                    <span x-text="text.price_head_1 ? text.price_head_1[lang] : 'YOUR WEBSITE'">LAMAN WEB ANDA</span> <span class="text-orange-600" x-text="text.price_head_2 ? text.price_head_2[lang] : 'STARTS HERE.'">BERMULA DI SINI.</span>
                </h2>
                <p class="text-gray-600 font-medium text-sm sm:text-base leading-relaxed mt-3 max-w-xl" x-text="text.price_sub ? text.price_sub[lang] : 'Transparent &amp; Flexible Plans Built for Growth.'">Pelan Telus &amp; Fleksibel Rekabentuk Khas Untuk Pertumbuhan.</p>
            </div>

            <!-- 3D Cards Container (Mobile Snap Scroll Slider & Desktop Grid) -->
            <div class="pricing-card-scroll-wrap hide-scrollbar md:grid md:grid-cols-3 md:gap-8 items-stretch max-w-6xl mx-auto">
                
                <!-- Card 1: Personal Branding (Profile SVG) -->
                <div class="jh-pricing-card jh-card-1" data-aos="fade-up" data-aos-delay="100">
                    <div>
                        <div class="jh-icon-wrap">
                            <div class="jh-icon-circle">
                                <svg class="w-12 h-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                            </div>
                            <h2 class="jh-card-title">Personal Branding</h2>
                        </div>
                        
                        <div class="jh-card-price">
                            <p class="text-[2.2rem] font-extrabold text-gray-900"><sup>RM</sup>999</p>
                        </div>

                        <div class="jh-card-options">
                            <ul>
                                <li><svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> <span x-text="text.pb_feat_1 ? text.pb_feat_1[lang] : 'Bio & Portfolio Gallery'">Bio & Portfolio Gallery</span></li>
                                <li><svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> <span x-text="text.pb_feat_2 ? text.pb_feat_2[lang] : 'Research List & Profile'">Research List & Profile</span></li>
                                <li><svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> <span x-text="text.pb_feat_3 ? text.pb_feat_3[lang] : 'WhatsApp Integration'">WhatsApp Integration</span></li>
                                <li><svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> 1 Year Free Domain & Hosting</li>
                            </ul>
                        </div>
                    </div>

                    <a href="https://wa.me/601155886905?text=I'm%20interested%20in%20Personal%20Branding" target="_blank" class="jh-card-btn" x-text="text.price_btn ? text.price_btn[lang] : 'Order Now'">Order Now</a>
                </div>

                <!-- Card 2: Corporate Branding (Building SVG) -->
                <div class="jh-pricing-card jh-card-2" data-aos="fade-up" data-aos-delay="200">
                    <div>
                        <div class="jh-icon-wrap">
                            <div class="jh-icon-circle">
                                <svg class="w-12 h-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5s0 0 0 0m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                                </svg>
                            </div>
                            <h2 class="jh-card-title">Corporate Branding</h2>
                        </div>
                        
                        <div class="jh-card-price">
                            <p class="text-[2.2rem] font-extrabold text-gray-900"><sup>RM</sup>4,999</p>
                        </div>

                        <div class="jh-card-options">
                            <ul>
                                <li><svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> <span x-text="text.cb_feat_1 ? text.cb_feat_1[lang] : 'Modern Company Profile'">Modern Company Profile</span></li>
                                <li><svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> <span x-text="text.cb_feat_2 ? text.cb_feat_2[lang] : 'Product & Service Showcase'">Product & Service Showcase</span></li>
                                <li><svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> <span x-text="text.cb_feat_3 ? text.cb_feat_3[lang] : 'Google Maps & Trust Badges'">Google Maps & Trust Badges</span></li>
                                <li><svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> SEO & Analytics Integration</li>
                            </ul>
                        </div>
                    </div>

                    <a href="https://wa.me/601155886905?text=I'm%20interested%20in%20Corporate%20Branding" target="_blank" class="jh-card-btn" x-text="text.price_btn ? text.price_btn[lang] : 'Order Now'">Order Now</a>
                </div>

                <!-- Card 3: Business System (System Matrix SVG) -->
                <div class="jh-pricing-card jh-card-3" data-aos="fade-up" data-aos-delay="300">
                    <div>
                        <div class="jh-icon-wrap">
                            <div class="jh-icon-circle">
                                <svg class="w-12 h-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
                                </svg>
                            </div>
                            <h2 class="jh-card-title">Business System</h2>
                        </div>
                        
                        <div class="jh-card-price">
                            <p class="font-extrabold text-gray-900" style="font-size: 40px; padding: 25px 0;">CUSTOM</p>
                        </div>

                        <div class="jh-card-options">
                            <ul>
                                <li><svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> <span x-text="text.lms_feat_1 ? text.lms_feat_1[lang] : 'CRM, POS, Sales & Payment'">CRM, POS, Sales & Payment</span></li>
                                <li><svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> <span x-text="text.lms_feat_2 ? text.lms_feat_2[lang] : 'Booking & Rental Systems'">Booking & Rental Systems</span></li>
                                <li><svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> <span x-text="text.lms_feat_3 ? text.lms_feat_3[lang] : 'Attendance & Reports'">Attendance & Reports</span></li>
                                <li><svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> Dedicated 24/7 Support</li>
                            </ul>
                        </div>
                    </div>

                    <a href="https://wa.me/601155886905?text=I'm%20interested%20in%20Business%20System" target="_blank" class="jh-card-btn">Discuss Now</a>
                </div>

            </div>
        </div>
    </section>

    <!-- Free SEO, AEO & GEO Audit Promo Section (White + Full-Width Mobile) -->
    <section id="audit-promo" class="py-16 sm:py-20 bg-white text-gray-900 border-t border-gray-200/80 relative overflow-hidden">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-orange-500/15 blur-[130px] rounded-full pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-amber-400/15 blur-[120px] rounded-full pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="max-w-3xl mb-8 sm:mb-10" data-aos="fade-up">
                    <div class="flex items-center gap-2.5 mb-3">
                        <span class="w-8 h-[2px] bg-orange-600 inline-block"></span>
                        <span class="text-orange-600 font-bold tracking-[0.25em] text-xs uppercase">
                            <span x-show="lang === 'ENG'">FREE SEO · AEO · GEO AUDIT</span>
                            <span x-show="lang === 'BM'">SEO GRATIS · AEO · AUDIT GEO</span>
                        </span>
                    </div>
                    <h2 class="font-modernica text-3xl sm:text-4xl lg:text-5xl font-black text-gray-900 uppercase tracking-tight leading-tight mb-4">
                        <span x-show="lang === 'ENG'">Already have a <span class="text-orange-600">website?</span></span>
                        <span x-show="lang === 'BM'">Sudah punya <span class="text-orange-600">situs web?</span></span>
                    </h2>
                    <p class="text-gray-600 text-sm sm:text-base leading-relaxed mb-4">
                        <span x-show="lang === 'ENG'">Run a free audit with our SEO, AEO, and GEO checker right now. See how your site ranks on Google, AI Overviews, and ChatGPT in seconds.</span>
                        <span x-show="lang === 'BM'">Lakukan audit gratis dengan pemeriksa SEO, AEO, dan GEO kami sekarang juga. Lihat peringkat situs Anda di Google, Ikhtisar AI, dan ChatGPT dalam hitungan detik.</span>
                    </p>
                    <p class="text-xs font-bold text-gray-500 tracking-wide">
                        <span x-show="lang === 'ENG'">100% Free Online · No Sign-up Required · Unlimited Scans</span>
                        <span x-show="lang === 'BM'">100% Gratis Online · Tidak Perlu Pendaftaran · Tidak Ada Batas Pemindaian</span>
                    </p>
                </div>

                <!-- 3 Animated WebP Explainers (No Card Wrapper, Full-Width on Mobile) -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 sm:gap-6 mb-10" data-aos="fade-up">
                    <div class="flex flex-col">
                        <img src="/assets/seo.webp" alt="Apa itu SEO" width="450" height="800" loading="lazy" class="w-full max-h-[380px] sm:max-h-[300px] object-contain mb-4">
                        <span class="text-[11px] font-black uppercase tracking-widest text-orange-600 mb-1">01 · SEO</span>
                        <h3 class="font-modernica font-bold text-lg text-gray-900 mb-1.5">Search Engine Optimization</h3>
                        <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                            <span x-show="lang === 'ENG'">Optimizing technical structure, meta tags, speed, and backlinks so your site ranks higher on Google Search.</span>
                            <span x-show="lang === 'BM'">Mengoptimumkan struktur teknikal, meta tag, kelajuan, dan pautan supaya website anda berada di kedudukan teratas Google Search.</span>
                        </p>
                    </div>

                    <div class="flex flex-col">
                        <img src="/assets/aeo.webp" alt="Apa itu AEO" width="450" height="800" loading="lazy" class="w-full max-h-[380px] sm:max-h-[300px] object-contain mb-4">
                        <span class="text-[11px] font-black uppercase tracking-widest text-orange-600 mb-1">02 · AEO</span>
                        <h3 class="font-modernica font-bold text-lg text-gray-900 mb-1.5">Answer Engine Optimization</h3>
                        <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                            <span x-show="lang === 'ENG'">Structuring clear answers and FAQ schema so Google AI Overviews and voice assistants quote your content directly.</span>
                            <span x-show="lang === 'BM'">Menyusun jawapan terus dan schema FAQ berstruktur supaya Google AI Overviews dan pembantu suara memetik jawapan anda secara langsung.</span>
                        </p>
                    </div>

                    <div class="flex flex-col">
                        <img src="/assets/geo.webp" alt="Apa itu GEO" width="450" height="800" loading="lazy" class="w-full max-h-[380px] sm:max-h-[300px] object-contain mb-4">
                        <span class="text-[11px] font-black uppercase tracking-widest text-orange-600 mb-1">03 · GEO</span>
                        <h3 class="font-modernica font-bold text-lg text-gray-900 mb-1.5">Generative Engine Optimization</h3>
                        <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                            <span x-show="lang === 'ENG'">Making your brand entity, llms.txt, and JSON-LD clear so ChatGPT, Perplexity, and Gemini cite and recommend you.</span>
                            <span x-show="lang === 'BM'">Menjelaskan entiti jenama, llms.txt, dan JSON-LD supaya ChatGPT, Perplexity, dan Gemini mengenali serta mencadangkan bisnes anda.</span>
                        </p>
                    </div>
                </div>

                <!-- Scan CTA Button -->
                <div class="flex justify-center" data-aos="fade-up">
                    <a href="/audit" class="inline-flex items-center justify-center gap-3 w-full sm:w-auto px-10 py-4 bg-orange-600 hover:bg-orange-500 text-white font-modernica font-black text-xs sm:text-sm uppercase tracking-wider rounded-full shadow-[0_12px_30px_rgba(234,88,12,0.35)] transition transform hover:-translate-y-0.5">
                        <span x-show="lang === 'ENG'">Scan Website</span>
                        <span x-show="lang === 'BM'">Pindai Situs Web</span>
                        <span>→</span>
                    </a>
                </div>
        </div>
    </section>

    <!-- Our Client Section (3D Leaning-Against-The-Wall Gallery) -->
    <section id="our-client" class="pt-20 pb-8 bg-[#eee] border-t border-gray-200 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 mb-4">
            <div class="flex items-center gap-2.5 mb-2">
                <span class="w-8 h-[2px] bg-orange-600 inline-block"></span>
                <span class="text-orange-600 font-bold tracking-[0.25em] text-xs uppercase">
                    <span x-show="lang === 'ENG'">Clients</span>
                    <span x-show="lang === 'BM'" style="display: none;">Klien</span>
                </span>
            </div>
            <h2 class="font-modernica text-4xl sm:text-5xl md:text-6xl font-black text-gray-900 uppercase tracking-tight leading-none">
                <span x-show="lang === 'ENG'">OUR <span class="text-orange-600">CLIENT</span></span>
                <span x-show="lang === 'BM'" style="display: none;">KLIEN <span class="text-orange-600">KAMI</span></span>
            </h2>
        </div>

        <style>
            .our-client-stage {
                font-size: 10px;
                width: 100%;
                overflow-x: auto;
                overflow-y: hidden;
            }
            .images-leaning {
                box-sizing: border-box;
                width: 100%;
                min-width: 820px;
                margin: 4em auto 0;
                min-height: 360px;
                position: relative;
                background-repeat: no-repeat;
                background-image:
                    linear-gradient(352deg, transparent 45.2%, #bbb 45.5%, #bbb 45.6%, #ccc 45.8%, #eee 60.0%),
                    linear-gradient(30deg, #ccc, #eee 90%);
                background-size: 100% 32.4em;
                background-position: 50% 100%;
            }
            .images-leaning > a {
                width: 250px;
                height: 220px;
                position: absolute;
                left: 50%;
                bottom: 7.8em;
                z-index: 0;
                display: flex;
                justify-content: flex-end;
                text-decoration: none;
                transition: filter 0.3s ease;
            }
            .images-leaning > a:hover {
                filter: brightness(1.04);
            }
            .images-leaning > a::before {
                content: '';
                width: 60%;
                height: 100%;
                position: absolute;
                left: 0;
                top: 7%;
                z-index: 1;
                background-repeat: no-repeat;
                background-image:
                    linear-gradient(120deg, transparent 42%, rgba(0,0,0,0.15) 45%, rgba(0,0,0,0.35) 65%),
                    linear-gradient(20deg, transparent 38%, rgba(0,0,0,0.25) 45%, rgba(0,0,0,0.23) 55%, rgba(0,0,0,0.13) 75%),
                    radial-gradient(ellipse at 50% 100%, rgba(0,0,0,0.15) 3%, transparent 40%);
                transform: rotate(-8deg);
            }
            .images-leaning > a::after {
                content: '';
                width: 60%;
                height: 100%;
                position: absolute;
                z-index: 3;
                background-image:
                    linear-gradient(45deg, rgba(0,0,0,0.25), transparent 70%),
                    linear-gradient(45deg, rgba(255,255,255,0) 60%, rgba(255,255,255,0.28) 80%);
                transform: perspective(20em) rotateY(1deg) rotateZ(-5deg) skewY(-2deg) skewX(-1deg) scaleX(var(--resize, 1));
            }
            .images-leaning > a > img {
                width: 60%;
                height: 100%;
                object-fit: cover;
                display: block;
                position: relative;
                z-index: 2;
                border-left: 0.25em solid #aaa;
                box-shadow: 0.1em 0.2em 0 -0.1em #666;
                filter: saturate(92%);
                transform: perspective(20em) rotateY(1deg) rotateZ(-5deg) skewY(-2deg) skewX(-1deg) scaleX(var(--resize, 1));
            }
            .images-leaning > a:nth-of-type(4) {
                --resize: 0.99;
                margin-left: -40.4em;
            }
            .images-leaning > a:nth-of-type(4)::before {
                background-size: 100% 85%, 100% 15%, 100% 10%;
                background-position: 0.1em 0, 0 100%, -3em 83%;
            }
            .images-leaning > a:nth-of-type(3) {
                --resize: 0.96;
                margin-left: -15.3em;
                transform: scaleY(0.98) translate(-8em, -2.1em);
            }
            .images-leaning > a:nth-of-type(3)::before {
                background-size: 100% 84%, 100% 16%, 100% 10%;
                background-position: 0.4em 0, 0 100%, -3em 81%;
            }
            .images-leaning > a:nth-of-type(2) {
                --resize: 0.925;
                margin-left: 10em;
                transform: scaleY(0.965) translate(-17em, -4.2em);
            }
            .images-leaning > a:nth-of-type(2)::before {
                background-size: 100% 83%, 100% 17%, 100% 10%;
                background-position: 0.6em 0, 0.1em 100%, -3em 81%;
            }
            .images-leaning > a:nth-of-type(1) {
                --resize: 0.895;
                margin-left: 35.2em;
                transform: scaleY(0.94) translate(-26.6em, -6.2em);
            }
            .images-leaning > a:nth-of-type(1)::before {
                background-size: 100% 82%, 100% 18%, 100% 10%;
                background-position: 0.8em 0, 0.1em 100%, -3em 80%;
            }
        </style>

        <div class="our-client-stage">
            <div class="images-leaning">
                <a href="/portfolio" aria-label="Client AB Malaya">
                    <img src="/ornamen-3d/AB_Malaya.webp" alt="AB Malaya" width="900" height="1238" loading="lazy">
                </a>
                <a href="/portfolio" aria-label="Client BS Kewangan">
                    <img src="/ornamen-3d/BS_Kewangan.webp" alt="BS Kewangan" width="900" height="1238" loading="lazy">
                </a>
                <a href="/portfolio" aria-label="Client Naquiddin Razak">
                    <img src="/ornamen-3d/Naquiddin_Razak.webp" alt="Naquiddin Razak" width="900" height="1238" loading="lazy">
                </a>
                <a href="/portfolio" aria-label="Client Hafiz Mazhanafi">
                    <img src="/ornamen-3d/Hafiz_Mazhanafi.webp" alt="Hafiz Mazhanafi" width="900" height="1238" loading="lazy">
                </a>
            </div>
        </div>
    </section>

    <!-- FAQ Section (Compact Card Accordion with Gray Background) -->
    <section id="faq" class="py-14 bg-[#f8fafc] border-t border-gray-200/80" x-data="{ active: null }">
        <div class="max-w-5xl mx-auto px-6">
            
            <!-- Left-Aligned Section Header -->
            <div class="text-left mb-8" data-aos="fade-right">
                <div class="flex items-center gap-2.5 mb-2">
                    <span class="w-8 h-[2px] bg-orange-600 inline-block"></span>
                    <span class="text-orange-600 font-bold tracking-[0.25em] text-xs uppercase" x-text="text.faq_head ? text.faq_head[lang] : 'FAQ'">FAQ</span>
                </div>
                <h2 class="font-modernica text-3xl sm:text-4xl md:text-5xl font-black text-gray-900 uppercase tracking-tight leading-none">
                    <span x-show="lang === 'ENG'">FREQUENTLY <span class="text-orange-600">ASKED</span></span>
                    <span x-show="lang === 'BM'">SOALAN <span class="text-orange-600">LAZIM</span></span>
                </h2>
                <p class="text-gray-600 font-medium text-xs sm:text-sm leading-relaxed mt-2 max-w-xl" x-text="text.faq_sub[lang]">Jawapan untuk pertanyaan biasa anda.</p>
            </div>

            <!-- Compact FAQ Accordion Box (Full Width) -->
            <div class="faq bg-white rounded-xl shadow-lg border border-slate-200/80 divide-y divide-dashed divide-slate-200 overflow-hidden w-full" data-aos="fade-up">
                
                <!-- Question 1: Personal Bio & Profile -->
                <div id="about-me" class="card bg-transparent border-0">
                    <div class="card-header p-0">
                        <button @click="active === 1 ? active = null : active = 1" 
                                class="w-full px-4 sm:px-5 py-3.5 flex items-center justify-between text-left focus:outline-none hover:bg-orange-500/10 hover:pl-7 transition-all duration-300 group cursor-pointer">
                            <div class="flex items-center gap-3">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-orange-600 text-white font-bold text-xs shrink-0 shadow-sm">1</span>
                                <h3 class="font-bold text-sm md:text-base text-slate-800 group-hover:text-orange-600 transition-colors uppercase tracking-wide" x-text="text.q1[lang]">Siapakah Ikhwan Jamal?</h3>
                            </div>
                            <span class="text-xl font-black text-slate-400 group-hover:text-orange-600 transition-transform duration-300 ml-3 shrink-0" :class="active === 1 ? 'rotate-45 text-orange-600' : ''">+</span>
                        </button>
                    </div>
                    
                    <div x-show="active === 1" x-collapse>
                        <div class="px-7 py-5 text-slate-600 text-sm md:text-base leading-relaxed bg-slate-50/80 border-t border-slate-100">
                            <p class="mb-4" x-text="text.a1[lang]">Saya seorang suami dan bapa kepada tiga anak, serta berkhidmat sebagai pensyarah kanan di universiti awam di Selatan Malaysia. Di luar kerja, saya gemar mendaki dan berlari separuh maraton. Saya peminat teknologi yang suka meneroka AI dan membina sistem yang memudahkan kerja harian.</p>
                            
                            <div class="flex flex-wrap gap-3 items-center pt-1">
                                <a href="https://people.utm.my/ikhwanjamal" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-black text-white text-xs font-bold hover:bg-orange-600 transition shadow-md">
                                    <span x-show="lang === 'ENG'">View Profile</span>
                                    <span x-show="lang === 'BM'" style="display: none;">Lihat Profil</span>
                                    <span>↗</span>
                                </a>

                                <a href="https://www.strava.com/athletes/186812023" target="_blank" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-white border border-gray-300 hover:border-[#FC4C02] hover:bg-orange-50 transition shadow-sm group">
                                    <img src="strava.png" alt="Strava" width="16" height="16" loading="lazy" class="h-4 w-auto"> 
                                    <span class="font-bold text-xs text-gray-700 group-hover:text-[#FC4C02] transition-colors" x-text="text.btn_strava[lang]">Check My Strava</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Questions 2 to 7 (Static HTML for AI/SEO Crawlers + Alpine Accordion) -->
                <?php
                $staticFaqs = [
                    2 => ['q' => 'Berapa lama masa diambil?', 'a' => 'Laman personal ambil 3–7 hari. Laman korporat 7–14 hari. Sistem kompleks bergantung pada keperluan.'],
                    3 => ['q' => 'Bagaimana dengan bayaran?', 'a' => 'Deposit 50% untuk memulakan projek, dan baki 50% setelah siap dan serahan.'],
                    4 => ['q' => 'Ada jaminan support?', 'a' => 'Pakej ini termasuk 1 tahun penyelenggaraan percuma (sokongan teknikal untuk pepijat/ralat). Kemaskini konten dan ciri baharu selepas serahan akan dicaj berasingan.'],
                    5 => ['q' => 'Guna teknologi apa?', 'a' => 'Kami elakkan template WordPress. Kami bina dari kosong menggunakan pendekatan "Mixed-Mode"—menggabungkan framework moden dengan bantuan AI untuk prestasi tinggi dan ketepatan.'],
                    6 => ['q' => 'Adakah domain & hosting termasuk?', 'a' => 'Ya! Semua pakej Personal dan Korporat termasuk 1 Tahun Percuma Domain (.com/.my) & Cloud Hosting Berkelajuan Tinggi.'],
                    7 => ['q' => 'Bolehkan saya minta fungsi khas?', 'a' => 'Sudah tentu! Untuk sistem perniagaan khas, gerbang pembayaran, alat tempahan, atau integrasi Web3, pilih pelan Business System untuk solusi khusus.'],
                ];
                foreach ($staticFaqs as $idx => $faqItem): ?>
                    <div class="card bg-transparent border-0">
                        <div class="card-header p-0">
                            <button @click="active === <?php echo $idx; ?> ? active = null : active = <?php echo $idx; ?>" 
                                    class="w-full px-4 sm:px-5 py-3.5 flex items-center justify-between text-left focus:outline-none hover:bg-orange-500/10 hover:pl-7 transition-all duration-300 group cursor-pointer">
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-orange-600 text-white font-bold text-xs shrink-0 shadow-sm"><?php echo $idx; ?></span>
                                    <h3 class="font-bold text-sm md:text-base text-slate-800 group-hover:text-orange-600 transition-colors uppercase tracking-wide" x-text="text.q<?php echo $idx; ?> ? text.q<?php echo $idx; ?>[lang] : ''"><?php echo htmlspecialchars($faqItem['q']); ?></h3>
                                </div>
                                <span class="text-xl font-black text-slate-400 group-hover:text-orange-600 transition-transform duration-300 ml-3 shrink-0" :class="active === <?php echo $idx; ?> ? 'rotate-45 text-orange-600' : ''">+</span>
                            </button>
                        </div>
                        
                        <div x-show="active === <?php echo $idx; ?>" x-collapse>
                            <div class="px-7 py-5 text-slate-600 text-sm md:text-base leading-relaxed bg-slate-50/80 border-t border-slate-100">
                                <p x-text="text.a<?php echo $idx; ?> ? text.a<?php echo $idx; ?>[lang] : ''"><?php echo htmlspecialchars($faqItem['a']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>
    </section>

<!-- Ready to Launch CTA & Google Maps Section -->
<section id="ready-to-launch" class="py-24 bg-gray-50 border-t border-gray-200 text-left w-full relative overflow-hidden" x-data="{ msg: '' }">
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            
            <!-- Left Column: Title, Subtitle, WhatsApp Capsule Input & Action Buttons -->
            <div class="lg:col-span-6 flex flex-col justify-center text-left" data-aos="fade-right">
                <div class="flex items-center gap-2.5 mb-3">
                    <span class="w-8 h-[2px] bg-orange-600 inline-block"></span>
                    <span class="text-orange-600 font-bold tracking-[0.25em] text-xs uppercase" x-text="text.footer_head ? text.footer_head[lang] : 'READY TO LAUNCH?'">READY TO LAUNCH?</span>
                </div>
                
                <h2 class="font-modernica text-4xl sm:text-5xl md:text-6xl font-black text-gray-900 uppercase tracking-tight leading-none mb-4">
                    <span x-show="lang === 'ENG'">READY TO <span class="text-orange-600">LAUNCH?</span></span>
                    <span x-show="lang === 'BM'">SEDIA <span class="text-orange-600">MELUNCUR?</span></span>
                </h2>
                
                <p class="text-gray-600 font-medium text-sm sm:text-base leading-relaxed mb-8 max-w-lg" x-text="text.footer_sub ? text.footer_sub[lang] : 'Tell us what you need or type a quick message below.'">Beritahu apa yang anda perlukan atau taip mesej ringkas di bawah.</p>

                <!-- WhatsApp Capsule Input Box (Kapsul Ketik WA) -->
                <div class="mb-6">
                    <div class="relative w-full rounded-3xl border border-gray-300 bg-white p-2 shadow-lg focus-within:border-orange-500 focus-within:ring-4 focus-within:ring-orange-500/10 transition-all duration-300">
                        <textarea x-model="msg" rows="3" 
                            :placeholder="lang === 'ENG' ? 'Hi MIJ Digital, I need a website for...' : 'Hai MIJ Digital, saya perlukan website untuk...'" 
                            class="w-full px-4 py-3 bg-transparent text-gray-900 placeholder-gray-400 text-base focus:outline-none resize-none font-medium"></textarea>
                    </div>
                </div>

                <!-- Action Buttons: WhatsApp Send & Direct Contact -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                    <a :href="'https://wa.me/601155886905?text=' + encodeURIComponent((msg && msg.trim()) ? msg.trim() : (lang === 'BM' ? 'Hai MIJ Digital, saya berminat dengan perkhidmatan anda.' : 'Hi MIJ Digital, I am interested in your services.'))" 
                       target="_blank" 
                       rel="noopener noreferrer"
                       class="group relative inline-flex items-center justify-center gap-3 bg-gradient-to-r from-[#25D366] via-[#20bd5a] to-[#128C7E] hover:from-[#20bd5a] hover:to-[#0f7a6d] text-white font-extrabold text-sm sm:text-base px-8 py-4 rounded-full shadow-[0_10px_25px_rgba(37,211,102,0.38)] hover:shadow-[0_14px_32px_rgba(37,211,102,0.55)] border border-white/20 transform hover:-translate-y-0.5 active:scale-95 transition-all duration-300 w-full sm:w-auto">
                        
                        <!-- Pulsing Status Dot -->
                        <span class="relative flex h-2.5 w-2.5 shrink-0">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-white shadow-sm"></span>
                        </span>

                        <!-- WhatsApp Official SVG Icon -->
                        <svg class="w-5 h-5 fill-current text-white shrink-0 filter drop-shadow-sm transition-transform duration-300 group-hover:scale-110" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.991c-.001 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        
                        <span class="tracking-wider uppercase" x-text="text?.btn_wa?.[lang] || (lang === 'BM' ? 'WhatsApp Sekarang' : 'WhatsApp Now')">WhatsApp Now</span>
                    </a>
                    
                    <a href="mailto:info@mijdigital.my" 
                       class="inline-flex items-center justify-center gap-3 bg-white border-2 border-gray-200 text-gray-900 font-bold text-sm sm:text-base px-8 py-4 rounded-full hover:bg-gray-100 hover:border-gray-300 transition shadow-sm transform hover:-translate-y-0.5 active:scale-95 w-full sm:w-auto">
                        <svg class="w-5 h-5 text-orange-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <span x-text="text?.btn_contact?.[lang] || (lang === 'BM' ? 'Hubungi Saya' : 'Contact Me')">Contact Me</span>
                    </a>
                </div>
            </div>

            <!-- Right Column: 3D Contact Visual -->
            <div class="lg:col-span-6 flex justify-center lg:justify-end" data-aos="fade-left">
                <img src="/ornamen-3d/Contact_Orange_MIJ.webp"
                     alt="Hubungi MIJ Digital ENT"
                     width="900"
                     height="1036"
                     loading="lazy"
                     class="w-full max-w-[480px] h-auto object-contain">
            </div>

        </div>
    </div>
</section>

<!-- Social Media & Other Business Credibility Section -->
<section id="social-credibility" class="py-20 bg-white border-t border-gray-200 text-left w-full relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10" data-aos="fade-up">
            <div>
                <div class="flex items-center gap-2.5 mb-3">
                    <span class="w-8 h-[2px] bg-orange-600 inline-block"></span>
                    <span class="text-orange-600 font-bold tracking-[0.25em] text-xs uppercase">
                        <span x-show="lang === 'ENG'">Social Media &middot; Business Credibility</span>
                        <span x-show="lang === 'BM'" style="display: none;">Media Sosial &middot; Kredibiliti Perniagaan</span>
                    </span>
                </div>
                <h2 class="font-modernica text-3xl sm:text-4xl md:text-5xl font-black text-gray-900 uppercase tracking-tight leading-none">
                    <span x-show="lang === 'ENG'">VERIFIED <span class="text-orange-600">CHANNELS</span></span>
                    <span x-show="lang === 'BM'" style="display: none;">SALURAN <span class="text-orange-600">RASMI</span></span>
                </h2>
            </div>
            <p class="text-gray-600 text-sm sm:text-base max-w-md">
                <span x-show="lang === 'ENG'">Follow MIJ Digital ENT official channels for project updates, latest portfolio, and business credibility.</span>
                <span x-show="lang === 'BM'" style="display: none;">Ikuti saluran rasmi MIJ Digital ENT untuk kemaskini projek, portfolio terkini, dan kredibiliti perniagaan kami.</span>
            </p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4" data-aos="fade-up">
            <a href="https://www.threads.com/@mijdigital.my" target="_blank" rel="noopener noreferrer"
               class="group flex items-center gap-2.5 sm:gap-4 p-3 sm:p-4 rounded-2xl bg-gray-50 hover:bg-white border border-gray-200 hover:border-black shadow-sm hover:shadow-lg transition-all duration-300">
                <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-black text-white flex items-center justify-center shrink-0 text-sm sm:text-lg group-hover:scale-105 transition">
                    <i class="fa-solid fa-at"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-gray-400">Threads</div>
                    <div class="font-bold text-xs sm:text-base text-gray-900 truncate">@mijdigital.my</div>
                </div>
            </a>

            <a href="https://www.facebook.com/profile.php?id=61585014656403" target="_blank" rel="noopener noreferrer"
               class="group flex items-center gap-2.5 sm:gap-4 p-3 sm:p-4 rounded-2xl bg-gray-50 hover:bg-white border border-gray-200 hover:border-[#1877F2] shadow-sm hover:shadow-lg transition-all duration-300">
                <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl overflow-hidden bg-white border border-gray-200 flex items-center justify-center shrink-0 group-hover:scale-105 transition">
                    <img src="/assets/fb-logo.webp" alt="Facebook" width="44" height="44" loading="lazy" class="w-full h-full object-cover">
                </div>
                <div class="min-w-0">
                    <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-gray-400">Facebook Page</div>
                    <div class="font-bold text-xs sm:text-base text-gray-900 truncate">MIJ Digital</div>
                </div>
            </a>

            <a href="https://www.youtube.com/channel/UC5TjxMZDzCNqrgoaJs2qHkA" target="_blank" rel="noopener noreferrer"
               class="group flex items-center gap-2.5 sm:gap-4 p-3 sm:p-4 rounded-2xl bg-gray-50 hover:bg-white border border-gray-200 hover:border-[#FF0000] shadow-sm hover:shadow-lg transition-all duration-300">
                <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-[#FF0000] text-white flex items-center justify-center shrink-0 text-sm sm:text-lg group-hover:scale-105 transition">
                    <i class="fab fa-youtube"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-gray-400">YouTube</div>
                    <div class="font-bold text-xs sm:text-base text-gray-900 truncate">MIJ Digital</div>
                </div>
            </a>

            <a href="https://www.instagram.com/mijdigital2026/" target="_blank" rel="noopener noreferrer"
               class="group flex items-center gap-2.5 sm:gap-4 p-3 sm:p-4 rounded-2xl bg-gray-50 hover:bg-white border border-gray-200 hover:border-[#E4405F] shadow-sm hover:shadow-lg transition-all duration-300">
                <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-gradient-to-tr from-[#f58529] via-[#dd2a7b] to-[#8134af] text-white flex items-center justify-center shrink-0 text-sm sm:text-lg group-hover:scale-105 transition">
                    <i class="fab fa-instagram"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-gray-400">Instagram</div>
                    <div class="font-bold text-xs sm:text-base text-gray-900 truncate">@mijdigital2026</div>
                </div>
            </a>

            <a href="https://share.google/6m5qfy7g6bOgKh0IL" target="_blank" rel="noopener noreferrer"
               class="group flex items-center gap-2.5 sm:gap-4 p-3 sm:p-4 rounded-2xl bg-gray-50 hover:bg-white border border-gray-200 hover:border-orange-600 shadow-sm hover:shadow-lg transition-all duration-300">
                <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl overflow-hidden bg-white border border-gray-200 flex items-center justify-center shrink-0 group-hover:scale-105 transition">
                    <img src="/assets/gbp-logo.webp" alt="Google Business Profile" width="44" height="44" loading="lazy" class="w-full h-full object-cover">
                </div>
                <div class="min-w-0">
                    <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-gray-400">Google Business</div>
                    <div class="font-bold text-xs sm:text-base text-gray-900 truncate">MIJ Digital ENT</div>
                </div>
            </a>

            <a href="https://www.tiktok.com/@mijdigital.my" target="_blank" rel="noopener noreferrer"
               class="group flex items-center gap-2.5 sm:gap-4 p-3 sm:p-4 rounded-2xl bg-gray-50 hover:bg-white border border-gray-200 hover:border-black shadow-sm hover:shadow-lg transition-all duration-300">
                <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-black text-white flex items-center justify-center shrink-0 text-sm sm:text-lg group-hover:scale-105 transition">
                    <i class="fab fa-tiktok"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-gray-400">TikTok</div>
                    <div class="font-bold text-xs sm:text-base text-gray-900 truncate">@mijdigital.my</div>
                </div>
            </a>

            <a href="https://x.com/systemmij" target="_blank" rel="noopener noreferrer"
               class="group flex items-center gap-2.5 sm:gap-4 p-3 sm:p-4 rounded-2xl bg-gray-50 hover:bg-white border border-gray-200 hover:border-black shadow-sm hover:shadow-lg transition-all duration-300">
                <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl overflow-hidden bg-black border border-gray-200 flex items-center justify-center shrink-0 group-hover:scale-105 transition">
                    <img src="/assets/x-logo.webp" alt="X" width="44" height="44" loading="lazy" class="w-full h-full object-cover">
                </div>
                <div class="min-w-0">
                    <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-gray-400">X</div>
                    <div class="font-bold text-xs sm:text-base text-gray-900 truncate">@systemmij</div>
                </div>
            </a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>