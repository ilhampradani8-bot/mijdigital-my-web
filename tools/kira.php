<?php
$pageTitle = 'Kalkulator Kebocoran Biaya Manual & ROI (/kira) | MIJ Digital ENT';
$pageDescription = 'Kira berapa banyak RM yang syarikat anda rugi setiap tahun akibat kerja manual, lembur staf, dan ralat data. Muat turun ringkasan PDF 1 halaman untuk pihak pengurusan.';
$pageKeywords = 'kalkulator roi automasi malaysia, kira kos kerja manual, business automation roi calculator, mij digital';
include dirname(__DIR__) . '/header.php';
include __DIR__ . '/_partials/tool-shell.php';
?>
<script src="https://unpkg.com/pdf-lib@1.17.1/dist/pdf-lib.min.js" defer></script>
<script src="/tools/assets/tools-common.js" defer></script>

<main class="mij-tools-scope min-h-screen bg-white text-zinc-900 pt-28 sm:pt-36 pb-20" x-data="kiraApp()">
    <?php render_tool_topbar('Kalkulator Kos Manual & ROI', 'Manual Cost & ROI Calculator'); ?>

    <section class="max-w-7xl mx-auto px-5 sm:px-6">
        <div class="max-w-3xl mb-10">
            <h1 class="font-pena-hitam text-3xl sm:text-5xl font-black tracking-tight text-zinc-900 leading-tight mb-3">
                <span x-show="lang === 'BM'">Kalkulator <span class="text-orange-600">Kebocoran Kos Manual</span></span>
                <span x-show="lang === 'ENG'" style="display:none;">Manual Workload <span class="text-orange-600">Cost &amp; ROI Calculator</span></span>
            </h1>
            <p class="text-zinc-600 text-sm sm:text-base leading-relaxed">
                <span x-show="lang === 'BM'">Geser 3 parameter di bawah untuk melihat berapa banyak wang dan masa syarikat anda bocor setiap tahun kerana key-in data, semakan bank, dan laporan manual.</span>
                <span x-show="lang === 'ENG'" style="display:none;">Adjust the 3 sliders below to see how much money and staff time your business loses annually to manual data entry, bank checks, and reporting.</span>
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- 3 Sliders -->
            <div class="lg:col-span-6 bg-white rounded-xl p-6 sm:p-8 border border-zinc-200 space-y-7">
                <div>
                    <div class="flex justify-between items-center mb-2 gap-2">
                        <label for="kira-tx" class="text-sm font-bold text-zinc-800">1. Bilangan Transaksi / Dokumen Sebulan</label>
                        <span class="font-modernica text-lg font-black text-orange-700 tabular-nums whitespace-nowrap" x-text="txPerMonth.toLocaleString() + ' rekod'"></span>
                    </div>
                    <input id="kira-tx" type="range" min="100" max="10000" step="100" x-model.number="txPerMonth" class="w-full h-11 accent-[#c2410c]">
                    <div class="flex justify-between text-xs text-zinc-600"><span>100</span><span>5,000</span><span>10,000+</span></div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2 gap-2">
                        <label for="kira-hours" class="text-sm font-bold text-zinc-800">2. Jam Kerja Manual / Lembur Staf Sebulan</label>
                        <span class="font-modernica text-lg font-black text-orange-700 tabular-nums whitespace-nowrap" x-text="hoursPerMonth + ' jam/bln'"></span>
                    </div>
                    <input id="kira-hours" type="range" min="5" max="240" step="5" x-model.number="hoursPerMonth" class="w-full h-11 accent-[#c2410c]">
                    <div class="flex justify-between text-xs text-zinc-600"><span>5 jam</span><span>120 jam</span><span>240 jam</span></div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2 gap-2">
                        <label for="kira-salary" class="text-sm font-bold text-zinc-800">3. Purata Gaji Bulanan Staf (termasuk KWSP/SOCSO)</label>
                        <span class="font-modernica text-lg font-black text-orange-700 tabular-nums whitespace-nowrap" x-text="'RM ' + salary.toLocaleString()"></span>
                    </div>
                    <input id="kira-salary" type="range" min="1800" max="10000" step="100" x-model.number="salary" class="w-full h-11 accent-[#c2410c]">
                    <div class="flex justify-between text-xs text-zinc-600"><span>RM 1,800</span><span>RM 5,000</span><span>RM 10,000</span></div>
                </div>

                <p class="pt-3 border-t border-zinc-200 text-xs text-zinc-600 leading-relaxed">
                    Formula anggaran: kadar gaji sejam (gaji / 160 jam) didarabkan jam kerja manual, ditambah anggaran kos pembetulan ralat key-in (RM 0.45 per rekod transaksi).
                </p>
            </div>

            <!-- Live Boss Summary Card (no radial blur orb) -->
            <div class="lg:col-span-6 bg-[#09090b] text-white rounded-xl p-7 sm:p-9 border border-zinc-800">
                <p class="text-xs font-bold uppercase tracking-wider text-orange-400 mb-2">Anggaran Kebocoran Kos Tahunan</p>
                <div class="font-modernica text-4xl sm:text-5xl font-black text-white tabular-nums mb-6" x-text="formatRM(annualLoss)"></div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-7">
                    <div class="bg-zinc-900 border border-zinc-800 rounded-lg p-4">
                        <div class="text-xs text-zinc-400">Kos Bulanan</div>
                        <div class="font-modernica text-xl font-black text-orange-400 mt-1 tabular-nums" x-text="formatRM(monthlyLoss)"></div>
                    </div>
                    <div class="bg-zinc-900 border border-zinc-800 rounded-lg p-4">
                        <div class="text-xs text-zinc-400">Masa Staf Terbuang</div>
                        <div class="font-modernica text-xl font-black text-white mt-1 tabular-nums" x-text="(hoursPerMonth * 12).toLocaleString() + ' jam/thn'"></div>
                    </div>
                </div>

                <div x-show="pdfError" x-cloak role="alert" class="mb-4 p-3 rounded-lg bg-red-950 border border-red-700 text-red-200 text-xs" x-text="pdfError"></div>

                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="button" @click="copySummary()"
                            class="flex-1 inline-flex items-center justify-center min-h-[44px] px-5 py-3 bg-white text-zinc-900 hover:bg-zinc-100 font-bold text-xs uppercase tracking-wider rounded-md transition">
                        <span x-text="copied ? 'Disalin ke Papan Keratan' : 'Copy Ringkasan Untuk Bos'"></span>
                    </button>
                    <button type="button" @click="downloadPDF()" :disabled="generatingPdf"
                            class="flex-1 inline-flex items-center justify-center min-h-[44px] px-5 py-3 bg-[#c2410c] hover:bg-[#9a3412] disabled:opacity-50 text-white font-bold text-xs uppercase tracking-wider rounded-md transition">
                        <span x-text="generatingPdf ? 'Menjana PDF...' : 'Muat Turun PDF 1 Halaman'"></span>
                    </button>
                </div>

                <div class="mt-3">
                    <a :href="waBossLink()" target="_blank" rel="noopener"
                       class="flex items-center justify-center min-h-[44px] w-full px-5 py-3 bg-zinc-900 hover:bg-zinc-800 border border-zinc-700 text-white text-xs font-bold uppercase tracking-wider rounded-md transition">
                        Bincang Automasi Dengan MIJ Digital (WhatsApp)
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
function kiraApp() {
    return {
        txPerMonth: 1200,
        hoursPerMonth: 45,
        salary: 3200,
        copied: false,
        generatingPdf: false,
        pdfError: '',

        get hourlyRate() { return this.salary / 160; },
        get monthlyLaborCost() { return this.hoursPerMonth * this.hourlyRate; },
        get monthlyErrorCost() { return this.txPerMonth * 0.45; },
        get monthlyLoss() { return Math.round(this.monthlyLaborCost + this.monthlyErrorCost); },
        get annualLoss() { return this.monthlyLoss * 12; },

        formatRM(n) { return 'RM ' + Math.round(Number(n) || 0).toLocaleString('en-MY'); },

        summaryText() {
            return `Ringkasan Kos Kerja Manual (Kiraan mijdigital.my/kira)\n` +
                `- Transaksi/dokumen: ${this.txPerMonth.toLocaleString()}/bulan\n` +
                `- Masa kerja manual staf: ${this.hoursPerMonth} jam/bulan (${(this.hoursPerMonth * 12).toLocaleString()} jam/tahun)\n` +
                `- Anggaran kebocoran kos: ${this.formatRM(this.monthlyLoss)}/bulan (${this.formatRM(this.annualLoss)}/tahun)\n` +
                `Cadangan: Automasi aliran kerja dengan sistem khas MIJ Digital (https://mijdigital.my).`;
        },

        async copySummary() {
            try {
                await navigator.clipboard.writeText(this.summaryText());
                this.copied = true;
                setTimeout(() => this.copied = false, 2500);
            } catch {
                this.pdfError = 'Pelayar menyekat akses papan keratan. Sila guna butang Muat Turun PDF atau WhatsApp.';
            }
        },

        waBossLink() {
            return window.MIJTools ? window.MIJTools.waLink(this.summaryText()) : 'https://wa.me/601155886905';
        },

        async downloadPDF() {
            this.pdfError = '';
            this.generatingPdf = true;
            try {
                if (typeof PDFLib === 'undefined') throw new Error('Library PDF belum sedia.');
                const { PDFDocument, StandardFonts, rgb } = PDFLib;
                const doc = await PDFDocument.create();
                const page = doc.addPage([595, 842]);
                const bold = await doc.embedFont(StandardFonts.HelveticaBold);
                const reg = await doc.embedFont(StandardFonts.Helvetica);

                page.drawRectangle({ x: 0, y: 740, width: 595, height: 102, color: rgb(0.04, 0.04, 0.05) });
                page.drawText('MIJ DIGITAL ENT: EXECUTIVE ROI SUMMARY', { x: 45, y: 798, size: 16, font: bold, color: rgb(0.98, 0.57, 0.24) });
                page.drawText('Laporan Anggaran Kebocoran Kos Kerja Manual', { x: 45, y: 772, size: 12, font: reg, color: rgb(1, 1, 1) });

                const lines = [
                    ['Parameter Operasi Semasa', '', true],
                    ['Bilangan Transaksi / Dokumen Sebulan:', this.txPerMonth.toLocaleString() + ' rekod', false],
                    ['Jam Kerja Manual / Lembur Sebulan:', this.hoursPerMonth + ' jam (' + (this.hoursPerMonth * 12).toLocaleString() + ' jam/tahun)', false],
                    ['Purata Gaji Bulanan Staf:', this.formatRM(this.salary), false],
                    ['', '', false],
                    ['Kesan Kewangan Tahunan', '', true],
                    ['Kos Tenaga Kerja Manual:', this.formatRM(this.monthlyLaborCost * 12) + ' / tahun', false],
                    ['Anggaran Risiko Ralat & Pembetulan:', this.formatRM(this.monthlyErrorCost * 12) + ' / tahun', false],
                    ['JUMLAH KEBOCORAN KOS TAHUNAN:', this.formatRM(this.annualLoss) + ' / tahun', true],
                    ['', '', false],
                    ['Langkah Seterusnya:', 'Automasi rekod bank, invois & laporan bersama MIJ Digital.', false],
                    ['Hubungi WhatsApp:', '+6011-5588 6905  |  https://mijdigital.my', false]
                ];

                let y = 685;
                for (const [k, v, isBold] of lines) {
                    if (k) {
                        page.drawText(k, { x: 45, y, size: isBold ? 13 : 11, font: isBold ? bold : reg, color: rgb(0.1, 0.1, 0.1) });
                    }
                    if (v) {
                        page.drawText(v, { x: 300, y, size: isBold ? 13 : 11, font: isBold ? bold : reg, color: isBold ? rgb(0.76, 0.25, 0.05) : rgb(0.2, 0.2, 0.2) });
                    }
                    y -= isBold ? 30 : 24;
                }

                const bytes = await doc.save();
                const blob = new Blob([bytes], { type: 'application/pdf' });
                window.MIJTools.triggerDownload(blob, 'mij_roi_summary.pdf');
            } catch (e) {
                this.pdfError = e.message || String(e);
            } finally {
                this.generatingPdf = false;
            }
        }
    };
}
</script>

<?php include dirname(__DIR__) . '/footer.php'; ?>
