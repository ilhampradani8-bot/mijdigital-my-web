<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$raw = file_get_contents('php://input');
$input = json_decode($raw ?: '', true);
$targetUrl = trim((string)($input['url'] ?? $_POST['url'] ?? ''));

if ($targetUrl === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Sila masukkan URL website (contoh: https://mijdigital.my)']);
    exit;
}

if (!preg_match('#^https?://#i', $targetUrl)) {
    $targetUrl = 'https://' . $targetUrl;
}

$parsed = parse_url($targetUrl);
if (!$parsed || empty($parsed['host']) || !in_array(strtolower($parsed['scheme'] ?? ''), ['http', 'https'], true)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Format URL tidak sah.']);
    exit;
}

$host = strtolower($parsed['host']);
if (!preg_match('/^[a-z0-9.-]+\.[a-z]{2,}$/i', $host)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Domain tidak sah.']);
    exit;
}

// SSRF protection: block private & reserved IPs
$ips = @gethostbynamel($host);
if (!$ips || count($ips) === 0) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Domain tidak dapat dicapai (DNS gagal).']);
    exit;
}
foreach ($ips as $ip) {
    if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'Akses ke alamat IP dalaman tidak dibenarkan.']);
        exit;
    }
}

$path = $parsed['path'] ?? '/';
if ($path === '') {
    $path = '/';
}
$normalizedUrl = 'https://' . $host . $path . (!empty($parsed['query']) ? '?' . $parsed['query'] : '');

// 15-minute file cache
$cacheDir = __DIR__ . '/writable/cache';
if (!is_dir($cacheDir)) {
    @mkdir($cacheDir, 0755, true);
}
$cacheFile = $cacheDir . '/audit_' . md5($normalizedUrl) . '.json';
$cacheTtl = 900;
if (is_file($cacheFile) && (time() - filemtime($cacheFile)) < $cacheTtl) {
    $cached = json_decode((string)file_get_contents($cacheFile), true);
    if (is_array($cached) && !empty($cached['ok'])) {
        $cached['cached'] = true;
        $cached['cacheAgeSeconds'] = time() - filemtime($cacheFile);
        echo json_encode($cached, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        exit;
    }
}

function mij_curl_multi_fetch(array $urls, int $timeout = 8): array {
    $mh = curl_multi_init();
    $handles = [];
    $results = [];

    foreach ($urls as $key => $url) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_USERAGENT => 'MIJ-GEO-AuditBot/1.0 (+https://mijdigital.my/audit)',
            CURLOPT_ENCODING => '',
        ]);
        curl_multi_add_handle($mh, $ch);
        $handles[$key] = $ch;
    }

    $running = null;
    do {
        $status = curl_multi_exec($mh, $running);
        if ($running) {
            curl_multi_select($mh, 0.2);
        }
    } while ($running > 0 && $status === CURLM_OK);

    foreach ($handles as $key => $ch) {
        $rawResp = curl_multi_getcontent($ch);
        $info = curl_getinfo($ch);
        $err = curl_error($ch);
        $headerSize = (int)($info['header_size'] ?? 0);
        $rawHeaders = $rawResp !== false ? substr($rawResp, 0, $headerSize) : '';
        $body = $rawResp !== false ? substr($rawResp, $headerSize) : '';

        // Parse last header block (after redirects)
        $blocks = preg_split("/\r\n\r\n|\n\n|\r\r/", trim($rawHeaders));
        $lastBlock = $blocks ? end($blocks) : '';
        $headers = [];
        foreach (preg_split("/\r\n|\n|\r/", (string)$lastBlock) as $line) {
            if (strpos($line, ':') !== false) {
                [$hName, $hVal] = explode(':', $line, 2);
                $headers[strtolower(trim($hName))] = trim($hVal);
            }
        }

        $results[$key] = [
            'status' => (int)($info['http_code'] ?? 0),
            'effective_url' => (string)($info['url'] ?? $urls[$key]),
            'total_time_ms' => (int)round(((float)($info['total_time'] ?? 0)) * 1000),
            'headers' => $headers,
            'body' => (string)$body,
            'error' => $err,
        ];
        curl_multi_remove_handle($mh, $ch);
        curl_close($ch);
    }
    curl_multi_close($mh);
    return $results;
}

