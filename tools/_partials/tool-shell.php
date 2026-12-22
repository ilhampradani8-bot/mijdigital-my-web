<?php
if (!function_exists('render_tool_topbar')) {
    function render_tool_topbar($toolNameBM, $toolNameENG) {
        ?>
        <link rel="stylesheet" href="/tools/assets/tools-base.css">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 mb-8 pb-4 border-b border-zinc-200 flex flex-wrap items-center justify-between gap-3">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-sm text-zinc-600">
                <a href="/" class="inline-flex items-center min-h-[44px] hover:text-orange-700 underline-offset-4 hover:underline font-medium">Home</a>
                <span aria-hidden="true">/</span>
                <a href="/tools" class="inline-flex items-center min-h-[44px] hover:text-orange-700 underline-offset-4 hover:underline font-medium">
                    <span x-show="lang === 'BM'">Alat Percuma</span>
                    <span x-show="lang === 'ENG'" style="display:none;">Free Tools</span>
                </a>
                <span aria-hidden="true">/</span>
                <span class="text-zinc-900 font-semibold">
                    <span x-show="lang === 'BM'"><?php echo htmlspecialchars($toolNameBM); ?></span>
                    <span x-show="lang === 'ENG'" style="display:none;"><?php echo htmlspecialchars($toolNameENG); ?></span>
                </span>
            </nav>

            <p class="text-xs font-medium text-emerald-800 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-md">
                <span x-show="lang === 'BM'">Diproses 100% dalam browser anda (tiada muat naik ke server)</span>
                <span x-show="lang === 'ENG'" style="display:none;">100% browser processing (no server upload)</span>
            </p>
        </div>
        <?php
    }
}

if (!function_exists('render_tool_cta_banner')) {
    function render_tool_cta_banner($waMessage = 'Hai MIJ Digital, saya baru guna tool percuma di mijdigital.my/tools dan nak automasi penuh sistem kewangan syarikat kami.') {
        $waUrl = 'https://wa.me/601155886905?text=' . rawurlencode($waMessage);
        ?>
        <section class="max-w-7xl mx-auto px-5 sm:px-6 mt-16">
            <div class="bg-[#09090b] text-white rounded-xl p-7 sm:p-10 border border-zinc-800">
                <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
                    <div class="max-w-2xl">
                        <p class="text-xs font-bold uppercase tracking-wider text-orange-400 mb-2">MIJ Digital Business Systems</p>
                        <h2 class="font-modernica text-2xl sm:text-3xl font-black leading-tight mb-2">
                            <span x-show="lang === 'BM'">Penat Buat Kerja Ini Secara Manual Setiap Bulan?</span>
                            <span x-show="lang === 'ENG'" style="display:none;">Tired of Doing This Manually Every Month?</span>
                        </h2>
                        <p class="text-zinc-300 text-sm sm:text-base leading-relaxed">
                            <span x-show="lang === 'BM'">MIJ Digital membina sistem perniagaan khas: daripada auto-sync bank dan e-Invoice LHDN hingga dashboard kewangan terus ke AutoCount atau SQL Accounting.</span>
                            <span x-show="lang === 'ENG'" style="display:none;">MIJ Digital builds custom business systems: from automated bank sync and LHDN e-Invoice pipelines to finance dashboards integrated with AutoCount or SQL Accounting.</span>
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3 shrink-0">
                        <a href="<?php echo htmlspecialchars($waUrl); ?>" target="_blank" rel="noopener"
                           class="inline-flex items-center justify-center min-h-[44px] px-6 py-3 bg-[#c2410c] hover:bg-[#9a3412] text-white font-modernica font-bold text-xs sm:text-sm uppercase tracking-wider rounded-md transition whitespace-nowrap">
                            <span x-show="lang === 'BM'">Bincang Automasi di WhatsApp</span>
                            <span x-show="lang === 'ENG'" style="display:none;">Discuss Automation on WhatsApp</span>
                        </a>
                        <a href="/tools"
                           class="inline-flex items-center justify-center min-h-[44px] px-5 py-3 bg-zinc-900 hover:bg-zinc-800 text-white font-semibold text-xs sm:text-sm rounded-md border border-zinc-700 transition whitespace-nowrap">
                            <span x-show="lang === 'BM'">Lihat Semua 6 Tools</span>
                            <span x-show="lang === 'ENG'" style="display:none;">View All 6 Tools</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}
