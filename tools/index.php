<?php
$pageTitle = 'Alat Kewangan & Operasi Percuma (Client-Side) | MIJ Digital ENT';
$pageDescription = '6 alat percuma untuk staf finance, akauntan, penjual e-commerce dan HR di Malaysia: Bank Statement Cleaner, Mini Reconciliation, Shopee/TikTok Cleaner, LHDN e-Invoice Validator, PDF Splitter dan Kalkulator ROI.';
$pageKeywords = 'bank statement cleaner malaysia, autocount csv converter, sql accounting import, lhdn e-invoice validator, shopee settlement cleaner, pdf payslip splitter, mij digital tools';
include dirname(__DIR__) . '/header.php';
?>
<link rel="stylesheet" href="/tools/assets/tools-base.css">

<main class="mij-tools-scope min-h-screen bg-white text-zinc-900 pt-28 sm:pt-36 pb-20">
    <section class="max-w-7xl mx-auto px-5 sm:px-6">
        <!-- Asymmetric Header Ledger (no eyebrow pill, no pulsing dot) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 pb-10 border-b border-zinc-200 items-end">
            <div class="lg:col-span-8">
                <h1 class="font-pena-hitam text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight text-zinc-900 leading-tight mb-4">
                    <span x-show="lang === 'BM'">6 Alat Kerja Untuk <span class="text-orange-600">Finance, Akaun &amp; Operasi</span></span>
                    <span x-show="lang === 'ENG'" style="display:none;">6 Practical Tools For <span class="text-orange-600">Finance, Accounting &amp; Ops</span></span>
                </h1>
                <p class="text-zinc-600 text-base sm:text-lg leading-relaxed max-w-2xl">
                    <span x-show="lang === 'BM'">Semua fail mutasi bank, senarai invois, slip gaji, dan data LHDN diproses terus di browser peranti anda. Tiada fail syarikat dimuat naik ke server luar.</span>
                    <span x-show="lang === 'ENG'" style="display:none;">Every bank statement, invoice sheet, payslip, and LHDN file runs locally in your browser. Sensitive company records never leave your device.</span>
                </p>
            </div>
            <div class="lg:col-span-4 bg-zinc-50 border border-zinc-200 rounded-xl p-5">
                <dl class="space-y-3 text-sm">
                    <div class="flex items-center justify-between border-b border-zinc-200 pb-2">
                        <dt class="text-zinc-600">Pemprosesan Fail</dt>
                        <dd class="font-semibold text-zinc-900">100% Client-Side</dd>
                    </div>
                    <div class="flex items-center justify-between border-b border-zinc-200 pb-2">
                        <dt class="text-zinc-600">Format Disokong</dt>
                        <dd class="font-semibold text-zinc-900">CSV, XLSX, PDF</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-zinc-600">Sasaran Akaun</dt>
                        <dd class="font-semibold text-zinc-900">AutoCount, SQL, MyInvois</dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Priority 1: Featured 2-column workbench -->
        <div class="pt-10 pb-12 border-b border-zinc-200">
            <div class="mb-6">
                <p class="text-xs font-bold uppercase tracking-wider text-orange-700 mb-1">Keutamaan 1</p>
                <h2 class="font-modernica text-2xl sm:text-3xl font-black text-zinc-900">
                    <span x-show="lang === 'BM'">Alat Teras Kewangan &amp; Rekod Bank</span>
                    <span x-show="lang === 'ENG'" style="display:none;">Core Finance &amp; Bank Reconciliation</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-[#09090b] text-white rounded-xl p-7 flex flex-col justify-between border border-zinc-800">
                    <div>
                        <p class="text-xs font-semibold text-orange-400 mb-2">Maybank, CIMB, Public Bank, RHB</p>
                        <h3 class="font-modernica text-2xl font-black text-white mb-3">Bank Statement Cleaner</h3>
                        <p class="text-sm text-zinc-300 leading-relaxed mb-6">
                            <span x-show="lang === 'BM'">Tukar CSV, Excel, atau PDF mutasi bank tempatan kepada format bersih sedia import ke AutoCount atau SQL Accounting. Membuang baris header sampah dan memisahkan Debit/Kredit secara automatik.</span>
                            <span x-show="lang === 'ENG'" style="display:none;">Convert Maybank, CIMB, Public Bank, or RHB CSV/Excel/PDF statements into clean AutoCount or SQL Accounting import files. Strips junk headers and splits Debit/Credit automatically.</span>
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-zinc-800">
                        <span class="text-xs text-zinc-400">Saved mapping &bull; Eksport CSV/XLSX</span>
                        <a href="/tools/bank-cleaner" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-[#c2410c] hover:bg-[#9a3412] text-white text-xs font-bold uppercase tracking-wider rounded-md transition">
                            Buka Bank Cleaner
                        </a>
                    </div>
                </div>

                <div class="bg-zinc-50 rounded-xl p-7 flex flex-col justify-between border border-zinc-200">
                    <div>
                        <p class="text-xs font-semibold text-orange-700 mb-2">Invois vs Mutasi Bank</p>
                        <h3 class="font-modernica text-2xl font-black text-zinc-900 mb-3">Mini Reconciliation &amp; Duplicate Checker</h3>
                        <p class="text-sm text-zinc-600 leading-relaxed mb-6">
                            <span x-show="lang === 'BM'">Muat naik senarai invois dan penyata bank. Alat ini mengira transaksi sepadan, invois belum masuk bank, serta memberi amaran indikasi bayaran ganda serta-merta.</span>
                            <span x-show="lang === 'ENG'" style="display:none;">Upload your invoice list and bank statement. Instantly diagnose matched items, unpaid invoices, and potential duplicate payments in one view.</span>
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-zinc-200">
                        <span class="text-xs text-zinc-600">Diagnosis selisih percuma &bull; Laporan Excel</span>
                        <a href="/tools/reconcile" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-bold uppercase tracking-wider rounded-md transition">
                            Buka Reconciliation
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Priority 2: Ruled ledger rows (varied composition per RHYTHM 2) -->
        <div class="pt-10 pb-12 border-b border-zinc-200">
            <div class="mb-6">
                <p class="text-xs font-bold uppercase tracking-wider text-orange-700 mb-1">Keutamaan 2</p>
                <h2 class="font-modernica text-2xl sm:text-3xl font-black text-zinc-900">
                    <span x-show="lang === 'BM'">E-Commerce &amp; Pematuhan LHDN MyInvois</span>
                    <span x-show="lang === 'ENG'" style="display:none;">E-Commerce &amp; LHDN MyInvois Compliance</span>
                </h2>
            </div>

            <div class="divide-y divide-zinc-200 border border-zinc-200 rounded-xl overflow-hidden">
                <div class="p-6 sm:p-7 bg-white flex flex-col md:flex-row md:items-center justify-between gap-5">
                    <div class="max-w-2xl">
                        <div class="text-xs font-semibold text-zinc-600 mb-1">Shopee Seller Center &amp; TikTok Shop</div>
                        <h3 class="font-modernica text-xl font-black text-zinc-900 mb-1.5">Shopee &amp; TikTok Settlement Cleaner</h3>
                        <p class="text-sm text-zinc-600 leading-relaxed">
                            <span x-show="lang === 'BM'">Pecahkan laporan payout marketplace (jualan kotor, komisen, baucar, pelarasan pos, pulangan) menjadi jadual akaun bersih yang menyamai jumlah masuk ke akaun bank.</span>
                            <span x-show="lang === 'ENG'" style="display:none;">Break down marketplace payout reports (gross sales, commissions, vouchers, shipping adjustments, refunds) into clean accounting tables matching your bank deposit.</span>
                        </p>
                    </div>
                    <a href="/tools/marketplace-cleaner" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-bold uppercase tracking-wider rounded-md transition shrink-0">
                        Buka Settlement Cleaner
                    </a>
                </div>

                <div class="p-6 sm:p-7 bg-white flex flex-col md:flex-row md:items-center justify-between gap-5">
                    <div class="max-w-2xl">
                        <div class="text-xs font-semibold text-zinc-600 mb-1">Semakan Pukal Excel / CSV</div>
                        <h3 class="font-modernica text-xl font-black text-zinc-900 mb-1.5">Validator Data LHDN e-Invoice</h3>
                        <p class="text-sm text-zinc-600 leading-relaxed">
                            <span x-show="lang === 'BM'">Imbas senarai pelanggan atau pembekal sebelum ditolak sistem MyInvois: kesan ralat nombor TIN, SSM/BRN, kod negara ISO (MYS), kod negeri, MSIC, dan alamat wajib.</span>
                            <span x-show="lang === 'ENG'" style="display:none;">Scan customer and supplier lists before MyInvois rejects them: catch invalid TIN, SSM/BRN, ISO country codes (MYS), state codes, MSIC, and missing addresses.</span>
                        </p>
                    </div>
                    <a href="/tools/einvoice-validator" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-bold uppercase tracking-wider rounded-md transition shrink-0">
                        Buka LHDN Validator
                    </a>
                </div>
            </div>
        </div>

        <!-- Priority 3: Asymmetric 7/5 split -->
        <div class="pt-10">
            <div class="mb-6">
                <p class="text-xs font-bold uppercase tracking-wider text-orange-700 mb-1">Keutamaan 3</p>
                <h2 class="font-modernica text-2xl sm:text-3xl font-black text-zinc-900">
                    <span x-show="lang === 'BM'">Operasi HR &amp; Kiraan Kos Manual</span>
                    <span x-show="lang === 'ENG'" style="display:none;">HR Operations &amp; Manual Cost ROI</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7 bg-zinc-50 border border-zinc-200 rounded-xl p-7 flex flex-col justify-between">
                    <div>
                        <p class="text-xs font-semibold text-zinc-600 mb-2">Admin &amp; HR &bull; Output ZIP</p>
                        <h3 class="font-modernica text-xl font-black text-zinc-900 mb-2">Bulk PDF Invoice &amp; Slip Gaji Splitter</h3>
                        <p class="text-sm text-zinc-600 leading-relaxed mb-6">
                            <span x-show="lang === 'BM'">Potong satu fail PDF berpuluh halaman kepada fail PDF berasingan, namakan secara automatik mengikut nombor invois atau nama pekerja di dalam dokumen, dan muat turun sebagai satu fail ZIP.</span>
                            <span x-show="lang === 'ENG'" style="display:none;">Split a multi-page PDF into individual documents, auto-name them using extracted invoice numbers or employee names, and download everything as one ZIP archive.</span>
                        </p>
                    </div>
                    <div>
                        <a href="/tools/pdf-splitter" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-bold uppercase tracking-wider rounded-md transition">
                            Buka PDF Splitter
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5 bg-white border-2 border-zinc-900 rounded-xl p-7 flex flex-col justify-between">
                    <div>
                        <p class="text-xs font-bold text-orange-700 mb-2">Untuk Pihak Pengurusan (/kira)</p>
                        <h3 class="font-modernica text-xl font-black text-zinc-900 mb-2">Kalkulator Kebocoran Kos Manual</h3>
                        <p class="text-sm text-zinc-600 leading-relaxed mb-6">
                            <span x-show="lang === 'BM'">Kira anggaran kerugian RM setahun akibat kerja key-in manual dan semakan berulang, lengkap dengan salinan teks WhatsApp dan PDF ringkasan 1 halaman.</span>
                            <span x-show="lang === 'ENG'" style="display:none;">Estimate annual RM leakage from manual data entry and repetitive checks, with a copyable management summary and 1-page PDF report.</span>
                        </p>
                    </div>
                    <div>
                        <a href="/kira" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-[#c2410c] hover:bg-[#9a3412] text-white text-xs font-bold uppercase tracking-wider rounded-md transition">
                            Buka Kalkulator (/kira)
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include dirname(__DIR__) . '/footer.php'; ?>