function mij_doh_txt(string $name): array {
    $ch = curl_init('https://cloudflare-dns.com/dns-query?name=' . urlencode($name) . '&type=TXT');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 4,
        CURLOPT_HTTPHEADER => ['Accept: application/dns-json'],
    ]);
    $res = curl_exec($ch);
    curl_close($ch);
    if (!$res) {
        return [];
    }
    $json = json_decode($res, true);
    $out = [];
    foreach ($json['Answer'] ?? [] as $ans) {
        if (!empty($ans['data'])) {
            $out[] = trim((string)$ans['data'], '"');
        }
    }
    return $out;
}

$altHost = str_starts_with($host, 'www.') ? substr($host, 4) : 'www.' . $host;
$baseRoot = 'https://' . $host;

$responses = mij_curl_multi_fetch([
    'main' => $normalizedUrl,
    'alt' => 'https://' . $altHost . '/',
    'robots' => $baseRoot . '/robots.txt',
    'llms' => $baseRoot . '/llms.txt',
    'security' => $baseRoot . '/.well-known/security.txt',
    'notfound' => $baseRoot . '/mij-404-audit-check-' . substr(md5($host), 0, 8),
    'sitemap' => $baseRoot . '/sitemap.xml',
]);

$main = $responses['main'];
if ($main['status'] === 0 || empty($main['body'])) {
    http_response_code(502);
    echo json_encode([
        'ok' => false,
        'error' => 'Gagal mengambil halaman target (' . ($main['error'] ?: 'HTTP ' . $main['status']) . ').',
    ]);
    exit;
}

$html = $main['body'];
$hdrs = $main['headers'];

// Parse HTML safely
libxml_use_internal_errors(true);
$dom = new DOMDocument();
$dom->loadHTML('<?xml encoding="utf-8" ?>' . $html, LIBXML_NOWARNING | LIBXML_NOERROR);
libxml_clear_errors();
$xpath = new DOMXPath($dom);

// Helpers
$checks = [];
$addCheck = static function (
    string $area,
    string $title,
    bool $passed,
    int $weight,
    string $severity,
    string $detail,
    string $fix = ''
) use (&$checks): void {
    $checks[] = [
        'area' => $area,
        'title' => $title,
        'passed' => $passed,
        'weight' => $weight,
        'severity' => $severity,
        'detail' => $detail,
        'fix' => $fix,
    ];
};

// --- 1. SEO FUNDAMENTALS ---
$titleNode = $xpath->query('//title')->item(0);
$titleText = $titleNode ? trim($titleNode->textContent) : '';
$titleLen = mb_strlen($titleText);
$addCheck(
    'SEO Fundamentals',
    'Title tag ada & panjang optimal (~30–65 karakter)',
    $titleLen >= 20 && $titleLen <= 70,
    2,
    'Medium',
    $titleText !== '' ? "\"{$titleText}\" ({$titleLen} karakter)" : 'Tag <title> tidak ditemui.',
    'Pastikan <title> unik, jelas menyebut brand & tawaran utama, sekitar 50–65 karakter.'
);

$metaDescNode = $xpath->query('//meta[translate(@name,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="description"]')->item(0);
$metaDesc = $metaDescNode ? trim((string)$metaDescNode->getAttribute('content')) : '';
$descLen = mb_strlen($metaDesc);
$addCheck(
    'SEO Fundamentals',
    'Meta description ada & panjang sesuai (~70–165 karakter)',
    $descLen >= 50 && $descLen <= 170,
    2,
    'Medium',
    $metaDesc !== '' ? "{$descLen} karakter" : 'Meta description tiada.',
    'Tambah <meta name="description"> yang ringkas dan padat nilai (120–160 karakter).'
);

