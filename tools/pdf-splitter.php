<?php
$pageTitle = 'Bulk PDF Invoice & Slip Gaji Splitter (100% Browser) | MIJ Digital ENT';
$pageDescription = 'Pecahkan 1 fail PDF berpuluh halaman (invois atau slip gaji) kepada fail PDF berasingan, namakan automatik ikut nombor invois atau nama pekerja, dan muat turun sebagai .zip 100% di browser.';
$pageKeywords = 'pdf splitter malaysia, split payslip pdf browser, bulk invoice pdf splitter zip, mij digital';
include dirname(__DIR__) . '/header.php';
include __DIR__ . '/_partials/tool-shell.php';
?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js" defer></script>
<script src="https://unpkg.com/pdf-lib@1.17.1/dist/pdf-lib.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js" defer></script>
<script src="/tools/assets/tools-common.js" defer></script>

<main class="mij-tools-scope min-h-screen bg-white text-zinc-900 pt-28 sm:pt-36 pb-20" x-data="pdfSplitterApp()">
    <?php render_tool_topbar('Bulk PDF Invoice & Payslip Splitter', 'Bulk PDF Invoice & Payslip Splitter'); ?>

    <section class="max-w-7xl mx-auto px-5 sm:px-6">
        <div class="max-w-3xl mb-8">
            <h1 class="font-pena-hitam text-3xl sm:text-5xl font-black tracking-tight text-zinc-900 leading-tight mb-3">
                <span x-show="lang === 'BM'">Pemotong Pukal <span class="text-orange-600">PDF Invois &amp; Slip Gaji</span></span>
                <span x-show="lang === 'ENG'" style="display:none;">Bulk PDF <span class="text-orange-600">Invoice &amp; Payslip</span> Splitter</span>
            </h1>
            <p class="text-zinc-600 text-sm sm:text-base leading-relaxed">
                <span x-show="lang === 'BM'">Pecahkan 1 fail PDF pukal kepada fail PDF berasingan, namakan automatik daripada teks dokumen (No. Invois / Nama Pekerja), dan muat turun dalam 1 fail <code>.zip</code>. Slip gaji anda tidak pernah meninggalkan peranti anda.</span>
                <span x-show="lang === 'ENG'" style="display:none;">Split one bulk PDF into individual files, auto-name them from document text (Invoice No / Employee Name), and download as one <code>.zip</code>. Your payslips never leave your device.</span>
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
            <div class="lg:col-span-7 bg-white rounded-xl p-6 sm:p-8 border-2 border-dashed border-zinc-300 hover:border-orange-700 transition flex flex-col justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-orange-700 mb-2">Langkah 1: Muat Naik Fail PDF Pukal</p>
                    <h2 class="font-modernica text-xl font-black text-zinc-900 mb-2">Pilih Fail PDF (Invois atau Slip Gaji)</h2>
                    <p class="text-sm text-zinc-600 mb-5">Sesuai untuk fail gabungan berpuluh halaman daripada sistem HR atau pengimbas pejabat.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <label for="pdf-split-input" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-[#c2410c] hover:bg-[#9a3412] text-white font-bold text-xs uppercase tracking-wider rounded-md cursor-pointer transition focus-within:ring-2 focus-within:ring-orange-700 focus-within:ring-offset-2">
                        Pilih Fail PDF
                        <input id="pdf-split-input" type="file" accept=".pdf,application/pdf" class="sr-only" @change="handlePDF($event.target.files[0])">
                    </label>
                    <button type="button" @click="generateSamplePDF()" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 bg-zinc-100 hover:bg-zinc-200 text-zinc-900 text-xs font-semibold rounded-md border border-zinc-300 transition">
                        Jana Contoh PDF 4 Slip Gaji
                    </button>
                    <span x-show="fileName" class="text-xs font-semibold text-emerald-800 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-md" x-text="fileName + ' (' + totalPages + ' hal)'"></span>
                </div>
            </div>

            <div class="lg:col-span-5 bg-zinc-50 rounded-xl p-6 sm:p-8 border border-zinc-200 space-y-4">
                <p class="text-xs font-bold uppercase tracking-wider text-zinc-600">Langkah 2: Tetapan Pemotongan</p>
                <div>
                    <label for="pdf-pages-per-doc" class="block text-xs font-bold text-zinc-800 mb-1.5">Halaman Per Dokumen</label>
                    <input id="pdf-pages-per-doc" type="number" min="1" max="20" x-model.number="pagesPerDoc" @change="rebuildChunks()"
                           class="w-full min-h-[44px] px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-sm font-semibold text-zinc-900">
                </div>
                <div>
                    <label for="pdf-prefix-input" class="block text-xs font-bold text-zinc-800 mb-1.5">Awalan Nama Fail (Jika Teks Tiada)</label>
                    <input id="pdf-prefix-input" type="text" x-model="prefix" @input="rebuildChunks()" placeholder="Slip_Gaji"
                           class="w-full min-h-[44px] px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-sm font-semibold text-zinc-900">
                </div>
            </div>
        </div>

        <!-- Loading / Error / Empty States -->
        <div x-show="loading" x-cloak role="status" class="mb-6 p-4 rounded-xl bg-zinc-100 border border-zinc-300 text-zinc-800 text-sm font-semibold">
            Sedang membaca halaman PDF dan mengekstrak nama fail dalam browser...
        </div>
        <div x-show="error" x-cloak role="alert" class="mb-6 p-4 rounded-xl bg-red-50 border border-red-300 text-red-800 text-sm font-medium">
            <strong class="font-bold">Ralat PDF:</strong> <span x-text="error"></span>
        </div>
        <div x-show="!loading && !error && chunks.length === 0" class="bg-zinc-50 border border-zinc-200 rounded-xl p-8 text-center">
            <p class="font-modernica text-lg font-bold text-zinc-900 mb-1">Belum ada fail PDF dimuatkan</p>
            <p class="text-sm text-zinc-600">Pilih fail PDF pukal anda, atau klik "Jana Contoh PDF 4 Slip Gaji" untuk menguji pemotongan dan penamaan fail automatik.</p>
        </div>

        <div x-show="!loading && chunks.length > 0" x-cloak class="space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4 bg-[#09090b] text-white rounded-xl p-5 border border-zinc-800">
                <div>
                    <div class="font-modernica text-lg font-black" x-text="chunks.length + ' Fail PDF Sedia Dijana'"></div>
                    <div class="text-xs text-zinc-300">Anda boleh menyunting nama fail di bawah sebelum memuat turun <code>.zip</code>.</div>
                </div>
                <button type="button" @click="downloadZip()" :disabled="zipping"
                        class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 bg-[#c2410c] hover:bg-[#9a3412] disabled:opacity-50 text-white text-xs font-bold uppercase tracking-wider rounded-md transition">
                    <span x-text="zipping ? 'Menjana ZIP...' : 'Muat Turun Semua (.ZIP)'"></span>
                </button>
            </div>

            <div class="bg-white border border-zinc-200 rounded-xl overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-zinc-50 text-zinc-700 border-b border-zinc-200">
                        <tr>
                            <th class="px-4 py-3 font-bold w-16">#</th>
                            <th class="px-4 py-3 font-bold w-28">Halaman</th>
                            <th class="px-4 py-3 font-bold">Nama Fail Output (.pdf)</th>
                            <th class="px-4 py-3 font-bold">Teks Dikesan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        <template x-for="(c, idx) in chunks" :key="idx">
                            <tr>
                                <td class="px-4 py-2.5 font-mono text-xs text-zinc-600 tabular-nums" x-text="idx + 1"></td>
                                <td class="px-4 py-2.5 font-mono text-xs tabular-nums" x-text="'Hal ' + c.start + (c.end > c.start ? '-' + c.end : '')"></td>
                                <td class="px-4 py-2">
                                    <label :for="'chunk-name-' + idx" class="sr-only" x-text="'Nama fail dokumen ' + (idx + 1)"></label>
                                    <input :id="'chunk-name-' + idx" type="text" x-model="c.name"
                                           class="w-full min-h-[44px] px-3 py-1.5 rounded-lg border border-zinc-300 text-xs font-mono text-zinc-900">
                                </td>
                                <td class="px-4 py-2.5 text-xs text-zinc-600 max-w-sm truncate" x-text="c.snippet"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <?php render_tool_cta_banner('Hai MIJ Digital, kami baru guna Bulk PDF Splitter di mijdigital.my/tools/pdf-splitter dan nak bina sistem HR/invois automatik supaya tak perlu potong PDF manual lagi.'); ?>
</main>

<script>
function pdfSplitterApp() {
    return {
        fileName: '',
        totalPages: 0,
        pagesPerDoc: 1,
        prefix: 'Slip_Gaji',
        pdfBytes: null,
        pageTexts: [],
        chunks: [],
        loading: false,
        zipping: false,
        error: '',

        async handlePDF(file) {
            if (!file) return;
            this.error = '';
            this.fileName = file.name;
            try {
                const buf = await file.arrayBuffer();
                await this.loadFromBytes(new Uint8Array(buf));
            } catch (e) {
                this.chunks = [];
                this.error = 'Fail PDF rosak atau dilindungi kata laluan: ' + (e.message || e);
            }
        },

        async generateSamplePDF() {
            this.error = '';
            try {
                if (typeof PDFLib === 'undefined') throw new Error('PDFLib belum dimuatkan.');
                const { PDFDocument, StandardFonts } = PDFLib;
                const doc = await PDFDocument.create();
                const font = await doc.embedFont(StandardFonts.HelveticaBold);
                const samples = [
                    { name: 'Ahmad Faiz bin Roslan', id: 'EMP-001', amt: 'RM 4,200.00' },
                    { name: 'Nurul Aina binti Zaki', id: 'EMP-002', amt: 'RM 3,850.00' },
                    { name: 'Tan Wei Ming', id: 'EMP-003', amt: 'RM 5,100.00' },
                    { name: 'Siti Khadijah bt Omar', id: 'EMP-004', amt: 'RM 3,600.00' }
                ];
                for (const s of samples) {
                    const page = doc.addPage([595, 842]);
                    page.drawText('SLIP GAJI BULANAN / PAYSLIP - DIS 2026', { x: 50, y: 760, size: 16, font });
                    page.drawText('Nama: ' + s.name, { x: 50, y: 710, size: 13, font });
                    page.drawText('No Pekerja: ' + s.id, { x: 50, y: 685, size: 12, font });
                    page.drawText('Gaji Bersih: ' + s.amt, { x: 50, y: 650, size: 12, font });
                }
                const bytes = await doc.save();
                this.fileName = 'contoh_4_slip_gaji.pdf';
                await this.loadFromBytes(bytes);
            } catch (e) {
                this.error = e.message || String(e);
            }
        },

        async loadFromBytes(uint8) {
            this.loading = true;
            this.pdfBytes = uint8;
            try {
                if (typeof pdfjsLib !== 'undefined') {
                    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
                    const pdf = await pdfjsLib.getDocument({ data: uint8.slice() }).promise;
                    this.totalPages = pdf.numPages;
                    const texts = [];
                    for (let p = 1; p <= pdf.numPages; p++) {
                        const page = await pdf.getPage(p);
                        const tc = await page.getTextContent();
                        texts.push(tc.items.map(i => i.str).join(' ').replace(/\s+/g, ' ').trim());
                    }
                    this.pageTexts = texts;
                } else {
                    const doc = await PDFLib.PDFDocument.load(uint8);
                    this.totalPages = doc.getPageCount();
                    this.pageTexts = Array(this.totalPages).fill('');
                }
                this.rebuildChunks();
            } finally {
                this.loading = false;
            }
        },

        extractSmartName(text, idx) {
            if (text) {
                const invMatch = text.match(/(?:INV|INVOICE|BIL|DOC)[-_/\s#:]*([A-Z0-9-]{3,18})/i);
                if (invMatch && invMatch[1] && /\d/.test(invMatch[1])) {
                    return 'INV_' + invMatch[1].replace(/[^A-Za-z0-9_-]/g, '');
                }
                const nameMatch = text.match(/(?:Nama|Name|Employee)\s*:\s*([A-Za-z\s.@']{3,35}?)(?:\s+(?:No|IC|ID|EMP|Gaji|Date|Department)\b|$)/i);
                if (nameMatch && nameMatch[1]) {
                    return nameMatch[1].trim().replace(/\s+/g, '_').replace(/[^A-Za-z0-9_-]/g, '');
                }
            }
            return `${this.prefix || 'Doc'}_${String(idx + 1).padStart(3, '0')}`;
        },

        rebuildChunks() {
            if (!this.totalPages) return;
            const step = Math.max(1, Number(this.pagesPerDoc) || 1);
            const list = [];
            let idx = 0;
            for (let p = 1; p <= this.totalPages; p += step) {
                const end = Math.min(this.totalPages, p + step - 1);
                const text = this.pageTexts[p - 1] || '';
                list.push({
                    start: p,
                    end,
                    name: this.extractSmartName(text, idx),
                    snippet: text.slice(0, 90) || '(Halaman imbasan / tiada teks)'
                });
                idx++;
            }
            this.chunks = list;
        },

        async downloadZip() {
            if (!this.pdfBytes || this.chunks.length === 0) return;
            this.error = '';
            this.zipping = true;
            try {
                const srcDoc = await PDFLib.PDFDocument.load(this.pdfBytes);
                const zip = new JSZip();
                const usedNames = new Map();

                for (const c of this.chunks) {
                    const outDoc = await PDFLib.PDFDocument.create();
                    const indices = [];
                    for (let p = c.start; p <= c.end; p++) indices.push(p - 1);
                    const copied = await outDoc.copyPages(srcDoc, indices);
                    copied.forEach(pg => outDoc.addPage(pg));
                    const bytes = await outDoc.save();

                    let base = (c.name || 'document').replace(/[^A-Za-z0-9_.-]/g, '_');
                    const count = usedNames.get(base) || 0;
                    usedNames.set(base, count + 1);
                    const finalName = count > 0 ? `${base}_${count + 1}.pdf` : `${base}.pdf`;
                    zip.file(finalName, bytes);
                }

                const blob = await zip.generateAsync({ type: 'blob' });
                window.MIJTools.triggerDownload(blob, 'mij_split_pdfs.zip');
            } catch (e) {
                this.error = 'Gagal menjana fail ZIP: ' + (e.message || e);
            } finally {
                this.zipping = false;
            }
        }
    };
}
</script>

<?php include dirname(__DIR__) . '/footer.php'; ?>
