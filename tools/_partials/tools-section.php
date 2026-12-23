<!-- Tools Akuntansi & Operasi Section (2.5-Section Tall Stage + Bottom-Aligned Sticky Calculator) -->
<section id="tools-akuntansi" class="py-16 sm:py-24 bg-zinc-50 text-zinc-900 border-t border-zinc-200 overflow-x-clip">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 sm:mb-14 pb-8 border-b border-zinc-200">
            <div class="max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-wider text-orange-700 mb-2">
                    <span x-show="lang === 'BM'">Alat Kerja Percuma (100% Di Browser)</span>
                    <span x-show="lang === 'ENG'" style="display: none;">Free Client-Side Workbench</span>
                </p>
                <h2 class="font-modernica text-2xl sm:text-4xl font-black text-zinc-900 tracking-tight leading-tight mb-2">
                    <span x-show="lang === 'BM'">Tools Akuntansi &amp; <span class="text-orange-600">Operasi Syarikat</span></span>
                    <span x-show="lang === 'ENG'" style="display: none;">Accounting &amp; <span class="text-orange-600">Operations Tools</span></span>
                </h2>
                <p class="text-sm sm:text-base text-zinc-600 leading-relaxed">
                    <span x-show="lang === 'BM'">Semua fail mutasi bank, senarai invois, slip gaji, dan data LHDN diproses terus di peranti anda tanpa muat naik ke server luar.</span>
                    <span x-show="lang === 'ENG'" style="display: none;">Every bank statement, invoice sheet, payslip, and LHDN file runs locally in your browser without uploading sensitive data to external servers.</span>
                </p>
            </div>
            <a href="/tools" class="inline-flex items-center gap-2.5 min-h-[44px] px-6 py-3 bg-gradient-to-r from-[#e2e8f0] via-[#f8fafc] to-[#cbd5e1] text-slate-800 hover:text-orange-600 font-modernica font-black text-xs tracking-[0.15em] uppercase rounded-full border border-white/90 shadow-[6px_6px_14px_#d1d5db,-6px_-6px_14px_#ffffff] hover:shadow-[inset_3px_3px_6px_#cbd5e1,inset_-3px_-3px_6px_#ffffff] transition-all duration-300 group whitespace-nowrap self-start md:self-auto active:scale-95">
                <span x-show="lang === 'BM'">Buka Semua 6 Tools</span>
                <span x-show="lang === 'ENG'" style="display: none;">Open All 6 Tools</span>
                <svg class="w-4 h-4 text-orange-600 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </a>
        </div>

        <!-- 2.5-Section Tall 3-Column Stage -->
        <div id="tools-parallax-stage" class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-6 items-stretch lg:min-h-[250vh]">

            <!-- Left Column: 3 Text-Only Tools distributed evenly across full 2.5 sections -->
            <div class="lg:col-span-4 flex flex-col justify-between divide-y divide-zinc-200 order-2 lg:order-1">
                <div class="py-10 lg:py-16 flex-1 flex flex-col justify-center items-start text-left">
                    <p class="text-xs font-semibold text-orange-700 mb-2">01 &bull; Maybank, CIMB, PBB, RHB</p>
                    <h3 class="font-modernica text-xl sm:text-2xl font-black text-zinc-900 mb-2">Bank Statement Cleaner</h3>
                    <p class="text-sm text-zinc-600 leading-relaxed mb-4">
                        <span x-show="lang === 'BM'">Tukar mutasi bank CSV, Excel, atau PDF ke format AutoCount dan SQL Accounting secara automatik.</span>
                        <span x-show="lang === 'ENG'" style="display: none;">Convert bank CSV, Excel, or PDF statements into AutoCount and SQL Accounting import format automatically.</span>
                    </p>
                    <a href="/tools/bank-cleaner" class="inline-flex items-center min-h-[44px] text-sm font-bold text-orange-700 hover:text-orange-800 underline-offset-4 hover:underline">
                        <span x-show="lang === 'BM'">Buka Bank Cleaner &rarr;</span>
                        <span x-show="lang === 'ENG'" style="display: none;">Open Bank Cleaner &rarr;</span>
                    </a>
                </div>

                <div class="py-10 lg:py-16 flex-1 flex flex-col justify-center items-start text-left">
                    <p class="text-xs font-semibold text-orange-700 mb-2">
                        <span x-show="lang === 'BM'">02 &bull; Invois vs Penyata Bank</span>
                        <span x-show="lang === 'ENG'" style="display: none;">02 &bull; Invoices vs Bank Statement</span>
                    </p>
                    <h3 class="font-modernica text-xl sm:text-2xl font-black text-zinc-900 mb-2">Mini Reconciliation</h3>
                    <p class="text-sm text-zinc-600 leading-relaxed mb-4">
                        <span x-show="lang === 'BM'">Kesan invois belum masuk bank serta amaran bayaran ganda dalam beberapa saat.</span>
                        <span x-show="lang === 'ENG'" style="display: none;">Spot unpaid invoices and potential duplicate payments in seconds.</span>
                    </p>
                    <a href="/tools/reconcile" class="inline-flex items-center min-h-[44px] text-sm font-bold text-orange-700 hover:text-orange-800 underline-offset-4 hover:underline">
                        <span x-show="lang === 'BM'">Buka Reconciliation &rarr;</span>
                        <span x-show="lang === 'ENG'" style="display: none;">Open Reconciliation &rarr;</span>
                    </a>
                </div>

                <div class="py-10 lg:py-16 flex-1 flex flex-col justify-center items-start text-left">
                    <p class="text-xs font-semibold text-orange-700 mb-2">03 &bull; Shopee &amp; TikTok Shop</p>
                    <h3 class="font-modernica text-xl sm:text-2xl font-black text-zinc-900 mb-2">Settlement Cleaner</h3>
                    <p class="text-sm text-zinc-600 leading-relaxed mb-4">
                        <span x-show="lang === 'BM'">Pecahkan jualan kotor, komisen, baucar, pos, dan pulangan menyamai duit masuk bank.</span>
                        <span x-show="lang === 'ENG'" style="display: none;">Break down gross sales, fees, vouchers, shipping, and refunds to match your bank payout.</span>
                    </p>
                    <a href="/tools/marketplace-cleaner" class="inline-flex items-center min-h-[44px] text-sm font-bold text-orange-700 hover:text-orange-800 underline-offset-4 hover:underline">
                        <span x-show="lang === 'BM'">Buka Settlement Cleaner &rarr;</span>
                        <span x-show="lang === 'ENG'" style="display: none;">Open Settlement Cleaner &rarr;</span>
                    </a>
                </div>
            </div>

            <!-- Center Column: Sticky Full-Viewport Frame, bottom-aligned -->
            <div class="lg:col-span-4 lg:sticky lg:top-0 lg:h-screen flex items-end justify-center pb-4 lg:pb-6 order-1 lg:order-2 py-6 lg:py-0">
                <div id="mij-calc-parallax" class="w-full max-w-[220px] sm:max-w-[250px] lg:max-w-[290px] mx-auto will-change-transform">
                    <img src="/assets/kalkulator-3d-nobg.webp"
                         alt="Kalkulator 3D MIJ Digital Tools Akuntansi"
                         width="580"
                         height="821"
                         decoding="async"
                         class="w-full h-auto object-contain mx-auto block select-none drop-shadow-[0_24px_32px_rgba(9,9,11,0.18)]">
                </div>
            </div>

            <!-- Right Column: 3 Text-Only Tools distributed evenly across full 2.5 sections -->
            <div class="lg:col-span-4 flex flex-col justify-between divide-y divide-zinc-200 order-3">
                <div class="py-10 lg:py-16 flex-1 flex flex-col justify-center items-start lg:items-end lg:text-right">
                    <p class="text-xs font-semibold text-orange-700 mb-2">04 &bull; LHDN MyInvois</p>
                    <h3 class="font-modernica text-xl sm:text-2xl font-black text-zinc-900 mb-2">
                        <span x-show="lang === 'BM'">Validator Data e-Invoice</span>
                        <span x-show="lang === 'ENG'" style="display: none;">LHDN e-Invoice Validator</span>
                    </h3>
                    <p class="text-sm text-zinc-600 leading-relaxed mb-4">
                        <span x-show="lang === 'BM'">Semak format TIN, SSM/BRN, MSIC, dan kod negara MYS sebelum muat naik.</span>
                        <span x-show="lang === 'ENG'" style="display: none;">Check TIN, SSM/BRN, MSIC, and MYS country codes before uploading to MyInvois.</span>
                    </p>
                    <a href="/tools/einvoice-validator" class="inline-flex items-center min-h-[44px] text-sm font-bold text-orange-700 hover:text-orange-800 underline-offset-4 hover:underline">
                        <span x-show="lang === 'BM'">Buka LHDN Validator &rarr;</span>
                        <span x-show="lang === 'ENG'" style="display: none;">Open LHDN Validator &rarr;</span>
                    </a>
                </div>

                <div class="py-10 lg:py-16 flex-1 flex flex-col justify-center items-start lg:items-end lg:text-right">
                    <p class="text-xs font-semibold text-orange-700 mb-2">05 &bull; Admin &amp; HR</p>
                    <h3 class="font-modernica text-xl sm:text-2xl font-black text-zinc-900 mb-2">Bulk PDF Splitter (.ZIP)</h3>
                    <p class="text-sm text-zinc-600 leading-relaxed mb-4">
                        <span x-show="lang === 'BM'">Potong PDF pukal invois atau slip gaji dan namakan fail secara automatik.</span>
                        <span x-show="lang === 'ENG'" style="display: none;">Split bulk invoice or payslip PDFs and auto-name each file inside a ZIP.</span>
                    </p>
                    <a href="/tools/pdf-splitter" class="inline-flex items-center min-h-[44px] text-sm font-bold text-orange-700 hover:text-orange-800 underline-offset-4 hover:underline">
                        <span x-show="lang === 'BM'">Buka PDF Splitter &rarr;</span>
                        <span x-show="lang === 'ENG'" style="display: none;">Open PDF Splitter &rarr;</span>
                    </a>
                </div>

                <div class="py-10 lg:py-16 flex-1 flex flex-col justify-center items-start lg:items-end lg:text-right">
                    <p class="text-xs font-semibold text-orange-700 mb-2">
                        <span x-show="lang === 'BM'">06 &bull; Untuk Pengurusan (/kira)</span>
                        <span x-show="lang === 'ENG'" style="display: none;">06 &bull; For Management (/kira)</span>
                    </p>
                    <h3 class="font-modernica text-xl sm:text-2xl font-black text-zinc-900 mb-2">
                        <span x-show="lang === 'BM'">Kalkulator Kos Manual</span>
                        <span x-show="lang === 'ENG'" style="display: none;">Manual Cost &amp; ROI Calculator</span>
                    </h3>
                    <p class="text-sm text-zinc-600 leading-relaxed mb-4">
                        <span x-show="lang === 'BM'">Kira kebocoran RM setahun dan muat turun ringkasan PDF 1 halaman.</span>
                        <span x-show="lang === 'ENG'" style="display: none;">Calculate annual RM leakage and download a 1-page management PDF summary.</span>
                    </p>
                    <a href="/kira" class="inline-flex items-center min-h-[44px] text-sm font-bold text-orange-700 hover:text-orange-800 underline-offset-4 hover:underline">
                        <span x-show="lang === 'BM'">Buka Kalkulator (/kira) &rarr;</span>
                        <span x-show="lang === 'ENG'" style="display: none;">Open Calculator (/kira) &rarr;</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>