$canonNode = $xpath->query('//link[translate(@rel,"ABCDEFGHIJKLMNOPQRSTUVWXYZ","abcdefghijklmnopqrstuvwxyz")="canonical"]')->item(0);
$canonHref = $canonNode ? trim((string)$canonNode->getAttribute('href')) : '';
$addCheck(
    'SEO Fundamentals',
    'Canonical URL ditetapkan',
    $canonHref !== '',
    2,
    'Medium',
    $canonHref !== '' ? $canonHref : 'Tag <link rel="canonical"> tiada.',
    'Tetapkan <link rel="canonical" href="..."> untuk elak isu duplicate content.'
);

$mainFinalHost = strtolower((string)(parse_url($main['effective_url'], PHP_URL_HOST) ?? $host));
$altFinalHost = strtolower((string)(parse_url($responses['alt']['effective_url'], PHP_URL_HOST) ?? $altHost));
$addCheck(
    'SEO Fundamentals',
    'www dan non-www redirect konsisten ke satu host',
    $responses['alt']['status'] > 0 && $mainFinalHost === $altFinalHost,
    2,
    'Medium',
    "Host utama: {$mainFinalHost}, Host alternatif berakhir di: {$altFinalHost}",
    'Tambah redirect 301 di .htaccess/server supaya www dan non-www menuju satu domain kanonik.'
);

$ogTitle = $xpath->query('//meta[@property="og:title"]')->length > 0;
$ogDesc = $xpath->query('//meta[@property="og:description"]')->length > 0;
$ogImg = $xpath->query('//meta[@property="og:image"]')->length > 0;
$ogAlt = $xpath->query('//meta[@property="og:image:alt"]')->length > 0;
$addCheck(
    'SEO Fundamentals',
    'Open Graph lengkap (title, description, image, image:alt)',
    $ogTitle && $ogDesc && $ogImg && $ogAlt,
    2,
    'Low',
    sprintf('og:title=%s, og:description=%s, og:image=%s, og:image:alt=%s', $ogTitle ? 'Ya' : 'Tiada', $ogDesc ? 'Ya' : 'Tiada', $ogImg ? 'Ya' : 'Tiada', $ogAlt ? 'Ya' : 'Tiada'),
    'Lengkapkan tag Open Graph termasuk og:image:alt untuk pratinjau media sosial & AI.'
);

$robotsTxt = $responses['robots']['status'] === 200 ? $responses['robots']['body'] : '';
$addCheck(
    'SEO Fundamentals',
    'robots.txt wujud & tidak menyekat semua crawler',
    $robotsTxt !== '' && !preg_match('/User-agent:\s*\*\s*[\r\n]+Disallow:\s*\/\s*$/im', $robotsTxt),
    2,
    'Severe',
    $robotsTxt !== '' ? 'robots.txt aktif (HTTP 200)' : 'robots.txt tidak ditemui (HTTP ' . $responses['robots']['status'] . ')',
    'Wujudkan /robots.txt yang membenarkan crawler utama dan menyertakan lokasi Sitemap.'
);

$sitemapOk = $responses['sitemap']['status'] === 200 && stripos($responses['sitemap']['body'], '<urlset') !== false;
$addCheck(
    'SEO Fundamentals',
    'sitemap.xml wujud & sah',
    $sitemapOk,
    2,
    'Medium',
    $sitemapOk ? 'sitemap.xml aktif' : 'sitemap.xml tidak sah atau 404',
    'Sediakan /sitemap.xml yang menyenaraikan semua halaman utama.'
);

$nfStatus = $responses['notfound']['status'];
$nfHasHome = stripos($responses['notfound']['body'], 'href="/"') !== false || stripos($responses['notfound']['body'], "href='{$baseRoot}'") !== false;
$addCheck(
    'SEO Fundamentals',
    'Halaman 404 mengembalikan status 404 & pautan kembali ke utama',
    $nfStatus === 404 && $nfHasHome,
    1,
    'Low',
    "HTTP {$nfStatus}" . ($nfHasHome ? ' (ada pautan ke /)' : ' (tiada pautan ke /)'),
    'Cipta halaman custom 404 dengan status HTTP 404 dan pautan kembali ke laman utama (/).'
);

