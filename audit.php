<?php
$pageTitle = 'Free SEO, GEO & AI Website Checker | MIJ Digital ENT';
$pageDescription = 'Semak skor SEO, GEO (AI Search Readiness), Structured Data, Security Headers & Email DNS website anda secara percuma dalam beberapa saat.';
$pageKeywords = 'seo checker malaysia, geo checker, ai search readiness, semak website percuma, mij digital';
include 'header.php';
?>

<main class="min-h-screen bg-[#ffffff] text-gray-900 pt-28 sm:pt-36 pb-20"
      x-data="geoAudit()">

    <!-- Hero & URL Analyzer Form -->
    <section class="max-w-7xl mx-auto px-5 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-7 text-left">
                <h1 class="font-modernica text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight text-gray-900 leading-tight mb-4">
                    <span x-show="lang === 'ENG'">Check Your Website's <span class="text-orange-600">SEO, GEO &amp; AI</span> Score</span>
                    <span x-show="lang === 'BM'" style="display: none;">Semak Skor <span class="text-orange-600">SEO, GEO &amp; AI</span> Website Anda</span>
                </h1>
                <p class="text-gray-600 text-sm sm:text-base max-w-2xl mb-8 leading-relaxed">
                    <span x-show="lang === 'ENG'">Test how Google, ChatGPT, Perplexity, and Gemini read your website &mdash; complete with <strong>JSON-LD</strong>, <strong>Security Headers</strong>, <strong>AI robots.txt</strong>, and <strong>Email DNS (DMARC/MTA-STS)</strong> checks.</span>
                    <span x-show="lang === 'BM'" style="display: none;">Uji bagaimana Google, ChatGPT, Perplexity, dan Gemini membaca laman web anda &mdash; lengkap dengan semakan <strong>JSON-LD</strong>, <strong>Security Headers</strong>, <strong>robots.txt AI</strong>, dan <strong>Email DNS (DMARC/MTA-STS)</strong>.</span>
                </p>

                <!-- Search Box -->
                <form @submit.prevent="runAudit()" class="max-w-2xl bg-white p-2 sm:p-2.5 rounded-full shadow-[0_20px_50px_rgba(0,0,0,0.08)] border border-gray-200 flex flex-col sm:flex-row gap-2">
                    <label for="audit-url-input" class="sr-only">Website URL</label>
                    <input id="audit-url-input"
                           type="text"
                           x-model="url"
                           :placeholder="lang === 'ENG' ? 'Enter URL (e.g. https://mijdigital.my)' : 'Masukkan URL (cth: https://mijdigital.my)'"
                           placeholder="Masukkan URL (cth: https://mijdigital.my)"
                           aria-label="Website URL"
                           required
                           class="flex-1 px-5 py-3 text-sm sm:text-base text-gray-900 bg-transparent focus:outline-none rounded-full">
                    <button type="submit"
                            :disabled="loading"
                            class="px-7 py-3 bg-orange-600 hover:bg-orange-500 disabled:opacity-60 text-white font-modernica font-bold text-xs sm:text-sm uppercase tracking-wider rounded-full shadow-lg transition flex items-center justify-center gap-2 cursor-pointer whitespace-nowrap">
                        <svg x-show="loading" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" x-cloak>
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                        </svg>
                        <span x-text="loading ? (lang === 'ENG' ? 'Scanning...' : 'Mengimbas...') : (lang === 'ENG' ? 'Free Analysis →' : 'Analisis Percuma →')">Analisis Percuma →</span>
                    </button>
                </form>

                <div class="mt-4 flex flex-wrap items-center gap-3 text-xs text-gray-500">
                    <span x-show="lang === 'ENG'">Try example:</span>
                    <span x-show="lang === 'BM'" style="display: none;">Cuba contoh:</span>
                    <button type="button" @click="url = 'https://mijdigital.my'; runAudit()" class="px-3 py-1 rounded-full bg-white border border-gray-200 hover:border-orange-500 hover:text-orange-600 font-semibold transition cursor-pointer">
                        mijdigital.my
                    </button>
                </div>

                <!-- Error Message -->
                <div x-show="error" x-cloak class="max-w-2xl mt-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm font-medium" x-text="error"></div>
            </div>

            <div class="lg:col-span-5 flex justify-center lg:justify-end">
                <img src="/ornamen-3d/Card_Website_Custom.webp"
                     alt="Custom Website SEO & GEO Audit MIJ Digital"
                     width="912"
                     height="1050"
                     class="w-full max-w-[280px] sm:max-w-[400px] h-auto object-contain mx-auto block select-none">
            </div>
        </div>
    </section>

    <!-- Results Section -->
    <section x-show="result" x-cloak class="max-w-6xl mx-auto px-6 mt-12 space-y-8">

        <!-- Top Score Card -->
        <div class="bg-[#09090b] text-white rounded-3xl p-6 sm:p-10 shadow-2xl border border-white/10 relative overflow-hidden">
            <div class="absolute -top-24 -right-24 w-72 h-72 bg-orange-600/20 blur-[100px] rounded-full pointer-events-none"></div>

            <div class="relative z-10 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8">
                <div class="flex items-center gap-6">
                    <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl flex flex-col items-center justify-center font-modernica font-black shadow-xl border"
                         :class="result?.overallScore >= 90 ? 'bg-emerald-500/20 border-emerald-400/50 text-emerald-400' : (result?.overallScore >= 75 ? 'bg-orange-500/20 border-orange-400/50 text-orange-400' : 'bg-red-500/20 border-red-400/50 text-red-400')">
                        <span class="text-4xl sm:text-5xl leading-none" x-text="result?.grade"></span>
                        <span class="text-xs font-bold mt-1" x-text="result?.overallScore + '%'"></span>
                    </div>
                    <div>
                        <div class="text-xs uppercase tracking-widest text-gray-400 font-bold mb-1">Laporan SEO &amp; GEO</div>
                        <h2 class="font-modernica text-xl sm:text-2xl font-black text-white break-all" x-text="result?.url"></h2>
                        <div class="flex flex-wrap items-center gap-3 mt-2 text-xs text-gray-400">
                            <span>Skor: <strong class="text-white" x-text="result?.pointsEarned + ' / ' + result?.pointsMax + ' pts'"></strong></span>
                            <span>•</span>
                            <span>TTFB: <strong class="text-white" x-text="result?.ttfbMs + ' ms'"></strong></span>
                            <span>•</span>
                            <span>Email Security: <strong class="text-orange-400" x-text="result?.emailScore + '%'"></strong></span>
                            <template x-if="result?.cached">
                                <span class="px-2 py-0.5 rounded-full bg-white/10 text-gray-300 text-[11px]">Cached (15m)</span>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Direct Promo CTA in Score Header -->
                <div class="w-full lg:w-auto flex flex-col sm:flex-row gap-3">
                    <a :href="'https://wa.me/601155886905?text=' + encodeURIComponent('Hai MIJ Digital, saya baru semak website ' + (result?.host || '') + ' di Free Audit (Skor: ' + (result?.overallScore || 0) + '%). Saya nak bincang untuk naikkan skor SEO & GEO.')"
                       target="_blank"
                       class="px-6 py-3.5 bg-orange-600 hover:bg-orange-500 text-white font-bold text-xs uppercase tracking-wider rounded-full shadow-lg transition text-center whitespace-nowrap">
                        Baiki Bersama MIJ Digital →
                    </a>
                    <a href="/pricing"
                       class="px-6 py-3.5 bg-white/10 hover:bg-white/20 text-white font-bold text-xs uppercase tracking-wider rounded-full border border-white/15 transition text-center whitespace-nowrap">
                        Lihat Pakej
                    </a>
                </div>
            </div>

            <!-- Area Breakdown Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-8 relative z-10">
                <template x-for="area in result?.areas || []" :key="area.name">
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-4">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-bold text-gray-300" x-text="area.name"></span>
                            <span class="text-sm font-black"
                                  :class="area.score >= 90 ? 'text-emerald-400' : (area.score >= 70 ? 'text-orange-400' : 'text-red-400')"
                                  x-text="area.score + '%'"></span>
                        </div>
                        <div class="w-full h-2 bg-white/10 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500"
                                 :class="area.score >= 90 ? 'bg-emerald-500' : (area.score >= 70 ? 'bg-orange-500' : 'bg-red-500')"
                                 :style="`width: ${area.score}%`"></div>
                        </div>
                        <div class="text-[11px] text-gray-400 mt-2" x-text="`${area.passed} lulus · ${area.failed} isu`"></div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Priority Fixes -->
        <div x-show="result?.priorityFixes?.length > 0" class="bg-white rounded-3xl p-6 sm:p-8 shadow-lg border border-gray-200">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-orange-600">Keutamaan Pembaikan</span>
                    <h3 class="font-modernica text-2xl font-black text-gray-900 mt-1">Isu Yang Perlu Dibaiki (<span x-text="result?.priorityFixes?.length"></span>)</h3>
                </div>
            </div>

            <div class="space-y-4">
                <template x-for="(item, idx) in result?.priorityFixes || []" :key="idx">
                    <div class="p-4 sm:p-5 rounded-2xl border border-red-100 bg-red-50/40">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase"
                                      :class="item.severity === 'Severe' ? 'bg-red-600 text-white' : (item.severity === 'Medium' ? 'bg-orange-500 text-white' : 'bg-gray-700 text-white')"
                                      x-text="item.severity"></span>
                                <span class="text-xs font-bold text-gray-500" x-text="item.area"></span>
                            </div>
                            <span class="text-xs font-bold text-red-600" x-text="'-' + item.weight + ' pts'"></span>
                        </div>
                        <h4 class="font-bold text-gray-900 text-sm sm:text-base" x-text="item.title"></h4>
                        <p class="text-xs text-gray-600 mt-1" x-text="item.detail"></p>
                        <p class="text-xs text-emerald-700 font-semibold mt-2" x-text="'Cadangan: ' + item.fix"></p>
                    </div>
                </template>
            </div>
        </div>

        <!-- Email Security (Scored Separately) -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-lg border border-gray-200">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-gray-500">Keselamatan E-mel Domain</span>
                    <h3 class="font-modernica text-xl font-black text-gray-900">Email Security (SPF, DMARC, MTA-STS)</h3>
                </div>
                <span class="text-2xl font-black"
                      :class="result?.emailScore === 100 ? 'text-emerald-600' : 'text-orange-600'"
                      x-text="result?.emailScore + '%'"></span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <template x-for="(ec, i) in result?.emailChecks || []" :key="i">
                    <div class="p-4 rounded-2xl border" :class="ec.passed ? 'border-emerald-200 bg-emerald-50/50' : 'border-orange-200 bg-orange-50/50'">
                        <div class="flex items-center justify-between mb-1">
                            <span class="font-bold text-sm text-gray-900" x-text="ec.title"></span>
                            <span class="text-xs font-black" :class="ec.passed ? 'text-emerald-600' : 'text-orange-600'" x-text="ec.passed ? 'PASS' : 'FAIL'"></span>
                        </div>
                        <p class="text-xs text-gray-600" x-text="ec.detail"></p>
                    </div>
                </template>
            </div>
        </div>

        <!-- Full Audit Checklist -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-lg border border-gray-200">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <h3 class="font-modernica text-xl font-black text-gray-900">Audit Penuh (<span x-text="result?.allChecks?.length"></span> Semakan)</h3>
                <div class="flex gap-2">
                    <button type="button" @click="filter = 'all'" :class="filter === 'all' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700'" class="px-3.5 py-1.5 rounded-full text-xs font-bold cursor-pointer">Semua</button>
                    <button type="button" @click="filter = 'fail'" :class="filter === 'fail' ? 'bg-red-600 text-white' : 'bg-gray-100 text-gray-700'" class="px-3.5 py-1.5 rounded-full text-xs font-bold cursor-pointer">Gagal</button>
                    <button type="button" @click="filter = 'pass'" :class="filter === 'pass' ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700'" class="px-3.5 py-1.5 rounded-full text-xs font-bold cursor-pointer">Lulus</button>
                </div>
            </div>

            <div class="divide-y divide-gray-100">
                <template x-for="(chk, idx) in filteredChecks()" :key="idx">
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full shrink-0" :class="chk.passed ? 'bg-emerald-500' : 'bg-red-500'"></span>
                                <span class="font-bold text-sm text-gray-900" x-text="chk.title"></span>
                            </div>
                            <p class="text-xs text-gray-500 pl-4 mt-0.5" x-text="chk.detail"></p>
                        </div>
                        <div class="flex items-center gap-2 pl-4 sm:pl-0 shrink-0">
                            <span class="text-[11px] font-semibold text-gray-400" x-text="chk.area"></span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold"
                                  :class="chk.passed ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700'"
                                  x-text="chk.passed ? 'LULUS' : 'GAGAL'"></span>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Promotional Conversion Banner -->
        <div class="bg-gradient-to-br from-orange-600 to-orange-500 text-white rounded-3xl p-8 sm:p-10 shadow-xl flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
            <div>
                <h3 class="font-modernica text-2xl sm:text-3xl font-black mb-2">Nak Website Anda Skor 95%+ &amp; Mesra AI Search?</h3>
                <p class="text-orange-100 text-sm sm:text-base max-w-2xl">
                    MIJ Digital ENT membina dan mengoptimumkan website supaya laju, selamat, dan mudah dicadangkan oleh Google, ChatGPT, serta Perplexity.
                </p>
            </div>
            <a :href="'https://wa.me/601155886905?text=' + encodeURIComponent('Hai MIJ Digital, saya nak tempah servis optimasi/bina website. Hasil audit ' + (result?.host || '') + ': ' + (result?.overallScore || 0) + '%.')"
               target="_blank"
               class="px-8 py-4 bg-white text-orange-600 hover:bg-gray-100 font-modernica font-black text-xs uppercase tracking-wider rounded-full shadow-lg transition whitespace-nowrap">
                Konsultasi WhatsApp Percuma →
            </a>
        </div>
    </section>

    <!-- 3 Animated WebP Explainers (SEO, AEO, GEO) -->
    <section class="max-w-7xl mx-auto px-5 sm:px-6 mt-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 sm:gap-6">
            <div class="flex flex-col">
                <img src="/assets/seo.webp" alt="Apa itu SEO" width="450" height="800" loading="lazy" class="w-full max-h-[380px] sm:max-h-[300px] object-contain mb-4">
                <span class="text-[11px] font-black uppercase tracking-widest text-orange-600 mb-1">01 &middot; SEO</span>
                <h2 class="font-modernica font-bold text-lg text-gray-900 mb-1.5">Search Engine Optimization</h2>
                <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                    <span x-show="lang === 'ENG'">Optimizing technical structure, meta tags, speed, and backlinks so your site ranks higher on Google Search.</span>
                    <span x-show="lang === 'BM'">Mengoptimumkan struktur teknikal, meta tag, kelajuan, dan pautan supaya website anda berada di kedudukan teratas Google Search.</span>
                </p>
            </div>

            <div class="flex flex-col">
                <img src="/assets/aeo.webp" alt="Apa itu AEO" width="450" height="800" loading="lazy" class="w-full max-h-[380px] sm:max-h-[300px] object-contain mb-4">
                <span class="text-[11px] font-black uppercase tracking-widest text-orange-600 mb-1">02 &middot; AEO</span>
                <h2 class="font-modernica font-bold text-lg text-gray-900 mb-1.5">Answer Engine Optimization</h2>
                <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                    <span x-show="lang === 'ENG'">Structuring clear answers and FAQ schema so Google AI Overviews and voice assistants quote your content directly.</span>
                    <span x-show="lang === 'BM'">Menyusun jawapan terus dan schema FAQ berstruktur supaya Google AI Overviews dan pembantu suara memetik jawapan anda secara langsung.</span>
                </p>
            </div>

            <div class="flex flex-col">
                <img src="/assets/geo.webp" alt="Apa itu GEO" width="450" height="800" loading="lazy" class="w-full max-h-[380px] sm:max-h-[300px] object-contain mb-4">
                <span class="text-[11px] font-black uppercase tracking-widest text-orange-600 mb-1">03 &middot; GEO</span>
                <h2 class="font-modernica font-bold text-lg text-gray-900 mb-1.5">Generative Engine Optimization</h2>
                <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                    <span x-show="lang === 'ENG'">Making your brand readable and citable by ChatGPT, Perplexity, and Gemini through entity authority and llms.txt.</span>
                    <span x-show="lang === 'BM'">Menjadikan jenama anda mudah dibaca dan dirujuk oleh ChatGPT, Perplexity, serta Gemini melalui autoriti entiti dan llms.txt.</span>
                </p>
            </div>
        </div>
    </section>
</main>

<script>
function geoAudit() {
    return {
        url: '',
        loading: false,
        error: '',
        result: null,
        filter: 'all',
        async runAudit() {
            this.error = '';
            if (!this.url.trim()) return;
            this.loading = true;
            try {
                const res = await fetch('/audit-api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ url: this.url.trim() })
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                    this.error = data.error || 'Gagal menjalankan audit.';
                } else {
                    this.result = data;
                    this.filter = 'all';
                }
            } catch (e) {
                this.error = 'Ralat sambungan ke pelayan audit. Sila cuba lagi.';
            } finally {
                this.loading = false;
            }
        },
        filteredChecks() {
            if (!this.result || !this.result.allChecks) return [];
            if (this.filter === 'fail') return this.result.allChecks.filter(c => !c.passed);
            if (this.filter === 'pass') return this.result.allChecks.filter(c => c.passed);
            return this.result.allChecks;
        }
    };
}
</script>

<?php include 'footer.php'; ?>
