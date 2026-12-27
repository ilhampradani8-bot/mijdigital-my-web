<!-- FontAwesome Icons for Professional Footer -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

<style>
@font-face {
  font-family: 'Anallop';
  src: url('/assets/fonts/Anallop.ttf') format('truetype');
  font-weight: 400 900;
  font-style: normal;
  font-display: swap;
}
@font-face {
  font-family: 'Anallop';
  src: url('/assets/fonts/Anallop-Italic.ttf') format('truetype');
  font-weight: 400 900;
  font-style: italic;
  font-display: swap;
}
@font-face {
  font-family: 'TypoGraphica';
  src: url('/assets/fonts/TypoGraphica_demo.otf') format('opentype');
  font-weight: 400 900;
  font-style: normal;
  font-display: swap;
}
/* Professional Footer Styling */
.footer-section {
  background-color: #ffffff;
  position: relative;
  border-top: 1px solid rgba(255, 255, 255, 0.08);
}
.footer-cta-spotlight {
  background-color: #09090b;
  position: relative;
  overflow: hidden;
}
.footer-spotlight {
  position: absolute;
  inset: 0;
  pointer-events: none;
  z-index: 1;
  background: rgba(9, 9, 11, 0.42);
  transition: background 0.2s ease;
}
.footer-cta-spotlight.is-lit .footer-spotlight {
  background: radial-gradient(400px circle at var(--fx, 50%) var(--fy, 50%), rgba(255, 255, 255, 0.08) 0%, rgba(9, 9, 11, 0.12) 45%, rgba(9, 9, 11, 0.68) 100%);
}
.footer-cta {
  border-bottom: none;
}
.single-cta {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  gap: 3px;
}
.single-cta i {
  color: #ea580c;
  font-size: 15px;
  flex-shrink: 0;
}
.cta-text {
  text-align: center;
  min-width: 0;
}
.cta-text h3 {
  color: #fff;
  font-size: 11px;
  font-weight: 700;
  margin-bottom: 1px;
  white-space: nowrap;
}
.cta-text span {
  color: #d1d5db;
  font-size: 9.5px;
  white-space: nowrap;
}
@media (min-width: 640px) {
  .single-cta { flex-direction: row; text-align: left; gap: 14px; }
  .cta-text { text-align: left; }
  .single-cta i { font-size: 28px; }
  .cta-text h3 { font-size: 18px; margin-bottom: 2px; }
  .cta-text span { font-size: 14px; }
}

/* White Bottom Footer Section where MIJ Logo lives */
.footer-content-wrap {
  background: #ffffff;
  color: #111827;
  border-top: 1px solid #e5e7eb;
  padding-top: 50px;
}
.footer-content {
  position: relative;
  z-index: 2;
}
.footer-logo {
  margin-bottom: 20px;
}
.footer-text p {
  margin-bottom: 20px;
  font-size: 14px;
  color: #4b5563;
  line-height: 1.8;
}
.footer-social-icon span {
  color: #111827;
  display: block;
  font-size: 16px;
  font-weight: 800;
  margin-bottom: 15px;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}