// --- 2. GEO & AI READINESS ---
$hasOaiSearch = stripos($robotsTxt, 'OAI-SearchBot') !== false;
$hasClaudeSearch = stripos($robotsTxt, 'Claude-SearchBot') !== false;
$hasGptBot = stripos($robotsTxt, 'GPTBot') !== false;
$addCheck(
    'GEO & AI Readiness',
    'Crawler AI Search dinamakan eksplisit di robots.txt',
    $hasOaiSearch && $hasClaudeSearch && $hasGptBot,
    3,
    'Medium',
    sprintf('GPTBot=%s, OAI-SearchBot=%s, Claude-SearchBot=%s', $hasGptBot ? 'Ya' : 'Tiada', $hasOaiSearch ? 'Ya' : 'Tiada', $hasClaudeSearch ? 'Ya' : 'Tiada'),
    'Senaraikan User-agent: GPTBot, OAI-SearchBot, ClaudeBot, Claude-SearchBot, dan PerplexityBot dalam robots.txt.'
);

$llmsOk = $responses['llms']['status'] === 200 && strlen(trim($responses['llms']['body'])) > 40;
$addCheck(
    'GEO & AI Readiness',
    'llms.txt tersedia untuk ringkasan AI',
    $llmsOk,
    3,
    'Medium',
    $llmsOk ? 'llms.txt aktif (' . strlen($responses['llms']['body']) . ' bytes)' : 'llms.txt tidak ditemui',
    'Sediakan /llms.txt yang menerangkan profil bisnes, servis, harga, dan pautan rasmi dalam format Markdown.'
);

// Extract visible static text
$cloneDom = clone $dom;
$cloneXpath = new DOMXPath($cloneDom);
foreach ($cloneXpath->query('//script|//style|//noscript') as $rm) {
    $rm->parentNode?->removeChild($rm);
}
$bodyNode = $cloneXpath->query('//body')->item(0);
$visibleText = $bodyNode ? trim(preg_replace('/\s+/', ' ', $bodyNode->textContent)) : '';
$wordCount = $visibleText !== '' ? count(preg_split('/\s+/', $visibleText)) : 0;
$addCheck(
    'GEO & AI Readiness',
    'Kandungan HTML statis kaya & boleh diekstrak tanpa JS',
    $wordCount >= 180,
    3,
    'Severe',
    "{$wordCount} patah perkataan dalam HTML statis",
    'Pastikan teks utama, servis, harga, dan FAQ dirender dalam HTML statis (bukan kosong menunggu JS).'
);

// Accessible names on links & buttons
$emptyLinks = 0;
foreach ($xpath->query('//a') as $a) {
    $txt = trim(preg_replace('/\s+/', ' ', $a->textContent));
    $aria = trim((string)$a->getAttribute('aria-label'));
    $imgAlt = '';
    foreach ($xpath->query('.//img[@alt]', $a) as $im) {
        if (trim((string)$im->getAttribute('alt')) !== '') {
            $imgAlt = 'ok';
            break;
        }
    }
    if ($txt === '' && $aria === '' && $imgAlt === '') {
        $emptyLinks++;
    }
}
$emptyButtons = 0;
foreach ($xpath->query('//button') as $btn) {
    $txt = trim(preg_replace('/\s+/', ' ', $btn->textContent));
    $aria = trim((string)$btn->getAttribute('aria-label'));
    if ($txt === '' && $aria === '') {
        $emptyButtons++;
    }
}
$addCheck(
    'GEO & AI Readiness',
    'Semua pautan & butang mempunyai nama boleh baca (accessible name)',
    $emptyLinks === 0 && $emptyButtons === 0,
    3,
    'Medium',
    "{$emptyLinks} pautan & {$emptyButtons} butang tanpa label/teks",
    'Tambah teks fallback atau atribut aria-label pada setiap ikon butang dan pautan.'
);

