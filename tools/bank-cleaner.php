<?php
$pageTitle = 'Bank Statement Cleaner (Maybank, CIMB, PBB, RHB -> AutoCount / SQL) | MIJ Digital';
$pageDescription = 'Bersihkan mutasi bank Maybank, CIMB, Public Bank, RHB (CSV/Excel/PDF) kepada format sedia import AutoCount & SQL Accounting 100% di browser.';
$pageKeywords = 'bank statement cleaner malaysia, maybank csv autocount, cimb sql accounting import, bank statement converter';
include dirname(__DIR__) . '/header.php';
include __DIR__ . '/_partials/tool-shell.php';
?>
<script src="https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js" defer></script>
<script src="/tools/assets/tools-common.js" defer></script>

<main class="mij-tools-scope min-h-screen bg-white text-zinc-900 pt-28 sm:pt-36 pb-20" x-data="bankCleanerApp()" @keydown.escape.window="showEmailGate = false">
    <?php render_tool_topbar('Bank Statement Cleaner', 'Bank Statement Cleaner'); ?>

    <section class="max-w-7xl mx-auto px-5 sm:px-6">
        <div class="max-w-3xl mb-8">
            <h1 class="font-pena-hitam text-3xl sm:text-5xl font-black tracking-tight text-zinc-900 leading-tight mb-3">
                <span x-show="lang === 'BM'">Pembersih Mutasi Bank ke <span class="text-orange-600">AutoCount / SQL</span></span>
                <span x-show="lang === 'ENG'" style="display:none;">Bank Statement Cleaner for <span class="text-orange-600">AutoCount / SQL</span></span>
            </h1>
            <p class="text-zinc-600 text-sm sm:text-base leading-relaxed">
                <span x-show="lang === 'BM'">Muat naik CSV, Excel, atau PDF mutasi Maybank, CIMB, Public Bank, atau RHB. Alat ini membuang baris header sampah, menyeragamkan tarikh DD/MM/YYYY, dan memisahkan Debit/Kredit secara automatik.</span>
                <span x-show="lang === 'ENG'" style="display:none;">Drop your Maybank, CIMB, Public Bank, or RHB CSV/Excel/PDF statement. Automatically strips junk headers, normalizes DD/MM/YYYY dates, and splits Debit/Credit columns.</span>
            </p>
        </div>

        <!-- Controls & Upload -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
            <div class="lg:col-span-7 bg-white rounded-xl p-6 sm:p-8 border-2 border-dashed border-zinc-300 hover:border-orange-700 transition flex flex-col justify-between"
                 @dragover.prevent="dragging = true"
                 @dragleave.prevent="dragging = false"
                 @drop.prevent="dragging = false; handleFile($event.dataTransfer.files[0])"
                 :class="dragging ? 'border-orange-700 bg-orange-50/40' : ''">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-orange-700 mb-2">Langkah 1: Pilih Fail Mutasi Bank</p>
                    <h2 class="font-modernica text-xl font-black text-zinc-900 mb-2">Seret dan Lepas CSV, XLSX, atau PDF</h2>
                    <p class="text-sm text-zinc-600 mb-5">Fail diproses terus dalam memori browser anda. Tiada data dihantar ke server.</p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <label for="bank-file-input" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-[#c2410c] hover:bg-[#9a3412] text-white font-bold text-xs uppercase tracking-wider rounded-md cursor-pointer transition focus-within:ring-2 focus-within:ring-orange-700 focus-within:ring-offset-2">
                        <span x-show="lang === 'BM'">Pilih Fail</span>
                        <span x-show="lang === 'ENG'" style="display:none;">Choose File</span>
                        <input id="bank-file-input" type="file" accept=".csv,.xlsx,.xls,.pdf,.txt" class="sr-only" @change="handleFile($event.target.files[0])">
                    </label>
                    <button type="button" @click="loadSample()" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 bg-zinc-100 hover:bg-zinc-200 text-zinc-900 font-semibold text-xs rounded-md border border-zinc-300 transition">
                        <span x-show="lang === 'BM'">Cuba Data Contoh (Maybank)</span>
                        <span x-show="lang === 'ENG'" style="display:none;">Load Sample (Maybank)</span>
                    </button>
                    <span x-show="fileName" class="text-xs font-semibold text-emerald-800 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-md" x-text="fileName"></span>
                </div>
            </div>

            <div class="lg:col-span-5 bg-zinc-50 rounded-xl p-6 sm:p-8 border border-zinc-200 space-y-4">
                <p class="text-xs font-bold uppercase tracking-wider text-zinc-600">Langkah 2: Tetapan Bank &amp; Output</p>
                <div>
                    <label for="bank-preset-select" class="block text-xs font-bold text-zinc-800 mb-1.5">Bank Sumber</label>
                    <select id="bank-preset-select" x-model="bankPreset" @change="reprocess()" class="w-full min-h-[44px] px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-sm font-medium text-zinc-900">
                        <option value="auto">Auto-Detect (Maybank / CIMB / PBB / RHB)</option>
                        <option value="maybank">Maybank (M2U / M2E)</option>
                        <option value="cimb">CIMB Clicks / BizChannel</option>
                        <option value="pbb">Public Bank (PBe)</option>
                        <option value="rhb">RHB Reflex / Now</option>
                        <option value="custom">Custom Column Mapping</option>
                    </select>
                </div>
                <div>
                    <label for="target-format-select" class="block text-xs font-bold text-zinc-800 mb-1.5">Format Sasaran</label>
                    <select id="target-format-select" x-model="targetFormat" class="w-full min-h-[44px] px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-sm font-medium text-zinc-900">
                        <option value="autocount">AutoCount Accounting (CSV)</option>
                        <option value="sql">SQL Accounting (CSV)</option>
                        <option value="standard">Standard Clean Ledger (CSV / Excel)</option>
                    </select>
                </div>
                <div class="flex items-center justify-between pt-1">
                    <button type="button" @click="saveMapping()" class="inline-flex items-center min-h-[44px] text-xs font-bold text-orange-700 hover:underline">
                        Simpan Mapping Kolum (Saved Mapping)
                    </button>
                    <span x-show="mappingSavedMsg" x-text="mappingSavedMsg" role="status" class="text-xs text-emerald-700 font-semibold"></span>
                </div>
            </div>
        </div>

        <!-- Column Confirmation Step (before Start) -->
        <div x-show="rawHeaders.length > 0 && !confirmed" x-cloak class="bg-zinc-50 border-2 border-orange-700 rounded-xl p-6 mb-8">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-orange-700">Langkah 3: Konfirmasi Kolum Sebelum Start</p>
                    <h2 class="font-modernica text-lg font-black text-zinc-900">Sahkan Pemetaan Kolum Fail Anda</h2>
                    <p class="text-xs text-zinc-600">Sistem telah meneka kolum di bawah secara automatik. Semak atau ubah jika perlu sebelum memproses hasil muat turun.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 mb-5">
                <div>
                    <label for="map-date" class="block text-xs font-semibold text-zinc-800 mb-1">Tarikh (Date)</label>
                    <select id="map-date" x-model.number="colMap.date" class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-zinc-300 bg-white text-xs text-zinc-900">
                        <template x-for="(h, idx) in rawHeaders" :key="idx">
                            <option :value="idx" x-text="h || ('Col ' + (idx+1))"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <label for="map-desc" class="block text-xs font-semibold text-zinc-800 mb-1">Penerangan (Desc)</label>
                    <select id="map-desc" x-model.number="colMap.desc" class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-zinc-300 bg-white text-xs text-zinc-900">
                        <template x-for="(h, idx) in rawHeaders" :key="idx">
                            <option :value="idx" x-text="h || ('Col ' + (idx+1))"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <label for="map-debit" class="block text-xs font-semibold text-zinc-800 mb-1">Debit / Withdrawal</label>
                    <select id="map-debit" x-model.number="colMap.debit" class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-zinc-300 bg-white text-xs text-zinc-900">
                        <option :value="-1">Tiada (Guna Single Amt)</option>
                        <template x-for="(h, idx) in rawHeaders" :key="idx">
                            <option :value="idx" x-text="h || ('Col ' + (idx+1))"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <label for="map-credit" class="block text-xs font-semibold text-zinc-800 mb-1">Credit / Deposit</label>
                    <select id="map-credit" x-model.number="colMap.credit" class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-zinc-300 bg-white text-xs text-zinc-900">
                        <option :value="-1">Tiada (Guna Single Amt)</option>
                        <template x-for="(h, idx) in rawHeaders" :key="idx">
                            <option :value="idx" x-text="h || ('Col ' + (idx+1))"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <label for="map-amount" class="block text-xs font-semibold text-zinc-800 mb-1">Single Amount (+/-)</label>
                    <select id="map-amount" x-model.number="colMap.amount" class="w-full min-h-[44px] px-3 py-2 rounded-lg border border-zinc-300 bg-white text-xs text-zinc-900">
                        <option :value="-1">Guna Kolum Debit/Credit</option>
                        <template x-for="(h, idx) in rawHeaders" :key="idx">
                            <option :value="idx" x-text="h || ('Col ' + (idx+1))"></option>
                        </template>
                    </select>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <button type="button" @click="confirmAndProcess()" class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 bg-[#c2410c] hover:bg-[#9a3412] text-white text-xs font-bold uppercase tracking-wider rounded-md transition">
                    Sahkan Kolum &amp; Start Bersihkan
                </button>
                <button type="button" @click="saveMapping()" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 bg-white border border-zinc-300 text-zinc-800 text-xs font-semibold rounded-md">
                    Simpan Mapping
                </button>
            </div>
        </div>

        <!-- Loading State -->
        <div x-show="loading" x-cloak role="status" class="mb-6 p-4 rounded-xl bg-zinc-100 border border-zinc-300 text-zinc-800 text-sm font-semibold">
            Sedang membaca dan membersihkan baris mutasi bank...
        </div>

        <!-- Error State -->
        <div x-show="error" x-cloak role="alert" class="mb-6 p-4 rounded-xl bg-red-50 border border-red-300 text-red-800 text-sm font-medium">
            <strong class="font-bold">Gagal memproses fail:</strong> <span x-text="error"></span>
        </div>

        <!-- Empty State -->
        <div x-show="!loading && !error && cleanedRows.length === 0" class="bg-zinc-50 border border-zinc-200 rounded-xl p-8 text-center">
            <p class="font-modernica text-lg font-bold text-zinc-900 mb-1">Belum ada penyata bank dimuatkan</p>
            <p class="text-sm text-zinc-600 mb-4">Pilih fail CSV, Excel, atau PDF daripada bank anda, atau klik "Cuba Data Contoh (Maybank)" di atas untuk melihat contoh format bersih.</p>
        </div>

        <!-- Results -->
        <div x-show="!loading && cleanedRows.length > 0" x-cloak class="space-y-6">
            <!-- Summary Ledger -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-[#09090b] text-white rounded-xl p-5 border border-zinc-800">
                    <div class="text-xs text-zinc-400 font-semibold mb-1">Baris Dibersihkan</div>
                    <div class="font-modernica text-2xl sm:text-3xl font-black tabular-nums" x-text="cleanedRows.length"></div>
                    <div class="text-xs text-emerald-400 mt-1" x-text="junkRemoved + ' baris header/sampah dibuang'"></div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl p-5">
                    <div class="text-xs text-zinc-600 font-semibold mb-1">Jumlah Debit (Keluar)</div>
                    <div class="font-modernica text-xl sm:text-2xl font-black text-red-700 tabular-nums" x-text="formatRM(totalDebit)"></div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl p-5">
                    <div class="text-xs text-zinc-600 font-semibold mb-1">Jumlah Credit (Masuk)</div>
                    <div class="font-modernica text-xl sm:text-2xl font-black text-emerald-700 tabular-nums" x-text="formatRM(totalCredit)"></div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl p-5">
                    <div class="text-xs text-zinc-600 font-semibold mb-1">Bank Dikesan</div>
                    <div class="font-modernica text-lg sm:text-xl font-black text-zinc-900 uppercase" x-text="detectedBank"></div>
                    <div class="text-xs text-zinc-600 mt-1" x-text="'Format: ' + targetFormat.toUpperCase()"></div>
                </div>
            </div>

            <!-- Export Bar -->
            <div class="bg-zinc-50 border border-zinc-200 rounded-xl p-5 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div>
                    <div class="font-modernica font-black text-zinc-900 text-base">
                        <span x-show="unlocked">Fail Sedia Dimuat Turun (Penuh)</span>
                        <span x-show="!unlocked">Ekspor Penuh dengan Email Kerja</span>
                    </div>
                    <div class="text-xs text-zinc-600 mt-0.5">
                        <span x-show="unlocked">Dibuka untuk: <strong x-text="unlockedEmail"></strong></span>
                        <span x-show="!unlocked">Muat turun 10 baris pertama secara percuma, atau masukkan email kerja anda untuk eksport penuh.</span>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2.5 w-full md:w-auto">
                    <button type="button" @click="exportSample()" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-white border border-zinc-300 hover:border-zinc-500 text-zinc-900 text-xs font-bold rounded-md transition">
                        Sampel 10 Baris (CSV)
                    </button>
                    <button type="button" @click="requestFullExport('csv')" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 bg-[#c2410c] hover:bg-[#9a3412] text-white text-xs font-bold uppercase tracking-wider rounded-md transition">
                        Muat Turun CSV Penuh
                    </button>
                    <button type="button" @click="requestFullExport('xlsx')" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-bold uppercase tracking-wider rounded-md transition">
                        Excel (.XLSX)
                    </button>
                </div>
            </div>

            <!-- Email Unlock Dialog -->
            <div x-show="showEmailGate" x-cloak role="dialog" aria-modal="true" aria-labelledby="bank-gate-title" class="bg-white border-2 border-orange-700 rounded-xl p-6 shadow-lg">
                <h3 id="bank-gate-title" class="font-modernica text-lg font-black text-zinc-900 mb-1">Masukkan Email Kerja Untuk Ekspor Penuh</h3>
                <p class="text-xs text-zinc-600 mb-4">Sekali isi sahaja. Fail anda tetap diproses 100% di browser tanpa dimuat naik.</p>
                <form @submit.prevent="submitEmailGate()" class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
                    <div class="flex-1">
                        <label for="bank-email-input" class="block text-xs font-bold text-zinc-800 mb-1">Email Kerja</label>
                        <input id="bank-email-input" type="email" x-model="emailInput" required placeholder="nama@syarikat.com.my"
                               class="w-full min-h-[44px] px-3.5 py-2 rounded-lg border border-zinc-300 text-sm text-zinc-900">
                    </div>
                    <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 bg-[#c2410c] hover:bg-[#9a3412] text-white text-xs font-bold uppercase tracking-wider rounded-md">
                        Buka &amp; Muat Turun
                    </button>
                    <button type="button" @click="showEmailGate = false" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 text-xs font-semibold text-zinc-700 hover:text-zinc-900 border border-zinc-300 rounded-md">
                        Batal
                    </button>
                </form>
                <p x-show="emailError" x-text="emailError" role="alert" class="text-xs text-red-700 font-semibold mt-2"></p>
            </div>

            <!-- Preview Table -->
            <div class="bg-white border border-zinc-200 rounded-xl overflow-hidden">
                <div class="px-5 py-3.5 bg-zinc-50 border-b border-zinc-200 flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-zinc-700">Pratonton Data Bersih (20 baris terawal)</span>
                    <span class="text-xs text-zinc-600" x-text="'Menunjukkan ' + Math.min(20, cleanedRows.length) + ' daripada ' + cleanedRows.length + ' baris'"></span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead class="bg-zinc-50 text-zinc-700 border-b border-zinc-200">
                            <tr>
                                <th class="px-4 py-3 font-bold">Tarikh</th>
                                <th class="px-4 py-3 font-bold">Penerangan</th>
                                <th class="px-4 py-3 font-bold">Rujukan</th>
                                <th class="px-4 py-3 font-bold text-right">Debit (RM)</th>
                                <th class="px-4 py-3 font-bold text-right">Credit (RM)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100">
                            <template x-for="(r, idx) in cleanedRows.slice(0, 20)" :key="idx">
                                <tr class="hover:bg-zinc-50">
                                    <td class="px-4 py-2.5 font-mono text-xs whitespace-nowrap tabular-nums" x-text="r.date"></td>
                                    <td class="px-4 py-2.5 text-zinc-900 max-w-md truncate" x-text="r.desc"></td>
                                    <td class="px-4 py-2.5 text-zinc-600 font-mono text-xs" x-text="r.ref || '-'"></td>
                                    <td class="px-4 py-2.5 text-right font-mono text-red-700 tabular-nums" x-text="r.debit > 0 ? r.debit.toFixed(2) : '-'"></td>
                                    <td class="px-4 py-2.5 text-right font-mono text-emerald-700 tabular-nums" x-text="r.credit > 0 ? r.credit.toFixed(2) : '-'"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <?php render_tool_cta_banner('Hai MIJ Digital, saya baru guna Bank Statement Cleaner di mijdigital.my/tools/bank-cleaner. Saya nak tanya tentang sistem automasi akaun & rekod bank.'); ?>
</main>

<script>
function bankCleanerApp() {
    return {
        dragging: false,
        loading: false,
        fileName: '',
        bankPreset: 'auto',
        targetFormat: 'autocount',
        rawRows: [],
        rawHeaders: [],
        headerIdx: -1,
        confirmed: false,
        colMap: { date: 0, desc: 1, debit: 2, credit: 3, amount: -1, ref: -1 },
        cleanedRows: [],
        junkRemoved: 0,
        detectedBank: '-',
        totalDebit: 0,
        totalCredit: 0,
        error: '',
        emailError: '',
        mappingSavedMsg: '',
        unlocked: false,
        unlockedEmail: '',
        showEmailGate: false,
        pendingExportType: 'csv',
        emailInput: '',

        init() {
            const savedEmail = window.MIJTools?.getUnlockedEmail();
            if (savedEmail) {
                this.unlocked = true;
                this.unlockedEmail = savedEmail;
            }
            try {
                const savedMap = localStorage.getItem('mij_bank_colmap');
                if (savedMap) this.colMap = { ...this.colMap, ...JSON.parse(savedMap) };
            } catch {}
        },

        formatRM(n) { return window.MIJTools ? window.MIJTools.formatRM(n) : 'RM ' + Number(n || 0).toFixed(2); },

        saveMapping() {
            try {
                localStorage.setItem('mij_bank_colmap', JSON.stringify(this.colMap));
                this.mappingSavedMsg = 'Disimpan';
                setTimeout(() => this.mappingSavedMsg = '', 2500);
            } catch {}
        },

        async handleFile(file) {
            if (!file) return;
            this.error = '';
            this.loading = true;
            this.fileName = file.name;
            try {
                if (file.name.toLowerCase().endsWith('.pdf')) {
                    this.rawRows = await this.parsePDFStatement(file);
                } else {
                    this.rawRows = await window.MIJTools.readSpreadsheetOrCSV(file);
                }
                this.prepareColumns();
            } catch (e) {
                this.cleanedRows = [];
                this.error = e.message || String(e);
            } finally {
                this.loading = false;
            }
        },

        async parsePDFStatement(file) {
            if (typeof pdfjsLib === 'undefined') throw new Error('PDF.js belum sedia. Sila muat semula halaman.');
            pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
            const buf = await file.arrayBuffer();
            const pdf = await pdfjsLib.getDocument({ data: buf }).promise;
            const rows = [];
            for (let p = 1; p <= pdf.numPages; p++) {
                const page = await pdf.getPage(p);
                const tc = await page.getTextContent();
                const linesMap = new Map();
                for (const item of tc.items) {
                    const y = Math.round(item.transform[5] / 4) * 4;
                    if (!linesMap.has(y)) linesMap.set(y, []);
                    linesMap.get(y).push(item);
                }
                const sortedYs = Array.from(linesMap.keys()).sort((a, b) => b - a);
                for (const y of sortedYs) {
                    const lineItems = linesMap.get(y).sort((a, b) => a.transform[4] - b.transform[4]);
                    const lineStr = lineItems.map(i => i.str).join(' ').replace(/\s+/g, ' ').trim();
                    if (!lineStr) continue;
                    const m = lineStr.match(/^(\d{2}[/-]\d{2}[/-]\d{2,4}|\d{2}[-\s][A-Za-z]{3}[-\s]\d{2,4})\s+(.+?)\s+([\d,]+\.\d{2}(?:\s*(?:DR|CR))?)(?:\s+([\d,]+\.\d{2}(?:\s*(?:DR|CR))?))?$/i);
                    if (m) {
                        const date = m[1];
                        const desc = m[2];
                        const amt1 = m[3];
                        const amt2 = m[4] || '';
                        let debit = '', credit = '';
                        if (/\bDR\b/i.test(amt1) || /TRANSFER TO|PAYMENT|WITHDRAWAL|CHARGE|FEE|DEBIT/i.test(desc)) {
                            debit = amt1.replace(/DR|CR/gi, '').trim();
                        } else {
                            credit = amt1.replace(/DR|CR/gi, '').trim();
                        }
                        rows.push([date, desc, debit, credit, amt2]);
                    }
                }
            }
            if (rows.length === 0) {
                throw new Error('PDF ini mungkin berbentuk imbasan gambar (scanned) atau format jadual berbeza. Sila eksport CSV/Excel dari perbankan internet anda.');
            }
            return [['Date', 'Description', 'Debit', 'Credit', 'Balance'], ...rows];
        },

        loadSample() {
            this.error = '';
            this.fileName = 'sample_maybank_m2u_dec2026.csv';
            this.rawRows = [
                ['MALAYAN BANKING BERHAD (MAYBANK)', '', '', '', ''],
                ['ACCOUNT NO: 5140-1122-3344', '', 'STATEMENT PERIOD: 01/12/2026 - 15/12/2026', '', ''],
                ['', '', '', '', ''],
                ['Posting Date', 'Transaction Description', 'Reference No', 'Debit (RM)', 'Credit (RM)', 'Balance (RM)'],
                ['01/12/2026', 'OPENING BALANCE / BROUGHT FORWARD', '', '', '', '25,400.00'],
                ['02/12/2026', 'DUITNOW QR SETTLEMENT - KEDAI KOPI', 'DN882910', '', '1,450.00', '26,850.00'],
                ['03/12/2026', 'IBG TRANSFER TO SYARIKAT BEKALAN SDN BHD', 'INV-2026-081', '3,200.00', '', '23,650.00'],
                ['05/12/2026', 'SHOPEE EXPRESS PAYOUT BATCH 12', 'SPX-9921', '', '8,920.50', '32,570.50'],
                ['07/12/2026', 'TNB BILL PAYMENT AUTO DEBIT', 'TNB112039', '485.60', '', '32,084.90'],
                ['09/12/2026', 'FPX PAYMENT FROM CLIENT ABC TRADING', 'FPX-77412', '', '4,500.00', '36,584.90'],
                ['10/12/2026', 'BANK SERVICE CHARGE / STAMP DUTY', 'CHG001', '12.00', '', '36,572.90'],
                ['12/12/2026', 'TIKTOK SHOP SETTLEMENT MY', 'TTS-4410', '', '3,180.25', '39,753.15'],
                ['15/12/2026', 'CLOSING BALANCE', '', '', '', '39,753.15']
            ];
            this.prepareColumns();
        },

        prepareColumns() {
            if (!this.rawRows || this.rawRows.length === 0) return;
            this.confirmed = false;
            this.cleanedRows = [];
            const fullText = this.rawRows.slice(0, 10).map(r => r.join(' ')).join(' ').toUpperCase();

            let bank = this.bankPreset;
            if (bank === 'auto') {
                if (fullText.includes('MAYBANK') || fullText.includes('M2U')) bank = 'maybank';
                else if (fullText.includes('CIMB')) bank = 'cimb';
                else if (fullText.includes('PUBLIC BANK') || fullText.includes('PBE')) bank = 'pbb';
                else if (fullText.includes('RHB')) bank = 'rhb';
                else bank = 'generic';
            }
            this.detectedBank = bank;

            let headerIdx = -1;
            for (let i = 0; i < Math.min(25, this.rawRows.length); i++) {
                const rowStr = this.rawRows[i].map(c => String(c).toLowerCase()).join('|');
                if ((rowStr.includes('date') || rowStr.includes('tarikh')) &&
                    (rowStr.includes('desc') || rowStr.includes('particular') || rowStr.includes('transaction') || rowStr.includes('debit') || rowStr.includes('amount'))) {
                    headerIdx = i;
                    break;
                }
            }
            this.headerIdx = headerIdx;
            this.rawHeaders = headerIdx >= 0 ? this.rawRows[headerIdx].map(String) : (this.rawRows[0] || []).map((_, i) => 'Column ' + (i + 1));

            if (this.bankPreset !== 'custom') {
                const hdrs = this.rawHeaders.map(h => h.toLowerCase());
                const findCol = (kws) => hdrs.findIndex(h => kws.some(k => h.includes(k)));
                const dIdx = findCol(['date', 'tarikh', 'posting']);
                const descIdx = findCol(['description', 'particular', 'details', 'transaction', 'butiran']);
                const refIdx = findCol(['ref', 'cheque', 'rujukan', 'doc']);
                const debIdx = findCol(['debit', 'withdrawal', 'out', 'keluar']);
                const credIdx = findCol(['credit', 'deposit', 'in', 'masuk']);
                const amtIdx = findCol(['amount', 'jumlah']);

                this.colMap = {
                    date: dIdx >= 0 ? dIdx : 0,
                    desc: descIdx >= 0 ? descIdx : 1,
                    ref: refIdx,
                    debit: debIdx,
                    credit: credIdx,
                    amount: (debIdx < 0 && credIdx < 0 && amtIdx >= 0) ? amtIdx : -1
                };
            }
        },

        confirmAndProcess() {
            this.confirmed = true;
            this.reprocess();
            if (this.cleanedRows.length === 0 && !this.error) {
                this.error = 'Tiada baris transaksi yang sah ditemui berdasarkan kolum yang dipilih.';
            }
        },

        reprocess() {
            if (!this.rawRows || this.rawRows.length === 0) return;
            if (!this.confirmed) {
                this.prepareColumns();
                return;
            }
            const T = window.MIJTools;
            const headerIdx = this.headerIdx;
            const startRow = headerIdx >= 0 ? headerIdx + 1 : 0;

            const cleaned = [];
            let junk = headerIdx >= 0 ? headerIdx + 1 : 0;
            let sumD = 0, sumC = 0;

            for (let i = startRow; i < this.rawRows.length; i++) {
                const r = this.rawRows[i];
                const rawDate = r[this.colMap.date];
                const normDate = T.normalizeDateMY(rawDate);
                const desc = String(r[this.colMap.desc] || '').trim();
                const ref = this.colMap.ref >= 0 ? String(r[this.colMap.ref] || '').trim() : '';

                if (!/^\d{2}\/\d{2}\/\d{4}$/.test(normDate) ||
                    /^(opening|closing|brought forward|carried forward|total|balance b\/f|balance c\/f)/i.test(desc)) {
                    junk++;
                    continue;
                }

                let debit = 0, credit = 0;
                if (this.colMap.amount >= 0) {
                    const amt = T.parseAmount(r[this.colMap.amount]);
                    if (amt < 0) debit = Math.abs(amt);
                    else credit = amt;
                } else {
                    debit = this.colMap.debit >= 0 ? Math.abs(T.parseAmount(r[this.colMap.debit])) : 0;
                    credit = this.colMap.credit >= 0 ? Math.abs(T.parseAmount(r[this.colMap.credit])) : 0;
                }

                if (debit === 0 && credit === 0) {
                    junk++;
                    continue;
                }

                sumD += debit;
                sumC += credit;
                cleaned.push({ date: normDate, desc, ref, debit, credit });
            }

            this.cleanedRows = cleaned;
            this.junkRemoved = junk;
            this.totalDebit = sumD;
            this.totalCredit = sumC;
        },

        buildExportTable(rows) {
            if (this.targetFormat === 'autocount') {
                return {
                    headers: ['DocDate', 'DocNo', 'Description', 'Debit', 'Credit', 'BankCode'],
                    rows: rows.map((r, i) => [r.date, r.ref || ('BK-' + String(i + 1).padStart(4, '0')), r.desc, r.debit ? r.debit.toFixed(2) : '0.00', r.credit ? r.credit.toFixed(2) : '0.00', '310-000'])
                };
            }
            if (this.targetFormat === 'sql') {
                return {
                    headers: ['DocDate', 'Description 1', 'Description 2', 'Reference', 'Debit', 'Credit'],
                    rows: rows.map(r => [r.date, r.desc.slice(0, 80), r.desc.slice(80, 160), r.ref, r.debit ? r.debit.toFixed(2) : '0.00', r.credit ? r.credit.toFixed(2) : '0.00'])
                };
            }
            return {
                headers: ['Date', 'Description', 'Reference', 'Debit (RM)', 'Credit (RM)'],
                rows: rows.map(r => [r.date, r.desc, r.ref, r.debit ? r.debit.toFixed(2) : '0.00', r.credit ? r.credit.toFixed(2) : '0.00'])
            };
        },

        exportSample() {
            const { headers, rows } = this.buildExportTable(this.cleanedRows.slice(0, 10));
            window.MIJTools.downloadCSV(`sample_${this.targetFormat}_cleaned.csv`, headers, rows);
        },

        requestFullExport(type) {
            this.pendingExportType = type;
            if (!this.unlocked) {
                this.emailError = '';
                this.showEmailGate = true;
                return;
            }
            this.doFullExport(type);
        },

        submitEmailGate() {
            this.emailError = '';
            if (window.MIJTools.saveUnlockedEmail(this.emailInput, 'bank-cleaner')) {
                this.unlocked = true;
                this.unlockedEmail = this.emailInput.trim().toLowerCase();
                this.showEmailGate = false;
                this.doFullExport(this.pendingExportType);
            } else {
                this.emailError = 'Sila masukkan format email yang sah.';
            }
        },

        doFullExport(type) {
            const { headers, rows } = this.buildExportTable(this.cleanedRows);
            const fname = `cleaned_${this.detectedBank}_${this.targetFormat}`;
            if (type === 'xlsx') {
                window.MIJTools.downloadXLSX(fname + '.xlsx', [{ name: 'Cleaned Statement', headers, rows }]);
            } else {
                window.MIJTools.downloadCSV(fname + '.csv', headers, rows);
            }
        }
    };
}
</script>

<?php include dirname(__DIR__) . '/footer.php'; ?>