.footer-social-icon a {
  color: #fff;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  margin-right: 10px;
  background: #1f2937;
  transition: all 0.3s ease;
}
.footer-social-icon a:hover {
  transform: translateY(-3px);
  box-shadow: 0 5px 15px rgba(234, 88, 12, 0.4);
}
.instagram-bg { background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888) !important; }
.threads-bg { background: #000000 !important; border: 1px solid #333; }
.strava-bg { background: #FC4C02 !important; }
.web3-bg { background: #ea580c !important; }

.footer-widget-heading h3 {
  color: #111827;
  font-size: 18px;
  font-weight: 800;
  margin-bottom: 30px;
  position: relative;
}
.footer-widget-heading h3::before {
  content: "";
  position: absolute;
  left: 0;
  bottom: -10px;
  height: 2px;
  width: 45px;
  background: #ea580c;
}
.footer-widget ul {
  display: flex;
  flex-wrap: wrap;
  padding: 0;
  margin: 0;
  list-style: none;
}
.footer-widget ul li {
  width: 50%;
  margin-bottom: 12px;
}
.footer-widget ul li a {
  color: #4b5563;
  font-size: 14px;
  font-weight: 500;
  transition: all 0.3s ease;
  display: inline-block;
}
.footer-widget ul li a:hover {
  color: #ea580c;
  transform: translateX(4px);
}
.subscribe-form {
  position: relative;
  overflow: hidden;
  border-radius: 9999px;
  border: 1px solid #d1d5db;
  background: #f9fafb;
}
.subscribe-form input {
  width: 100%;
  padding: 14px 60px 14px 20px;
  background: #f9fafb;
  border: none;
  color: #111827;
  font-size: 14px;
  outline: none;
}
.subscribe-form input::placeholder {
  color: #9ca3af;
}
.subscribe-form button {
  position: absolute;
  right: 0;
  top: 0;
  bottom: 0;
  background: #ea580c;
  padding: 0 22px;
  border: none;
  color: #fff;
  cursor: pointer;
  transition: background 0.3s ease;
}
.subscribe-form button:hover {
  background: #c2410c;
}
.subscribe-form button i {
  font-size: 16px;
}
.copyright-area {
  background: #f9fafb;
  padding: 12px 0;
  border-top: 1px solid #e5e7eb;
}
.copyright-text p {
  margin: 0;
  font-size: 11px;
  color: #6b7280;
}
.copyright-text p a {
  color: #ea580c;
  font-weight: 700;
}
.footer-menu li {
  display: inline-block;
  margin-left: 10px;
}
.footer-menu li:first-child {
  margin-left: 0;
}
.footer-menu li a {
  font-size: 11px;
  color: #6b7280;
  transition: color 0.3s ease;
}
@media (min-width: 640px) {
  .copyright-area { padding: 20px 0; }
  .copyright-text p { font-size: 13px; }
  .footer-menu li { margin-left: 20px; }
  .footer-menu li a { font-size: 13px; }
}
.footer-menu li a:hover {
  color: #ea580c;
}
</style>

<footer class="footer-section text-white">
    <!-- Top CTA Bar (Find Us, Call Us, Mail Us - FULL WIDTH IMAGE SIZED + CURSOR SPOTLIGHT) -->
    <div id="mij-footer-cta" class="footer-cta-spotlight w-full flex items-center">
        <img src="/ornamen-3d/meja-pc-dark-mij.webp"
             alt="MIJ Digital Workstation"
             width="1920"
             height="1080"
             loading="lazy"
             class="w-full h-auto block select-none pointer-events-none">
        <div class="footer-spotlight" aria-hidden="true"></div>
        <div class="absolute inset-0 z-10 flex items-start justify-center pt-3 sm:pt-12 md:pt-16 lg:pt-20">
            <div class="max-w-6xl w-full mx-auto px-2 sm:px-6">
                <div class="footer-cta">
                    <div class="grid grid-cols-3 gap-1.5 sm:gap-10">
                        <div class="single-cta">
                            <i class="fas fa-map-marker-alt"></i>
                            <div class="cta-text">
                                <h3 x-text="text?.cta_find_title?.[lang] || 'Find Us'">Find Us</h3>
                                <span x-text="text?.cta_find_val?.[lang] || 'Kuala Lumpur, Malaysia'">Kuala Lumpur, Malaysia</span>
                            </div>
                        </div>
                        <div class="single-cta">
                            <i class="fas fa-phone"></i>
                            <div class="cta-text">
                                <h3 x-text="text?.cta_call_title?.[lang] || 'Call Us'">Call Us</h3>
                                <span>+60 11-5588 6905</span>
                            </div>
                        </div>
                        <div class="single-cta">
                            <i class="far fa-envelope-open"></i>
                            <div class="cta-text">
                                <h3 x-text="text?.cta_mail_title?.[lang] || 'Mail Us'">Mail Us</h3>
                                <span>info@mijdigital.my</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Footer Content Below Line (CLEAN WHITE BACKGROUND FOR LOGO & CONTENT) -->
    <div class="footer-content-wrap text-gray-900">
        <div class="max-w-7xl mx-auto px-6">
            <div class="footer-content pb-12">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                    
                    <!-- Widget 1: Logo & Social -->
                    <div class="lg:col-span-4">
                        <div class="footer-widget">
                            <div class="footer-logo flex items-center mb-6">
                                <a href="/" class="inline-block">
                                    <img src="/mij-logo.webp" width="160" height="80" loading="lazy" class="h-16 md:h-20 w-auto object-contain transition-transform duration-200 hover:scale-105" alt="MIJ Digital Logo">
                                </a>
                            </div>
                            <div class="footer-text">
                                <p x-text="text?.ft_desc?.[lang] || 'Penyedia perkhidmatan pembangunan laman web premium, jenama peribadi, sistem enterprise & automasi Web3.'">
                                    Penyedia perkhidmatan pembangunan laman web premium, jenama peribadi, sistem enterprise & automasi Web3.
                                </p>
                            </div>
                            <div class="footer-social-icon">
                                <span x-text="text?.ft_follow?.[lang] || 'Follow Us'">Follow Us</span>
                                <a href="https://www.instagram.com/ikhwanjamal90?igsh=ejdmb2NvMjh2b2V1" target="_blank" class="instagram-bg" title="Instagram" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                                <a href="https://www.threads.com/@ikhwanjamal90?invite=0" target="_blank" class="threads-bg" title="Threads" aria-label="Threads"><i class="fa-solid fa-at"></i></a>
                                <a href="https://www.strava.com/athletes/186812023" target="_blank" class="strava-bg" title="Strava" aria-label="Strava"><i class="fab fa-strava"></i></a>
                            </div>
                        </div>
                    </div>

                    <!-- Widget 2: Useful Links Grid -->
                    <div class="lg:col-span-4">
                        <div class="footer-widget">
                            <div class="footer-widget-heading">
                                <h3 x-text="text?.ft_useful_links?.[lang] || 'Useful Links'">Useful Links</h3>
                            </div>
                            <ul>
                                <li><a href="/" x-text="text?.nav_home?.[lang] || 'Home'">Home</a></li>
                                <li><a href="/#about-me" x-text="text?.nav_about?.[lang] || 'About Us'">About Us</a></li>
                                <li><a href="/services" x-text="text?.nav_services?.[lang] || 'Services'">Services</a></li>
                                <li><a href="/portfolio" x-text="text?.nav_portfolio?.[lang] || 'Portfolio'">Portfolio</a></li>
                                <li><a href="/faq" x-text="text?.nav_faq?.[lang] || 'FAQ'">FAQ</a></li>
                                <li><a href="/articles">Articles</a></li>
                                <li><a href="/audit" class="text-orange-600 font-bold">Free SEO/GEO Audit</a></li>
                                <li><a href="/privacy" x-text="text?.ft_privacy?.[lang] || 'Privacy'">Privacy</a></li>
                                <li><a href="/terms" x-text="text?.ft_terms?.[lang] || 'Terms'">Terms</a></li>
                                <li><a href="/cookies" x-text="text?.ft_cookies?.[lang] || 'Cookies'">Cookies</a></li>
                                <li><a href="https://wa.me/601155886905" target="_blank" x-text="text?.nav_chat?.[lang] || 'Contact'">Contact</a></li>
                            </ul>
                        </div>
                    </div>

                    <!-- Widget 3: Subscribe Form -->
                    <div class="lg:col-span-4">
                        <div class="footer-widget">
                            <div class="footer-widget-heading">
                                <h3 x-text="text?.ft_subscribe_head?.[lang] || 'Subscribe'">Subscribe</h3>
                            </div>
                            <div class="footer-text mb-6">
                                <p x-text="text?.ft_subscribe_sub?.[lang] || 'Jangan terlepas info tawaran dan kemaskini projek terbaru kami, sila masukkan e-mel anda.'">
                                    Jangan terlepas info tawaran dan kemaskini projek terbaru kami, sila masukkan e-mel anda.
                                </p>
                            </div>
                            <div class="subscribe-form">
                                <form action="https://wa.me/601155886905" method="get" target="_blank">
                                    <label for="newsletter-email" class="sr-only">Email Address</label>
                                    <input id="newsletter-email" type="email" placeholder="Email Address" aria-label="Email Address" required>
                                    <button type="submit" aria-label="Subscribe"><i class="fab fa-telegram-plane"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Giant Full-Width Sharp Display Wordmark (Auto-Fitted Edge-to-Edge SVG, Zero Clipping) -->
        <div class="w-full m-0 p-0 select-none pointer-events-none relative z-10 leading-none">
            <svg id="footer-wordmark-svg" class="w-full h-auto block" viewBox="0 0 1000 180" preserveAspectRatio="xMidYMid meet" aria-hidden="true">
                <text id="footer-wordmark-text" x="0" y="150" fill="#000000"
                      style="font-family: 'TypoGraphica', Arial, Helvetica, sans-serif; font-size: 160px; font-weight: 400; text-transform: uppercase;">MIJ DIGITAL</text>
            </svg>
        </div>
        <script>
            (function() {
                function fitFooterWordmark() {
                    var svg = document.getElementById('footer-wordmark-svg');
                    var txt = document.getElementById('footer-wordmark-text');
                    if (!svg || !txt) return;
                    try {
                        var bb = txt.getBBox();
                        if (bb.width > 0 && bb.height > 0) {
                            var padY = bb.height * 0.04;
                            svg.setAttribute('viewBox', bb.x.toFixed(2) + ' ' + (bb.y - padY).toFixed(2) + ' ' + bb.width.toFixed(2) + ' ' + (bb.height + padY * 2).toFixed(2));
                        }
                    } catch (e) {}
                }
                fitFooterWordmark();
                if (document.fonts && document.fonts.ready) {
                    document.fonts.ready.then(fitFooterWordmark);
                }
                window.addEventListener('load', fitFooterWordmark);
            })();
        </script>

        <!-- Copyright Bar -->
        <div class="copyright-area">
            <div class="max-w-7xl mx-auto px-4 sm:px-6">
                <div class="flex flex-col md:flex-row justify-between items-center gap-2 sm:gap-4">
                    <div class="copyright-text text-center md:text-left">
                        <p>Copyright &copy; 2026, All Rights Reserved <a href="/">MIJ Digital ENT.</a></p>
                    </div>
                    <div class="footer-menu flex flex-wrap justify-center items-center gap-2 sm:gap-4">
                        <ul>
                            <li><a href="/" x-text="text?.nav_home?.[lang] || 'Home'">Home</a></li>
                            <li><a href="/terms" x-text="text?.ft_terms?.[lang] || 'Terms'">Terms</a></li>
                            <li><a href="/privacy" x-text="text?.ft_privacy?.[lang] || 'Privacy'">Privacy</a></li>
                            <li><a href="/cookies" x-text="text?.ft_cookies?.[lang] || 'Cookies'">Cookies</a></li>
                        </ul>
                        <a href="#" @click.prevent="window.scrollTo({top: 0, behavior: 'smooth'})" class="text-[10px] sm:text-xs font-bold text-orange-600 hover:text-orange-700 transition sm:ml-4 uppercase tracking-wider">Back to Top ↑</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<script>
    (function() {
        var ft = document.getElementById('mij-footer-cta');
        if (!ft) return;
        ft.addEventListener('mousemove', function(e) {
            var r = ft.getBoundingClientRect();
            ft.style.setProperty('--fx', (e.clientX - r.left) + 'px');
            ft.style.setProperty('--fy', (e.clientY - r.top) + 'px');
            ft.classList.add('is-lit');
        });
        ft.addEventListener('mouseleave', function() {
            ft.classList.remove('is-lit');
        });
    })();
</script>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<?php
$lang_json_str = file_exists(__DIR__ . '/lang.json') ? file_get_contents(__DIR__ . '/lang.json') : '{}';
$data_json_str = file_exists(__DIR__ . '/data.json') ? file_get_contents(__DIR__ . '/data.json') : '{}';
?>

<script>
    AOS.init({ once: true, duration: 550, offset: 40 });
    
    // Init Swiper (Hanya jika elemen ada)
    if (document.querySelector('.testimonialSwiper')) {
        var swiperTesti = new Swiper(".testimonialSwiper", {
            slidesPerView: 1, spaceBetween: 30, loop: true,
            autoplay: { delay: 3500, disableOnInteraction: false, pauseOnMouseEnter: true },
            pagination: { el: ".swiper-pagination", clickable: true },
            breakpoints: {
                768: { slidesPerView: 2, spaceBetween: 30 },
                1024: { slidesPerView: 3, spaceBetween: 40 },
            },
        });
    }

    if (document.querySelector('.mySwiper')) {
        var swiper = new Swiper(".mySwiper", {
            effect: "coverflow", 
            grabCursor: true, 
            centeredSlides: true,
            loop: true,
            loopedSlides: 6,
            loopAdditionalSlides: 4,
            slidesPerView: "auto",
            spaceBetween: 30,
            speed: 600,
            coverflowEffect: { rotate: 15, stretch: 0, depth: 120, modifier: 1, slideShadows: false },
            pagination: { el: ".swiper-pagination", clickable: true },
            autoplay: { delay: 2200, disableOnInteraction: false },
        });
    }

    document.addEventListener('alpine:init', () => {
        const initialText = <?php echo $lang_json_str ?: '{}'; ?>;
        const initialData = <?php echo $data_json_str ?: '{}'; ?>;

        Alpine.data('contentData', () => ({
            lang: 'ENG',
            text: Object.assign({
                promo_text: { ENG: '', BM: '' },
                p1_new: { ENG: '999', BM: '999' },
                p2_new: { ENG: '4999', BM: '4999' },
                nav_home: { ENG: 'Home', BM: 'Utama' },
                nav_about: { ENG: 'About Me', BM: 'Tentang Saya' },
                nav_services: { ENG: 'Services', BM: 'Perkhidmatan' },
                nav_portfolio: { ENG: 'Portfolio', BM: 'Portfolio' },
                nav_faq: { ENG: 'FAQ', BM: 'Soalan Lazim' },
                nav_chat: { ENG: 'Chat With Me', BM: 'Sembang WhatsApp' },
                ft_privacy: { ENG: 'Privacy Policy', BM: 'Dasar Privasi' },
                ft_terms: { ENG: 'Terms of Service', BM: 'Syarat Perkhidmatan' },
                ft_cookies: { ENG: 'Cookie Policy', BM: 'Dasar Kuki' },
                btn_wa: { ENG: 'WhatsApp Now', BM: 'WhatsApp Sekarang' },
                btn_contact: { ENG: 'Contact Me', BM: 'Hubungi Saya' }
            }, initialText),
            dynamic: initialData,

            init() {
                if (this.dynamic && this.dynamic.promo_text_eng && this.text.promo_text) {
                    this.text.promo_text.ENG = this.dynamic.promo_text_eng;
                }
                if (this.dynamic && this.dynamic.promo_text_bm && this.text.promo_text) {
                    this.text.promo_text.BM = this.dynamic.promo_text_bm;
                }
            }
        }));
    });
</script>

<!-- Metallic Floating WhatsApp Bubble (Bottom Left) -->
<aside aria-label="Floating WhatsApp" class="fixed bottom-6 left-6 z-50 group">
    <a href="https://wa.me/601155886905" target="_blank" rel="noopener noreferrer"
       class="relative flex items-center justify-center w-14 h-14 sm:w-16 sm:h-16 rounded-full transition-all duration-300 transform group-hover:scale-110 active:scale-95 border-2 border-white/80 bg-gradient-to-br from-[#f8fafc] via-[#e2e8f0] to-[#cbd5e1]"
       style="box-shadow: 0 10px 25px rgba(0,0,0,0.3), 5px 5px 12px rgba(160,175,195,0.4), -5px -5px 12px rgba(255,255,255,0.9), inset 2px 2px 3px rgba(255,255,255,0.9), inset -2px -2px 3px rgba(0,0,0,0.15);"
       title="Hubungi MIJ Digital via WhatsApp"
       aria-label="Hubungi MIJ Digital via WhatsApp">
        
        <!-- Metallic Beacon Status Ring -->
        <span class="absolute -top-1 -right-1 flex h-4 w-4">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-4 w-4 bg-emerald-500 border-2 border-white shadow-sm"></span>
        </span>

        <!-- WhatsApp Icon inside Metallic Chrome Shield -->
        <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-gradient-to-tr from-[#128C7E] via-[#25D366] to-[#25D366] flex items-center justify-center text-white shadow-md shadow-emerald-600/40">
            <i class="fab fa-whatsapp text-2xl sm:text-2xl text-white"></i>
        </div>

        <!-- Tooltip Label on Hover -->
        <span class="absolute left-full ml-3 px-3.5 py-1.5 bg-[#181d26]/90 backdrop-blur-md text-white text-xs font-bold rounded-xl whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none shadow-xl border border-white/10 hidden sm:block">
            Chat WhatsApp
        </span>
    </a>
</aside>

</body>
</html>