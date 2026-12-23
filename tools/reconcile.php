<?php
$pageTitle = 'Mini Reconciliation & Duplicate Payment Checker | MIJ Digital ENT';
$pageDescription = 'Bandingkan senarai invois dengan mutasi bank dalam browser. Kesan transaksi sepadan, belum masuk, dan indikasi bayar ganda (duplicate payment).';
$pageKeywords = 'bank reconciliation tool malaysia, duplicate payment detector, invoice vs bank statement checker, mij digital';
include dirname(__DIR__) . '/header.php';
include __DIR__ . '/_partials/tool-shell.php';
?>
<script src="https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js" defer></script>
<script src="/tools/assets/tools-common.js" defer></script>

<main class="mij-tools-scope min-h-screen bg-white text-zinc-900 pt-28 sm:pt-36 pb-20" x-data="reconcileApp()">
    <?php render_tool_topbar('Mini Reconciliation & Duplicate Checker', 'Mini Reconciliation & Duplicate Checker'); ?>

    <section class="max-w-7xl mx-auto px-5 sm:px-6">
        <div class="max-w-3xl mb-8">
            <h1 class="font-pena-hitam text-3xl sm:text-5xl font-black tracking-tight text-zinc-900 leading-tight mb-3">
                <span x-show="lang === 'BM'">Mini Reconciliation &amp; <span class="text-orange-600">Detektor Bayar Ganda</span></span>
                <span x-show="lang === 'ENG'" style="display:none;">Mini Reconciliation &amp; <span class="text-orange-600">Duplicate Checker</span></span>
            </h1>
            <p class="text-zinc-600 text-sm sm:text-base leading-relaxed">
                <span x-show="lang === 'BM'">Muat naik 2 fail (Senarai Invois/Akaun vs Mutasi Bank): diagnosis jumlah selisih, rekod belum masuk, dan amaran bayaran ganda 100% percuma di browser anda.</span>
                <span x-show="lang === 'ENG'" style="display:none;">Upload 2 files (Invoice List vs Bank Statement): get an instant free diagnosis of matched items, missing payments, and duplicate payment alerts right in your browser.</span>
            </p>
        </div>

        <!-- Dual Upload -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="bg-white rounded-xl p-6 border-2 border-dashed border-zinc-300 hover:border-orange-700 transition">
                <p class="text-xs font-bold uppercase tracking-wider text-orange-700 mb-1">Fail 1: Senarai Invois / Buku Akaun</p>
                <h2 class="font-modernica text-lg font-black text-zinc-900 mb-2">Upload CSV / XLSX Invois</h2>
                <p class="text-xs text-zinc-600 mb-4">Kolum dijangka: Tarikh, No. Invois / Rujukan, Penerangan/Pelanggan, Jumlah (RM).</p>
                <div class="flex flex-wrap items-center gap-3">
                    <label for="rec-inv-input" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-bold uppercase tracking-wider rounded-md cursor-pointer transition focus-within:ring-2 focus-within:ring-orange-700 focus-within:ring-offset-2">
                        Pilih Fail Invois
                        <input id="rec-inv-input" type="file" accept=".csv,.xlsx,.xls" class="sr-only" @change="loadFile(1, $event.target.files[0])">
                    </label>
                    <span x-show="invFileName" class="text-xs font-semibold text-emerald-800 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-md" x-text="invFileName + ' (' + Math.max(0, invRaw.length - 1) + ' baris)'"></span>
                </div>
                <div x-show="invHeaders.length > 0" x-cloak class="mt-4 pt-4 border-t border-zinc-200 grid grid-cols-2 gap-2.5">
                    <div>
                        <label for="rec-inv-date" class="block text-xs font-semibold text-zinc-700 mb-1">Kolum Tarikh</label>
                        <select id="rec-inv-date" x-model.number="invMap.date" class="w-full min-h-[44px] px-2.5 py-1.5 rounded-md border border-zinc-300 bg-white text-xs">
                            <template x-for="(h, i) in invHeaders" :key="i"><option :value="i" x-text="h"></option></template>
                        </select>
                    </div>
                    <div>
                        <label for="rec-inv-ref" class="block text-xs font-semibold text-zinc-700 mb-1">Kolum No. Invois</label>
                        <select id="rec-inv-ref" x-model.number="invMap.ref" class="w-full min-h-[44px] px-2.5 py-1.5 rounded-md border border-zinc-300 bg-white text-xs">
                            <template x-for="(h, i) in invHeaders" :key="i"><option :value="i" x-text="h"></option></template>
                        </select>
                    </div>
                    <div>
                        <label for="rec-inv-desc" class="block text-xs font-semibold text-zinc-700 mb-1">Kolum Pelanggan/Desc</label>
                        <select id="rec-inv-desc" x-model.number="invMap.desc" class="w-full min-h-[44px] px-2.5 py-1.5 rounded-md border border-zinc-300 bg-white text-xs">
                            <template x-for="(h, i) in invHeaders" :key="i"><option :value="i" x-text="h"></option></template>
                        </select>
                    </div>
                    <div>
                        <label for="rec-inv-amt" class="block text-xs font-semibold text-zinc-700 mb-1">Kolum Jumlah (RM)</label>
                        <select id="rec-inv-amt" x-model.number="invMap.amt" class="w-full min-h-[44px] px-2.5 py-1.5 rounded-md border border-zinc-300 bg-white text-xs">
                            <template x-for="(h, i) in invHeaders" :key="i"><option :value="i" x-text="h"></option></template>
                        </select>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 border-2 border-dashed border-zinc-300 hover:border-orange-700 transition">
                <p class="text-xs font-bold uppercase tracking-wider text-orange-700 mb-1">Fail 2: Mutasi Bank</p>
                <h2 class="font-modernica text-lg font-black text-zinc-900 mb-2">Upload CSV / XLSX Bank</h2>
                <p class="text-xs text-zinc-600 mb-4">Kolum dijangka: Tarikh, Penerangan/Rujukan, Debit / Credit / Amount.</p>
                <div class="flex flex-wrap items-center gap-3">
                    <label for="rec-bank-input" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-bold uppercase tracking-wider rounded-md cursor-pointer transition focus-within:ring-2 focus-within:ring-orange-700 focus-within:ring-offset-2">
                        Pilih Fail Bank
                        <input id="rec-bank-input" type="file" accept=".csv,.xlsx,.xls" class="sr-only" @change="loadFile(2, $event.target.files[0])">
                    </label>
                    <span x-show="bankFileName" class="text-xs font-semibold text-emerald-800 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-md" x-text="bankFileName + ' (' + Math.max(0, bankRaw.length - 1) + ' baris)'"></span>
                </div>
                <div x-show="bankHeaders.length > 0" x-cloak class="mt-4 pt-4 border-t border-zinc-200 grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    <div>
                        <label for="rec-bank-date" class="block text-xs font-semibold text-zinc-700 mb-1">Kolum Tarikh</label>
                        <select id="rec-bank-date" x-model.number="bankMap.date" class="w-full min-h-[44px] px-2.5 py-1.5 rounded-md border border-zinc-300 bg-white text-xs">
                            <template x-for="(h, i) in bankHeaders" :key="i"><option :value="i" x-text="h"></option></template>
                        </select>
                    </div>
                    <div>
                        <label for="rec-bank-desc" class="block text-xs font-semibold text-zinc-700 mb-1">Kolum Penerangan</label>
                        <select id="rec-bank-desc" x-model.number="bankMap.desc" class="w-full min-h-[44px] px-2.5 py-1.5 rounded-md border border-zinc-300 bg-white text-xs">
                            <template x-for="(h, i) in bankHeaders" :key="i"><option :value="i" x-text="h"></option></template>
                        </select>
                    </div>
                    <div>
                        <label for="rec-bank-amt" class="block text-xs font-semibold text-zinc-700 mb-1">Kolum Jumlah (RM)</label>
                        <select id="rec-bank-amt" x-model.number="bankMap.amt" class="w-full min-h-[44px] px-2.5 py-1.5 rounded-md border border-zinc-300 bg-white text-xs">
                            <template x-for="(h, i) in bankHeaders" :key="i"><option :value="i" x-text="h"></option></template>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3 mb-8">
            <button type="button" @click="runReconcile()" :disabled="invRaw.length < 2 || bankRaw.length < 2"
                    class="inline-flex items-center justify-center min-h-[44px] px-7 py-2.5 bg-[#c2410c] hover:bg-[#9a3412] disabled:opacity-40 text-white font-modernica font-bold text-xs sm:text-sm uppercase tracking-wider rounded-md transition">
                Sahkan Kolum &amp; Semak Padanan
            </button>
            <button type="button" @click="loadSample()" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-zinc-100 hover:bg-zinc-200 text-zinc-900 font-semibold text-xs rounded-md border border-zinc-300 transition">
                Cuba Data Contoh (Ada Selisih &amp; Bayar Ganda)
            </button>
        </div>

        <!-- Loading & Error -->
        <div x-show="loading" x-cloak role="status" class="mb-6 p-4 rounded-xl bg-zinc-100 border border-zinc-300 text-zinc-800 text-sm font-semibold">
            Sedang membaca dan memadankan rekod invois dengan mutasi bank...
        </div>
        <div x-show="error" x-cloak role="alert" class="mb-6 p-4 rounded-xl bg-red-50 border border-red-300 text-red-800 text-sm font-medium">
            <strong class="font-bold">Ralat Fail:</strong> <span x-text="error"></span>
        </div>

        <!-- Empty State -->
        <div x-show="!loading && !done" class="bg-zinc-50 border border-zinc-200 rounded-xl p-8 text-center">
            <p class="font-modernica text-lg font-bold text-zinc-900 mb-1">Muat naik kedua-dua fail untuk memulakan semakan</p>
            <p class="text-sm text-zinc-600">Pilih fail Invois dan fail Bank di atas, atau tekan "Cuba Data Contoh" untuk menguji pengesanan bayaran ganda.</p>
        </div>

        <!-- Diagnosis Results -->
        <div x-show="done" x-cloak class="space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-5">
                    <div class="text-xs font-bold text-emerald-900 mb-1">Sepadan (Matched)</div>
                    <div class="font-modernica text-2xl font-black text-emerald-800 tabular-nums" x-text="matched.length + ' rekod'"></div>
                    <div class="text-xs font-semibold text-emerald-800 mt-1 tabular-nums" x-text="formatRM(sumMatched)"></div>
                </div>
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-5">
                    <div class="text-xs font-bold text-amber-900 mb-1">Invois Belum Masuk Bank</div>
                    <div class="font-modernica text-2xl font-black text-amber-800 tabular-nums" x-text="unmatchedInv.length + ' invois'"></div>
                    <div class="text-xs font-semibold text-amber-800 mt-1 tabular-nums" x-text="formatRM(sumUnmatchedInv)"></div>
                </div>
                <div class="bg-zinc-50 border border-zinc-300 rounded-xl p-5">
                    <div class="text-xs font-bold text-zinc-800 mb-1">Rekod Bank Tanpa Invois</div>
                    <div class="font-modernica text-2xl font-black text-zinc-900 tabular-nums" x-text="unmatchedBank.length + ' transaksi'"></div>
                    <div class="text-xs font-semibold text-zinc-700 mt-1 tabular-nums" x-text="formatRM(sumUnmatchedBank)"></div>
                </div>
                <div class="bg-red-50 border-2 border-red-300 rounded-xl p-5">
                    <div class="text-xs font-bold text-red-900 mb-1">Amaran Bayar Ganda</div>
                    <div class="font-modernica text-2xl font-black text-red-700 tabular-nums" x-text="duplicates.length + ' kes'"></div>
                    <div class="text-xs font-semibold text-red-800 mt-1 tabular-nums" x-text="formatRM(sumDuplicates) + ' berisiko'"></div>
                </div>
            </div>

            <!-- Lead Hook for Full Table & Excel Export -->
            <div x-show="!unlocked" class="bg-[#09090b] text-white rounded-xl p-6 sm:p-8 border border-zinc-800 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-orange-400 mb-1">Diagnosis Percuma Selesai</p>
                    <h3 class="font-modernica text-xl sm:text-2xl font-black mb-1">Buka Senarai Baris Terperinci &amp; Laporan Excel</h3>
                    <p class="text-xs sm:text-sm text-zinc-300">Masukkan email kerja anda untuk melihat setiap baris yang selisih atau bayar ganda dan muat turun laporan <code>.xlsx</code>.</p>
                </div>
                <form @submit.prevent="unlockReport()" class="flex flex-col sm:flex-row gap-2.5 w-full lg:w-auto items-stretch sm:items-end">
                    <div>
                        <label for="rec-email-input" class="block text-xs font-semibold text-zinc-300 mb-1">Email Kerja</label>
                        <input id="rec-email-input" type="email" x-model="emailInput" required placeholder="akaun@syarikat.com.my"
                               class="w-full sm:w-64 min-h-[44px] px-4 py-2 rounded-md bg-white text-zinc-900 text-xs sm:text-sm">
                    </div>
                    <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 bg-[#c2410c] hover:bg-[#9a3412] text-white text-xs font-bold uppercase tracking-wider rounded-md whitespace-nowrap">
                        Buka Laporan Penuh
                    </button>
                </form>
            </div>

            <!-- Full Discrepancy Tabs (Unlocked) -->
            <div x-show="unlocked" x-cloak class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div role="tablist" aria-label="Kategori padanan" class="flex flex-wrap gap-2">
                        <button type="button" role="tab" :aria-selected="activeTab === 'duplicates'" @click="activeTab = 'duplicates'"
                                :class="activeTab === 'duplicates' ? 'bg-red-700 text-white' : 'bg-zinc-100 text-zinc-800 border border-zinc-300'"
                                class="min-h-[44px] px-4 py-2 rounded-md text-xs font-bold">
                            Bayar Ganda (<span x-text="duplicates.length"></span>)
                        </button>
                        <button type="button" role="tab" :aria-selected="activeTab === 'unmatchedInv'" @click="activeTab = 'unmatchedInv'"
                                :class="activeTab === 'unmatchedInv' ? 'bg-amber-700 text-white' : 'bg-zinc-100 text-zinc-800 border border-zinc-300'"
                                class="min-h-[44px] px-4 py-2 rounded-md text-xs font-bold">
                            Invois Belum Masuk (<span x-text="unmatchedInv.length"></span>)
                        </button>
                        <button type="button" role="tab" :aria-selected="activeTab === 'unmatchedBank'" @click="activeTab = 'unmatchedBank'"
                                :class="activeTab === 'unmatchedBank' ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-800 border border-zinc-300'"
                                class="min-h-[44px] px-4 py-2 rounded-md text-xs font-bold">
                            Bank Tanpa Invois (<span x-text="unmatchedBank.length"></span>)
                        </button>
                        <button type="button" role="tab" :aria-selected="activeTab === 'matched'" @click="activeTab = 'matched'"
                                :class="activeTab === 'matched' ? 'bg-emerald-700 text-white' : 'bg-zinc-100 text-zinc-800 border border-zinc-300'"
                                class="min-h-[44px] px-4 py-2 rounded-md text-xs font-bold">
                            Sepadan (<span x-text="matched.length"></span>)
                        </button>
                    </div>
                    <button type="button" @click="downloadExcel()" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-bold uppercase tracking-wider rounded-md">
                        Muat Turun Laporan Excel (.XLSX)
                    </button>
                </div>

                <div class="bg-white border border-zinc-200 rounded-xl overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm" x-show="activeTab === 'duplicates'">
                        <thead class="bg-red-50 text-red-900 border-b border-red-200">
                            <tr>
                                <th class="px-4 py-3 font-bold">Sumber</th>
                                <th class="px-4 py-3 font-bold">Tarikh</th>
                                <th class="px-4 py-3 font-bold">Penerangan / Rujukan</th>
                                <th class="px-4 py-3 font-bold text-right">Jumlah (RM)</th>
                                <th class="px-4 py-3 font-bold">Nota</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100">
                            <template x-for="(d, i) in duplicates" :key="i">
                                <tr>
                                    <td class="px-4 py-2.5 font-semibold" x-text="d.source"></td>
                                    <td class="px-4 py-2.5 font-mono text-xs tabular-nums" x-text="d.date"></td>
                                    <td class="px-4 py-2.5" x-text="d.desc"></td>
                                    <td class="px-4 py-2.5 text-right font-mono font-bold text-red-700 tabular-nums" x-text="d.amount.toFixed(2)"></td>
                                    <td class="px-4 py-2.5 text-xs text-red-800" x-text="d.note"></td>
                                </tr>
                            </template>
                            <tr x-show="duplicates.length === 0"><td colspan="5" class="px-4 py-6 text-center text-zinc-600">Tiada bayaran ganda dikesan.</td></tr>
                        </tbody>
                    </table>

                    <table class="w-full text-left text-xs sm:text-sm" x-show="activeTab === 'unmatchedInv'">
                        <thead class="bg-amber-50 text-amber-900 border-b border-amber-200">
                            <tr>
                                <th class="px-4 py-3 font-bold">Tarikh Invois</th>
                                <th class="px-4 py-3 font-bold">No. Invois / Rujukan</th>
                                <th class="px-4 py-3 font-bold">Pelanggan / Penerangan</th>
                                <th class="px-4 py-3 font-bold text-right">Jumlah (RM)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100">
                            <template x-for="(r, i) in unmatchedInv" :key="i">
                                <tr>
                                    <td class="px-4 py-2.5 font-mono text-xs tabular-nums" x-text="r.date"></td>
                                    <td class="px-4 py-2.5 font-mono text-xs" x-text="r.ref"></td>
                                    <td class="px-4 py-2.5" x-text="r.desc"></td>
                                    <td class="px-4 py-2.5 text-right font-mono font-bold tabular-nums" x-text="r.amount.toFixed(2)"></td>
                                </tr>
                            </template>
                            <tr x-show="unmatchedInv.length === 0"><td colspan="4" class="px-4 py-6 text-center text-zinc-600">Semua invois telah dipadankan dengan bank.</td></tr>
                        </tbody>
                    </table>

                    <table class="w-full text-left text-xs sm:text-sm" x-show="activeTab === 'unmatchedBank'">
                        <thead class="bg-zinc-100 text-zinc-900 border-b border-zinc-200">
                            <tr>
                                <th class="px-4 py-3 font-bold">Tarikh Bank</th>
                                <th class="px-4 py-3 font-bold">Penerangan Bank</th>
                                <th class="px-4 py-3 font-bold text-right">Jumlah (RM)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100">
                            <template x-for="(r, i) in unmatchedBank" :key="i">
                                <tr>
                                    <td class="px-4 py-2.5 font-mono text-xs tabular-nums" x-text="r.date"></td>
                                    <td class="px-4 py-2.5" x-text="r.desc"></td>
                                    <td class="px-4 py-2.5 text-right font-mono font-bold tabular-nums" x-text="r.amount.toFixed(2)"></td>
                                </tr>
                            </template>
                            <tr x-show="unmatchedBank.length === 0"><td colspan="3" class="px-4 py-6 text-center text-zinc-600">Tiada transaksi bank yang tertinggal.</td></tr>
                        </tbody>
                    </table>

                    <table class="w-full text-left text-xs sm:text-sm" x-show="activeTab === 'matched'">
                        <thead class="bg-emerald-50 text-emerald-900 border-b border-emerald-200">
                            <tr>
                                <th class="px-4 py-3 font-bold">Tarikh Invois</th>
                                <th class="px-4 py-3 font-bold">No. Invois</th>
                                <th class="px-4 py-3 font-bold">Tarikh Bank</th>
                                <th class="px-4 py-3 font-bold">Penerangan Bank</th>
                                <th class="px-4 py-3 font-bold text-right">Jumlah (RM)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100">
                            <template x-for="(m, i) in matched" :key="i">
                                <tr>
                                    <td class="px-4 py-2.5 font-mono text-xs tabular-nums" x-text="m.inv.date"></td>
                                    <td class="px-4 py-2.5 font-mono text-xs" x-text="m.inv.ref"></td>
                                    <td class="px-4 py-2.5 font-mono text-xs tabular-nums" x-text="m.bank.date"></td>
                                    <td class="px-4 py-2.5" x-text="m.bank.desc"></td>
                                    <td class="px-4 py-2.5 text-right font-mono font-bold text-emerald-800 tabular-nums" x-text="m.inv.amount.toFixed(2)"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <?php render_tool_cta_banner('Hai MIJ Digital, saya baru jalankan Mini Reconciliation di mijdigital.my/tools/reconcile dan nampak ada selisih/bayar ganda. Kami nak automasi rekod kewangan syarikat.'); ?>
</main>

<script>
function reconcileApp() {
    return {
        loading: false,
        error: '',
        invFileName: '',
        bankFileName: '',
        invRaw: [],
        bankRaw: [],
        invHeaders: [],
        bankHeaders: [],
        invMap: { date: 0, ref: 1, desc: 2, amt: 3 },
        bankMap: { date: 0, desc: 1, amt: 2 },
        invRows: [],
        bankRows: [],
        done: false,
        matched: [],
        unmatchedInv: [],
        unmatchedBank: [],
        duplicates: [],
        sumMatched: 0,
        sumUnmatchedInv: 0,
        sumUnmatchedBank: 0,
        sumDuplicates: 0,
        unlocked: false,
        emailInput: '',
        activeTab: 'duplicates',

        init() {
            if (window.MIJTools?.getUnlockedEmail()) this.unlocked = true;
        },

        formatRM(n) { return window.MIJTools ? window.MIJTools.formatRM(n) : 'RM ' + Number(n || 0).toFixed(2); },

        async loadFile(which, file) {
            if (!file) return;
            this.error = '';
            this.done = false;
            this.loading = true;
            try {
                const raw = await window.MIJTools.readSpreadsheetOrCSV(file);
                if (!raw || raw.length < 2) {
                    throw new Error(`Fail "${file.name}" kosong atau tiada baris data selepas header.`);
                }
                const hdrs = raw[0].map((h, i) => String(h || '').trim() || ('Col ' + (i + 1)));
                const low = hdrs.map(h => h.toLowerCase());
                const findCol = (kws, fb) => {
                    const idx = low.findIndex(h => kws.some(k => h.includes(k)));
                    return idx >= 0 ? idx : Math.min(fb, hdrs.length - 1);
                };
                if (which === 1) {
                    this.invFileName = file.name;
                    this.invRaw = raw;
                    this.invHeaders = hdrs;
                    this.invMap = {
                        date: findCol(['date', 'tarikh'], 0),
                        ref: findCol(['inv', 'ref', 'no', 'doc'], 1),
                        desc: findCol(['desc', 'customer', 'client', 'particular', 'name', 'butiran'], 2),
                        amt: findCol(['amount', 'total', 'jumlah', 'credit', 'debit'], hdrs.length - 1)
                    };
                } else {
                    this.bankFileName = file.name;
                    this.bankRaw = raw;
                    this.bankHeaders = hdrs;
                    this.bankMap = {
                        date: findCol(['date', 'tarikh'], 0),
                        desc: findCol(['desc', 'particular', 'butiran', 'ref'], 1),
                        amt: findCol(['amount', 'total', 'jumlah', 'credit', 'debit'], hdrs.length - 1)
                    };
                }
            } catch (e) {
                this.error = e.message || String(e);
            } finally {
                this.loading = false;
            }
        },

        extractRecords(raw, map) {
            if (!raw || raw.length < 2) return [];
            const T = window.MIJTools;
            const out = [];
            for (let i = 1; i < raw.length; i++) {
                const r = raw[i];
                const amt = Math.abs(T.parseAmount(r[map.amt]));
                if (amt <= 0) continue;
                out.push({
                    date: T.normalizeDateMY(r[map.date]),
                    ref: map.ref !== undefined ? String(r[map.ref] || '').trim() : '',
                    desc: String(r[map.desc] || '').trim(),
                    amount: Math.round(amt * 100) / 100
                });
            }
            return out;
        },

        loadSample() {
            this.error = '';
            this.done = false;
            this.invFileName = 'sample_invoices_dec2026.csv';
            this.bankFileName = 'sample_maybank_dec2026.csv';
            this.invRaw = [
                ['Tarikh', 'No Invois', 'Pelanggan', 'Jumlah (RM)'],
                ['01/12/2026', 'INV-1001', 'Klinik Pergigian Harmoni', '2500.00'],
                ['02/12/2026', 'INV-1002', 'Kedai Kopi Klasik', '1450.00'],
                ['04/12/2026', 'INV-1003', 'ABC Trading Sdn Bhd', '4500.00'],
                ['06/12/2026', 'INV-1004', 'Maju Jaya Enterprise', '1850.00'],
                ['08/12/2026', 'INV-1005', 'Syarikat Bekalan Utara', '3200.00']
            ];
            this.invHeaders = this.invRaw[0];
            this.invMap = { date: 0, ref: 1, desc: 2, amt: 3 };
            this.bankRaw = [
                ['Tarikh', 'Penerangan Bank', 'Jumlah (RM)'],
                ['02/12/2026', 'DUITNOW KEDAI KOPI KLASIK', '1450.00'],
                ['03/12/2026', 'KLINIK PERGIGIAN HARMONI INV-1001', '2500.00'],
                ['05/12/2026', 'ABC TRADING SDN BHD', '4500.00'],
                ['09/12/2026', 'SYARIKAT BEKALAN UTARA', '3200.00'],
                ['09/12/2026', 'SYARIKAT BEKALAN UTARA (2ND)', '3200.00'],
                ['11/12/2026', 'UNKNOWN CASH DEPOSIT', '980.00']
            ];
            this.bankHeaders = this.bankRaw[0];
            this.bankMap = { date: 0, desc: 1, amt: 2 };
        },

        runReconcile() {
            this.error = '';
            this.invRows = this.extractRecords(this.invRaw, this.invMap);
            this.bankRows = this.extractRecords(this.bankRaw, this.bankMap);
            if (this.invRows.length === 0 || this.bankRows.length === 0) {
                this.error = 'Tiada baris jumlah RM yang sah ditemui. Sila semak pilihan Kolum Jumlah (RM).';
                return;
            }
            const usedBank = new Set();
            const matched = [];
            const unmatchedInv = [];

            for (const inv of this.invRows) {
                let bestIdx = -1;
                for (let j = 0; j < this.bankRows.length; j++) {
                    if (usedBank.has(j)) continue;
                    const b = this.bankRows[j];
                    if (Math.abs(inv.amount - b.amount) <= 0.01) {
                        const refMatch = inv.ref && b.desc.toUpperCase().includes(inv.ref.toUpperCase());
                        if (refMatch || bestIdx === -1) {
                            bestIdx = j;
                            if (refMatch) break;
                        }
                    }
                }
                if (bestIdx >= 0) {
                    usedBank.add(bestIdx);
                    matched.push({ inv, bank: this.bankRows[bestIdx] });
                } else {
                    unmatchedInv.push(inv);
                }
            }

            const unmatchedBank = this.bankRows.filter((_, idx) => !usedBank.has(idx));

            const seenBank = new Map();
            const duplicates = [];
            for (const b of this.bankRows) {
                const key = b.amount.toFixed(2) + '|' + b.desc.replace(/[^A-Z0-9]/gi, '').slice(0, 14).toUpperCase();
                if (seenBank.has(key)) {
                    duplicates.push({
                        source: 'Mutasi Bank',
                        date: b.date,
                        desc: b.desc,
                        amount: b.amount,
                        note: 'Jumlah & penerima sama dengan transaksi pada ' + seenBank.get(key).date
                    });
                } else {
                    seenBank.set(key, b);
                }
            }

            this.matched = matched;
            this.unmatchedInv = unmatchedInv;
            this.unmatchedBank = unmatchedBank;
            this.duplicates = duplicates;
            this.sumMatched = matched.reduce((s, m) => s + m.inv.amount, 0);
            this.sumUnmatchedInv = unmatchedInv.reduce((s, r) => s + r.amount, 0);
            this.sumUnmatchedBank = unmatchedBank.reduce((s, r) => s + r.amount, 0);
            this.sumDuplicates = duplicates.reduce((s, d) => s + d.amount, 0);
            this.done = true;
            this.activeTab = duplicates.length > 0 ? 'duplicates' : 'unmatchedInv';
        },

        unlockReport() {
            if (window.MIJTools.saveUnlockedEmail(this.emailInput, 'reconcile')) {
                this.unlocked = true;
            }
        },

        downloadExcel() {
            window.MIJTools.downloadXLSX('mij_reconciliation_report.xlsx', [
                { name: 'Bayar Ganda', headers: ['Sumber', 'Tarikh', 'Penerangan', 'Jumlah (RM)', 'Nota'], rows: this.duplicates.map(d => [d.source, d.date, d.desc, d.amount.toFixed(2), d.note]) },
                { name: 'Invois Belum Masuk', headers: ['Tarikh', 'No Invois', 'Pelanggan', 'Jumlah (RM)'], rows: this.unmatchedInv.map(r => [r.date, r.ref, r.desc, r.amount.toFixed(2)]) },
                { name: 'Bank Tanpa Invois', headers: ['Tarikh', 'Penerangan', 'Jumlah (RM)'], rows: this.unmatchedBank.map(r => [r.date, r.desc, r.amount.toFixed(2)]) },
                { name: 'Sepadan', headers: ['Tarikh Invois', 'No Invois', 'Tarikh Bank', 'Penerangan Bank', 'Jumlah (RM)'], rows: this.matched.map(m => [m.inv.date, m.inv.ref, m.bank.date, m.bank.desc, m.inv.amount.toFixed(2)]) }
            ]);
        }
    };
}
</script>

<?php include dirname(__DIR__) . '/footer.php'; ?>
