<?php
$pageTitle = 'Validator Data LHDN e-Invoice (MyInvois Excel Checker) | MIJ Digital ENT';
$pageDescription = 'Semak fail Excel pelanggan & pembekal untuk pematuhan LHDN e-Invoice (MyInvois): format TIN, SSM/BRN, kod negara MYS, kod negeri, MSIC & alamat wajib.';
$pageKeywords = 'lhdn e-invoice validator, myinvois tin checker, ssm brn format malaysia, einvoice excel validator, mij digital';
include dirname(__DIR__) . '/header.php';
include __DIR__ . '/_partials/tool-shell.php';
?>
<script src="https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js" defer></script>
<script src="/tools/assets/tools-common.js" defer></script>

<main class="mij-tools-scope min-h-screen bg-white text-zinc-900 pt-28 sm:pt-36 pb-20" x-data="einvoiceApp()">
    <?php render_tool_topbar('Validator Data LHDN e-Invoice', 'LHDN e-Invoice Data Validator'); ?>

    <section class="max-w-7xl mx-auto px-5 sm:px-6">
        <div class="max-w-3xl mb-8">
            <h1 class="font-pena-hitam text-3xl sm:text-5xl font-black tracking-tight text-zinc-900 leading-tight mb-3">
                <span x-show="lang === 'BM'">Validator Data <span class="text-orange-600">LHDN e-Invoice</span></span>
                <span x-show="lang === 'ENG'" style="display:none;">LHDN <span class="text-orange-600">e-Invoice</span> Data Validator</span>
            </h1>
            <p class="text-zinc-600 text-sm sm:text-base leading-relaxed">
                <span x-show="lang === 'BM'">Imbas senarai pelanggan atau pembekal Excel anda sebelum dihantar ke portal MyInvois. Kesan ralat nombor TIN, SSM/BRN, kod negara ISO (<code>MYS</code>), kod negeri, MSIC, dan alamat yang masih kosong.</span>
                <span x-show="lang === 'ENG'" style="display:none;">Scan your customer or supplier Excel list before MyInvois rejects it. Catch invalid TIN, SSM/BRN, ISO country codes (<code>MYS</code>), state codes, MSIC, and missing address fields.</span>
            </p>
        </div>

        <div class="bg-white rounded-xl p-6 sm:p-8 border-2 border-dashed border-zinc-300 hover:border-orange-700 transition mb-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-orange-700 mb-1">Upload Senarai Klien / Pembekal</p>
                    <h2 class="font-modernica text-xl font-black text-zinc-900">Fail Excel (.XLSX) atau CSV</h2>
                    <p class="text-xs text-zinc-600 mt-1">Kolum disemak: Name, TIN, BRN/SSM, MSIC, Email, Phone, Address, Postcode, State, Country.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <label for="lhdn-file-input" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-[#c2410c] hover:bg-[#9a3412] text-white font-bold text-xs uppercase tracking-wider rounded-md cursor-pointer transition focus-within:ring-2 focus-within:ring-orange-700 focus-within:ring-offset-2">
                        Pilih Fail Excel / CSV
                        <input id="lhdn-file-input" type="file" accept=".csv,.xlsx,.xls" class="sr-only" @change="handleFile($event.target.files[0])">
                    </label>
                    <button type="button" @click="loadSample()" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 bg-zinc-100 hover:bg-zinc-200 text-zinc-900 text-xs font-semibold rounded-md border border-zinc-300 transition">
                        Cuba Data Contoh (Ada Ralat LHDN)
                    </button>
                </div>
            </div>
            <div x-show="fileName" class="mt-4 text-xs font-semibold text-emerald-800" x-text="'Fail dimuatkan: ' + fileName"></div>
        </div>

        <!-- Column Confirmation Step -->
        <div x-show="rawHeaders.length > 0 && !confirmed" x-cloak class="bg-zinc-50 border-2 border-orange-700 rounded-xl p-6 mb-6">
            <p class="text-xs font-bold uppercase tracking-wider text-orange-700 mb-1">Langkah 2: Konfirmasi Kolum Sebelum Start</p>
            <h2 class="font-modernica text-lg font-black text-zinc-900 mb-3">Sahkan Pemetaan Kolum LHDN MyInvois</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 mb-5">
                <div>
                    <label for="lhdn-col-name" class="block text-xs font-semibold text-zinc-800 mb-1">Nama Syarikat</label>
                    <select id="lhdn-col-name" x-model.number="colMap.name" class="w-full min-h-[44px] px-2.5 py-1.5 rounded-md border border-zinc-300 bg-white text-xs">
                        <option :value="-1">Tiada</option>
                        <template x-for="(h, i) in rawHeaders" :key="i"><option :value="i" x-text="h"></option></template>
                    </select>
                </div>
                <div>
                    <label for="lhdn-col-tin" class="block text-xs font-semibold text-zinc-800 mb-1">TIN</label>
                    <select id="lhdn-col-tin" x-model.number="colMap.tin" class="w-full min-h-[44px] px-2.5 py-1.5 rounded-md border border-zinc-300 bg-white text-xs">
                        <option :value="-1">Tiada</option>
                        <template x-for="(h, i) in rawHeaders" :key="i"><option :value="i" x-text="h"></option></template>
                    </select>
                </div>
                <div>
                    <label for="lhdn-col-brn" class="block text-xs font-semibold text-zinc-800 mb-1">SSM / BRN</label>
                    <select id="lhdn-col-brn" x-model.number="colMap.brn" class="w-full min-h-[44px] px-2.5 py-1.5 rounded-md border border-zinc-300 bg-white text-xs">
                        <option :value="-1">Tiada</option>
                        <template x-for="(h, i) in rawHeaders" :key="i"><option :value="i" x-text="h"></option></template>
                    </select>
                </div>
                <div>
                    <label for="lhdn-col-msic" class="block text-xs font-semibold text-zinc-800 mb-1">MSIC</label>
                    <select id="lhdn-col-msic" x-model.number="colMap.msic" class="w-full min-h-[44px] px-2.5 py-1.5 rounded-md border border-zinc-300 bg-white text-xs">
                        <option :value="-1">Tiada</option>
                        <template x-for="(h, i) in rawHeaders" :key="i"><option :value="i" x-text="h"></option></template>
                    </select>
                </div>
                <div>
                    <label for="lhdn-col-country" class="block text-xs font-semibold text-zinc-800 mb-1">Kod Negara</label>
                    <select id="lhdn-col-country" x-model.number="colMap.country" class="w-full min-h-[44px] px-2.5 py-1.5 rounded-md border border-zinc-300 bg-white text-xs">
                        <option :value="-1">Tiada</option>
                        <template x-for="(h, i) in rawHeaders" :key="i"><option :value="i" x-text="h"></option></template>
                    </select>
                </div>
            </div>
            <button type="button" @click="confirmAndValidate()" class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 bg-[#c2410c] hover:bg-[#9a3412] text-white text-xs font-bold uppercase tracking-wider rounded-md transition">
                Sahkan Kolum &amp; Start Semakan
            </button>
        </div>

        <!-- Loading / Error / Empty States -->
        <div x-show="loading" x-cloak role="status" class="mb-6 p-4 rounded-xl bg-zinc-100 border border-zinc-300 text-zinc-800 text-sm font-semibold">
            Sedang menyemak format TIN, SSM, MSIC, dan kod negara MyInvois...
        </div>
        <div x-show="error" x-cloak role="alert" class="mb-6 p-4 rounded-xl bg-red-50 border border-red-300 text-red-800 text-sm font-medium">
            <strong class="font-bold">Ralat Fail:</strong> <span x-text="error"></span>
        </div>
        <div x-show="!loading && !error && results.length === 0" class="bg-zinc-50 border border-zinc-200 rounded-xl p-8 text-center">
            <p class="font-modernica text-lg font-bold text-zinc-900 mb-1">Belum ada senarai klien dimuat naik</p>
            <p class="text-sm text-zinc-600">Muat naik senarai pelanggan atau pembekal (.XLSX / .CSV) untuk semakan format MyInvois sebelum muat naik rasmi ke LHDN.</p>
        </div>

        <div x-show="!loading && results.length > 0" x-cloak class="space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-[#09090b] text-white rounded-xl p-6 border border-zinc-800">
                    <div class="text-xs text-zinc-400 font-semibold mb-1">Skor Kesediaan MyInvois</div>
                    <div class="font-modernica text-3xl sm:text-4xl font-black tabular-nums"
                         :class="readinessScore >= 90 ? 'text-emerald-400' : (readinessScore >= 60 ? 'text-orange-400' : 'text-red-400')"
                         x-text="readinessScore + '%'"></div>
                </div>
                <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-6">
                    <div class="text-xs text-emerald-900 font-bold mb-1">Baris Lengkap &amp; Sah</div>
                    <div class="font-modernica text-3xl font-black text-emerald-800 tabular-nums" x-text="validCount"></div>
                </div>
                <div class="bg-red-50 border border-red-200 rounded-xl p-6">
                    <div class="text-xs text-red-900 font-bold mb-1">Baris Ada Ralat / Kosong</div>
                    <div class="font-modernica text-3xl font-black text-red-700 tabular-nums" x-text="errorCount"></div>
                </div>
            </div>

            <div class="bg-zinc-50 border border-zinc-200 rounded-xl p-5 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div>
                    <div class="font-modernica font-black text-zinc-900">Muat Turun Fail Excel Yang Sudah Ditanda Ralat</div>
                    <div class="text-xs text-zinc-600">Dilengkapi kolum <code>Validation_Status</code> dan <code>Error_Details</code> untuk terus dibaiki oleh staf akaun.</div>
                </div>
                <div x-show="unlocked" class="flex gap-2">
                    <button type="button" @click="downloadAnnotated()" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-[#c2410c] hover:bg-[#9a3412] text-white text-xs font-bold uppercase tracking-wider rounded-md transition">
                        Muat Turun Excel Bertanda (.XLSX)
                    </button>
                </div>
                <form x-show="!unlocked" @submit.prevent="unlockAndDownload()" class="flex flex-col sm:flex-row gap-2 w-full md:w-auto items-stretch sm:items-end">
                    <div>
                        <label for="lhdn-email-input" class="block text-xs font-bold text-zinc-800 mb-1">Email Kerja</label>
                        <input id="lhdn-email-input" type="email" x-model="emailInput" required placeholder="akaun@syarikat.com.my"
                               class="w-full sm:w-60 min-h-[44px] px-3.5 py-2 rounded-md border border-zinc-300 bg-white text-xs sm:text-sm text-zinc-900">
                    </div>
                    <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 bg-[#c2410c] hover:bg-[#9a3412] text-white text-xs font-bold uppercase tracking-wider rounded-md whitespace-nowrap">
                        Muat Turun Bertanda
                    </button>
                </form>
            </div>

            <div class="bg-white border border-zinc-200 rounded-xl overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-zinc-50 text-zinc-700 border-b border-zinc-200">
                        <tr>
                            <th class="px-4 py-3 font-bold">Nama Syarikat / Klien</th>
                            <th class="px-4 py-3 font-bold">TIN</th>
                            <th class="px-4 py-3 font-bold">SSM / BRN</th>
                            <th class="px-4 py-3 font-bold">Negara</th>
                            <th class="px-4 py-3 font-bold">Status</th>
                            <th class="px-4 py-3 font-bold">Perincian Ralat LHDN</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        <template x-for="(r, idx) in results" :key="idx">
                            <tr :class="r.errors.length > 0 ? 'bg-red-50/40' : 'hover:bg-zinc-50'">
                                <td class="px-4 py-3 font-semibold text-zinc-900" x-text="r.name || '(Tiada Nama)'"></td>
                                <td class="px-4 py-3 font-mono text-xs" x-text="r.tin || '-'"></td>
                                <td class="px-4 py-3 font-mono text-xs" x-text="r.brn || '-'"></td>
                                <td class="px-4 py-3 font-mono text-xs" x-text="r.country || '-'"></td>
                                <td class="px-4 py-3">
                                    <span x-show="r.errors.length === 0" class="px-2.5 py-1 rounded-md bg-emerald-100 text-emerald-900 text-xs font-bold">VALID</span>
                                    <span x-show="r.errors.length > 0" class="px-2.5 py-1 rounded-md bg-red-100 text-red-900 text-xs font-bold" x-text="r.errors.length + ' RALAT'"></span>
                                </td>
                                <td class="px-4 py-3 text-xs text-red-800" x-text="r.errors.length ? r.errors.join(' | ') : 'Sedia untuk MyInvois'"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <?php render_tool_cta_banner('Hai MIJ Digital, kami baru semak data LHDN e-Invoice di mijdigital.my/tools/einvoice-validator dan nak bincang integrasi sistem bil/MyInvois.'); ?>
</main>

<script>
function einvoiceApp() {
    return {
        loading: false,
        error: '',
        fileName: '',
        rawHeaders: [],
        rawDataRows: [],
        confirmed: false,
        colMap: { name: -1, tin: -1, brn: -1, msic: -1, email: -1, phone: -1, addr: -1, post: -1, state: -1, country: -1 },
        results: [],
        validCount: 0,
        errorCount: 0,
        readinessScore: 0,
        unlocked: false,
        emailInput: '',

        init() {
            if (window.MIJTools?.getUnlockedEmail()) this.unlocked = true;
        },

        async handleFile(file) {
            if (!file) return;
            this.error = '';
            this.confirmed = false;
            this.results = [];
            this.loading = true;
            this.fileName = file.name;
            try {
                const raw = await window.MIJTools.readSpreadsheetOrCSV(file);
                if (!raw || raw.length < 2) {
                    throw new Error('Fail kosong atau tidak mengandungi baris rekod selepas header.');
                }
                this.prepareColumns(raw[0], raw.slice(1));
            } catch (e) {
                this.results = [];
                this.error = e.message || String(e);
            } finally {
                this.loading = false;
            }
        },

        loadSample() {
            this.error = '';
            this.confirmed = false;
            this.results = [];
            this.fileName = 'sample_clients_lhdn.xlsx';
            const headers = ['Name', 'TIN', 'BRN_SSM', 'MSIC', 'Email', 'Phone', 'Address1', 'Postcode', 'StateCode', 'CountryCode'];
            const rows = [
                ['MIJ Digital Ent', 'IG12345678901', '202103112233', '62010', 'info@mijdigital.my', '+601155886905', 'No 12 Jalan Universiti', '81300', '01', 'MYS'],
                ['Syarikat Maju Jaya Sdn Bhd', 'C25845632010', '123456-A', '46900', 'akaun@majujaya.my', '03-88991122', 'Lot 5 Jalan Klang', '41200', '10', 'Malaysia'],
                ['Kedai Kopi Klasik', '', '202001009988', '56101', 'kopi-klasik', '0123456789', '', '5000', '14', 'MY'],
                ['Klinik Harmoni Sdn Bhd', 'C99887766550', '201901004455', '86201', 'admin@harmoni.my', '+60197766554', '18 Jalan Sutera', '81200', '01', 'MYS']
            ];
            this.prepareColumns(headers, rows);
        },

        prepareColumns(headers, dataRows) {
            this.rawHeaders = headers.map((h, i) => String(h || '').trim() || ('Col ' + (i + 1)));
            this.rawDataRows = dataRows;
            const hdrs = this.rawHeaders.map(h => h.toLowerCase());
            const findCol = (kws) => hdrs.findIndex(h => kws.some(k => h.includes(k)));
            this.colMap = {
                name: findCol(['name', 'nama', 'company', 'syarikat', 'client', 'supplier']),
                tin: findCol(['tin', 'tax']),
                brn: findCol(['brn', 'ssm', 'reg', 'ic', 'nric']),
                msic: findCol(['msic']),
                email: findCol(['email', 'emel']),
                phone: findCol(['phone', 'tel', 'hp', 'telefon']),
                addr: findCol(['address', 'alamat']),
                post: findCol(['post', 'poskod', 'zip']),
                state: findCol(['state', 'negeri']),
                country: findCol(['country', 'negara'])
            };
        },

        confirmAndValidate() {
            this.confirmed = true;
            this.validateRows(this.rawDataRows);
        },

        validateRows(dataRows) {
            const m = this.colMap;
            const cName = m.name, cTin = m.tin, cBrn = m.brn, cMsic = m.msic;
            const cEmail = m.email, cPhone = m.phone, cAddr = m.addr, cPost = m.post, cState = m.state, cCountry = m.country;

            const tinRegex = /^(C|IG|D|F|TA|TC|CS|TR|PT|SG|EI)\d{10,12}$/i;
            const brnRegex = /^(\d{12}|\d{5,8}-[A-Za-z])$/;
            const out = [];
            let valid = 0;

            for (const r of dataRows) {
                const val = (idx) => idx >= 0 ? String(r[idx] || '').trim() : '';
                const name = val(cName);
                const tin = val(cTin).replace(/\s+/g, '');
                const brn = val(cBrn).replace(/\s+/g, '');
                const msic = val(cMsic);
                const email = val(cEmail);
                const phone = val(cPhone);
                const addr = val(cAddr);
                const post = val(cPost);
                const state = val(cState);
                const country = val(cCountry);

                const errors = [];
                if (!name) errors.push('Nama kosong');
                if (!tin) errors.push('TIN kosong');
                else if (!tinRegex.test(tin)) errors.push('Format TIN tidak sah (cth: C25845632010 / IG...)');
                if (!brn) errors.push('No. SSM/BRN kosong');
                else if (!brnRegex.test(brn)) errors.push('Format SSM/BRN tidak standard (12 digit baharu atau 123456-A)');
                if (cMsic >= 0 && (!/^\d{5}$/.test(msic))) errors.push('MSIC mesti 5 digit (cth: 62010)');
                if (cEmail >= 0 && email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.push('Format emel tidak sah');
                if (cPhone >= 0 && !phone) errors.push('No. telefon wajib');
                if (cAddr >= 0 && !addr) errors.push('Alamat baris 1 kosong');
                if (cCountry >= 0) {
                    if (!country) errors.push('Kod negara kosong');
                    else if (!/^[A-Z]{3}$/.test(country)) errors.push(`Kod negara mesti ISO 3-huruf (guna "MYS", bukan "${country}")`);
                }
                if (cPost >= 0 && country.toUpperCase() === 'MYS' && !/^\d{5}$/.test(post)) errors.push('Poskod Malaysia mesti 5 digit');
                if (cState >= 0 && state && !/^(0[1-9]|1[0-7])$/.test(state.padStart(2, '0'))) errors.push('Kod negeri LHDN mesti 01-17');

                if (errors.length === 0) valid++;
                out.push({ raw: r, name, tin, brn, country, errors });
            }

            this.results = out;
            this.validCount = valid;
            this.errorCount = out.length - valid;
            this.readinessScore = out.length ? Math.round((valid / out.length) * 100) : 0;
        },

        unlockAndDownload() {
            if (window.MIJTools.saveUnlockedEmail(this.emailInput, 'einvoice-validator')) {
                this.unlocked = true;
                this.downloadAnnotated();
            }
        },

        downloadAnnotated() {
            const headers = [...this.rawHeaders, 'Validation_Status', 'Error_Details'];
            const rows = this.results.map(r => [
                ...r.raw,
                r.errors.length === 0 ? 'VALID' : 'ERROR',
                r.errors.join('; ')
            ]);
            window.MIJTools.downloadXLSX('lhdn_einvoice_validated.xlsx', [{ name: 'LHDN Validation', headers, rows }]);
        }
    };
}
</script>

<?php include dirname(__DIR__) . '/footer.php'; ?>
