<?php
http_response_code(404);
$pageTitle = '404 — Halaman Tidak Dijumpai | MIJ Digital ENT';
$pageDescription = 'Maaf, halaman yang anda cari tidak dijumpai. Kembali ke laman utama MIJ Digital ENT.';
include 'header.php';
?>
<main class="min-h-[70vh] flex items-center justify-center bg-[#FFFBF5] px-6 py-32 text-center">
    <div class="max-w-lg mx-auto">
        <p class="text-orange-600 font-bold tracking-[0.25em] uppercase text-xs mb-3">Ralat 404</p>
        <h1 class="font-modernica text-4xl sm:text-5xl font-black text-gray-900 mb-4">Halaman Tidak Dijumpai</h1>
        <p class="text-gray-600 text-sm sm:text-base mb-8">Maaf, halaman yang anda cari mungkin telah dipindahkan atau tidak wujud.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="/" class="px-8 py-3.5 bg-orange-600 text-white font-bold text-xs tracking-wider uppercase rounded-full shadow-lg hover:bg-orange-500 transition">Kembali ke Laman Utama</a>
            <a href="/portfolio" class="px-8 py-3.5 bg-white border-2 border-gray-200 text-gray-900 font-bold text-xs tracking-wider uppercase rounded-full hover:border-black transition">Lihat Portfolio</a>
        </div>
    </div>
</main>
<?php include 'footer.php'; ?>