// --- 3. STRUCTURED DATA (JSON-LD) ---
$jsonLdBlocks = [];
foreach ($xpath->query('//script[@type="application/ld+json"]') as $sc) {
    $decoded = json_decode(trim($sc->textContent), true);
    if (is_array($decoded)) {
        if (isset($decoded['@graph']) && is_array($decoded['@graph'])) {
            foreach ($decoded['@graph'] as $g) {
                if (is_array($g)) {
                    $jsonLdBlocks[] = $g;
                }
            }
        } else {
            $jsonLdBlocks[] = $decoded;
        }
    }
}
$foundTypes = [];
$hasKnowsAbout = false;
$hasOffers = false;
foreach ($jsonLdBlocks as $blk) {
    $t = $blk['@type'] ?? '';
    foreach ((array)$t as $oneT) {
        if ($oneT !== '') {
            $foundTypes[] = $oneT;
        }
    }
    if (!empty($blk['knowsAbout'])) {
        $hasKnowsAbout = true;
    }
    if (!empty($blk['hasOfferCatalog']) || !empty($blk['makesOffer'])) {
        $hasOffers = true;
    }
}
$foundTypes = array_values(array_unique($foundTypes));

$hasOrgOrBiz = (bool)array_intersect($foundTypes, ['Organization', 'LocalBusiness', 'ProfessionalService']);
$addCheck(
    'Structured Data',
    'Schema Organization / LocalBusiness wujud dalam JSON-LD',
    $hasOrgOrBiz,
    3,
    'Severe',
    $hasOrgOrBiz ? 'Ditemui: ' . implode(', ', $foundTypes) : 'Tiada schema Organization/LocalBusiness.',
    'Tambah blok JSON-LD @type Organization dan LocalBusiness dengan nama, URL, logo, dan kontak.'
);

$addCheck(
    'Structured Data',
    'Schema WebSite & FAQPage wujud untuk AI Answers',
    in_array('WebSite', $foundTypes, true) && in_array('FAQPage', $foundTypes, true),
    2,
    'Medium',
    sprintf('WebSite=%s, FAQPage=%s', in_array('WebSite', $foundTypes, true) ? 'Ya' : 'Tiada', in_array('FAQPage', $foundTypes, true) ? 'Ya' : 'Tiada'),
    'Sertakan schema WebSite dan FAQPage agar AI Search mudah memetik soalan lazim.'
);

$addCheck(
    'Structured Data',
    'Entiti dilengkapi knowsAbout & hasOfferCatalog',
    $hasKnowsAbout && $hasOffers,
    2,
    'Low',
    sprintf('knowsAbout=%s, hasOfferCatalog=%s', $hasKnowsAbout ? 'Ya' : 'Tiada', $hasOffers ? 'Ya' : 'Tiada'),
    'Tambah senarai knowsAbout dan hasOfferCatalog dalam schema Organization.'
);

// --- 4. TECHNICAL & SECURITY ---
$secHeaders = [
    'strict-transport-security' => 'HSTS',
    'content-security-policy' => 'CSP',
    'x-content-type-options' => 'nosniff',
    'x-frame-options' => 'X-Frame-Options',
    'referrer-policy' => 'Referrer-Policy',
    'permissions-policy' => 'Permissions-Policy',
];
$missingSec = [];
foreach ($secHeaders as $hk => $label) {
    if (empty($hdrs[$hk])) {
        $missingSec[] = $label;
    }
}
$addCheck(
    'Technical & Security',
    'Security headers lengkap (HSTS, CSP, nosniff, X-Frame, Referrer, Permissions)',
    count($missingSec) === 0,
    4,
    'Medium',
    count($missingSec) === 0 ? 'Semua 6 header keselamatan aktif' : 'Tiada: ' . implode(', ', $missingSec),
    'Tetapkan header keselamatan HTTP di .htaccess atau konfigurasi server.'
);

