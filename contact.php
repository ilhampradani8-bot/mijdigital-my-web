<?php
$pageTitle = 'Contact Us | MIJ Digital ENT';
$pageDescription = 'Saluran rasmi, alamat operasi, dan pautan media sosial MIJ Digital ENT di Malaysia.';
$pageKeywords = 'hubungi mij digital, contact mij digital, alamat mij digital, saluran rasmi mij digital';
include 'header.php';
include __DIR__ . '/includes/social-channels.php';
?>
<link rel="stylesheet" href="/tools/assets/tools-base.css">

<main class="mij-tools-scope min-h-screen bg-white text-zinc-900 pt-28 sm:pt-36 pb-20">
    <section class="max-w-7xl mx-auto px-5 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center pb-10 border-b border-zinc-200 mb-10">
            <div class="lg:col-span-7 text-left">
                <p class="text-xs font-bold uppercase tracking-wider text-orange-700 mb-2">
                    <span x-show="lang === 'BM'">Hubungi Kami</span>
                    <span x-show="lang === 'ENG'" style="display: none;">Contact Us</span>
                </p>
                <h1 class="font-modernica text-3xl sm:text-5xl font-black tracking-tight text-zinc-900 leading-tight mb-4">
                    <span x-show="lang === 'BM'">Saluran Rasmi &amp; <span class="text-orange-600">Alamat Operasi</span></span>
                    <span x-show="lang === 'ENG'" style="display: none;">Official Channels &amp; <span class="text-orange-600">Office Info</span></span>
                </h1>
                <p class="text-zinc-600 text-sm sm:text-base leading-relaxed max-w-2xl">
                    <span x-show="lang === 'BM'">Hubungi pasukan MIJ Digital ENT secara terus melalui WhatsApp, emel rasmi, atau ikuti saluran media sosial kami di bawah.</span>
                    <span x-show="lang === 'ENG'" style="display: none;">Reach MIJ Digital ENT directly via WhatsApp, official email, or follow our verified social channels below.</span>
                </p>
            </div>
            <div class="lg:col-span-5 flex justify-center lg:justify-end">
                <img src="/ornamen-3d/Contact_Orange_MIJ.webp"
                     alt="Hubungi MIJ Digital ENT"
                     width="900"
                     height="1036"
                     fetchpriority="high"
                     class="w-full max-w-[260px] sm:max-w-[360px] lg:max-w-[400px] h-auto object-contain mx-auto block select-none">
            </div>
        </div>

        <!-- Direct Contact & Address Only -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-14">
            <div class="lg:col-span-7 bg-[#09090b] text-white rounded-xl p-6 sm:p-8 border border-zinc-800">
                <p class="text-xs font-bold uppercase tracking-wider text-orange-400 mb-2">
                    <span x-show="lang === 'BM'">Saluran Terus</span>
                    <span x-show="lang === 'ENG'" style="display: none;">Direct Channels</span>
                </p>
                <h2 class="font-modernica text-2xl font-black mb-6">MIJ Digital ENT</h2>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
                    <div class="border-b border-zinc-800 pb-4">
                        <dt class="text-xs text-zinc-400 mb-1">
                            <span x-show="lang === 'BM'">Emel Rasmi</span>
                            <span x-show="lang === 'ENG'" style="display: none;">Official Email</span>
                        </dt>
                        <dd><a href="mailto:info@mijdigital.my" class="font-semibold text-white hover:text-orange-400 underline-offset-4 hover:underline">info@mijdigital.my</a></dd>
                    </div>
                    <div class="border-b border-zinc-800 pb-4">
                        <dt class="text-xs text-zinc-400 mb-1">
                            <span x-show="lang === 'BM'">Telefon &amp; WhatsApp</span>
                            <span x-show="lang === 'ENG'" style="display: none;">Phone &amp; WhatsApp</span>
                        </dt>
                        <dd><a href="https://wa.me/601155886905" target="_blank" rel="noopener noreferrer" class="font-semibold text-white hover:text-orange-400 underline-offset-4 hover:underline">+6011-5588 6905</a></dd>
                    </div>
                    <div class="border-b sm:border-b-0 border-zinc-800 pb-4 sm:pb-0">
                        <dt class="text-xs text-zinc-400 mb-1">
                            <span x-show="lang === 'BM'">Waktu Operasi</span>
                            <span x-show="lang === 'ENG'" style="display: none;">Operating Hours</span>
                        </dt>
                        <dd class="text-zinc-200">
                            <span x-show="lang === 'BM'">Isnin hingga Jumaat, 9:00 AM - 6:00 PM (MYT)</span>
                            <span x-show="lang === 'ENG'" style="display: none;">Monday to Friday, 9:00 AM - 6:00 PM (MYT)</span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs text-zinc-400 mb-1">
                            <span x-show="lang === 'BM'">Liputan &amp; Lokasi</span>
                            <span x-show="lang === 'ENG'" style="display: none;">Coverage &amp; Location</span>
                        </dt>
                        <dd class="text-zinc-200">
                            <span x-show="lang === 'BM'">Johor Bahru, Kuala Lumpur, Selangor &amp; Seluruh Malaysia</span>
                            <span x-show="lang === 'ENG'" style="display: none;">Johor Bahru, Kuala Lumpur, Selangor &amp; All of Malaysia</span>
                        </dd>
                    </div>
                </dl>

                <div class="mt-7 pt-6 border-t border-zinc-800 flex flex-wrap gap-3">
                    <a href="https://wa.me/601155886905" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 bg-[#c2410c] hover:bg-[#9a3412] text-white font-modernica font-bold text-xs uppercase tracking-wider rounded-md transition">
                        <span x-show="lang === 'BM'">WhatsApp Sekarang</span>
                        <span x-show="lang === 'ENG'" style="display: none;">WhatsApp Now</span>
                    </a>
                    <a href="mailto:info@mijdigital.my"
                       class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 bg-zinc-900 hover:bg-zinc-800 text-white font-modernica font-bold text-xs uppercase tracking-wider rounded-md border border-zinc-700 transition">
                        <span x-show="lang === 'BM'">Hantar Emel</span>
                        <span x-show="lang === 'ENG'" style="display: none;">Send Email</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5 bg-zinc-50 border border-zinc-200 rounded-xl p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-orange-700 mb-2">
                        <span x-show="lang === 'BM'">Lokasi &amp; Profil Perniagaan</span>
                        <span x-show="lang === 'ENG'" style="display: none;">Location &amp; Business Profile</span>
                    </p>
                    <h2 class="font-modernica text-xl font-black text-zinc-900 mb-2">Google Business Profile</h2>
                    <p class="text-sm text-zinc-600 leading-relaxed mb-6">
                        <span x-show="lang === 'BM'">Semak profil perniagaan berdaftar MIJ Digital ENT, ulasan pelanggan, dan pautan rasmi kami di Google.</span>
                        <span x-show="lang === 'ENG'" style="display: none;">View MIJ Digital ENT's verified business profile, client reviews, and official links on Google.</span>
                    </p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="https://share.google/6m5qfy7g6bOgKh0IL" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-bold uppercase tracking-wider rounded-md transition">
                        <span x-show="lang === 'BM'">Buka Google Business Profile</span>
                        <span x-show="lang === 'ENG'" style="display: none;">Open Google Business Profile</span>
                    </a>
                    <a href="/tools"
                       class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-white hover:bg-zinc-100 text-zinc-900 text-xs font-bold uppercase tracking-wider rounded-md border border-zinc-300 transition">
                        <span x-show="lang === 'BM'">Tools Akuntansi</span>
                        <span x-show="lang === 'ENG'" style="display: none;">Accounting Tools</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Complete Social Media Links -->
        <div id="saluran-sosial" class="pt-10 border-t border-zinc-200">
            <div class="mb-6">
                <p class="text-xs font-bold uppercase tracking-wider text-orange-700 mb-1">
                    <span x-show="lang === 'BM'">Rangkaian Media Sosial</span>
                    <span x-show="lang === 'ENG'" style="display: none;">Social Media Network</span>
                </p>
                <h2 class="font-modernica text-2xl sm:text-3xl font-black text-zinc-900">
                    <span x-show="lang === 'BM'">Semua Saluran Rasmi MIJ Digital</span>
                    <span x-show="lang === 'ENG'" style="display: none;">All Official MIJ Digital Channels</span>
                </h2>
            </div>

            <?php render_social_channels(true); ?>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>
