<?php
$pageTitle = 'Shopee & TikTok Shop Settlement Cleaner | MIJ Digital ENT';
$pageDescription = 'Pecahkan laporan payout Shopee & TikTok Shop (jualan kotor, komisen, baucar, pos, pulangan) kepada jadual akaun bersih yang tepat dengan duit masuk bank.';
$pageKeywords = 'shopee settlement cleaner, tiktok shop payout accounting malaysia, ecommerce accounting converter, mij digital';
include dirname(__DIR__) . '/header.php';
include __DIR__ . '/_partials/tool-shell.php';
?>
<script src="https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js" defer></script>
<script src="/tools/assets/tools-common.js" defer></script>

<main class="mij-tools-scope min-h-screen bg-white text-zinc-900 pt-28 sm:pt-36 pb-20" x-data="marketplaceApp()">
    <?php render_tool_topbar('Shopee & TikTok Settlement Cleaner', 'Shopee & TikTok Settlement Cleaner'); ?>

    <section class="max-w-7xl mx-auto px-5 sm:px-6">
        <div class="max-w-3xl mb-8">
            <h1 class="font-pena-hitam text-3xl sm:text-5xl font-black tracking-tight text-zinc-900 leading-tight mb-3">
                <span x-show="lang === 'BM'">Pembersih Payout <span class="text-orange-600">Shopee &amp; TikTok Shop</span></span>
                <span x-show="lang === 'ENG'" style="display:none;">Shopee &amp; TikTok <span class="text-orange-600">Settlement Cleaner</span></span>
            </h1>
            <p class="text-zinc-600 text-sm sm:text-base leading-relaxed">
                <span x-show="lang === 'BM'">Tukar laporan settlement marketplace yang berserabut kepada jadual akaun bersih (Jualan Kotor, Komisen, Baucar, Pos, Pulangan, dan Net Masuk Bank) terus di browser.</span>
                <span x-show="lang === 'ENG'" style="display:none;">Transform messy marketplace payout exports into a clean accounting breakdown (Gross Sales, Fees, Vouchers, Shipping, Refunds, and Net Bank Payout) right in your browser.</span>
            </p>
        </div>

        <div class="bg-white rounded-xl p-6 sm:p-8 border-2 border-dashed border-zinc-300 hover:border-orange-700 transition mb-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-orange-700 mb-1">Upload Laporan Income / Settlement</p>
                    <h2 class="font-modernica text-xl font-black text-zinc-900">CSV atau Excel (.XLSX) dari Seller Center</h2>
                    <p class="text-xs text-zinc-600 mt-1">Menyokong format Shopee Income Released dan TikTok Shop Settlement Report.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <label for="mp-file-input" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-[#c2410c] hover:bg-[#9a3412] text-white font-bold text-xs uppercase tracking-wider rounded-md cursor-pointer transition focus-within:ring-2 focus-within:ring-orange-700 focus-within:ring-offset-2">
                        Pilih Fail CSV / XLSX
                        <input id="mp-file-input" type="file" accept=".csv,.xlsx,.xls" class="sr-only" @change="handleFile($event.target.files[0])">
                    </label>
                    <button type="button" @click="loadSample()" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 bg-zinc-100 hover:bg-zinc-200 text-zinc-900 text-xs font-semibold rounded-md border border-zinc-300 transition">
                        Cuba Data Contoh (Shopee)
                    </button>
                </div>
            </div>
            <div x-show="fileName" class="mt-4 text-xs font-semibold text-emerald-800" x-text="'Fail dimuatkan: ' + fileName"></div>
        </div>

        <!-- Column Confirmation Step -->
        <div x-show="rawHeaders.length > 0 && !confirmed" x-cloak class="bg-zinc-50 border-2 border-orange-700 rounded-xl p-6 mb-6">
            <p class="text-xs font-bold uppercase tracking-wider text-orange-700 mb-1">Langkah 2: Konfirmasi Kolum Sebelum Start</p>
            <h2 class="font-modernica text-lg font-black text-zinc-900 mb-3">Sahkan Pemetaan Kolum Settlement</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5">
                <div>
                    <label for="mp-col-date" class="block text-xs font-semibold text-zinc-800 mb-1">Tarikh Payout</label>
                    <select id="mp-col-date" x-model.number="colMap.date" class="w-full min-h-[44px] px-2.5 py-1.5 rounded-md border border-zinc-300 bg-white text-xs">
                        <template x-for="(h, i) in rawHeaders" :key="i"><option :value="i" x-text="h"></option></template>
                    </select>
                </div>
                <div>
                    <label for="mp-col-order" class="block text-xs font-semibold text-zinc-800 mb-1">Order ID</label>
                    <select id="mp-col-order" x-model.number="colMap.order" class="w-full min-h-[44px] px-2.5 py-1.5 rounded-md border border-zinc-300 bg-white text-xs">
                        <template x-for="(h, i) in rawHeaders" :key="i"><option :value="i" x-text="h"></option></template>
                    </select>
                </div>
                <div>
                    <label for="mp-col-gross" class="block text-xs font-semibold text-zinc-800 mb-1">Jualan Kotor (Gross)</label>
                    <select id="mp-col-gross" x-model.number="colMap.gross" class="w-full min-h-[44px] px-2.5 py-1.5 rounded-md border border-zinc-300 bg-white text-xs">
                        <option :value="-1">Kira Automatik</option>
                        <template x-for="(h, i) in rawHeaders" :key="i"><option :value="i" x-text="h"></option></template>
                    </select>
                </div>
                <div>
                    <label for="mp-col-fee" class="block text-xs font-semibold text-zinc-800 mb-1">Komisen / Caj</label>
                    <select id="mp-col-fee" x-model.number="colMap.fee" class="w-full min-h-[44px] px-2.5 py-1.5 rounded-md border border-zinc-300 bg-white text-xs">
                        <option :value="-1">Tiada (0.00)</option>
                        <template x-for="(h, i) in rawHeaders" :key="i"><option :value="i" x-text="h"></option></template>
                    </select>
                </div>
                <div>
                    <label for="mp-col-voucher" class="block text-xs font-semibold text-zinc-800 mb-1">Baucar / Diskaun</label>
                    <select id="mp-col-voucher" x-model.number="colMap.voucher" class="w-full min-h-[44px] px-2.5 py-1.5 rounded-md border border-zinc-300 bg-white text-xs">
                        <option :value="-1">Tiada (0.00)</option>
                        <template x-for="(h, i) in rawHeaders" :key="i"><option :value="i" x-text="h"></option></template>
                    </select>
                </div>
                <div>
                    <label for="mp-col-ship" class="block text-xs font-semibold text-zinc-800 mb-1">Pelarasan Pos</label>
                    <select id="mp-col-ship" x-model.number="colMap.ship" class="w-full min-h-[44px] px-2.5 py-1.5 rounded-md border border-zinc-300 bg-white text-xs">
                        <option :value="-1">Tiada (0.00)</option>
                        <template x-for="(h, i) in rawHeaders" :key="i"><option :value="i" x-text="h"></option></template>
                    </select>
                </div>
                <div>
                    <label for="mp-col-refund" class="block text-xs font-semibold text-zinc-800 mb-1">Pulangan (Refund)</label>
                    <select id="mp-col-refund" x-model.number="colMap.refund" class="w-full min-h-[44px] px-2.5 py-1.5 rounded-md border border-zinc-300 bg-white text-xs">
                        <option :value="-1">Tiada (0.00)</option>
                        <template x-for="(h, i) in rawHeaders" :key="i"><option :value="i" x-text="h"></option></template>
                    </select>
                </div>
                <div>
                    <label for="mp-col-net" class="block text-xs font-semibold text-zinc-800 mb-1">Net Payout (Masuk Bank)</label>
                    <select id="mp-col-net" x-model.number="colMap.net" class="w-full min-h-[44px] px-2.5 py-1.5 rounded-md border border-zinc-300 bg-white text-xs">
                        <template x-for="(h, i) in rawHeaders" :key="i"><option :value="i" x-text="h"></option></template>
                    </select>
                </div>
            </div>
            <button type="button" @click="confirmAndProcess()" class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 bg-[#c2410c] hover:bg-[#9a3412] text-white text-xs font-bold uppercase tracking-wider rounded-md transition">
                Sahkan Kolum &amp; Start Kira
            </button>
        </div>

        <!-- Loading / Error / Empty States -->
        <div x-show="loading" x-cloak role="status" class="mb-6 p-4 rounded-xl bg-zinc-100 border border-zinc-300 text-zinc-800 text-sm font-semibold">
            Sedang memecahkan lajur jualan kotor, komisen, dan net payout...
        </div>
        <div x-show="error" x-cloak role="alert" class="mb-6 p-4 rounded-xl bg-red-50 border border-red-300 text-red-800 text-sm font-medium">
            <strong class="font-bold">Ralat Fail:</strong> <span x-text="error"></span>
        </div>
        <div x-show="!loading && !error && rows.length === 0" class="bg-zinc-50 border border-zinc-200 rounded-xl p-8 text-center">
            <p class="font-modernica text-lg font-bold text-zinc-900 mb-1">Belum ada fail settlement dimuat naik</p>
            <p class="text-sm text-zinc-600">Pilih fail laporan Shopee atau TikTok Shop anda, atau klik "Cuba Data Contoh (Shopee)" untuk melihat pecahan akaun.</p>
        </div>

        <div x-show="!loading && rows.length > 0" x-cloak class="space-y-6">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <div class="bg-white border border-zinc-200 rounded-xl p-4">
                    <div class="text-xs font-bold text-zinc-600">Jualan Kotor</div>
                    <div class="font-modernica text-lg font-black text-zinc-900 mt-1 tabular-nums" x-text="formatRM(totals.gross)"></div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl p-4">
                    <div class="text-xs font-bold text-zinc-600">Komisen &amp; Caj</div>
                    <div class="font-modernica text-lg font-black text-red-700 mt-1 tabular-nums" x-text="'-' + formatRM(totals.fees)"></div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl p-4">
                    <div class="text-xs font-bold text-zinc-600">Baucar / Diskaun</div>
                    <div class="font-modernica text-lg font-black text-amber-700 mt-1 tabular-nums" x-text="'-' + formatRM(totals.vouchers)"></div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl p-4">
                    <div class="text-xs font-bold text-zinc-600">Pelarasan Pos</div>
                    <div class="font-modernica text-lg font-black text-zinc-800 mt-1 tabular-nums" x-text="formatRM(totals.shipping)"></div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl p-4">
                    <div class="text-xs font-bold text-zinc-600">Pulangan (Refund)</div>
                    <div class="font-modernica text-lg font-black text-red-700 mt-1 tabular-nums" x-text="'-' + formatRM(totals.refunds)"></div>
                </div>
                <div class="bg-[#09090b] text-white rounded-xl p-4 border border-zinc-800">
                    <div class="text-xs font-bold text-orange-400">Net Masuk Bank</div>
                    <div class="font-modernica text-lg font-black text-emerald-400 mt-1 tabular-nums" x-text="formatRM(totals.net)"></div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-4 bg-zinc-50 border border-zinc-200 rounded-xl p-5">
                <div class="text-xs sm:text-sm text-zinc-700">
                    Platform dikesan: <strong class="uppercase text-zinc-900" x-text="platform"></strong> &bull;
                    <span x-text="rows.length + ' transaksi bersih sedia dieksport ke buku akaun.'"></span>
                </div>
                <div class="flex flex-wrap gap-2.5">
                    <button type="button" @click="exportExcel()" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 bg-[#c2410c] hover:bg-[#9a3412] text-white text-xs font-bold uppercase tracking-wider rounded-md transition">
                        Muat Turun Excel (.XLSX)
                    </button>
                    <button type="button" @click="exportCSV()" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-bold uppercase tracking-wider rounded-md transition">
                        Muat Turun CSV
                    </button>
                </div>
            </div>

            <div class="bg-white border border-zinc-200 rounded-xl overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-zinc-50 text-zinc-700 border-b border-zinc-200">
                        <tr>
                            <th class="px-4 py-3 font-bold">Tarikh</th>
                            <th class="px-4 py-3 font-bold">Order ID</th>
                            <th class="px-4 py-3 font-bold text-right">Kotor (RM)</th>
                            <th class="px-4 py-3 font-bold text-right">Komisen/Caj</th>
                            <th class="px-4 py-3 font-bold text-right">Baucar</th>
                            <th class="px-4 py-3 font-bold text-right">Pos</th>
                            <th class="px-4 py-3 font-bold text-right">Refund</th>
                            <th class="px-4 py-3 font-bold text-right">Net Payout</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        <template x-for="(r, i) in rows.slice(0, 25)" :key="i">
                            <tr class="hover:bg-zinc-50">
                                <td class="px-4 py-2.5 font-mono text-xs whitespace-nowrap tabular-nums" x-text="r.date"></td>
                                <td class="px-4 py-2.5 font-mono text-xs" x-text="r.orderId"></td>
                                <td class="px-4 py-2.5 text-right font-mono tabular-nums" x-text="r.gross.toFixed(2)"></td>
                                <td class="px-4 py-2.5 text-right font-mono text-red-700 tabular-nums" x-text="r.fees.toFixed(2)"></td>
                                <td class="px-4 py-2.5 text-right font-mono text-amber-700 tabular-nums" x-text="r.voucher.toFixed(2)"></td>
                                <td class="px-4 py-2.5 text-right font-mono tabular-nums" x-text="r.shipping.toFixed(2)"></td>
                                <td class="px-4 py-2.5 text-right font-mono text-red-700 tabular-nums" x-text="r.refund.toFixed(2)"></td>
                                <td class="px-4 py-2.5 text-right font-mono font-bold text-emerald-800 tabular-nums" x-text="r.net.toFixed(2)"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <?php render_tool_cta_banner('Hai MIJ Digital, kami seller e-commerce dan baru guna Shopee/TikTok Settlement Cleaner di mijdigital.my/tools/marketplace-cleaner. Kami berminat automasi akaun jualan.'); ?>
</main>

<script>
function marketplaceApp() {
    return {
        loading: false,
        error: '',
        fileName: '',
        platform: 'shopee',
        rawRows: [],
        rawHeaders: [],
        headerIdx: 0,
        confirmed: false,
        colMap: { date: 0, order: 1, gross: -1, fee: -1, voucher: -1, ship: -1, refund: -1, net: 2 },
        rows: [],
        totals: { gross: 0, fees: 0, vouchers: 0, shipping: 0, refunds: 0, net: 0 },

        formatRM(n) { return window.MIJTools ? window.MIJTools.formatRM(n) : 'RM ' + Number(n || 0).toFixed(2); },

        async handleFile(file) {
            if (!file) return;
            this.error = '';
            this.confirmed = false;
            this.rows = [];
            this.loading = true;
            this.fileName = file.name;
            try {
                const raw = await window.MIJTools.readSpreadsheetOrCSV(file);
                if (!raw || raw.length < 2) {
                    throw new Error('Fail kosong atau tidak mengandungi baris pesanan.');
                }
                this.prepareColumns(raw);
            } catch (e) {
                this.rows = [];
                this.error = e.message || String(e);
            } finally {
                this.loading = false;
            }
        },

        prepareColumns(raw) {
            let hIdx = 0;
            for (let i = 0; i < Math.min(10, raw.length); i++) {
                const s = raw[i].join(' ').toLowerCase();
                if (s.includes('order') || s.includes('settlement') || s.includes('payout')) { hIdx = i; break; }
            }
            this.headerIdx = hIdx;
            this.rawRows = raw;
            this.rawHeaders = raw[hIdx].map((h, i) => String(h || '').trim() || ('Col ' + (i + 1)));
            const hdrs = this.rawHeaders.map(h => h.toLowerCase());
            const fullHdr = hdrs.join(' ');
            this.platform = fullHdr.includes('tiktok') || fullHdr.includes('settlement amount') ? 'tiktok shop' : 'shopee';
            const findCol = (kws, fb = -1) => {
                const idx = hdrs.findIndex(h => kws.some(k => h.includes(k)));
                return idx >= 0 ? idx : fb;
            };
            this.colMap = {
                date: findCol(['payout', 'complete', 'settled', 'date', 'time'], 0),
                order: findCol(['order id', 'order/adjustment', 'order no', 'id'], Math.min(1, hdrs.length - 1)),
                gross: findCol(['original price', 'product price', 'subtotal', 'gross', 'merchandise'], -1),
                fee: findCol(['commission', 'transaction fee', 'service fee', 'platform fee', 'fee'], -1),
                voucher: findCol(['voucher', 'discount', 'rebate'], -1),
                ship: findCol(['shipping', 'freight'], -1),
                refund: findCol(['refund', 'return'], -1),
                net: findCol(['total released', 'settlement amount', 'net', 'payout'], hdrs.length - 1)
            };
        },

        confirmAndProcess() {
            this.error = '';
            const T = window.MIJTools;
            const m = this.colMap;
            const parsed = [];
            for (let i = this.headerIdx + 1; i < this.rawRows.length; i++) {
                const r = this.rawRows[i];
                const orderId = String(r[m.order] || '').trim();
                if (!orderId) continue;
                const net = T.parseAmount(r[m.net]);
                const fees = m.fee >= 0 ? Math.abs(T.parseAmount(r[m.fee])) : 0;
                const voucher = m.voucher >= 0 ? Math.abs(T.parseAmount(r[m.voucher])) : 0;
                const shipping = m.ship >= 0 ? T.parseAmount(r[m.ship]) : 0;
                const refund = m.refund >= 0 ? Math.abs(T.parseAmount(r[m.refund])) : 0;
                const gross = m.gross >= 0 ? Math.abs(T.parseAmount(r[m.gross])) : Math.max(0, net + fees + voucher + refund - shipping);
                parsed.push({
                    date: T.normalizeDateMY(r[m.date]) || '-',
                    orderId,
                    gross, fees, voucher, shipping, refund, net
                });
            }
            if (parsed.length === 0) {
                this.error = 'Tiada Order ID ditemui berdasarkan kolum yang dipilih.';
                return;
            }
            this.confirmed = true;
            this.setRows(parsed);
        },

        loadSample() {
            this.error = '';
            this.confirmed = false;
            this.rows = [];
            this.fileName = 'sample_shopee_income_dec2026.csv';
            const raw = [
                ['Payout Date', 'Order ID', 'Gross Sales (RM)', 'Commission & Fees', 'Seller Voucher', 'Shipping Adj', 'Refund', 'Total Released (RM)'],
                ['05/12/2026', '261205A9X12K', '189.00', '14.18', '10.00', '0.00', '0.00', '164.82'],
                ['05/12/2026', '261205B7M88P', '320.00', '24.00', '15.00', '-4.50', '0.00', '276.50'],
                ['06/12/2026', '261206C2Q44R', '95.00', '7.13', '0.00', '0.00', '95.00', '-7.13'],
                ['07/12/2026', '261207D5W19Z', '540.00', '40.50', '25.00', '0.00', '0.00', '474.50'],
                ['08/12/2026', '261208E8L63N', '210.00', '15.75', '0.00', '0.00', '0.00', '194.25']
            ];
            this.prepareColumns(raw);
        },

        setRows(list) {
            this.rows = list;
            this.totals = list.reduce((acc, r) => {
                acc.gross += r.gross;
                acc.fees += r.fees;
                acc.vouchers += r.voucher;
                acc.shipping += r.shipping;
                acc.refunds += r.refund;
                acc.net += r.net;
                return acc;
            }, { gross: 0, fees: 0, vouchers: 0, shipping: 0, refunds: 0, net: 0 });
        },

        exportCSV() {
            const headers = ['Date', 'Order ID', 'Gross Sales (RM)', 'Commission & Fees (RM)', 'Seller Voucher (RM)', 'Shipping Adj (RM)', 'Refund (RM)', 'Net Payout (RM)', 'Generated By'];
            const data = this.rows.map(r => [r.date, r.orderId, r.gross.toFixed(2), r.fees.toFixed(2), r.voucher.toFixed(2), r.shipping.toFixed(2), r.refund.toFixed(2), r.net.toFixed(2), 'https://mijdigital.my/tools/marketplace-cleaner']);
            window.MIJTools.downloadCSV(`clean_${this.platform.replace(/\s+/g, '_')}_settlement.csv`, headers, data);
        },

        exportExcel() {
            const summaryHeaders = ['Metrik', 'Jumlah (RM)', 'Nota'];
            const summaryRows = [
                ['Jualan Kotor (Gross Sales)', this.totals.gross.toFixed(2), ''],
                ['Komisen & Caj Platform', (-this.totals.fees).toFixed(2), ''],
                ['Baucar / Diskaun Penjual', (-this.totals.vouchers).toFixed(2), ''],
                ['Pelarasan Penghantaran', this.totals.shipping.toFixed(2), ''],
                ['Pulangan (Refunds)', (-this.totals.refunds).toFixed(2), ''],
                ['NET MASUK BANK', this.totals.net.toFixed(2), 'Sama dengan penyata bank'],
                ['', '', ''],
                ['Disediakan oleh', 'MIJ Digital Free Tools', 'https://mijdigital.my/tools/marketplace-cleaner']
            ];
            const detailHeaders = ['Date', 'Order ID', 'Gross Sales', 'Fees', 'Voucher', 'Shipping Adj', 'Refund', 'Net Payout'];
            const detailRows = this.rows.map(r => [r.date, r.orderId, r.gross.toFixed(2), r.fees.toFixed(2), r.voucher.toFixed(2), r.shipping.toFixed(2), r.refund.toFixed(2), r.net.toFixed(2)]);
            window.MIJTools.downloadXLSX(`clean_${this.platform.replace(/\s+/g, '_')}_settlement.xlsx`, [
                { name: 'Ringkasan Akaun', headers: summaryHeaders, rows: summaryRows },
                { name: 'Butiran Pesanan', headers: detailHeaders, rows: detailRows }
            ]);
        }
    };
}
</script>

<?php include dirname(__DIR__) . '/footer.php'; ?>