$hasNav = $xpath->query('//nav')->length > 0;
$internalLinks = 0;
foreach ($xpath->query('//a[@href]') as $a) {
    $href = trim((string)$a->getAttribute('href'));
    if ($href === '' || str_starts_with($href, '#') || str_starts_with($href, 'javascript:')) {
        continue;
    }
    if (str_starts_with($href, '/') || stripos($href, $baseRoot) === 0 || (!preg_match('#^https?://#i', $href) && !str_starts_with($href, 'mailto:') && !str_starts_with($href, 'tel:'))) {
        $internalLinks++;
    }
}
$addCheck(
    'Technical & Security',
    'Navigasi semantik <nav> & pautan dalaman statis (>= 3)',
    $hasNav && $internalLinks >= 3,
    3,
    'Severe',
    sprintf('<nav>=%s, Pautan dalaman=%d', $hasNav ? 'Ya' : 'Tiada', $internalLinks),
    'Bungkus menu utama dalam tag <nav> dan guna pautan <a href="/..."> statis.'
);

$hasCache = !empty($hdrs['etag']) || !empty($hdrs['last-modified']);
$addCheck(
    'Technical & Security',
    'ETag / Last-Modified & Cache-Control aktif',
    $hasCache && !empty($hdrs['cache-control']),
    2,
    'Medium',
    sprintf('ETag=%s, Last-Modified=%s, Cache-Control=%s', !empty($hdrs['etag']) ? 'Ya' : 'Tiada', !empty($hdrs['last-modified']) ? 'Ya' : 'Tiada', !empty($hdrs['cache-control']) ? 'Ya' : 'Tiada'),
    'Aktifkan ETag/Last-Modified dan Cache-Control untuk mempercepat crawling ulang.'
);

$imgsMissingDim = 0;
$totalImgs = 0;
foreach ($xpath->query('//img') as $img) {
    $totalImgs++;
    if (!$img->hasAttribute('width') || !$img->hasAttribute('height')) {
        $imgsMissingDim++;
    }
}
$addCheck(
    'Technical & Security',
    'Semua tag <img> mempunyai atribut width & height',
    $totalImgs === 0 || $imgsMissingDim === 0,
    2,
    'Medium',
    "{$imgsMissingDim} daripada {$totalImgs} imej tanpa width/height",
    'Tambah atribut width dan height pada setiap <img> untuk elak CLS (layout shift).'
);

$blockingHeadScripts = 0;
foreach ($xpath->query('//head//script[@src]') as $sc) {
    if (!$sc->hasAttribute('defer') && !$sc->hasAttribute('async') && strtolower((string)$sc->getAttribute('type')) !== 'module') {
        $blockingHeadScripts++;
    }
}
$addCheck(
    'Technical & Security',
    'Skrip di <head> menggunakan defer atau async',
    $blockingHeadScripts === 0,
    2,
    'Medium',
    "{$blockingHeadScripts} skrip render-blocking di <head>",
    'Tambah atribut defer atau async pada <script src="..."> di dalam <head>.'
);

$hasSvgFavicon = $xpath->query('//link[contains(@rel,"icon") and @type="image/svg+xml"]')->length > 0;
$addCheck(
    'Technical & Security',
    'SVG Favicon dipautkan (type="image/svg+xml")',
    $hasSvgFavicon,
    1,
    'Low',
    $hasSvgFavicon ? 'SVG favicon aktif' : 'Tiada SVG favicon',
    'Sertakan <link rel="icon" type="image/svg+xml" href="/favicon.svg">.'
);

$secTxtOk = $responses['security']['status'] === 200 && stripos($responses['security']['body'], 'Contact:') !== false;
$addCheck(
    'Technical & Security',
    '/.well-known/security.txt diterbitkan (RFC 9116)',
    $secTxtOk,
    2,
    'Medium',
    $secTxtOk ? 'security.txt aktif' : 'security.txt tiada (HTTP ' . $responses['security']['status'] . ')',
    'Terbitkan /.well-known/security.txt dengan medan Contact, Expires, dan Canonical.'
);

// --- 5. EMAIL SECURITY (Scored Separately) ---
$rootTxt = mij_doh_txt($host);
$dmarcTxt = mij_doh_txt('_dmarc.' . $host);
$mtaStsTxt = mij_doh_txt('_mta-sts.' . $host);

