<!-- Tools Akuntansi & Operasi Section -->
<section id="tools-akuntansi" class="py-16 sm:py-20 bg-zinc-50 text-zinc-900 border-t border-zinc-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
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
            <a href="/tools" class="inline-flex items-center justify-center min-h-[44px] px-6 py-3 bg-[#c2410c] hover:bg-[#9a3412] text-white font-modernica font-bold text-xs uppercase tracking-wider rounded-md transition shrink-0 self-start md:self-auto">
                <span x-show="lang === 'BM'">Buka Semua 6 Tools</span>
                <span x-show="lang === 'ENG'" style="display: none;">Open All 6 Tools</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <a href="/tools/bank-cleaner" class="block bg-white border border-zinc-200 hover:border-orange-700 rounded-xl p-5 transition">
                <p class="text-xs font-semibold text-orange-700 mb-1">Maybank, CIMB, PBB, RHB</p>
                <h3 class="font-modernica text-lg font-black text-zinc-900 mb-1.5">Bank Statement Cleaner</h3>
                <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed">Tukar mutasi bank CSV, Excel, atau PDF ke format AutoCount dan SQL Accounting.</p>
            </a>

            <a href="/tools/reconcile" class="block bg-white border border-zinc-200 hover:border-orange-700 rounded-xl p-5 transition">
                <p class="text-xs font-semibold text-orange-700 mb-1">Invois vs Penyata Bank</p>
                <h3 class="font-modernica text-lg font-black text-zinc-900 mb-1.5">Mini Reconciliation</h3>
                <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed">Kesan invois belum masuk bank serta amaran bayaran ganda dalam beberapa saat.</p>
            </a>

            <a href="/tools/marketplace-cleaner" class="block bg-white border border-zinc-200 hover:border-orange-700 rounded-xl p-5 transition">
                <p class="text-xs font-semibold text-orange-700 mb-1">Shopee &amp; TikTok Shop</p>
                <h3 class="font-modernica text-lg font-black text-zinc-900 mb-1.5">Settlement Cleaner</h3>
                <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed">Pecahkan jualan kotor, komisen, baucar, pos, dan pulangan menyamai duit masuk bank.</p>
            </a>

            <a href="/tools/einvoice-validator" class="block bg-white border border-zinc-200 hover:border-orange-700 rounded-xl p-5 transition">
                <p class="text-xs font-semibold text-orange-700 mb-1">LHDN MyInvois</p>
                <h3 class="font-modernica text-lg font-black text-zinc-900 mb-1.5">Validator Data e-Invoice</h3>
                <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed">Semak format TIN, SSM/BRN, MSIC, dan kod negara MYS sebelum muat naik.</p>
            </a>

            <a href="/tools/pdf-splitter" class="block bg-white border border-zinc-200 hover:border-orange-700 rounded-xl p-5 transition">
                <p class="text-xs font-semibold text-orange-700 mb-1">Admin &amp; HR</p>
                <h3 class="font-modernica text-lg font-black text-zinc-900 mb-1.5">Bulk PDF Splitter (.ZIP)</h3>
                <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed">Potong PDF pukal invois atau slip gaji dan namakan fail secara automatik.</p>
            </a>

            <a href="/kira" class="block bg-[#09090b] text-white border border-zinc-800 hover:border-orange-500 rounded-xl p-5 transition">
                <p class="text-xs font-semibold text-orange-400 mb-1">Untuk Pengurusan (/kira)</p>
                <h3 class="font-modernica text-lg font-black text-white mb-1.5">Kalkulator Kos Manual</h3>
                <p class="text-xs sm:text-sm text-zinc-300 leading-relaxed">Kira kebocoran RM setahun dan muat turun ringkasan PDF 1 halaman.</p>
            </a>
        </div>
    </div>
</section>