$hasSpf = false;
foreach ($rootTxt as $t) {
    if (stripos($t, 'v=spf1') !== false) {
        $hasSpf = true;
    }
}
$dmarcPolicy = 'Tiada';
$dmarcEnforced = false;
foreach ($dmarcTxt as $t) {
    if (stripos($t, 'v=DMARC1') !== false) {
        if (preg_match('/p=(none|quarantine|reject)/i', $t, $m)) {
            $dmarcPolicy = strtolower($m[1]);
            $dmarcEnforced = in_array($dmarcPolicy, ['quarantine', 'reject'], true);
        }
    }
}
$hasMtaStsDns = false;
foreach ($mtaStsTxt as $t) {
    if (stripos($t, 'v=STSv1') !== false) {
        $hasMtaStsDns = true;
    }
}

$emailChecks = [
    [
        'title' => 'SPF Record wujud',
        'passed' => $hasSpf,
        'detail' => $hasSpf ? 'SPF aktif' : 'Tiada rekod SPF',
    ],
    [
        'title' => 'DMARC Policy dikuatkuasakan (quarantine/reject)',
        'passed' => $dmarcEnforced,
        'detail' => 'Policy semasa: ' . $dmarcPolicy,
    ],
    [
        'title' => 'MTA-STS DNS Record wujud (_mta-sts)',
        'passed' => $hasMtaStsDns,
        'detail' => $hasMtaStsDns ? 'MTA-STS aktif' : 'Tiada rekod _mta-sts',
    ],
];
$emailPassed = count(array_filter($emailChecks, static fn($c) => $c['passed']));
$emailScore = (int)round(($emailPassed / count($emailChecks)) * 100);

// Aggregate Area & Total Scores
$areas = [];
$totalEarned = 0;
$totalMax = 0;
foreach ($checks as $c) {
    $a = $c['area'];
    if (!isset($areas[$a])) {
        $areas[$a] = ['earned' => 0, 'max' => 0, 'passed' => 0, 'failed' => 0];
    }
    $areas[$a]['max'] += $c['weight'];
    $totalMax += $c['weight'];
    if ($c['passed']) {
        $areas[$a]['earned'] += $c['weight'];
        $areas[$a]['passed']++;
        $totalEarned += $c['weight'];
    } else {
        $areas[$a]['failed']++;
    }
}

$overallPct = $totalMax > 0 ? (int)round(($totalEarned / $totalMax) * 100) : 0;
$grade = $overallPct >= 90 ? 'A' : ($overallPct >= 75 ? 'B' : ($overallPct >= 60 ? 'C' : ($overallPct >= 45 ? 'D' : 'F')));

$areaSummary = [];
foreach ($areas as $name => $st) {
    $areaSummary[] = [
        'name' => $name,
        'score' => $st['max'] > 0 ? (int)round(($st['earned'] / $st['max']) * 100) : 0,
        'earned' => $st['earned'],
        'max' => $st['max'],
        'passed' => $st['passed'],
        'failed' => $st['failed'],
    ];
}

$priorityFixes = array_values(array_filter($checks, static fn($c) => !$c['passed']));
usort($priorityFixes, static fn($a, $b) => $b['weight'] <=> $a['weight']);

$response = [
    'ok' => true,
    'cached' => false,
    'checkedAt' => gmdate('Y-m-d H:i:s') . ' UTC',
    'url' => $main['effective_url'],
    'host' => $host,
    'ttfbMs' => $main['total_time_ms'],
    'overallScore' => $overallPct,
    'grade' => $grade,
    'pointsEarned' => $totalEarned,
    'pointsMax' => $totalMax,
    'emailScore' => $emailScore,
    'emailChecks' => $emailChecks,
    'areas' => $areaSummary,
    'priorityFixes' => $priorityFixes,
    'allChecks' => $checks,
];

@file_put_contents($cacheFile, json_encode($response, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), LOCK_EX);
echo json_encode($response, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
