<?php 
// Metadata SEO Khusus Halaman Utama (Homepage)
$pageTitle = 'MIJ Digital ENT | Pembinaan Website & Sistem Perniagaan Malaysia'; 
$pageDescription = 'Pakar pembinaan website profesional, personal branding, corporate profile & sistem perniagaan khas di Malaysia. Percuma 1 tahun domain & cloud hosting.';
$pageKeywords = 'bina website malaysia, web developer kuala lumpur, personal branding website, corporate website malaysia, sistem perniagaan, web design, mij digital';
$headerLogo = '/mij-logo-dark.webp?v=1';
$headerLogoClass = 'h-9 md:h-12';

// Memanggil bagian atas website (Meta tag, CSS, Menu Navigasi)
include 'header.php'; 
?>
<style>
    @font-face {
        font-family: 'Avalon';
        src: url('/assets/fonts/Avalon.ttf') format('truetype');
        font-weight: 400 900;
        font-style: normal;
        font-display: swap;
    }
    @font-face {
        font-family: 'AvalonSolid';
        src: url('/assets/fonts/AvalonSolid.ttf') format('truetype');
        font-weight: 400 900;
        font-style: normal;
        font-display: swap;
    }
    .hero-avalon-wrap {
        position: relative;
        display: inline-block;
    }
    .hero-avalon-hollow {
        font-family: 'Avalon', 'Montserrat', sans-serif;
        font-weight: 400;
    }
    .hero-avalon-solid {
        position: absolute;
        inset: 0;
        font-family: 'AvalonSolid', 'Montserrat', sans-serif;
        font-weight: 400;
        pointer-events: none;
        user-select: none;
        -webkit-mask-image: radial-gradient(circle 95px at var(--hx, -999px) var(--hy, -999px), #000 0%, #000 48%, transparent 76%);
        mask-image: radial-gradient(circle 95px at var(--hx, -999px) var(--hy, -999px), #000 0%, #000 48%, transparent 76%);
    }
    #hero-cursor-glow {
        position: fixed;
        top: 0;
        left: 0;
        width: 460px;
        height: 460px;
        margin-left: -230px;
        margin-top: -230px;
        border-radius: 9999px;
        pointer-events: none;
        z-index: 25;
        opacity: 0;
        background: radial-gradient(
            circle,
            rgba(251, 146, 60, 0.34) 0%,
            rgba(234, 88, 12, 0.22) 38%,
            rgba(234, 88, 12, 0.06) 68%,
            transparent 100%
        );
        filter: blur(75px);
        mix-blend-mode: screen;
        transition: opacity 0.4s ease;
        will-change: transform, opacity;
    }
</style>

<div id="hero-scroll-track" class="relative w-full h-[850vh] bg-[#050608]">
<section class="sticky top-0 w-full h-[100vh] flex flex-col lg:flex-row items-stretch bg-[#09090d] overflow-hidden" id="home"
         x-data="{ 
             cursorDetected: true
         }">

    <!-- Last-Frame Dark-Blur Backdrop Revealed When Diagonal Split-Gate Opens -->
    <div id="hero-gate-backdrop"
         class="absolute inset-0 z-0 bg-[#09090d] pointer-events-none opacity-0 flex items-center justify-center overflow-hidden">
        <img src="/assets/frames-glassmorphism-1080p/frame_0120.webp?v=1"
             alt=""
             width="1920"
             height="1080"
             loading="lazy"
             decoding="async"
             style="filter: brightness(0.58) contrast(1.14) saturate(1.08);"
             class="absolute inset-0 w-full h-full object-cover scale-105 select-none">
        <div class="absolute inset-0 bg-black/65"></div>
        <div class="relative z-10 text-center px-6">
            <p class="text-orange-400 font-modernica font-bold tracking-[0.35em] text-xs uppercase mb-2">MIJ Digital ENT</p>
            <p class="font-modernica text-2xl sm:text-4xl font-black text-white uppercase tracking-tight">What Clients Say ↓</p>
        </div>
    </div>

    <!-- 3D Scroll-Driven WebP Sequence Canvas (Crisp native pixel render — brightness/contrast done in GLSL, no CSS filter blur) -->
    <canvas id="hero-3d-canvas"
            class="absolute inset-0 w-full h-full z-10 pointer-events-none opacity-100"></canvas>

    <!-- Permanent Subtle Dark Veil over 3D Frames (masks compression/blur & improves cinematic depth) -->
    <div id="hero-canvas-dark-veil"
         class="absolute inset-0 z-12 pointer-events-none bg-gradient-to-b from-black/35 via-black/25 to-black/50"></div>

    <!-- Circular Cursor Light Orb over Hero & 3D Frame -->
    <div id="hero-cursor-glow" aria-hidden="true"></div>

    <!-- Left-Side Soft Dark Scrim (keeps right-side 3D glass card bright & unobstructed) -->
    <div id="hero-text-scrim"
         class="absolute inset-0 z-15 pointer-events-none bg-gradient-to-b lg:bg-gradient-to-r from-[#050608]/92 via-[#050608]/55 lg:via-[#050608]/35 to-transparent will-change-[opacity]"></div>

    <!-- Diagonal Split-Gate Half Canvases (Belah Miring / di Akhir Frame) -->
    <canvas id="hero-gate-left"
            style="clip-path: polygon(0 0, 58% 0, 42% 100%, 0 100%);"
            class="absolute inset-0 w-full h-full z-35 pointer-events-none opacity-0 will-change-transform"></canvas>
    <canvas id="hero-gate-right"
            style="clip-path: polygon(58% 0, 100% 0, 100% 100%, 42% 100%);"
            class="absolute inset-0 w-full h-full z-35 pointer-events-none opacity-0 will-change-transform"></canvas>

    <!-- Subtle Dark Vignette for Crisp Depth over 3D Scene -->
    <div id="hero-canvas-vignette"
         class="absolute inset-0 z-15 pointer-events-none opacity-0 bg-gradient-to-t from-black/50 via-transparent to-black/30"></div>

    <!-- Hero Content (Dark Theme on the LEFT, slides left & hides on scroll) -->
    <div id="hero-text-col"
         class="w-full lg:w-7/12 flex flex-col justify-center px-6 sm:px-12 pt-28 sm:pt-36 lg:pt-32 pb-8 lg:pb-16 z-20 order-1 lg:order-1 text-left relative text-white will-change-transform">
        
        <div class="mx-auto max-w-3xl w-full flex flex-col justify-center transition-all duration-700 ease-out"
             :class="cursorDetected ? 'opacity-100 translate-y-0 filter-none' : 'opacity-0 translate-y-6 blur-sm pointer-events-none'">

            <div class="mb-4 flex items-center"> 
                <p class="text-orange-400 font-display font-bold tracking-[0.25em] uppercase text-[10px] sm:text-xs flex items-center">
                    <span x-text="text.hero_badge[lang]">Tentang Saya</span>
                </p>
            </div>

            <p class="font-modernica text-xl sm:text-2xl lg:text-3xl font-bold text-zinc-400 mb-2 leading-tight tracking-wide flex items-center" 
                x-text="text.hero_sub[lang]">
                SAYA MENDAKI. SAYA BERLARI.
            </p>
            
            <h1 class="font-modernica text-3xl sm:text-4xl lg:text-5xl xl:text-6xl font-black leading-[1.08] mb-6 tracking-tight text-white drop-shadow-[0_4px_24px_rgba(0,0,0,0.6)]">
                <span class="sr-only">MIJ Digital ENT — Pakar Pembinaan Website Profesional &amp; Sistem Perniagaan Malaysia: </span>
                <span class="block" x-text="text.hero_and[lang]">DAN</span>
                <span class="block">
                    <span class="hero-avalon-wrap">
                        <span class="hero-avalon-hollow text-white/90" x-text="text.hero_build[lang]">SAYA BOLEH BINA</span>
                        <span aria-hidden="true" class="hero-avalon-solid text-white" x-text="text.hero_build[lang]">SAYA BOLEH BINA</span>
                    </span>
                </span>
                <span class="block">
                    <span class="hero-avalon-wrap">
                        <span class="hero-avalon-hollow text-white/90" x-text="text.hero_a[lang]">SEBUAH </span>
                        <span aria-hidden="true" class="hero-avalon-solid text-white" x-text="text.hero_a[lang]">SEBUAH </span>
                    </span>
                    <span class="hero-avalon-wrap">
                        <span class="hero-avalon-hollow text-orange-500 drop-shadow-[0_0_14px_rgba(249,115,22,0.25)]" x-text="text.hero_beautiful[lang]">LAMAN WEB MENARIK</span>
                        <span aria-hidden="true" class="hero-avalon-solid text-orange-400 drop-shadow-[0_0_20px_rgba(249,115,22,0.45)]" x-text="text.hero_beautiful[lang]">LAMAN WEB MENARIK</span>
                    </span>
                </span>
                <span class="block text-white" x-text="text.hero_foryou[lang]">UNTUK ANDA.</span>
            </h1>

            <div class="mb-8 flex items-center pr-4">
                <p class="text-xs sm:text-sm md:text-base text-zinc-300 font-sans font-medium leading-relaxed max-w-xl" x-text="text.hero_desc[lang]">
                    Disiplin aktiviti luar diterapkan dalam kod yang sempurna. Saya membina aset digital berprestasi tinggi khusus untuk anda.
                </p>
            </div>

        </div>
    </div>

    <!-- Corner Action Buttons (Pojok Kiri & Pojok Kanan) -->
    <div id="hero-cta-bar"
         class="absolute bottom-6 sm:bottom-8 left-4 right-4 sm:left-12 sm:right-12 z-30 flex items-center justify-between gap-3 pointer-events-none will-change-[transform,opacity]">
        <a href="#pricing" class="pointer-events-auto px-5 sm:px-8 py-3.5 sm:py-4 bg-gradient-to-r from-orange-600 to-orange-500 text-white font-modernica font-black text-[10px] sm:text-xs tracking-[0.18em] sm:tracking-[0.2em] uppercase rounded-full shadow-[0_10px_30px_rgba(234,88,12,0.35)] hover:from-orange-500 hover:to-amber-500 transition-all duration-300 flex items-center gap-2.5 sm:gap-3 whitespace-nowrap group active:scale-95">
            <span x-text="text.btn_start[lang]">Bina Website Anda</span>
            <svg class="w-4 h-4 text-white group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
        </a>

        <a href="/portfolio" class="pointer-events-auto group px-5 sm:px-8 py-3.5 sm:py-4 bg-white/5 border border-white/20 text-white font-modernica font-bold text-[10px] sm:text-xs tracking-[0.18em] sm:tracking-[0.2em] uppercase hover:bg-white/10 hover:border-orange-400 transition rounded-full flex items-center gap-2 whitespace-nowrap backdrop-blur-sm">
            <span x-text="text.nav_portfolio[lang]">Portfolio</span>
        </a>
    </div>

    <!-- Subtle Scroll Indicator -->
    <div id="hero-scroll-cue"
         class="absolute bottom-20 sm:bottom-9 left-1/2 -translate-x-1/2 z-30 flex flex-col items-center gap-1.5 pointer-events-none transition-opacity duration-300">
        <span class="text-[10px] font-modernica font-bold tracking-[0.25em] uppercase text-zinc-200 bg-black/60 backdrop-blur-md px-3.5 py-1.5 rounded-full shadow-lg border border-white/15">
            Scroll to Explore 3D ↓
        </span>
    </div>
</section>
</div>

<script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.min.js"></script>
<script>
(function() {
    const track = document.getElementById('hero-scroll-track');
    const homeSection = document.getElementById('home');
    const canvas = document.getElementById('hero-3d-canvas');
    const gateLeft = document.getElementById('hero-gate-left');
    const gateRight = document.getElementById('hero-gate-right');
    const gateBackdrop = document.getElementById('hero-gate-backdrop');
    const vignette = document.getElementById('hero-canvas-vignette');
    const textCol = document.getElementById('hero-text-col');
    const ctaBar = document.getElementById('hero-cta-bar');
    const textScrim = document.getElementById('hero-text-scrim');
    const scrollCue = document.getElementById('hero-scroll-cue');
    const cursorGlow = document.getElementById('hero-cursor-glow');
    const holoEls = Array.from(document.querySelectorAll('.hero-avalon-wrap'));

    if (!track || !canvas || typeof THREE === 'undefined') return;

    const gateLeftCtx = gateLeft ? gateLeft.getContext('2d', { alpha: false }) : null;
    const gateRightCtx = gateRight ? gateRight.getContext('2d', { alpha: false }) : null;

    let gateCaptured = false;
    let targetProgress = 0;
    let currentProgress = 0;
    let lenis = null;

    let targetMouseX = 0, targetMouseY = 0;
    let curMouseX = 0, curMouseY = 0;
    let glowTargetX = -500, glowTargetY = -500;
    let glowCurX = -500, glowCurY = -500;
    let glowVisible = false;

    // Ensure cursor glow lives on document.body (avoids sticky/overflow clipping)
    if (cursorGlow && cursorGlow.parentElement !== document.body) {
        document.body.appendChild(cursorGlow);
    }

    const updatePointerEffects = (e) => {
        targetMouseX = (e.clientX / Math.max(1, window.innerWidth) - 0.5) * 2;
        targetMouseY = (e.clientY / Math.max(1, window.innerHeight) - 0.5) * 2;

        if (homeSection && cursorGlow) {
            const hRect = homeSection.getBoundingClientRect();
            const insideHero = e.clientX >= hRect.left && e.clientX <= hRect.right && e.clientY >= hRect.top && e.clientY <= hRect.bottom;
            if (insideHero) {
                glowTargetX = e.clientX;
                glowTargetY = e.clientY;
                if (!glowVisible) {
                    glowCurX = glowTargetX;
                    glowCurY = glowTargetY;
                    glowVisible = true;
                    cursorGlow.style.opacity = '1';
                }
            } else if (glowVisible) {
                glowVisible = false;
                cursorGlow.style.opacity = '0';
            }
        }

        for (let i = 0; i < holoEls.length; i++) {
            const el = holoEls[i];
            const r = el.getBoundingClientRect();
            el.style.setProperty('--hx', (e.clientX - r.left).toFixed(1) + 'px');
            el.style.setProperty('--hy', (e.clientY - r.top).toFixed(1) + 'px');
        }
    };

    window.addEventListener('pointermove', updatePointerEffects, { passive: true });
    window.addEventListener('mousemove', updatePointerEffects, { passive: true });
    document.addEventListener('mouseleave', () => {
        if (cursorGlow) {
            glowVisible = false;
            cursorGlow.style.opacity = '0';
        }
        for (let i = 0; i < holoEls.length; i++) {
            holoEls[i].style.setProperty('--hx', '-999px');
            holoEls[i].style.setProperty('--hy', '-999px');
        }
    }, { passive: true });

    // =========================================================================
    // REAL-TIME THREE.JS 4-ACT GLASSMORPHISM -> EXPLODE -> LAPTOP (NATIVE 4K)
    // =========================================================================
    const renderer = new THREE.WebGLRenderer({
        canvas,
        antialias: true,
        alpha: false,
        preserveDrawingBuffer: false,
        powerPreference: 'high-performance'
    });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setClearColor(0x050608, 1);
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.15;

    const maxAniso = renderer.capabilities.getMaxAnisotropy ? renderer.capabilities.getMaxAnisotropy() : 4;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(34, window.innerWidth / Math.max(1, window.innerHeight), 0.1, 100);
    camera.position.set(0, 0.1, 8.6);

    // Studio Silver-Platinum Lighting
    scene.add(new THREE.AmbientLight(0xd8e0ec, 0.85));

    const keyLight = new THREE.DirectionalLight(0xffffff, 2.1);
    keyLight.position.set(2.0, 6.0, 5.0);
    scene.add(keyLight);

    const rimLeft = new THREE.DirectionalLight(0xcbd5e1, 1.3);
    rimLeft.position.set(-6.0, 2.0, 3.5);
    scene.add(rimLeft);

    const rimBottom = new THREE.DirectionalLight(0x94a3b8, 0.9);
    rimBottom.position.set(0.0, -4.0, 4.0);
    scene.add(rimBottom);

    const cursorLight = new THREE.PointLight(0xffffff, 4.2, 10, 1.6);
    cursorLight.position.set(0, 0, 3.6);
    scene.add(cursorLight);

    // Volumetric Dark Silver Smoke Shader (matches video's rolling mist behind glass & laptop)
    const smokeUniforms = {
        uTime: { value: 0 },
        uMouse: { value: new THREE.Vector2(0, 0) },
        uLaptopP: { value: 0 }
    };
    const smokeMat = new THREE.ShaderMaterial({
        uniforms: smokeUniforms,
        depthWrite: false,
        vertexShader: `
            varying vec2 vUv;
            void main() {
                vUv = uv;
                gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
            }
        `,
        fragmentShader: `
            precision highp float;
            varying vec2 vUv;
            uniform float uTime;
            uniform vec2 uMouse;
            uniform float uLaptopP;

            float hash(vec2 p) {
                return fract(sin(dot(p, vec2(127.1, 311.7))) * 43758.5453123);
            }
            float noise(vec2 p) {
                vec2 i = floor(p);
                vec2 f = fract(p);
                f = f * f * (3.0 - 2.0 * f);
                float a = hash(i);
                float b = hash(i + vec2(1.0, 0.0));
                float c = hash(i + vec2(0.0, 1.0));
                float d = hash(i + vec2(1.0, 1.0));
                return mix(mix(a, b, f.x), mix(c, d, f.x), f.y);
            }
            float fbm(vec2 p) {
                float v = 0.0;
                float a = 0.5;
                mat2 rot = mat2(0.80, 0.60, -0.60, 0.80);
                for (int i = 0; i < 6; i++) {
                    v += a * noise(p);
                    p = rot * p * 2.01;
                    a *= 0.5;
                }
                return v;
            }
            void main() {
                vec2 uv = vUv;
                vec2 p = (uv - 0.5) * vec2(3.1, 1.85);
                // Silky double domain-warped volumetric mist
                vec2 q = vec2(
                    fbm(p + vec2(uTime * 0.032, -uTime * 0.012)),
                    fbm(p + vec2(5.2, 1.3) - vec2(uTime * 0.024, uTime * 0.010))
                );
                float r = fbm(p + 1.9 * q + vec2(1.7, 9.2) + vec2(uTime * 0.022, -uTime * 0.008));
                float wisp = fbm(p * 1.65 - 1.2 * q + vec2(-uTime * 0.028, uTime * 0.014));

                // Soft billowing cloud band behind glass & laptop
                float centerY = mix(0.45, 0.34, uLaptopP);
                float band = exp(-pow((uv.y - centerY) * 2.75, 2.0));
                float sideBillow = 0.72 + 0.45 * smoothstep(0.10, 0.46, abs(uv.x - 0.5));
                float edgeFade = smoothstep(0.0, 0.14, uv.x) * smoothstep(1.0, 0.86, uv.x);
                float smokeMain = smoothstep(0.22, 0.88, r) * band * sideBillow * edgeFade * 0.38;
                float smokeFine = smoothstep(0.35, 0.90, wisp) * band * edgeFade * 0.16;

                // Soft ambient depth glow behind subject
                float rad = length((uv - vec2(0.54, 0.50)) * vec2(1.2, 1.0));
                float bgGlow = exp(-rad * 2.1) * 0.08;

                // Cursor soft ambient illumination on mist
                vec2 mUv = vec2(uMouse.x * 0.5 + 0.5, 1.0 - (uMouse.y * 0.5 + 0.5));
                float mDist = length((uv - mUv) * vec2(1.5, 1.0));
                float mGlow = exp(-mDist * 3.8) * 0.12;

                vec3 col = vec3(0.018, 0.021, 0.028);
                col += vec3(0.52, 0.58, 0.66) * (smokeMain + bgGlow);
                col += vec3(0.75, 0.80, 0.88) * smokeFine;
                col += vec3(1.0, 0.96, 0.92) * mGlow;
                gl_FragColor = vec4(col, 1.0);
            }
        `
    });
    const smokePlane = new THREE.Mesh(new THREE.PlaneGeometry(26, 15), smokeMat);
    smokePlane.position.set(0, 0, -4.2);
    scene.add(smokePlane);

    // Helper: Crisp HiDPI Rounded-Rect Glass Texture
    function rr(c, x, y, w, h, r) {
        c.beginPath();
        c.moveTo(x + r, y);
        c.arcTo(x + w, y, x + w, y + h, r);
        c.arcTo(x + w, y + h, x, y + h, r);
        c.arcTo(x, y + h, x, y, r);
        c.arcTo(x, y, x + w, y, r);
        c.closePath();
    }

    function createGlassTexture(w, h, drawFn, opts = {}) {
        const cvs = document.createElement('canvas');
        cvs.width = w;
        cvs.height = h;
        const c = cvs.getContext('2d');
        c.clearRect(0, 0, w, h);

        const radius = opts.radius || 28;
        const fillAlpha = opts.fillAlpha ?? 0.15;

        // Frosted monochrome silver glass body
        const grad = c.createLinearGradient(0, 0, w, h);
        grad.addColorStop(0, `rgba(255, 255, 255, ${fillAlpha + 0.05})`);
        grad.addColorStop(0.5, `rgba(180, 192, 208, ${fillAlpha * 0.65})`);
        grad.addColorStop(1, `rgba(255, 255, 255, ${fillAlpha * 0.45})`);
        rr(c, 3, 3, w - 6, h - 6, radius);
        c.fillStyle = grad;
        c.fill();

        // Diagonal glossy glass highlight reflection
        const sheen = c.createLinearGradient(0, 0, w * 0.72, h * 0.72);
        sheen.addColorStop(0, 'rgba(255,255,255,0.20)');
        sheen.addColorStop(0.32, 'rgba(255,255,255,0.03)');
        sheen.addColorStop(0.55, 'rgba(255,255,255,0.0)');
        c.fillStyle = sheen;
        c.fill();

        // Sharp platinum specular border (with bright top-left & bottom-right catchlights)
        const borderGrad = c.createLinearGradient(0, 0, w, h);
        borderGrad.addColorStop(0, 'rgba(255,255,255,0.95)');
        borderGrad.addColorStop(0.28, 'rgba(255,255,255,0.45)');
        borderGrad.addColorStop(0.65, 'rgba(210,220,235,0.38)');
        borderGrad.addColorStop(1, 'rgba(255,255,255,0.85)');
        c.lineWidth = opts.borderWidth || 3;
        c.strokeStyle = borderGrad;
        c.stroke();

        drawFn(c, w, h);

        const tex = new THREE.CanvasTexture(cvs);
        tex.colorSpace = THREE.SRGBColorSpace;
        tex.anisotropy = maxAniso;
        tex.generateMipmaps = true;
        tex.minFilter = THREE.LinearMipmapLinearFilter;
        tex.magFilter = THREE.LinearFilter;
        return tex;
    }

    // Create 3D Glass Card with subtle real physical edge thickness
    function createGlassCardMesh(width3D, height3D, tex, thickness = 0.028) {
        const group = new THREE.Group();

        // Main crisp front face
        const frontMat = new THREE.MeshPhysicalMaterial({
            map: tex,
            transparent: true,
            roughness: 0.12,
            metalness: 0.08,
            clearcoat: 1.0,
            clearcoatRoughness: 0.08,
            reflectivity: 1.0,
            side: THREE.DoubleSide,
            depthWrite: false
        });
        const frontMesh = new THREE.Mesh(new THREE.PlaneGeometry(width3D, height3D), frontMat);
        frontMesh.position.z = thickness * 0.5;
        group.add(frontMesh);

        // Subtle back glass ghost layer for real 3D glass thickness on 3/4 angles
        const backMat = new THREE.MeshBasicMaterial({
            map: tex,
            transparent: true,
            opacity: 0.22,
            side: THREE.DoubleSide,
            depthWrite: false
        });
        const backMesh = new THREE.Mesh(new THREE.PlaneGeometry(width3D, height3D), backMat);
        backMesh.position.z = -thickness * 0.5;
        group.add(backMesh);

        return group;
    }

    // Procedural Starburst Specular Glint Sprite (matches frame_0030 top-edge flare)
    function createFlareTexture() {
        const cvs = document.createElement('canvas');
        cvs.width = 512;
        cvs.height = 512;
        const c = cvs.getContext('2d');
        const cx = 256, cy = 256;

        // Soft core halo
        const core = c.createRadialGradient(cx, cy, 0, cx, cy, 220);
        core.addColorStop(0, 'rgba(255,255,255,1.0)');
        core.addColorStop(0.12, 'rgba(240,248,255,0.85)');
        core.addColorStop(0.32, 'rgba(200,220,255,0.22)');
        core.addColorStop(1, 'rgba(255,255,255,0.0)');
        c.fillStyle = core;
        c.fillRect(0, 0, 512, 512);

        // 4-point diagonal & horizontal crisp lens rays
        c.save();
        c.translate(cx, cy);
        const drawRay = (angle, len, thick, alpha) => {
            c.save();
            c.rotate(angle);
            const g = c.createLinearGradient(-len, 0, len, 0);
            g.addColorStop(0, 'rgba(255,255,255,0)');
            g.addColorStop(0.5, `rgba(255,255,255,${alpha})`);
            g.addColorStop(1, 'rgba(255,255,255,0)');
            c.fillStyle = g;
            c.fillRect(-len, -thick * 0.5, len * 2, thick);
            c.restore();
        };
        drawRay(0, 250, 7, 0.85);
        drawRay(Math.PI / 4, 240, 5, 0.72);
        drawRay(-Math.PI / 4, 240, 5, 0.72);
        drawRay(Math.PI / 2, 160, 4, 0.45);
        c.restore();

        const tex = new THREE.CanvasTexture(cvs);
        tex.colorSpace = THREE.SRGBColorSpace;
        return tex;
    }

    const flareMat = new THREE.SpriteMaterial({
        map: createFlareTexture(),
        transparent: true,
        blending: THREE.AdditiveBlending,
        depthWrite: false,
        opacity: 0.0
    });
    const topFlare = new THREE.Sprite(flareMat);
    topFlare.scale.set(2.8, 2.8, 1);

    // =========================================================================
    // DRAW ALL 9 EXACT MONOCHROME GLASS UI TEXTURES (MATCHING VIDEO)
    // =========================================================================
    // 1. Back Outer Glass Frame (Sidebar + Topbar)
    const texOuterFrame = createGlassTexture(1600, 1020, (c, w, h) => {
        // Topbar & Sidebar thin dividers
        c.strokeStyle = 'rgba(255,255,255,0.24)';
        c.lineWidth = 2;
        c.beginPath(); c.moveTo(6, 86); c.lineTo(w - 6, 86); c.stroke();
        c.beginPath(); c.moveTo(315, 86); c.lineTo(315, h - 6); c.stroke();

        // Left logo dot + pill
        c.fillStyle = 'rgba(255,255,255,0.88)';
        c.beginPath(); c.arc(54, 44, 15, 0, Math.PI * 2); c.fill();
        rr(c, 88, 33, 105, 22, 11); c.fillStyle = 'rgba(255,255,255,0.34)'; c.fill();

        // Top nav pills
        rr(c, 355, 34, 88, 20, 10); c.fillStyle = 'rgba(255,255,255,0.82)'; c.fill();
        [470, 575, 680].forEach((x) => {
            rr(c, x, 36, 78, 16, 8); c.fillStyle = 'rgba(255,255,255,0.28)'; c.fill();
        });

        // Search icon + bell + CTA pill top right
        c.strokeStyle = 'rgba(255,255,255,0.75)'; c.lineWidth = 2.5;
        c.beginPath(); c.arc(w - 235, 42, 10, 0, Math.PI * 2); c.stroke();
        c.beginPath(); c.moveTo(w - 227, 50); c.lineTo(w - 220, 57); c.stroke();
        c.beginPath(); c.arc(w - 190, 44, 9, Math.PI, 0); c.lineTo(w - 181, 53); c.lineTo(w - 199, 53); c.closePath(); c.stroke();
        rr(c, w - 154, 26, 116, 36, 18); c.fillStyle = 'rgba(255,255,255,0.88)'; c.fill();

        // Sidebar 8 nav items
        for (let i = 0; i < 8; i++) {
            const y = 144 + i * 66;
            if (i === 1) {
                rr(c, 26, y - 14, 264, 48, 12);
                c.fillStyle = 'rgba(255,255,255,0.16)';
                c.fill();
            }
            rr(c, 48, y, 22, 22, 6);
            c.fillStyle = i === 1 ? 'rgba(255,255,255,0.92)' : 'rgba(255,255,255,0.48)';
            c.fill();
            rr(c, 88, y + 4, 110 + (i % 3) * 28, 14, 7);
            c.fillStyle = i === 1 ? 'rgba(255,255,255,0.88)' : 'rgba(255,255,255,0.34)';
            c.fill();
        }
        // Bottom user avatar & name
        c.beginPath(); c.arc(62, h - 62, 24, 0, Math.PI * 2);
        c.fillStyle = 'rgba(255,255,255,0.85)'; c.fill();
        c.beginPath(); c.arc(62, h - 66, 9, 0, Math.PI * 2);
        c.fillStyle = 'rgba(30,35,45,0.85)'; c.fill();
        rr(c, 102, h - 72, 130, 14, 7); c.fillStyle = 'rgba(255,255,255,0.62)'; c.fill();
        rr(c, 102, h - 50, 86, 10, 5); c.fillStyle = 'rgba(255,255,255,0.28)'; c.fill();
    }, { radius: 34, fillAlpha: 0.12 });

    // 2. Second Translucent Shell Frame (creates the double-pane glass split in frame_0060)
    const texMidShell = createGlassTexture(1600, 1020, (c, w, h) => {
        c.strokeStyle = 'rgba(255,255,255,0.22)';
        c.lineWidth = 2;
        c.beginPath(); c.moveTo(6, 86); c.lineTo(w - 6, 86); c.stroke();
        rr(c, w - 154, 26, 116, 36, 18); c.fillStyle = 'rgba(255,255,255,0.55)'; c.fill();
    }, { radius: 34, fillAlpha: 0.04, borderWidth: 3.5 });

    // 3. Top-Center Hero Banner Card (wavy glass sheen + 2 pills)
    const texBanner = createGlassTexture(860, 380, (c, w, h) => {
        // Signature curved wave gloss on right side (from video)
        const wg = c.createRadialGradient(w * 0.72, h * 0.45, 20, w * 0.72, h * 0.45, 280);
        wg.addColorStop(0, 'rgba(255,255,255,0.28)');
        wg.addColorStop(1, 'rgba(255,255,255,0)');
        c.fillStyle = wg;
        c.fillRect(0, 0, w, h);

        c.strokeStyle = 'rgba(255,255,255,0.38)'; c.lineWidth = 2.5;
        c.beginPath(); c.moveTo(w * 0.48, h); c.quadraticCurveTo(w * 0.65, h * 0.25, w, h * 0.35); c.stroke();
        c.beginPath(); c.moveTo(w * 0.56, 0); c.quadraticCurveTo(w * 0.72, h * 0.62, w, h * 0.78); c.stroke();

        rr(c, 48, 74, 310, 32, 16); c.fillStyle = 'rgba(255,255,255,0.84)'; c.fill();
        rr(c, 48, 130, 390, 18, 9); c.fillStyle = 'rgba(255,255,255,0.36)'; c.fill();
        rr(c, 48, 166, 280, 16, 8); c.fillStyle = 'rgba(255,255,255,0.26)'; c.fill();

        rr(c, 48, 250, 165, 56, 18); c.fillStyle = 'rgba(255,255,255,0.92)'; c.fill();
        rr(c, 232, 250, 165, 56, 18); c.strokeStyle = 'rgba(255,255,255,0.65)'; c.lineWidth = 2.5; c.stroke();
    }, { radius: 24, fillAlpha: 0.16 });

    // 4. Top-Right Profile Card (avatar, 3 bars, checkmark, toggle)
    const texProfile = createGlassTexture(460, 380, (c, w, h) => {
        c.beginPath(); c.arc(76, 76, 36, 0, Math.PI * 2); c.fillStyle = 'rgba(255,255,255,0.88)'; c.fill();
        c.beginPath(); c.arc(76, 70, 13, 0, Math.PI * 2); c.fillStyle = 'rgba(28,32,42,0.85)'; c.fill();
        rr(c, 132, 54, 155, 20, 10); c.fillStyle = 'rgba(255,255,255,0.75)'; c.fill();
        rr(c, 132, 86, 100, 14, 7); c.fillStyle = 'rgba(255,255,255,0.32)'; c.fill();

        [0.84, 0.56, 0.72].forEach((pct, i) => {
            const y = 158 + i * 44;
            rr(c, 42, y, w - 84, 14, 7); c.fillStyle = 'rgba(255,255,255,0.16)'; c.fill();
            rr(c, 42, y, (w - 84) * pct, 14, 7); c.fillStyle = 'rgba(255,255,255,0.75)'; c.fill();
        });

        c.strokeStyle = 'rgba(255,255,255,0.88)'; c.lineWidth = 3.5;
        c.beginPath(); c.arc(68, 322, 22, 0, Math.PI * 2); c.stroke();
        c.beginPath(); c.moveTo(58, 322); c.lineTo(65, 329); c.lineTo(79, 314); c.stroke();

        rr(c, w - 110, 306, 68, 32, 16); c.fillStyle = 'rgba(255,255,255,0.28)'; c.fill();
        c.beginPath(); c.arc(w - 58, 322, 12, 0, Math.PI * 2); c.fillStyle = '#ffffff'; c.fill();
    }, { radius: 24, fillAlpha: 0.16 });

    // 5. Mid-Left Line Chart Card
    const texLineChart = createGlassTexture(420, 360, (c, w, h) => {
        rr(c, 36, 40, 165, 18, 9); c.fillStyle = 'rgba(255,255,255,0.78)'; c.fill();
        rr(c, 36, 70, 220, 12, 6); c.fillStyle = 'rgba(255,255,255,0.30)'; c.fill();
        c.strokeStyle = 'rgba(255,255,255,0.14)'; c.lineWidth = 2;
        for (let i = 0; i < 4; i++) {
            const y = 134 + i * 48;
            c.beginPath(); c.moveTo(36, y); c.lineTo(w - 36, y); c.stroke();
        }
        c.strokeStyle = 'rgba(255,255,255,0.95)'; c.lineWidth = 4.5;
        c.beginPath();
        c.moveTo(38, 286);
        c.bezierCurveTo(110, 260, 155, 190, 220, 220);
        c.bezierCurveTo(285, 250, 330, 145, w - 38, 165);
        c.stroke();

        c.strokeStyle = 'rgba(255,255,255,0.48)'; c.lineWidth = 3;
        c.beginPath();
        c.moveTo(38, 300);
        c.bezierCurveTo(125, 225, 195, 275, 270, 195);
        c.bezierCurveTo(320, 150, 355, 185, w - 38, 130);
        c.stroke();
    }, { radius: 24, fillAlpha: 0.16 });

    // 6. Mid-Center Bar Chart Card
    const texBarChart = createGlassTexture(420, 360, (c, w, h) => {
        rr(c, 36, 40, 150, 18, 9); c.fillStyle = 'rgba(255,255,255,0.78)'; c.fill();
        rr(c, w - 110, 36, 72, 24, 12); c.strokeStyle = 'rgba(255,255,255,0.45)'; c.lineWidth = 2; c.stroke();
        const bars = [86, 148, 112, 185, 132, 198, 162];
        bars.forEach((bh, i) => {
            const x = 44 + i * 49;
            const y = 304 - bh;
            rr(c, x, y, 28, bh, 8);
            c.fillStyle = i === 5 ? 'rgba(255,255,255,0.95)' : 'rgba(255,255,255,0.68)';
            c.fill();
        });
    }, { radius: 24, fillAlpha: 0.16 });

    // 7. Mid-Right Activity Feed Card
    const texList = createGlassTexture(460, 360, (c, w, h) => {
        rr(c, 36, 40, 155, 18, 9); c.fillStyle = 'rgba(255,255,255,0.78)'; c.fill();
        for (let i = 0; i < 3; i++) {
            const y = 96 + i * 78;
            rr(c, 32, y, w - 64, 62, 14); c.fillStyle = 'rgba(255,255,255,0.08)'; c.fill();
            c.beginPath(); c.arc(70, y + 31, 19, 0, Math.PI * 2);
            c.fillStyle = i === 0 ? 'rgba(255,255,255,0.90)' : 'rgba(255,255,255,0.58)'; c.fill();
            rr(c, 106, y + 16, 175, 12, 6); c.fillStyle = 'rgba(255,255,255,0.78)'; c.fill();
            rr(c, 106, y + 36, 115, 10, 5); c.fillStyle = 'rgba(255,255,255,0.32)'; c.fill();
        }
    }, { radius: 24, fillAlpha: 0.16 });

    // 8. Bottom-Left 3-Tile Grid Card
    const texGrid = createGlassTexture(860, 300, (c, w, h) => {
        rr(c, 38, 34, 195, 18, 9); c.fillStyle = 'rgba(255,255,255,0.74)'; c.fill();
        for (let i = 0; i < 3; i++) {
            const x = 38 + i * 268;
            rr(c, x, 76, 248, 145, 16); c.fillStyle = 'rgba(255,255,255,0.16)'; c.fill();
            rr(c, x, 236, 155, 14, 7); c.fillStyle = 'rgba(255,255,255,0.55)'; c.fill();
            rr(c, x, 258, 105, 10, 5); c.fillStyle = 'rgba(255,255,255,0.28)'; c.fill();
        }
    }, { radius: 24, fillAlpha: 0.16 });

    // 9. Bottom-Right Message/Action Widget (exact 8th card from frame_0001/0120)
    const texWidget = createGlassTexture(460, 300, (c, w, h) => {
        c.beginPath(); c.arc(62, 64, 22, 0, Math.PI * 2); c.fillStyle = 'rgba(255,255,255,0.72)'; c.fill();
        rr(c, 100, 52, 165, 16, 8); c.fillStyle = 'rgba(255,255,255,0.65)'; c.fill();
        rr(c, 36, 110, w - 72, 92, 16); c.fillStyle = 'rgba(255,255,255,0.12)'; c.fill();
        rr(c, 54, 134, 210, 12, 6); c.fillStyle = 'rgba(255,255,255,0.38)'; c.fill();
        rr(c, 54, 160, 155, 12, 6); c.fillStyle = 'rgba(255,255,255,0.24)'; c.fill();
        rr(c, w - 156, 226, 120, 42, 21); c.fillStyle = 'rgba(255,255,255,0.88)'; c.fill();
    }, { radius: 24, fillAlpha: 0.16 });

    // =========================================================================
    // 3D SPACE-GRAY ALUMINUM LAPTOP CHASSIS (RISES IN ACT 3-4)
    // =========================================================================
    const laptopGroup = new THREE.Group();
    const aluminumMat = new THREE.MeshStandardMaterial({
        color: 0x3b4048,
        metalness: 0.82,
        roughness: 0.28,
        transparent: true,
        opacity: 0
    });
    const darkBezelMat = new THREE.MeshStandardMaterial({
        color: 0x0b0c10,
        metalness: 0.4,
        roughness: 0.22,
        transparent: true,
        opacity: 0
    });

    // Screen Lid Outer Aluminum Frame (sits directly behind the assembled glass dashboard)
    const lidFrame = new THREE.Mesh(new THREE.BoxGeometry(5.82, 3.74, 0.08), aluminumMat);
    lidFrame.position.set(0, 0, -0.14);
    laptopGroup.add(lidFrame);

    const lidScreenBg = new THREE.Mesh(new THREE.PlaneGeometry(5.68, 3.60), darkBezelMat);
    lidScreenBg.position.set(0, 0, -0.095);
    laptopGroup.add(lidScreenBg);

    // Laptop Base Deck + Crisp Procedural Backlit Keyboard Texture
    const kbCanvas = document.createElement('canvas');
    kbCanvas.width = 1024;
    kbCanvas.height = 640;
    const kc = kbCanvas.getContext('2d');
    kc.fillStyle = '#2d3138';
    kc.fillRect(0, 0, 1024, 640);
    // Keyboard recessed well
    rr(kc, 64, 44, 896, 320, 16);
    kc.fillStyle = '#0e1014';
    kc.fill();
    // Crisp keyboard keys
    for (let row = 0; row < 5; row++) {
        const cols = row === 4 ? 8 : 13;
        const kw = (852 - (cols - 1) * 10) / cols;
        for (let col = 0; col < cols; col++) {
            const x = 86 + col * (kw + 10);
            const y = 64 + row * 58;
            rr(kc, x, y, kw, 46, 6);
            kc.fillStyle = '#1b1e25';
            kc.fill();
            kc.strokeStyle = 'rgba(255,255,255,0.16)';
            kc.lineWidth = 1.5;
            kc.stroke();
        }
    }
    // Trackpad
    rr(kc, 342, 392, 340, 206, 18);
    kc.fillStyle = '#242830';
    kc.fill();
    kc.strokeStyle = 'rgba(255,255,255,0.18)';
    kc.lineWidth = 2;
    kc.stroke();

    const kbTex = new THREE.CanvasTexture(kbCanvas);
    kbTex.colorSpace = THREE.SRGBColorSpace;
    kbTex.anisotropy = maxAniso;

    const baseTopMat = new THREE.MeshStandardMaterial({
        map: kbTex,
        metalness: 0.65,
        roughness: 0.34,
        transparent: true,
        opacity: 0
    });
    const baseDeck = new THREE.Mesh(
        new THREE.BoxGeometry(5.96, 0.14, 3.85),
        [aluminumMat, aluminumMat, baseTopMat, aluminumMat, aluminumMat, aluminumMat]
    );
    baseDeck.position.set(0, -1.94, 1.78);
    laptopGroup.add(baseDeck);

    // Subtle dark reflective studio table beneath laptop
    const floorMat = new THREE.MeshStandardMaterial({
        color: 0x0b0c10,
        metalness: 0.35,
        roughness: 0.42,
        transparent: true,
        opacity: 0
    });
    const studioFloor = new THREE.Mesh(new THREE.PlaneGeometry(30, 18), floorMat);
    studioFloor.rotation.x = -Math.PI / 2;
    studioFloor.position.set(0, -2.02, 1.5);
    laptopGroup.add(studioFloor);

    // Root container
    const rootGroup = new THREE.Group();
    scene.add(rootGroup);
    rootGroup.add(laptopGroup);
    rootGroup.add(topFlare);

    // Subtle Floating Ambient Dust Motes in 3D Space (extra depth & polish)
    const moteCount = 70;
    const motePos = new Float32Array(moteCount * 3);
    for (let i = 0; i < moteCount; i++) {
        motePos[i * 3] = (Math.random() - 0.5) * 14;
        motePos[i * 3 + 1] = (Math.random() - 0.5) * 7;
        motePos[i * 3 + 2] = (Math.random() - 0.5) * 5;
    }
    const moteGeo = new THREE.BufferGeometry();
    moteGeo.setAttribute('position', new THREE.BufferAttribute(motePos, 3));
    const moteMat = new THREE.PointsMaterial({
        color: 0xe2e8f0,
        size: 0.035,
        transparent: true,
        opacity: 0.32,
        blending: THREE.AdditiveBlending,
        depthWrite: false
    });
    const dustMotes = new THREE.Points(moteGeo, moteMat);
    scene.add(dustMotes);

    // =========================================================================
    // 9 GLASS LAYERS: ASSEMBLED (p0) -> EXPLODED (pMid) -> LOCKED ON LAPTOP (pEnd)
    // =========================================================================
    const cards = [
        {
            // Back main glass frame
            mesh: createGlassCardMesh(5.55, 3.50, texOuterFrame, 0.03),
            p0: [0, 0, -0.05],
            pMid: [-1.45, 0.02, -1.55],
            pEnd: [0, 0, -0.06],
            rMid: [0.01, 0.06, 0]
        },
        {
            // Translucent front shell (splits cleanly like frame_0060)
            mesh: createGlassCardMesh(5.55, 3.50, texMidShell, 0.02),
            p0: [0, 0, 0.01],
            pMid: [0.15, 0.06, -0.45],
            pEnd: [0, 0, -0.02],
            rMid: [0.01, 0.02, 0]
        },
        {
            // Top-center Hero Banner
            mesh: createGlassCardMesh(2.40, 1.04, texBanner),
            p0: [0.05, 0.80, 0.04],
            pMid: [0.65, 1.02, 0.65],
            pEnd: [0.05, 0.80, 0.02],
            rMid: [-0.03, -0.05, 0]
        },
        {
            // Top-right Profile Card
            mesh: createGlassCardMesh(1.36, 1.04, texProfile),
            p0: [2.02, 0.80, 0.04],
            pMid: [2.58, 1.15, 1.15],
            pEnd: [2.02, 0.80, 0.02],
            rMid: [-0.02, -0.10, 0.01]
        },
        {
            // Mid-left Line Chart
            mesh: createGlassCardMesh(1.16, 0.98, texLineChart),
            p0: [-0.57, -0.26, 0.05],
            pMid: [-0.75, -0.22, 1.35],
            pEnd: [-0.57, -0.26, 0.02],
            rMid: [0.02, 0.05, -0.01]
        },
        {
            // Mid-center Bar Chart
            mesh: createGlassCardMesh(1.16, 0.98, texBarChart),
            p0: [0.67, -0.26, 0.05],
            pMid: [1.05, -0.26, 0.95],
            pEnd: [0.67, -0.26, 0.02],
            rMid: [0.01, -0.04, 0]
        },
        {
            // Mid-right Activity Feed
            mesh: createGlassCardMesh(1.36, 0.98, texList),
            p0: [2.02, -0.26, 0.05],
            pMid: [2.65, -0.30, 0.45],
            pEnd: [2.02, -0.26, 0.02],
            rMid: [0.02, -0.08, 0]
        },
        {
            // Bottom-left 3-Tile Grid
            mesh: createGlassCardMesh(2.40, 0.82, texGrid),
            p0: [0.05, -1.24, 0.04],
            pMid: [0.45, -1.32, 1.55],
            pEnd: [0.05, -1.24, 0.02],
            rMid: [0.04, -0.02, 0]
        },
        {
            // Bottom-right Widget
            mesh: createGlassCardMesh(1.36, 0.82, texWidget),
            p0: [2.02, -1.24, 0.04],
            pMid: [2.62, -1.35, 0.85],
            pEnd: [2.02, -1.24, 0.02],
            rMid: [0.03, -0.09, 0]
        }
    ];

    cards.forEach((c) => {
        c.mesh.position.set(c.p0[0], c.p0[1], c.p0[2]);
        rootGroup.add(c.mesh);
    });

    function resizeCanvas() {
        const w = window.innerWidth;
        const h = Math.max(1, window.innerHeight);
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        renderer.setPixelRatio(dpr);
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();

        // Gate canvases use 1x backing store for instant split-gate capture without lag
        if (gateLeft) { gateLeft.width = w; gateLeft.height = h; }
        if (gateRight) { gateRight.width = w; gateRight.height = h; }
        gateCaptured = false;
    }

    function clamp01(v) { return Math.max(0, Math.min(1, v)); }
    function smoothstep(t) { return t * t * (3 - 2 * t); }
    function lerp(a, b, t) { return a + (b - a) * t; }

    function render3DScene(p, nowSec) {
        // Smoother 4-Act Timeline over 850vh:
        // Intro (0.00 -> 0.18): Card sits cleanly on RIGHT side (unobstructed by left hero text), glides to center on scroll
        // Act 1 (0.14 -> 0.30): Centered + Starburst Top-Edge Glint sweeps bezel
        // Act 2 (0.24 -> 0.58): Explode & Orbit 3/4 Isometric
        // Act 3 (0.58 -> 0.82): Reassemble + Space-Gray Laptop rises underneath
        // Act 4 (0.82 -> 0.90): Hero Laptop Showcase on Dark Studio Floor
        const centerGlide = smoothstep(clamp01(p / 0.18));
        const explodeIn = smoothstep(clamp01((p - 0.22) / 0.30));
        const reassemble = smoothstep(clamp01((p - 0.58) / 0.24));
        const explodeAmt = explodeIn * (1.0 - reassemble);
        const laptopAmt = smoothstep(clamp01((p - 0.64) / 0.22));

        smokeUniforms.uTime.value = nowSec;
        smokeUniforms.uMouse.value.set(curMouseX, curMouseY);
        smokeUniforms.uLaptopP.value = laptopAmt;

        // Gentle 3D dust drift
        dustMotes.rotation.y = nowSec * 0.018;
        dustMotes.position.y = Math.sin(nowSec * 0.35) * 0.12;

        // Top-bezel Starburst Flare (peaks around p = 0.24)
        const flareBell = Math.exp(-Math.pow((p - 0.24) / 0.085, 2));
        flareMat.opacity = flareBell * 0.95;
        topFlare.position.set(lerp(-1.5, 1.5, clamp01((p - 0.08) / 0.32)), 1.74, 0.14);
        const flareScale = 1.6 + flareBell * 1.9;
        topFlare.scale.set(flareScale, flareScale, 1);

        // Camera Choreography
        let camX, camY, camZ;
        if (p < 0.56) {
            const t = smoothstep(clamp01((p - 0.12) / 0.44));
            camX = lerp(0.15, -2.75, t);
            camY = lerp(0.08, 0.34, t);
            camZ = lerp(8.5, 7.9, t);
        } else {
            const t = smoothstep(clamp01((p - 0.56) / 0.30));
            camX = lerp(-2.75, 0.68, t);
            camY = lerp(0.34, 0.44, t);
            camZ = lerp(7.9, 8.7, t);
        }
        camera.position.set(camX + curMouseX * 0.36, camY - curMouseY * 0.20, camZ);
        camera.lookAt(lerp(0.15, 0.0, laptopAmt), lerp(0.0, -0.30, laptopAmt), 0.2);

        // Real 3D Cursor Specular Light
        cursorLight.position.set(curMouseX * 4.2, -curMouseY * 2.6, 3.6);

        // Position & Rotate all 9 Glass Layers
        for (let i = 0; i < cards.length; i++) {
            const c = cards[i];
            const idleFloat = Math.sin(nowSec * 1.05 + i * 0.85) * 0.025 * (1.0 - laptopAmt);
            const bx = lerp(c.p0[0], c.pEnd[0], reassemble);
            const by = lerp(c.p0[1], c.pEnd[1], reassemble);
            const bz = lerp(c.p0[2], c.pEnd[2], reassemble);

            c.mesh.position.set(
                lerp(bx, c.pMid[0], explodeAmt),
                lerp(by, c.pMid[1], explodeAmt) + idleFloat,
                lerp(bz, c.pMid[2], explodeAmt)
            );
            c.mesh.rotation.set(
                c.rMid[0] * explodeAmt - curMouseY * 0.03 * (1 - laptopAmt * 0.5),
                c.rMid[1] * explodeAmt + curMouseX * 0.04 * (1 - laptopAmt * 0.5),
                c.rMid[2] * explodeAmt
            );
        }

        // Materialize & Rise 3D Laptop Chassis smoothly during Act 3-4
        aluminumMat.opacity = laptopAmt;
        darkBezelMat.opacity = laptopAmt * 0.92;
        baseTopMat.opacity = laptopAmt;
        floorMat.opacity = laptopAmt * 0.88;
        laptopGroup.position.y = lerp(-0.55, 0.0, laptopAmt);

        // Right-corner hero placement at p=0 (avoids left hero text), glides smoothly to center on scroll
        const isMobile = window.innerWidth < 768;
        const baseScale = isMobile ? 0.52 : lerp(0.76, 0.96, centerGlide);
        rootGroup.scale.setScalar(baseScale);
        rootGroup.position.x = isMobile ? 0.0 : lerp(2.15, 0.0, centerGlide);
        rootGroup.position.y = isMobile ? lerp(-0.85, 0.15, centerGlide) : lerp(-0.08, 0.22, laptopAmt);
        rootGroup.rotation.y = isMobile ? 0.0 : lerp(-0.24, 0.0, centerGlide);

        renderer.render(scene, camera);
    }

    function updateScene(p, nowSec) {
        const introP = clamp01(p / 0.07);
        if (textCol) {
            textCol.style.opacity = String(1 - introP);
            textCol.style.transform = `translate3d(${-introP * 140}px, 0, 0)`;
            textCol.style.pointerEvents = introP > 0.4 ? 'none' : 'auto';
        }
        if (ctaBar) {
            ctaBar.style.opacity = String(1 - introP);
            ctaBar.style.transform = `translate3d(0, ${introP * 40}px, 0)`;
            ctaBar.style.visibility = introP > 0.8 ? 'hidden' : 'visible';
        }
        if (textScrim) textScrim.style.opacity = String(1 - introP);
        if (scrollCue) scrollCue.style.opacity = p > 0.015 ? '0' : '1';

        if (p < 0.88) {
            render3DScene(p, nowSec);
        }

        if (p >= 0.88 && gateLeft && gateRight && gateLeftCtx && gateRightCtx) {
            const gateP = clamp01((p - 0.88) / 0.12);
            if (!gateCaptured) {
                render3DScene(0.88, nowSec);
                gateLeftCtx.drawImage(canvas, 0, 0, gateLeft.width, gateLeft.height);
                gateRightCtx.drawImage(canvas, 0, 0, gateRight.width, gateRight.height);
                gateCaptured = true;
            }
            canvas.style.opacity = '0';
            if (vignette) vignette.style.opacity = '0';
            if (gateBackdrop) gateBackdrop.style.opacity = '1';
            gateLeft.style.opacity = '1';
            gateRight.style.opacity = '1';
            gateLeft.style.transform = `translate3d(${(-gateP * 102).toFixed(2)}%, 0, 0)`;
            gateRight.style.transform = `translate3d(${(gateP * 102).toFixed(2)}%, 0, 0)`;
        } else {
            gateCaptured = false;
            canvas.style.opacity = '1';
            if (vignette) vignette.style.opacity = String(introP);
            if (gateBackdrop) gateBackdrop.style.opacity = '0';
            if (gateLeft) { gateLeft.style.opacity = '0'; gateLeft.style.transform = 'translate3d(0,0,0)'; }
            if (gateRight) { gateRight.style.opacity = '0'; gateRight.style.transform = 'translate3d(0,0,0)'; }
        }
    }

    function computeTargetProgress() {
        const rect = track.getBoundingClientRect();
        const scrollable = track.offsetHeight - window.innerHeight;
        targetProgress = scrollable <= 0 ? 0 : clamp01(-rect.top / scrollable);
    }

    let lastTime = performance.now();
    function tick(now) {
        const dt = Math.min(0.05, Math.max(0.001, (now - lastTime) / 1000));
        lastTime = now;

        if (lenis) lenis.raf(now);
        computeTargetProgress();

        // Skip WebGL render when scrolled past the hero gate (p >= 1.0) so lower sections run at full FPS
        if (currentProgress < 0.999 || targetProgress < 0.999) {
            const alpha = 1 - Math.exp(-16.0 * dt);
            currentProgress += (targetProgress - currentProgress) * alpha;
            if (Math.abs(targetProgress - currentProgress) < 0.0001) currentProgress = targetProgress;

            const mAlpha = 1 - Math.exp(-7.0 * dt);
            curMouseX += (targetMouseX - curMouseX) * mAlpha;
            curMouseY += (targetMouseY - curMouseY) * mAlpha;

            updateScene(currentProgress, now * 0.001);
        }

        if (cursorGlow && glowVisible) {
            const gAlpha = 1 - Math.exp(-14.0 * dt);
            glowCurX += (glowTargetX - glowCurX) * gAlpha;
            glowCurY += (glowTargetY - glowCurY) * gAlpha;
            cursorGlow.style.transform = `translate3d(${glowCurX.toFixed(1)}px, ${glowCurY.toFixed(1)}px, 0)`;
        }

        requestAnimationFrame(tick);
    }

    function initLenis() {
        if ('scrollRestoration' in history && !window.location.hash) {
            history.scrollRestoration = 'manual';
            window.scrollTo(0, 0);
        }
        document.documentElement.style.scrollBehavior = 'auto';
        if (typeof Lenis !== 'undefined') {
            lenis = new Lenis({
                lerp: 0.09,
                smoothWheel: true,
                wheelMultiplier: 0.85,
                touchMultiplier: 1.15,
                anchors: true
            });
        }
    }

    window.addEventListener('scroll', computeTargetProgress, { passive: true });
    window.addEventListener('resize', resizeCanvas, { passive: true });

    initLenis();
    resizeCanvas();
    computeTargetProgress();
    requestAnimationFrame(tick);
})();
</script>


<section id="testimonials" class="py-16 md:py-20 text-white relative overflow-hidden border-t border-gray-900"
         style="background-color: #111114; background-image: linear-gradient(27deg, #17171b 5px, transparent 5px), linear-gradient(207deg, #17171b 5px, transparent 5px), linear-gradient(27deg, #1f1f24 5px, transparent 5px), linear-gradient(207deg, #1f1f24 5px, transparent 5px), linear-gradient(90deg, #141418 10px, transparent 10px), linear-gradient(#141418 25%, #121216 25%, #121216 50%, transparent 50%, transparent 75%, #19191e 75%, #19191e); background-size: 20px 20px; background-position: 0 0, 10px 0, 0 10px, 10px 10px, 0 0, 0 0;">
    
    <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-transparent to-black/50 pointer-events-none"></div>
    <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-orange-600/10 blur-[120px] rounded-full pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[300px] h-[300px] bg-orange-500/5 blur-[100px] rounded-full pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-6 relative z-10">
        
        <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-5 text-left" data-aos="fade-up">
            <div>
                <div class="flex items-center gap-2.5 mb-2">
                                        <span class="text-orange-500 font-bold tracking-[0.25em] text-xs uppercase" x-text="text.testi_badge[lang]">Testimoni</span>
                </div>
                <h2 class="font-modernica text-3xl sm:text-4xl md:text-5xl font-black text-white uppercase tracking-tight leading-tight max-w-3xl" x-text="text.testi_head[lang]">Apa kata mereka tentang website kami.</h2>
            </div>

            <a href="https://share.google/6m5qfy7g6bOgKh0IL"
               target="_blank"
               rel="noopener noreferrer"
               aria-label="Lihat ulasan Google Business Profile MIJ Digital ENT"
               class="inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-full bg-white text-gray-900 hover:bg-orange-600 hover:text-white font-modernica font-bold text-xs uppercase tracking-wider shadow-lg transition shrink-0 w-full sm:w-auto group">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
                <span>Google Reviews (GBP) ↗</span>
            </a>
        </div>

        <div class="swiper testimonialSwiper !pt-0 !pb-10" data-aos="fade-up" data-aos-delay="100">
            <div class="swiper-wrapper">
                
                <div class="swiper-slide h-auto">
                    <div class="bg-[#121215] border border-gray-800/80 p-6 rounded-2xl h-full flex flex-col relative hover:border-orange-500/50 hover:shadow-xl hover:shadow-orange-500/10 transition-all duration-300 group">
                        <div class="flex items-center justify-between mb-3 pb-3 border-b border-gray-800/60">
                            <div class="flex items-center gap-1.5">
                                <div class="flex text-amber-400 text-xs tracking-tighter">
                                    ★★★★★
                                </div>
                                <span class="text-xs font-bold text-gray-300 ml-1">5.0</span>
                            </div>
                            <div class="flex items-center gap-1.5 text-xs text-gray-400">
                                <span>Google Review</span>
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                                </svg>
                            </div>
                        </div>

                        <p class="text-gray-300 text-sm leading-relaxed mb-5 italic flex-grow">
                            <span x-show="lang === 'ENG'">"The response was incredibly fast! The website creation was lightning speed and I felt very safe handing over my data."</span>
                            <span x-show="lang === 'BM'">"Respon sangat cepat sekali! Pembuatannya kilat dan rasa sangat aman serahkan data pada mereka."</span>
                        </p>

                        <div class="mt-auto pt-3 border-t border-gray-800/80 flex items-center justify-between">
                            <div>
                                <h3 class="font-bold text-white text-sm tracking-wide">Ahmad Zulfikar</h3>
                                <p class="text-xs text-orange-500 font-semibold tracking-wide">Financial Consultant</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide h-auto">
                    <div class="bg-[#121215] border border-gray-800/80 p-6 rounded-2xl h-full flex flex-col relative hover:border-orange-500/50 hover:shadow-xl hover:shadow-orange-500/10 transition-all duration-300 group">
                        <div class="flex items-center justify-between mb-3 pb-3 border-b border-gray-800/60">
                            <div class="flex items-center gap-1.5">
                                <div class="flex text-amber-400 text-xs tracking-tighter">
                                    ★★★★★
                                </div>
                                <span class="text-xs font-bold text-gray-300 ml-1">5.0</span>
                            </div>
                            <div class="flex items-center gap-1.5 text-xs text-gray-400">
                                <span>Google Review</span>
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                                </svg>
                            </div>
                        </div>

                        <p class="text-gray-300 text-sm leading-relaxed mb-5 italic flex-grow">
                            <span x-show="lang === 'ENG'">"Secure and fast. I was worried about my customer data, but MIJ's security setup is top notch. Highly recommended!"</span>
                            <span x-show="lang === 'BM'">"Cepat dan selamat. Mula-mula risau pasal data pelanggan, tapi sekuriti MIJ memang terbaik. Sangat rekomen!"</span>
                        </p>

                        <div class="mt-auto pt-3 border-t border-gray-800/80 flex items-center justify-between">
                            <div>
                                <h3 class="font-bold text-white text-sm tracking-wide">Sarah Kamilia</h3>
                                <p class="text-xs text-orange-500 font-semibold tracking-wide">Founder Hijab Brand</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide h-auto">
                    <div class="bg-[#121215] border border-gray-800/80 p-6 rounded-2xl h-full flex flex-col relative hover:border-orange-500/50 hover:shadow-xl hover:shadow-orange-500/10 transition-all duration-300 group">
                        <div class="flex items-center justify-between mb-3 pb-3 border-b border-gray-800/60">
                            <div class="flex items-center gap-1.5">
                                <div class="flex text-amber-400 text-xs tracking-tighter">
                                    ★★★★★
                                </div>
                                <span class="text-xs font-bold text-gray-300 ml-1">5.0</span>
                            </div>
                            <div class="flex items-center gap-1.5 text-xs text-gray-400">
                                <span>Google Review</span>
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                                </svg>
                            </div>
                        </div>

                        <p class="text-gray-300 text-sm leading-relaxed mb-5 italic flex-grow">
                            <span x-show="lang === 'ENG'">"Professional, safe, and fast delivery. I don't worry about hackers because MIJ handles everything perfectly."</span>
                            <span x-show="lang === 'BM'">"Profesional, selamat, dan siap cepat. Saya tak risau pasal hacker sebab MIJ uruskan semuanya dengan sempurna."</span>
                        </p>

                        <div class="mt-auto pt-3 border-t border-gray-800/80 flex items-center justify-between">
                            <div>
                                <h3 class="font-bold text-white text-sm tracking-wide">Dr. Razak</h3>
                                <p class="text-xs text-orange-500 font-semibold tracking-wide">Dental Clinic Owner</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide h-auto">
                    <div class="bg-[#121215] border border-gray-800/80 p-6 rounded-2xl h-full flex flex-col relative hover:border-orange-500/50 hover:shadow-xl hover:shadow-orange-500/10 transition-all duration-300 group">
                        <div class="flex items-center justify-between mb-3 pb-3 border-b border-gray-800/60">
                            <div class="flex items-center gap-1.5">
                                <div class="flex text-amber-400 text-xs tracking-tighter">
                                    ★★★★★
                                </div>
                                <span class="text-xs font-bold text-gray-300 ml-1">5.0</span>
                            </div>
                            <div class="flex items-center gap-1.5 text-xs text-gray-400">
                                <span>Google Review</span>
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                                </svg>
                            </div>
                        </div>

                        <p class="text-gray-300 text-sm leading-relaxed mb-5 italic flex-grow">
                            <span x-show="lang === 'ENG'">"The fastest developer I've worked with. The system is stable and the admin panel is very secure."</span>
                            <span x-show="lang === 'BM'">"Developer paling laju saya pernah jumpa. Sistem stabil dan panel admin sangat selamat (secure)."</span>
                        </p>

                        <div class="mt-auto pt-3 border-t border-gray-800/80 flex items-center justify-between">
                            <div>
                                <h3 class="font-bold text-white text-sm tracking-wide">Maya R.</h3>
                                <p class="text-xs text-orange-500 font-semibold tracking-wide">Agency Owner</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide h-auto">
                    <div class="bg-[#121215] border border-gray-800/80 p-6 rounded-2xl h-full flex flex-col relative hover:border-orange-500/50 hover:shadow-xl hover:shadow-orange-500/10 transition-all duration-300 group">
                        <div class="flex items-center justify-between mb-3 pb-3 border-b border-gray-800/60">
                            <div class="flex items-center gap-1.5">
                                <div class="flex text-amber-400 text-xs tracking-tighter">
                                    ★★★★★
                                </div>
                                <span class="text-xs font-bold text-gray-300 ml-1">5.0</span>
                            </div>
                            <div class="flex items-center gap-1.5 text-xs text-gray-400">
                                <span>Google Review</span>
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                                </svg>
                            </div>
                        </div>

                        <p class="text-gray-300 text-sm leading-relaxed mb-5 italic flex-grow">
                            <span x-show="lang === 'ENG'">"Trustworthy service. Handed over my login details and they set up everything securely within 48 hours."</span>
                            <span x-show="lang === 'BM'">"Servis yang boleh dipercayai. Saya bagi login detail dan mereka setup semua dengan selamat dalam 48 jam."</span>
                        </p>

                        <div class="mt-auto pt-3 border-t border-gray-800/80 flex items-center justify-between">
                            <div>
                                <h3 class="font-bold text-white text-sm tracking-wide">Khairul A.</h3>
                                <p class="text-xs text-orange-500 font-semibold tracking-wide">Property Agent</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide h-auto">
                    <div class="bg-[#121215] border border-gray-800/80 p-6 rounded-2xl h-full flex flex-col relative hover:border-orange-500/50 hover:shadow-xl hover:shadow-orange-500/10 transition-all duration-300 group">
                        <div class="flex items-center justify-between mb-3 pb-3 border-b border-gray-800/60">
                            <div class="flex items-center gap-1.5">
                                <div class="flex text-amber-400 text-xs tracking-tighter">
                                    ★★★★★
                                </div>
                                <span class="text-xs font-bold text-gray-300 ml-1">5.0</span>
                            </div>
                            <div class="flex items-center gap-1.5 text-xs text-gray-400">
                                <span>Google Review</span>
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                                </svg>
                            </div>
                        </div>

                        <p class="text-gray-300 text-sm leading-relaxed mb-5 italic flex-grow">
                            <span x-show="lang === 'ENG'">"Super responsive support! Whenever I have a question, they reply instantly. The site is running perfectly."</span>
                            <span x-show="lang === 'BM'">"Support sangat responsif! Bila tanya soalan, terus jawab. Website berjalan lancar tanpa masalah."</span>
                        </p>

                        <div class="mt-auto pt-3 border-t border-gray-800/80 flex items-center justify-between">
                            <div>
                                <h3 class="font-bold text-white text-sm tracking-wide">Fatima H.</h3>
                                <p class="text-xs text-orange-500 font-semibold tracking-wide">Entrepreneur</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="swiper-pagination"></div>
        </div>

    </div>
</section>

<!-- Thin Marquee Strip Below Google Reviews -->
<div class="w-full bg-zinc-800 text-white py-3 overflow-hidden border-y border-zinc-700 select-none">
    <div class="flex w-max whitespace-nowrap animate-marquee text-sm sm:text-base tracking-[0.2em] uppercase" style="font-family: Arial, Helvetica, sans-serif; font-weight: 900;">
        <span class="mx-7 text-white">Personal Branding</span>
        <span class="mx-7 text-transparent" style="-webkit-text-stroke: 1.5px #ea580c;">System Business</span>
        <span class="mx-7 text-white">Corporate Branding</span>
        <span class="mx-7 text-transparent" style="-webkit-text-stroke: 1.5px #ea580c;">SEO · AEO · GEO</span>
        <span class="mx-7 text-white">Personal Branding</span>
        <span class="mx-7 text-transparent" style="-webkit-text-stroke: 1.5px #ea580c;">System Business</span>
        <span class="mx-7 text-white">Corporate Branding</span>
        <span class="mx-7 text-transparent" style="-webkit-text-stroke: 1.5px #ea580c;">SEO · AEO · GEO</span>
    </div>
</div>

<section id="our-work" class="py-16 md:py-24 bg-[#fdfcfb] text-gray-900 relative overflow-x-clip border-t border-gray-200">

    <div class="max-w-[1440px] mx-auto px-6 lg:px-10 py-6 relative z-10">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            
            <div class="lg:col-span-5 lg:min-h-[80vh] lg:py-24 flex flex-col justify-center text-left" data-aos="fade-right">
                
                <div class="flex items-center gap-2.5 mb-3">
                                        <span class="text-orange-600 font-bold tracking-[0.25em] text-xs uppercase" x-text="text.work_badge ? text.work_badge[lang] : 'PORTFOLIO'">PORTFOLIO</span>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
                    <h2 class="font-modernica text-4xl sm:text-5xl lg:text-6xl font-black text-gray-900 uppercase tracking-tight leading-none" x-text="text.work_head[lang]">Karya Terbaik Kami</h2>
                    
                    <a href="/portfolio" aria-label="Lihat Semua Portfolio" class="inline-flex items-center gap-2.5 px-6 py-3 bg-gradient-to-r from-[#e2e8f0] via-[#f8fafc] to-[#cbd5e1] text-slate-800 hover:text-orange-600 font-modernica font-black text-xs tracking-[0.15em] uppercase rounded-full border border-white/90 shadow-[6px_6px_14px_#d1d5db,-6px_-6px_14px_#ffffff] hover:shadow-[inset_3px_3px_6px_#cbd5e1,inset_-3px_-3px_6px_#ffffff] transition-all duration-300 group whitespace-nowrap active:scale-95">
                        <span x-text="text.nav_portfolio ? text.nav_portfolio[lang] : 'PORTFOLIO'">Portfolio</span>
                        <svg class="w-4 h-4 text-orange-600 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </a>
                </div>

                <p class="text-gray-600 font-medium text-sm sm:text-base lg:text-lg leading-relaxed max-w-lg" x-text="text.work_desc[lang]">Kami bukan sekadar bina web. Kami bina Aset yang menjana nilai.</p>
            </div>

            <div class="lg:col-span-7 lg:sticky lg:top-[16vh] flex justify-center lg:justify-end" data-aos="fade-left">
                <a href="/portfolio" aria-label="Portfolio Showcase MIJ Digital" class="block w-full max-w-[560px]">
                    <img src="/ornamen-3d/Portfolio_Hero_Orange.webp"
                         alt="Portfolio Showcase MIJ Digital ENT"
                         width="1000"
                         height="1189"
                         loading="lazy"
                         class="w-full h-auto object-contain rounded-3xl">
                </a>
            </div>

        </div>

    </div>
</section>

<!-- 3D Website Dev Showcase Section -->
<section id="3d-website-dev" class="py-16 sm:py-24 bg-[#07090e] text-white border-t border-zinc-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-6">
                <p class="text-orange-400 font-bold text-xs uppercase tracking-wider mb-3">3D Website Development</p>
                <h2 class="font-modernica text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-[1.08] mb-5">
                    <span x-show="lang === 'ENG'">Interactive <span class="text-orange-400">3D Scroll</span> Experience</span>
                    <span x-show="lang === 'BM'" style="display: none;">Pengalaman Web <span class="text-orange-400">3D Interaktif</span></span>
                </h2>
                <p class="text-zinc-300 text-sm sm:text-base leading-relaxed mb-7 max-w-xl">
                    <span x-show="lang === 'ENG'">Scroll-driven 3D storytelling built for product launches and flagship brand pages. Runs smoothly at 1080p with inertial scroll physics and GPU-accelerated rendering.</span>
                    <span x-show="lang === 'BM'" style="display: none;">Penceritaan web 3D berasaskan skrol untuk pelancaran produk dan halaman utama jenama. Paparan 1080p yang lancar dengan fizik skrol inersia dan enjin grafik GPU.</span>
                </p>
                <div class="flex flex-wrap items-center gap-4">
                    <a href="https://3d.mijdigital.my" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2.5 min-h-[44px] px-6 py-3 bg-gradient-to-r from-[#e2e8f0] via-[#f8fafc] to-[#cbd5e1] text-slate-800 hover:text-orange-600 font-modernica font-black text-xs tracking-[0.15em] uppercase rounded-full border border-white/90 shadow-[6px_6px_14px_#020305,-4px_-4px_12px_#141926] hover:shadow-[inset_3px_3px_6px_#cbd5e1,inset_-3px_-3px_6px_#ffffff] transition-all duration-300 group whitespace-nowrap active:scale-95 focus-visible:outline-2 focus-visible:outline-orange-400 focus-visible:outline-offset-2">
                        <span x-show="lang === 'ENG'">Open 3D Demo</span>
                        <span x-show="lang === 'BM'" style="display: none;">Buka Demo 3D</span>
                        <svg class="w-4 h-4 text-orange-600 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </a>
                    <a href="/portfolio"
                       class="inline-flex items-center justify-center min-h-[44px] px-6 py-3 bg-[#10141e] hover:bg-[#161c2a] text-white hover:text-orange-400 font-modernica font-bold text-xs tracking-[0.15em] uppercase rounded-full border border-white/10 shadow-[6px_6px_14px_#020305,-4px_-4px_12px_#192030] hover:shadow-[inset_3px_3px_6px_#05070b,inset_-3px_-3px_6px_#1a2233] transition-all duration-300 whitespace-nowrap active:scale-95 focus-visible:outline-2 focus-visible:outline-orange-400 focus-visible:outline-offset-2">
                        <span x-show="lang === 'ENG'">View Portfolio</span>
                        <span x-show="lang === 'BM'" style="display: none;">Lihat Portfolio</span>
                    </a>
                </div>
            </div>
            <div class="lg:col-span-6">
                <a href="https://3d.mijdigital.my" target="_blank" rel="noopener noreferrer"
                   class="group block rounded-xl overflow-hidden border border-zinc-800 hover:border-zinc-600 transition focus-visible:outline-2 focus-visible:outline-orange-400 focus-visible:outline-offset-2">
                    <img src="/uploads/porto_3d_mijdigital.webp"
                         alt="MIJ Digital 3D Interactive Website Demo"
                         width="1920"
                         height="1080"
                         loading="lazy"
                         class="w-full h-auto object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                    <div class="bg-zinc-950 px-5 py-3.5 border-t border-zinc-800 flex items-center justify-between gap-4">
                        <span class="text-xs font-semibold text-orange-400">3d.mijdigital.my</span>
                        <span class="text-xs text-zinc-400">
                            <span x-show="lang === 'ENG'">Live 3D Scroll Showcase</span>
                            <span x-show="lang === 'BM'" style="display: none;">Demo Skrol 3D Langsung</span>
                        </span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Services Showcase Section (3D Seamless Trio) -->
<section id="services" class="py-16 sm:py-24 bg-[#ffffff] text-gray-900 relative overflow-hidden border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 relative z-10">

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 sm:mb-14" data-aos="fade-up">
            <div>
                <div class="inline-flex items-center gap-2.5 mb-3">
                                        <span class="text-orange-600 font-bold tracking-[0.25em] text-xs uppercase" x-text="text.nav_services ? text.nav_services[lang] : 'Services'">Services</span>
                </div>
                <h2 class="font-modernica text-3xl sm:text-4xl md:text-5xl font-black text-gray-900 uppercase tracking-tight leading-tight">
                    <span x-show="lang === 'ENG'">3 Core <span class="text-orange-600">Digital Solutions</span></span>
                    <span x-show="lang === 'BM'" style="display: none;">3 Solusi <span class="text-orange-600">Digital Utama</span></span>
                </h2>
            </div>
            <a href="/services" class="inline-flex items-center gap-2.5 px-6 py-3 bg-gradient-to-r from-[#e2e8f0] via-[#f8fafc] to-[#cbd5e1] text-slate-800 hover:text-orange-600 font-modernica font-black text-xs tracking-[0.15em] uppercase rounded-full border border-white/90 shadow-[6px_6px_14px_#d1d5db,-6px_-6px_14px_#ffffff] hover:shadow-[inset_3px_3px_6px_#cbd5e1,inset_-3px_-3px_6px_#ffffff] transition-all duration-300 group whitespace-nowrap self-start md:self-auto active:scale-95">
                <span x-text="text.nav_services ? text.nav_services[lang] : 'Explore Services'">Explore Services</span>
                <svg class="w-4 h-4 text-orange-600 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </a>
        </div>

        <style>
            .services-3d-stage { perspective: 1400px; }
            .service-3d-item {
                transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
                will-change: transform;
            }
            @media (min-width: 768px) {
                .service-3d-left { transform: rotateY(7deg) scale(0.97); }
                .service-3d-center { transform: translateZ(20px) scale(1.03); }
                .service-3d-right { transform: rotateY(-7deg) scale(0.97); }
                .service-3d-item:hover { transform: rotateY(0deg) translateY(-8px) scale(1.04); }
            }
        </style>

        <div class="services-3d-stage grid grid-cols-3 gap-2 sm:gap-6 md:gap-8 items-center">
            <!-- 1. Personal Branding -->
            <a href="/services#personal-branding" class="service-3d-item service-3d-left group block text-center" data-aos="fade-up" data-aos-delay="50">
                <img src="/ornamen-3d/Personal_Branding.avif"
                     alt="Personal Branding Website"
                     loading="lazy"
                     decoding="async"
                     class="w-full h-auto max-w-[320px] mx-auto block select-none">
                <h3 class="mt-2 sm:mt-4 font-modernica font-black text-[11px] sm:text-base md:text-lg text-gray-900 group-hover:text-orange-600 transition uppercase tracking-tight" x-text="text.s1_title ? text.s1_title[lang] : 'Personal Branding'">Personal Branding</h3>
                <p class="hidden sm:block text-xs text-gray-500 mt-1">
                    <span x-show="lang === 'ENG'">High-converting profile websites</span>
                    <span x-show="lang === 'BM'" style="display: none;">Laman web profil profesional berkonversi tinggi</span>
                </p>
            </a>

            <!-- 2. Corporate Branding -->
            <a href="/services#corporate-branding" class="service-3d-item service-3d-center group block text-center" data-aos="fade-up" data-aos-delay="120">
                <img src="/ornamen-3d/Corporate_Branding.avif"
                     alt="Corporate Branding Website"
                     loading="lazy"
                     decoding="async"
                     class="w-full h-auto max-w-[340px] mx-auto block select-none">
                <h3 class="mt-2 sm:mt-4 font-modernica font-black text-[11px] sm:text-base md:text-lg text-gray-900 group-hover:text-orange-600 transition uppercase tracking-tight" x-text="text.s2_title ? text.s2_title[lang] : 'Corporate Branding'">Corporate Branding</h3>
                <p class="hidden sm:block text-xs text-gray-500 mt-1">
                    <span x-show="lang === 'ENG'">Corporate digital identity</span>
                    <span x-show="lang === 'BM'" style="display: none;">Identiti digital korporat profesional</span>
                </p>
            </a>

            <!-- 3. Business System -->
            <a href="/services#business-system" class="service-3d-item service-3d-right group block text-center" data-aos="fade-up" data-aos-delay="190">
                <img src="/ornamen-3d/Business_System.webp"
                     alt="Business System Application"
                     loading="lazy"
                     decoding="async"
                     class="w-full h-auto max-w-[320px] mx-auto block select-none">
                <h3 class="mt-2 sm:mt-4 font-modernica font-black text-[11px] sm:text-base md:text-lg text-gray-900 group-hover:text-orange-600 transition uppercase tracking-tight" x-text="text.s3_title ? text.s3_title[lang] : 'Business System'">Business System</h3>
                <p class="hidden sm:block text-xs text-gray-500 mt-1">
                    <span x-show="lang === 'ENG'">Custom management systems</span>
                    <span x-show="lang === 'BM'" style="display: none;">Sistem pengurusan khas perniagaan</span>
                </p>
            </a>
        </div>

    </div>
</section>

<?php include __DIR__ . '/tools/_partials/tools-section.php'; ?>

<section id="your-concerns" class="py-24 bg-black text-white relative overflow-hidden"
         style="background-image: linear-gradient(rgba(9, 9, 11, 0.80), rgba(9, 9, 11, 0.88)), url('https://media.istockphoto.com/id/466842820/id/foto/menara-petronas.jpg?s=612x612&w=0&k=20&c=Yyk3BNxChU-5g_Qm7dajxC1XggTLgaeTT34tg9OoU60='); background-size: cover; background-position: center; background-attachment: fixed;">
    
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-orange-600/10 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-6 relative z-10 text-center">
        
        <div class="mb-8" data-aos="fade-down">
            <span class="text-orange-600 font-bold tracking-widest text-xs uppercase mb-3 block" x-text="text.doubt_badge[lang]">Kenapa Pilih Kami</span>
            <h2 class="text-4xl md:text-6xl font-display font-black uppercase tracking-tighter" x-text="text.doubt_head[lang]">KERAGUAN ANDA, TERJAWAB.</h2>
        </div>

        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                
                <!-- Set 1 -->
                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d1_q[lang]">LEGIT KE NI?</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d1_a[lang]">100% legit. Saya cuba buat yang terbaik tunai permintaan anda.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d2_q[lang]">"Saya buta IT."</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d2_a[lang]">Tak perlu coding. Kami uruskan domain, hosting, dan design untuk anda.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1559526324-4b87b5e36e44?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d3_q[lang]">"Boleh bayar ansuran?"</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d3_a[lang]">Ya! Deposit 50% untuk mula, baki 50% hanya selepas siap.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1581092921461-eab62e97a780?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766l6.182-1.854a.75.75 0 00.32-1.258l-3.32-3.32a.75.75 0 00-1.258.32l-1.854 6.182c-.14.468-.382.891-.766 1.208l-3.03 2.496zm0 0l-2.784 2.784a2.25 2.25 0 01-3.182 0l-2.88-2.88a2.25 2.25 0 010-3.182l2.784-2.784m0 0l3.03-2.496c.384-.317.807-.559 1.275-.699l6.182-1.854a.75.75 0 011.002 1.002l-1.854 6.182c-.14.468-.382.891-.766 1.208l-2.496 3.03z" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d4_q[lang]">"Kalau website rosak?"</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d4_a[lang]">Tenang. Anda dapat 1 Tahun Maintenance &amp; Support Percuma.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d5_q[lang]">"Tiada idea nak tulis apa."</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d5_a[lang]">Bagi poin ringkas. Kami susun ayat copywriting profesional untuk anda.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1517976487492-5750f3195933?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.631 8.41m5.96 5.96a14.926 14.926 0 01-5.841 2.58m-.119-8.54a6 6 0 00-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 00-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 01-2.448-2.448 14.9 14.9 0 01.06-.312m-2.24 2.24a6 6 0 00-2.091 4.14M6.75 19.5a4.5 4.5 0 01-1.41-3.09M21 3.75h-.008v.008H21V3.75z" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d6_q[lang]">"Berapa lama boleh siap?"</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d6_a[lang]">Pantas. Web personal siap 3-7 hari, Korporat dalam 7-14 hari.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Set 2 (Duplicated for Seamless Continuous Loop) -->
                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d1_q[lang]">LEGIT KE NI?</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d1_a[lang]">100% legit. Saya cuba buat yang terbaik tunai permintaan anda.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d2_q[lang]">"Saya buta IT."</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d2_a[lang]">Tak perlu coding. Kami uruskan domain, hosting, dan design untuk anda.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1559526324-4b87b5e36e44?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d3_q[lang]">"Boleh bayar ansuran?"</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d3_a[lang]">Ya! Deposit 50% untuk mula, baki 50% hanya selepas siap.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1581092921461-eab62e97a780?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766l6.182-1.854a.75.75 0 00.32-1.258l-3.32-3.32a.75.75 0 00-1.258.32l-1.854 6.182c-.14.468-.382.891-.766 1.208l-3.03 2.496zm0 0l-2.784 2.784a2.25 2.25 0 01-3.182 0l-2.88-2.88a2.25 2.25 0 010-3.182l2.784-2.784m0 0l3.03-2.496c.384-.317.807-.559 1.275-.699l6.182-1.854a.75.75 0 011.002 1.002l-1.854 6.182c-.14.468-.382.891-.766 1.208l-2.496 3.03z" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d4_q[lang]">"Kalau website rosak?"</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d4_a[lang]">Tenang. Anda dapat 1 Tahun Maintenance &amp; Support Percuma.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d5_q[lang]">"Tiada idea nak tulis apa."</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d5_a[lang]">Bagi poin ringkas. Kami susun ayat copywriting profesional untuk anda.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="card-wrap-3d">
                        <div class="card-3d">
                            <div class="card-3d-bg" style="background-image: url('https://images.unsplash.com/photo-1517976487492-5750f3195933?auto=format&fit=crop&w=800&q=80');"></div>
                            <div class="card-3d-info">
                                <svg class="w-8 h-8 text-orange-500 mb-3 stroke-current drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.631 8.41m5.96 5.96a14.926 14.926 0 01-5.841 2.58m-.119-8.54a6 6 0 00-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 00-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 01-2.448-2.448 14.9 14.9 0 01.06-.312m-2.24 2.24a6 6 0 00-2.091 4.14M6.75 19.5a4.5 4.5 0 01-1.41-3.09M21 3.75h-.008v.008H21V3.75z" />
                                </svg>
                                <h3 class="card-3d-title mb-2" x-text="text.d6_q[lang]">"Berapa lama boleh siap?"</h3>
                                <p class="text-xs text-gray-300 font-medium leading-relaxed" x-text="text.d6_a[lang]">Pantas. Web personal siap 3-7 hari, Korporat dalam 7-14 hari.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="swiper-pagination"></div>
        </div>

    </div>
</section>

    <!-- The Design Difference: 3D Left vs Right Comparison Section -->
    <section id="design-difference" class="py-16 sm:py-24 bg-[#ffffff] border-t border-gray-100 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 relative z-10">

            <!-- Header -->
            <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14" data-aos="fade-up">
                <div class="inline-flex items-center gap-2.5 mb-3">
                                        <span class="text-orange-600 font-bold tracking-[0.25em] text-xs uppercase">
                        <span x-show="lang === 'ENG'">The Design Difference</span>
                        <span x-show="lang === 'BM'" style="display: none;">Perbezaan Rekaan</span>
                    </span>
                                    </div>
                <h2 class="font-modernica text-xl sm:text-3xl md:text-5xl font-black text-gray-900 uppercase tracking-tight leading-tight mb-3">
                    <span class="relative inline-block text-gray-400 px-1">
                        <span x-show="lang === 'ENG'">Old Template</span>
                        <span x-show="lang === 'BM'" style="display: none;">Template Lama</span>
                        <span aria-hidden="true" class="pointer-events-none absolute -left-1 -right-1 top-1/2 h-[3px] sm:h-[4px] bg-red-500/90 -rotate-3 rounded-full"></span>
                    </span>
                    <span class="text-gray-400 mx-1">vs.</span>
                    <span class="text-orange-600">MIJ Digital.</span>
                </h2>
                <p class="text-gray-600 text-xs sm:text-base leading-relaxed">
                    <span x-show="lang === 'ENG'">Engineered on the proven <strong>A.I.D.A.</strong> framework to turn visitors into customers.</span>
                    <span x-show="lang === 'BM'" style="display: none;">Dibina dengan rangka kerja <strong>A.I.D.A.</strong> terbukti untuk menukar pelawat menjadi pelanggan.</span>
                </p>
            </div>

            <!-- 3D Comparison Grid -->
            <style>
                .diff-stage { perspective: 1400px; }
                .diff-card-left, .diff-card-right {
                    transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
                    will-change: transform;
                }
                @media (min-width: 1024px) {
                    .diff-card-left { transform: rotateY(4deg) rotateX(1deg); }
                    .diff-card-left:hover { transform: rotateY(0deg) rotateX(0deg) translateY(-6px); }
                    .diff-card-right { transform: rotateY(-4deg) rotateX(1deg); }
                    .diff-card-right:hover { transform: rotateY(0deg) rotateX(0deg) translateY(-6px); }
                }
            </style>

            <div class="diff-stage grid grid-cols-2 lg:grid-cols-11 gap-3 sm:gap-6 items-center relative">

                <!-- LEFT IMAGE: Generic Template Website -->
                <div class="lg:col-span-5 diff-card-left flex items-center justify-center min-w-0" data-aos="fade-right">
                    <img
                        src="/ornamen-3d/Card_Template_Generik.webp"
                        alt="Generic Template Website — Looks like everyone else, converts like no one"
                        width="912"
                        height="1050"
                        loading="lazy"
                        decoding="async"
                        class="w-full h-auto max-w-[460px] mx-auto block select-none"
                    >
                </div>

                <!-- CENTER VS BADGE -->
                <div class="lg:col-span-1 flex items-center justify-center absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 z-20 lg:static lg:translate-x-0 lg:translate-y-0 pointer-events-none">
                    <div class="w-10 h-10 sm:w-14 sm:h-14 rounded-full bg-gray-900 text-white font-modernica font-black text-xs sm:text-base flex items-center justify-center shadow-2xl border-2 sm:border-4 border-white ring-2 ring-orange-500">
                        VS
                    </div>
                </div>

                <!-- RIGHT IMAGE: Built by MIJ Digital ENT -->
                <div class="lg:col-span-5 diff-card-right flex items-center justify-center min-w-0" data-aos="fade-left">
                    <img
                        src="/ornamen-3d/Card_Website_Custom.webp"
                        alt="Built by MIJ Digital — A.I.D.A. conversion architecture, 24/7 sales engine"
                        width="912"
                        height="1050"
                        loading="lazy"
                        decoding="async"
                        class="w-full h-auto max-w-[460px] mx-auto block select-none"
                    >
                </div>

            </div>
        </div>
    </section>

    <!-- Pricing Section (Jamal Hassouni 3D Gradient Cards Design) -->
    <!-- Pricing Showcase Section (Left Text + Right Seamless 3D Image) -->
    <section id="pricing" class="py-16 sm:py-24 bg-[#ffffff] relative overflow-x-clip border-t border-gray-100">
        <div class="max-w-[1440px] mx-auto px-6 lg:px-10 py-4 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

                <!-- Left: Text + Price Button -->
                <div class="lg:col-span-5 lg:min-h-[80vh] lg:py-24 flex flex-col justify-center text-left" data-aos="fade-right">
                    <div class="flex items-center gap-2.5 mb-3">
                                                <span class="text-orange-600 font-bold tracking-[0.25em] text-xs uppercase" x-text="text.price_badge ? text.price_badge[lang] : 'Price List'">Price List</span>
                    </div>

                    <h2 class="font-modernica text-4xl sm:text-5xl lg:text-6xl font-black text-gray-900 uppercase tracking-tight leading-none mb-4">
                        <span x-text="text.price_head_1 ? text.price_head_1[lang] : 'YOUR WEBSITE'">LAMAN WEB ANDA</span> <span class="text-orange-600" x-text="text.price_head_2 ? text.price_head_2[lang] : 'STARTS HERE.'">BERMULA DI SINI.</span>
                    </h2>

                    <p class="text-gray-600 font-medium text-sm sm:text-base lg:text-lg leading-relaxed max-w-lg mb-7" x-text="text.price_sub ? text.price_sub[lang] : 'Transparent &amp; Flexible Plans Built for Growth.'">Pelan Telus &amp; Fleksibel Rekabentuk Khas Untuk Pertumbuhan.</p>

                    <div>
                        <a href="/pricing" aria-label="Lihat Senarai Harga" class="inline-flex items-center gap-2.5 px-7 py-3.5 bg-gradient-to-r from-[#e2e8f0] via-[#f8fafc] to-[#cbd5e1] text-slate-800 hover:text-orange-600 font-modernica font-black text-xs tracking-[0.15em] uppercase rounded-full border border-white/90 shadow-[6px_6px_14px_#d1d5db,-6px_-6px_14px_#ffffff] hover:shadow-[inset_3px_3px_6px_#cbd5e1,inset_-3px_-3px_6px_#ffffff] transition-all duration-300 group whitespace-nowrap active:scale-95">
                            <span x-show="lang === 'ENG'">View Price List</span>
                            <span x-show="lang === 'BM'" style="display: none;">Lihat Harga</span>
                            <svg class="w-4 h-4 text-orange-600 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Right: Seamless 3D Price List Image -->
                <div class="lg:col-span-7 lg:sticky lg:top-[16vh] flex justify-center lg:justify-end" data-aos="fade-left">
                    <a href="/pricing" aria-label="Pakej Harga MIJ Digital" class="block w-full max-w-[540px]">
                        <img src="/ornamen-3d/Price_List.webp"
                             alt="Pakej Harga Website &amp; Sistem MIJ Digital ENT"
                             width="960"
                             height="1105"
                             loading="lazy"
                             decoding="async"
                             class="w-full h-auto object-contain mx-auto block select-none">
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- The Leader Section -->
    <section id="the-leader" class="py-16 sm:py-24 bg-zinc-50 text-zinc-900 border-t border-zinc-200">
        <div class="max-w-7xl mx-auto px-5 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <div class="lg:col-span-5 flex justify-center lg:justify-start">
                    <div class="w-full max-w-[360px] sm:max-w-[420px] rounded-xl overflow-hidden border border-zinc-200 bg-[#FFFBF5]">
                        <picture>
                            <source srcset="/hero.webp" type="image/webp">
                            <img src="/hero.jpg"
                                 alt="Ikhwan Jamal, Founder MIJ Digital ENT"
                                 width="900"
                                 height="1200"
                                 loading="lazy"
                                 decoding="async"
                                 class="w-full h-auto object-cover object-top block select-none">
                        </picture>
                    </div>
                </div>

                <div class="lg:col-span-7 text-left">
                    <p class="text-xs font-bold uppercase tracking-wider text-orange-700 mb-2">THE LEADER</p>
                    <h2 class="font-modernica text-3xl sm:text-4xl lg:text-5xl font-black text-zinc-900 uppercase tracking-tight leading-tight mb-4">
                        Ikhwan Jamal
                    </h2>
                    <p class="text-sm sm:text-base font-semibold text-zinc-800 mb-4">
                        <span x-show="lang === 'ENG'">Founder of MIJ Digital ENT &amp; Senior Lecturer (UTM)</span>
                        <span x-show="lang === 'BM'" style="display: none;">Pengasas MIJ Digital ENT &amp; Pensyarah Kanan (UTM)</span>
                    </p>
                    <p class="text-sm sm:text-base text-zinc-600 leading-relaxed max-w-xl mb-7">
                        <span x-show="lang === 'ENG'">Leading custom web architecture, business system engineering, and practical AI-assisted workflows built from scratch for Malaysian professionals and SMEs.</span>
                        <span x-show="lang === 'BM'" style="display: none;">Memimpin pembinaan laman web khas, kejuruteraan sistem perniagaan, dan aliran kerja digital yang dibina dari kosong untuk usahawan serta PKS di Malaysia.</span>
                    </p>

                    <div class="flex flex-wrap items-center gap-4">
                        <a href="/contact"
                           class="inline-flex items-center justify-center gap-2.5 min-h-[44px] px-7 py-3.5 bg-gradient-to-r from-[#e2e8f0] via-[#f8fafc] to-[#cbd5e1] text-slate-800 hover:text-orange-600 font-modernica font-black text-xs tracking-[0.15em] uppercase rounded-full border border-white/90 shadow-[6px_6px_14px_#d1d5db,-6px_-6px_14px_#ffffff] hover:shadow-[inset_3px_3px_6px_#cbd5e1,inset_-3px_-3px_6px_#ffffff] transition-all duration-300 group whitespace-nowrap active:scale-95">
                            <span x-show="lang === 'ENG'">Contact MIJ Digital</span>
                            <span x-show="lang === 'BM'" style="display: none;">Hubungi MIJ Digital</span>
                            <svg class="w-4 h-4 text-orange-600 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                        <a href="https://people.utm.my/ikhwanjamal" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center min-h-[44px] px-5 py-3 text-xs font-bold uppercase tracking-wider text-orange-700 hover:text-orange-800 underline-offset-4 hover:underline">
                            <span x-show="lang === 'ENG'">Academic Profile (UTM)</span>
                            <span x-show="lang === 'BM'" style="display: none;">Profil Akademik (UTM)</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Core Engineering Squad (Sticky Left + Text-Only Vertical Scroll Right, No Cards) -->
            <div id="the-team" class="mt-14 pt-12 border-t border-zinc-200 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
                <div class="lg:col-span-6 lg:sticky lg:top-[22vh] text-left">
                    <p class="text-xs font-bold uppercase tracking-wider text-orange-700 mb-2">Core Engineering Squad</p>
                    <h3 class="font-modernica text-2xl sm:text-3xl lg:text-4xl font-black text-zinc-900 uppercase tracking-tight leading-tight mb-4">
                        <span x-show="lang === 'ENG'">Meet Our Teams</span>
                        <span x-show="lang === 'BM'" style="display: none;">Kenali Pasukan Kami</span>
                    </h3>
                    <p class="text-sm sm:text-base text-zinc-700 leading-relaxed mb-4 max-w-lg">
                        <span x-show="lang === 'ENG'">Meet our dedicated Johor Bahru team of architects, developers, designers, and engineers. Every project reflects deep technical craftsmanship, fast speed, and reliable local support.</span>
                        <span x-show="lang === 'BM'" style="display: none;">Pasukan khusus kami di Johor Bahru terdiri daripada arkitek sistem, pembangun, pereka, dan jurutera. Setiap projek dibina dengan ketelitian teknikal, kelajuan tinggi, dan sokongan tempatan yang boleh dipercayai.</span>
                    </p>
                    <p class="text-sm text-zinc-600 leading-relaxed max-w-lg">
                        <span x-show="lang === 'ENG'">Every digital platform, booking engine, AI workflow, and custom web app is engineered 100% in-house. No overseas outsourcing, no fragile templates, just clean, high-performance architecture built for ambitious brands across Malaysia.</span>
                        <span x-show="lang === 'BM'" style="display: none;">Setiap platform digital, enjin tempahan, aliran kerja AI, dan aplikasi web khas dibangunkan 100% secara dalaman. Tiada penyumberan luar ke luar negara dan tiada template rapuh, hanya seni bina bersih berprestasi tinggi untuk jenama di seluruh Malaysia.</span>
                    </p>
                </div>

                <div class="lg:col-span-6 divide-y divide-zinc-200">
                    <div class="py-12 lg:py-16">
                        <p class="text-xs font-bold uppercase tracking-wider text-orange-700 mb-2">01 &bull; In-House</p>
                        <h4 class="font-modernica text-xl sm:text-2xl font-black text-zinc-900 mb-2">Systems Architects</h4>
                        <p class="text-sm sm:text-base text-zinc-600 leading-relaxed">
                            <span x-show="lang === 'ENG'">Database modeling, API contracts, and scalable cloud structure.</span>
                            <span x-show="lang === 'BM'" style="display: none;">Rekabentuk pangkalan data, kontrak API, dan struktur sistem berskala.</span>
                        </p>
                    </div>

                    <div class="py-12 lg:py-16">
                        <p class="text-xs font-bold uppercase tracking-wider text-orange-700 mb-2">02 &bull; Johor Bahru</p>
                        <h4 class="font-modernica text-xl sm:text-2xl font-black text-zinc-900 mb-2">Full-Stack Developers</h4>
                        <p class="text-sm sm:text-base text-zinc-600 leading-relaxed">
                            <span x-show="lang === 'ENG'">Custom booking engines, business portals, and AI workflow integration.</span>
                            <span x-show="lang === 'BM'" style="display: none;">Enjin tempahan khas, portal perniagaan, dan integrasi aliran kerja AI.</span>
                        </p>
                    </div>

                    <div class="py-12 lg:py-16">
                        <p class="text-xs font-bold uppercase tracking-wider text-orange-700 mb-2">03 &bull; Zero Templates</p>
                        <h4 class="font-modernica text-xl sm:text-2xl font-black text-zinc-900 mb-2">UI/UX Designers</h4>
                        <p class="text-sm sm:text-base text-zinc-600 leading-relaxed">
                            <span x-show="lang === 'ENG'">Bespoke interfaces built for clarity, mobile speed, and conversion.</span>
                            <span x-show="lang === 'BM'" style="display: none;">Antaramuka khas yang jelas, pantas di telefon pintar, dan mesra pengguna.</span>
                        </p>
                    </div>

                    <div class="py-12 lg:py-16">
                        <p class="text-xs font-bold uppercase tracking-wider text-orange-700 mb-2">04 &bull; Local Support</p>
                        <h4 class="font-modernica text-xl sm:text-2xl font-black text-zinc-900 mb-2">QA &amp; Support Engineers</h4>
                        <p class="text-sm sm:text-base text-zinc-600 leading-relaxed">
                            <span x-show="lang === 'ENG'">Direct local maintenance, security hardening, and post-launch care.</span>
                            <span x-show="lang === 'BM'" style="display: none;">Penyelenggaraan tempatan terus, keselamatan sistem, dan sokongan selepas pelancaran.</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Free SEO, AEO & GEO Audit Promo Section (Alternating Auto-Rotate + Hover-to-Select) -->
    <section id="audit-promo" class="py-16 sm:py-20 bg-white text-gray-900 border-t border-gray-200/80 relative overflow-hidden"
             x-data="{
                active: 0,
                paused: false,
                timer: null,
                items: [
                    { src: '/assets/seo.webp', alt: 'Apa itu SEO', tag: '01 · SEO', title: 'Search Engine Optimization' },
                    { src: '/assets/aeo.webp', alt: 'Apa itu AEO', tag: '02 · AEO', title: 'Answer Engine Optimization' },
                    { src: '/assets/geo.webp', alt: 'Apa itu GEO', tag: '03 · GEO', title: 'Generative Engine Optimization' }
                ],
                startCycle() {
                    if (this.timer) clearInterval(this.timer);
                    this.timer = setInterval(() => {
                        if (!this.paused) this.active = (this.active + 1) % 3;
                    }, 4000);
                }
             }"
             x-init="startCycle()">
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="max-w-3xl mb-8 sm:mb-10">
                    <div class="flex items-center gap-2.5 mb-3">
                        <span class="text-orange-600 font-bold tracking-[0.25em] text-xs uppercase">
                            <span x-show="lang === 'ENG'">FREE SEO · AEO · GEO AUDIT</span>
                            <span x-show="lang === 'BM'">SEO GRATIS · AEO · AUDIT GEO</span>
                        </span>
                    </div>
                    <h2 class="font-modernica text-3xl sm:text-4xl lg:text-5xl font-black text-gray-900 uppercase tracking-tight leading-tight mb-4">
                        <span x-show="lang === 'ENG'">Already have a <span class="text-orange-600">website?</span></span>
                        <span x-show="lang === 'BM'">Sudah punya <span class="text-orange-600">situs web?</span></span>
                    </h2>
                    <p class="text-gray-600 text-sm sm:text-base leading-relaxed mb-4">
                        <span x-show="lang === 'ENG'">Run a free audit with our SEO, AEO, and GEO checker right now. See how your site ranks on Google, AI Overviews, and ChatGPT in seconds.</span>
                        <span x-show="lang === 'BM'">Lakukan audit gratis dengan pemeriksa SEO, AEO, dan GEO kami sekarang juga. Lihat peringkat situs Anda di Google, Ikhtisar AI, dan ChatGPT dalam hitungan detik.</span>
                    </p>
                    <p class="text-xs font-bold text-gray-500 tracking-wide">
                        <span x-show="lang === 'ENG'">100% Free Online · No Sign-up Required · Unlimited Scans</span>
                        <span x-show="lang === 'BM'">100% Gratis Online · Tidak Perlu Pendaftaran · Tidak Ada Batas Pemindaian</span>
                    </p>
                </div>

                <!-- Alternating 1-at-a-time WebP Explainer (Zero simultaneous WebP lag) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center mb-10"
                     @mouseenter="paused = true"
                     @mouseleave="paused = false">
                    <div class="lg:col-span-7 divide-y divide-zinc-200 border-y border-zinc-200">
                        <button type="button"
                                @mouseenter="active = 0"
                                @click="active = 0"
                                class="w-full text-left py-5 px-4 transition-colors duration-200 cursor-pointer"
                                :class="active === 0 ? 'bg-orange-50/70' : 'hover:bg-zinc-50'">
                            <span class="block text-[11px] font-black uppercase tracking-widest mb-1"
                                  :class="active === 0 ? 'text-orange-700' : 'text-zinc-500'">01 · SEO</span>
                            <span class="block font-modernica font-bold text-lg text-zinc-900 mb-1">Search Engine Optimization</span>
                            <span class="block text-xs sm:text-sm text-zinc-600 leading-relaxed">
                                <span x-show="lang === 'ENG'">Optimizing technical structure, meta tags, speed, and backlinks so your site ranks higher on Google Search.</span>
                                <span x-show="lang === 'BM'">Mengoptimumkan struktur teknikal, meta tag, kelajuan, dan pautan supaya website anda berada di kedudukan teratas Google Search.</span>
                            </span>
                        </button>

                        <button type="button"
                                @mouseenter="active = 1"
                                @click="active = 1"
                                class="w-full text-left py-5 px-4 transition-colors duration-200 cursor-pointer"
                                :class="active === 1 ? 'bg-orange-50/70' : 'hover:bg-zinc-50'">
                            <span class="block text-[11px] font-black uppercase tracking-widest mb-1"
                                  :class="active === 1 ? 'text-orange-700' : 'text-zinc-500'">02 · AEO</span>
                            <span class="block font-modernica font-bold text-lg text-zinc-900 mb-1">Answer Engine Optimization</span>
                            <span class="block text-xs sm:text-sm text-zinc-600 leading-relaxed">
                                <span x-show="lang === 'ENG'">Structuring clear answers and FAQ schema so Google AI Overviews and voice assistants quote your content directly.</span>
                                <span x-show="lang === 'BM'">Menyusun jawapan terus dan schema FAQ berstruktur supaya Google AI Overviews dan pembantu suara memetik jawapan anda secara langsung.</span>
                            </span>
                        </button>

                        <button type="button"
                                @mouseenter="active = 2"
                                @click="active = 2"
                                class="w-full text-left py-5 px-4 transition-colors duration-200 cursor-pointer"
                                :class="active === 2 ? 'bg-orange-50/70' : 'hover:bg-zinc-50'">
                            <span class="block text-[11px] font-black uppercase tracking-widest mb-1"
                                  :class="active === 2 ? 'text-orange-700' : 'text-zinc-500'">03 · GEO</span>
                            <span class="block font-modernica font-bold text-lg text-zinc-900 mb-1">Generative Engine Optimization</span>
                            <span class="block text-xs sm:text-sm text-zinc-600 leading-relaxed">
                                <span x-show="lang === 'ENG'">Making your brand entity, llms.txt, and JSON-LD clear so ChatGPT, Perplexity, and Gemini cite and recommend you.</span>
                                <span x-show="lang === 'BM'">Menjelaskan entiti jenama, llms.txt, dan JSON-LD supaya ChatGPT, Perplexity, dan Gemini mengenali serta mencadangkan bisnes anda.</span>
                            </span>
                        </button>
                    </div>

                    <div class="lg:col-span-5 flex flex-col items-center justify-center">
                        <img :src="items[active].src"
                             :alt="items[active].alt"
                             width="450"
                             height="800"
                             loading="lazy"
                             decoding="async"
                             class="w-full max-w-[260px] sm:max-w-[300px] max-h-[380px] object-contain mx-auto block select-none">
                        <div class="flex items-center gap-2 mt-4">
                            <template x-for="(it, idx) in items" :key="idx">
                                <button type="button"
                                        @click="active = idx"
                                        :aria-label="it.title"
                                        class="h-2 rounded-full transition-all cursor-pointer"
                                        :class="active === idx ? 'w-7 bg-[#c2410c]' : 'w-2 bg-zinc-300 hover:bg-zinc-400'"></button>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Scan CTA Button -->
                <div class="flex justify-center">
                    <a href="/audit" class="inline-flex items-center justify-center gap-3 w-full sm:w-auto px-10 py-4 bg-orange-600 hover:bg-orange-500 text-white font-modernica font-black text-xs sm:text-sm uppercase tracking-wider rounded-full shadow-[0_12px_30px_rgba(234,88,12,0.35)] transition transform hover:-translate-y-0.5">
                        <span x-show="lang === 'ENG'">Scan Website</span>
                        <span x-show="lang === 'BM'">Pindai Situs Web</span>
                        <span>→</span>
                    </a>
                </div>
        </div>
    </section>

    <!-- Our Client Section (3D Leaning-Against-The-Wall Gallery) -->
    <section id="our-client" class="pt-20 pb-8 bg-[#eee] border-t border-gray-200 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 mb-4">
            <div class="flex items-center gap-2.5 mb-2">
                                <span class="text-orange-600 font-bold tracking-[0.25em] text-xs uppercase">
                    <span x-show="lang === 'ENG'">Clients</span>
                    <span x-show="lang === 'BM'" style="display: none;">Klien</span>
                </span>
            </div>
            <h2 class="font-modernica text-4xl sm:text-5xl md:text-6xl font-black text-gray-900 uppercase tracking-tight leading-none">
                <span x-show="lang === 'ENG'">OUR <span class="text-orange-600">CLIENT</span></span>
                <span x-show="lang === 'BM'" style="display: none;">KLIEN <span class="text-orange-600">KAMI</span></span>
            </h2>
        </div>

        <style>
            .our-client-stage {
                font-size: 10px;
                width: 100%;
                overflow-x: auto;
                overflow-y: hidden;
            }
            .images-leaning {
                box-sizing: border-box;
                width: 100%;
                min-width: 820px;
                margin: 4em auto 0;
                min-height: 360px;
                position: relative;
                background-repeat: no-repeat;
                background-image:
                    linear-gradient(352deg, transparent 45.2%, #bbb 45.5%, #bbb 45.6%, #ccc 45.8%, #eee 60.0%),
                    linear-gradient(30deg, #ccc, #eee 90%);
                background-size: 100% 32.4em;
                background-position: 50% 100%;
            }
            .images-leaning > a {
                width: 250px;
                height: 220px;
                position: absolute;
                left: 50%;
                bottom: 7.8em;
                z-index: 0;
                display: flex;
                justify-content: flex-end;
                text-decoration: none;
                transition: filter 0.3s ease;
            }
            .images-leaning > a:hover {
                filter: brightness(1.04);
            }
            .images-leaning > a::before {
                content: '';
                width: 60%;
                height: 100%;
                position: absolute;
                left: 0;
                top: 7%;
                z-index: 1;
                background-repeat: no-repeat;
                background-image:
                    linear-gradient(120deg, transparent 42%, rgba(0,0,0,0.15) 45%, rgba(0,0,0,0.35) 65%),
                    linear-gradient(20deg, transparent 38%, rgba(0,0,0,0.25) 45%, rgba(0,0,0,0.23) 55%, rgba(0,0,0,0.13) 75%),
                    radial-gradient(ellipse at 50% 100%, rgba(0,0,0,0.15) 3%, transparent 40%);
                transform: rotate(-8deg);
            }
            .images-leaning > a::after {
                content: '';
                width: 60%;
                height: 100%;
                position: absolute;
                z-index: 3;
                background-image:
                    linear-gradient(45deg, rgba(0,0,0,0.25), transparent 70%),
                    linear-gradient(45deg, rgba(255,255,255,0) 60%, rgba(255,255,255,0.28) 80%);
                transform: perspective(20em) rotateY(1deg) rotateZ(-5deg) skewY(-2deg) skewX(-1deg) scaleX(var(--resize, 1));
            }
            .images-leaning > a > img {
                width: 60%;
                height: 100%;
                object-fit: cover;
                display: block;
                position: relative;
                z-index: 2;
                border-left: 0.25em solid #aaa;
                box-shadow: 0.1em 0.2em 0 -0.1em #666;
                filter: saturate(92%);
                transform: perspective(20em) rotateY(1deg) rotateZ(-5deg) skewY(-2deg) skewX(-1deg) scaleX(var(--resize, 1));
            }
            .images-leaning > a:nth-of-type(4) {
                --resize: 0.99;
                margin-left: -40.4em;
            }
            .images-leaning > a:nth-of-type(4)::before {
                background-size: 100% 85%, 100% 15%, 100% 10%;
                background-position: 0.1em 0, 0 100%, -3em 83%;
            }
            .images-leaning > a:nth-of-type(3) {
                --resize: 0.96;
                margin-left: -15.3em;
                transform: scaleY(0.98) translate(-8em, -2.1em);
            }
            .images-leaning > a:nth-of-type(3)::before {
                background-size: 100% 84%, 100% 16%, 100% 10%;
                background-position: 0.4em 0, 0 100%, -3em 81%;
            }
            .images-leaning > a:nth-of-type(2) {
                --resize: 0.925;
                margin-left: 10em;
                transform: scaleY(0.965) translate(-17em, -4.2em);
            }
            .images-leaning > a:nth-of-type(2)::before {
                background-size: 100% 83%, 100% 17%, 100% 10%;
                background-position: 0.6em 0, 0.1em 100%, -3em 81%;
            }
            .images-leaning > a:nth-of-type(1) {
                --resize: 0.895;
                margin-left: 35.2em;
                transform: scaleY(0.94) translate(-26.6em, -6.2em);
            }
            .images-leaning > a:nth-of-type(1)::before {
                background-size: 100% 82%, 100% 18%, 100% 10%;
                background-position: 0.8em 0, 0.1em 100%, -3em 80%;
            }
        </style>

        <div class="our-client-stage">
            <div class="images-leaning">
                <a href="/portfolio" aria-label="Client AB Malaya">
                    <img src="/ornamen-3d/AB_Malaya.webp" alt="AB Malaya" width="900" height="1238" loading="lazy">
                </a>
                <a href="/portfolio" aria-label="Client BS Kewangan">
                    <img src="/ornamen-3d/BS_Kewangan.webp" alt="BS Kewangan" width="900" height="1238" loading="lazy">
                </a>
                <a href="/portfolio" aria-label="Client Naquiddin Razak">
                    <img src="/ornamen-3d/Naquiddin_Razak.webp" alt="Naquiddin Razak" width="900" height="1238" loading="lazy">
                </a>
                <a href="/portfolio" aria-label="Client Hafiz Mazhanafi">
                    <img src="/ornamen-3d/Hafiz_Mazhanafi.webp" alt="Hafiz Mazhanafi" width="900" height="1238" loading="lazy">
                </a>
            </div>
        </div>
    </section>

    <!-- Trending SEO & Tech Articles Slider -->
    <div class="bg-white border-t border-gray-200/80">
        <?php include __DIR__ . '/includes/article-slider.php'; ?>
    </div>

    <!-- FAQ Section (Compact Card Accordion with Gray Background) -->
    <section id="faq" class="py-14 bg-[#f8fafc] border-t border-gray-200/80" x-data="{ active: null }">
        <div class="max-w-5xl mx-auto px-6">
            
            <!-- Left-Aligned Section Header -->
            <div class="text-left mb-8" data-aos="fade-right">
                <div class="flex items-center gap-2.5 mb-2">
                                        <span class="text-orange-600 font-bold tracking-[0.25em] text-xs uppercase" x-text="text.faq_head ? text.faq_head[lang] : 'FAQ'">FAQ</span>
                </div>
                <h2 class="font-modernica text-3xl sm:text-4xl md:text-5xl font-black text-gray-900 uppercase tracking-tight leading-none">
                    <span x-show="lang === 'ENG'">FREQUENTLY <span class="text-orange-600">ASKED</span></span>
                    <span x-show="lang === 'BM'">SOALAN <span class="text-orange-600">LAZIM</span></span>
                </h2>
                <p class="text-gray-600 font-medium text-xs sm:text-sm leading-relaxed mt-2 max-w-xl" x-text="text.faq_sub[lang]">Jawapan untuk pertanyaan biasa anda.</p>
            </div>

            <!-- Compact FAQ Accordion Box (Full Width) -->
            <div class="faq bg-white rounded-xl shadow-lg border border-slate-200/80 divide-y divide-dashed divide-slate-200 overflow-hidden w-full" data-aos="fade-up">
                
                <!-- Question 1: Personal Bio & Profile -->
                <div id="about-me" class="card bg-transparent border-0">
                    <div class="card-header p-0">
                        <button @click="active === 1 ? active = null : active = 1" 
                                class="w-full px-4 sm:px-5 py-3.5 flex items-center justify-between text-left focus:outline-none hover:bg-orange-500/10 hover:pl-7 transition-all duration-300 group cursor-pointer">
                            <div class="flex items-center gap-3">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-orange-600 text-white font-bold text-xs shrink-0 shadow-sm">1</span>
                                <h3 class="font-bold text-sm md:text-base text-slate-800 group-hover:text-orange-600 transition-colors uppercase tracking-wide" x-text="text.q1[lang]">Siapakah Ikhwan Jamal?</h3>
                            </div>
                            <span class="text-xl font-black text-slate-400 group-hover:text-orange-600 transition-transform duration-300 ml-3 shrink-0" :class="active === 1 ? 'rotate-45 text-orange-600' : ''">+</span>
                        </button>
                    </div>
                    
                    <div x-show="active === 1" x-collapse>
                        <div class="px-7 py-5 text-slate-600 text-sm md:text-base leading-relaxed bg-slate-50/80 border-t border-slate-100">
                            <p class="mb-4" x-text="text.a1[lang]">Saya seorang suami dan bapa kepada tiga anak, serta berkhidmat sebagai pensyarah kanan di universiti awam di Selatan Malaysia. Di luar kerja, saya gemar mendaki dan berlari separuh maraton. Saya peminat teknologi yang suka meneroka AI dan membina sistem yang memudahkan kerja harian.</p>
                            
                            <div class="flex flex-wrap gap-3 items-center pt-1">
                                <a href="https://people.utm.my/ikhwanjamal" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-black text-white text-xs font-bold hover:bg-orange-600 transition shadow-md">
                                    <span x-show="lang === 'ENG'">View Profile</span>
                                    <span x-show="lang === 'BM'" style="display: none;">Lihat Profil</span>
                                    <span>↗</span>
                                </a>

                                <a href="https://www.strava.com/athletes/186812023" target="_blank" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-white border border-gray-300 hover:border-[#FC4C02] hover:bg-orange-50 transition shadow-sm group">
                                    <img src="strava.png" alt="Strava" width="16" height="16" loading="lazy" class="h-4 w-auto"> 
                                    <span class="font-bold text-xs text-gray-700 group-hover:text-[#FC4C02] transition-colors" x-text="text.btn_strava[lang]">Check My Strava</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Questions 2 to 7 (Static HTML for AI/SEO Crawlers + Alpine Accordion) -->
                <?php
                $staticFaqs = [
                    2 => ['q' => 'Berapa lama masa diambil?', 'a' => 'Laman personal ambil 3–7 hari. Laman korporat 7–14 hari. Sistem kompleks bergantung pada keperluan.'],
                    3 => ['q' => 'Bagaimana dengan bayaran?', 'a' => 'Deposit 50% untuk memulakan projek, dan baki 50% setelah siap dan serahan.'],
                    4 => ['q' => 'Ada jaminan support?', 'a' => 'Pakej ini termasuk 1 tahun penyelenggaraan percuma (sokongan teknikal untuk pepijat/ralat). Kemaskini konten dan ciri baharu selepas serahan akan dicaj berasingan.'],
                    5 => ['q' => 'Guna teknologi apa?', 'a' => 'Kami elakkan template WordPress. Kami bina dari kosong menggunakan pendekatan "Mixed-Mode"—menggabungkan framework moden dengan bantuan AI untuk prestasi tinggi dan ketepatan.'],
                    6 => ['q' => 'Adakah domain & hosting termasuk?', 'a' => 'Ya! Semua pakej Personal dan Korporat termasuk 1 Tahun Percuma Domain (.com/.my) & Cloud Hosting Berkelajuan Tinggi.'],
                    7 => ['q' => 'Bolehkan saya minta fungsi khas?', 'a' => 'Sudah tentu! Untuk sistem perniagaan khas, gerbang pembayaran, alat tempahan, atau integrasi Web3, pilih pelan Business System untuk solusi khusus.'],
                ];
                foreach ($staticFaqs as $idx => $faqItem): ?>
                    <div class="card bg-transparent border-0">
                        <div class="card-header p-0">
                            <button @click="active === <?php echo $idx; ?> ? active = null : active = <?php echo $idx; ?>" 
                                    class="w-full px-4 sm:px-5 py-3.5 flex items-center justify-between text-left focus:outline-none hover:bg-orange-500/10 hover:pl-7 transition-all duration-300 group cursor-pointer">
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-orange-600 text-white font-bold text-xs shrink-0 shadow-sm"><?php echo $idx; ?></span>
                                    <h3 class="font-bold text-sm md:text-base text-slate-800 group-hover:text-orange-600 transition-colors uppercase tracking-wide" x-text="text.q<?php echo $idx; ?> ? text.q<?php echo $idx; ?>[lang] : ''"><?php echo htmlspecialchars($faqItem['q']); ?></h3>
                                </div>
                                <span class="text-xl font-black text-slate-400 group-hover:text-orange-600 transition-transform duration-300 ml-3 shrink-0" :class="active === <?php echo $idx; ?> ? 'rotate-45 text-orange-600' : ''">+</span>
                            </button>
                        </div>
                        
                        <div x-show="active === <?php echo $idx; ?>" x-collapse>
                            <div class="px-7 py-5 text-slate-600 text-sm md:text-base leading-relaxed bg-slate-50/80 border-t border-slate-100">
                                <p x-text="text.a<?php echo $idx; ?> ? text.a<?php echo $idx; ?>[lang] : ''"><?php echo htmlspecialchars($faqItem['a']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>
    </section>

<!-- Ready to Launch CTA & Google Maps Section -->
<section id="ready-to-launch" class="py-16 sm:py-24 bg-gray-50 border-t border-gray-200 text-left w-full relative overflow-x-clip" x-data="{ msg: '' }">
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            
            <!-- Left Column: Title, Subtitle, WhatsApp Capsule Input & Action Buttons -->
            <div class="lg:col-span-6 lg:min-h-[78vh] lg:py-20 flex flex-col justify-center text-left" data-aos="fade-right">
                <div class="flex items-center gap-2.5 mb-3">
                                        <span class="text-orange-600 font-bold tracking-[0.25em] text-xs uppercase" x-text="text.footer_head ? text.footer_head[lang] : 'READY TO LAUNCH?'">READY TO LAUNCH?</span>
                </div>
                
                <h2 class="font-modernica text-4xl sm:text-5xl md:text-6xl font-black text-gray-900 uppercase tracking-tight leading-none mb-4">
                    <span x-show="lang === 'ENG'">READY TO <span class="text-orange-600">LAUNCH?</span></span>
                    <span x-show="lang === 'BM'">SEDIA <span class="text-orange-600">MELUNCUR?</span></span>
                </h2>
                
                <p class="text-gray-600 font-medium text-sm sm:text-base leading-relaxed mb-8 max-w-lg" x-text="text.footer_sub ? text.footer_sub[lang] : 'Tell us what you need or type a quick message below.'">Beritahu apa yang anda perlukan atau taip mesej ringkas di bawah.</p>

                <!-- WhatsApp Capsule Input Box (Kapsul Ketik WA) -->
                <div class="mb-6">
                    <div class="relative w-full rounded-3xl border border-gray-300 bg-white p-2 shadow-lg focus-within:border-orange-500 focus-within:ring-4 focus-within:ring-orange-500/10 transition-all duration-300">
                        <textarea x-model="msg" rows="3" 
                            :placeholder="lang === 'ENG' ? 'Hi MIJ Digital, I need a website for...' : 'Hai MIJ Digital, saya perlukan website untuk...'" 
                            class="w-full px-4 py-3 bg-transparent text-gray-900 placeholder-gray-400 text-base focus:outline-none resize-none font-medium"></textarea>
                    </div>
                </div>

                <!-- Action Buttons: WhatsApp Send & Direct Contact -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                    <a :href="'https://wa.me/601155886905?text=' + encodeURIComponent((msg && msg.trim()) ? msg.trim() : (lang === 'BM' ? 'Hai MIJ Digital, saya berminat dengan perkhidmatan anda.' : 'Hi MIJ Digital, I am interested in your services.'))" 
                       target="_blank" 
                       rel="noopener noreferrer"
                       class="group relative inline-flex items-center justify-center gap-3 bg-gradient-to-r from-[#25D366] via-[#20bd5a] to-[#128C7E] hover:from-[#20bd5a] hover:to-[#0f7a6d] text-white font-extrabold text-sm sm:text-base px-8 py-4 rounded-full shadow-[0_10px_25px_rgba(37,211,102,0.38)] hover:shadow-[0_14px_32px_rgba(37,211,102,0.55)] border border-white/20 transform hover:-translate-y-0.5 active:scale-95 transition-all duration-300 w-full sm:w-auto">
                        
                        <!-- Pulsing Status Dot -->
                        <span class="relative flex h-2.5 w-2.5 shrink-0">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-white shadow-sm"></span>
                        </span>

                        <!-- WhatsApp Official SVG Icon -->
                        <svg class="w-5 h-5 fill-current text-white shrink-0 filter drop-shadow-sm transition-transform duration-300 group-hover:scale-110" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.991c-.001 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        
                        <span class="tracking-wider uppercase" x-text="text?.btn_wa?.[lang] || (lang === 'BM' ? 'WhatsApp Sekarang' : 'WhatsApp Now')">WhatsApp Now</span>
                    </a>
                    
                    <a href="/contact"
                       class="inline-flex items-center justify-center gap-3 bg-white border-2 border-gray-200 text-gray-900 font-bold text-sm sm:text-base px-8 py-4 rounded-full hover:bg-gray-100 hover:border-gray-300 transition shadow-sm transform hover:-translate-y-0.5 active:scale-95 w-full sm:w-auto">
                        <svg class="w-5 h-5 text-orange-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <span x-text="text?.btn_contact?.[lang] || (lang === 'BM' ? 'Halaman Hubungi' : 'Contact Page')">Contact Page</span>
                    </a>
                </div>
            </div>

            <!-- Right Column: 3D Contact Visual -->
            <div class="lg:col-span-6 lg:sticky lg:top-[16vh] flex justify-center lg:justify-end" data-aos="fade-left">
                <img src="/ornamen-3d/Contact_Orange_MIJ.webp"
                     alt="Hubungi MIJ Digital ENT"
                     width="900"
                     height="1036"
                     loading="lazy"
                     class="w-full max-w-[480px] h-auto object-contain">
            </div>

        </div>
    </div>
</section>

<!-- Social Media & Other Business Credibility Section -->
<section id="social-credibility" class="py-20 bg-white border-t border-gray-200 text-left w-full relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10" data-aos="fade-up">
            <div>
                <div class="flex items-center gap-2.5 mb-3">
                                        <span class="text-orange-600 font-bold tracking-[0.25em] text-xs uppercase">
                        <span x-show="lang === 'ENG'">Social Media &middot; Business Credibility</span>
                        <span x-show="lang === 'BM'" style="display: none;">Media Sosial &middot; Kredibiliti Perniagaan</span>
                    </span>
                </div>
                <h2 class="font-modernica text-3xl sm:text-4xl md:text-5xl font-black text-gray-900 uppercase tracking-tight leading-none">
                    <span x-show="lang === 'ENG'">VERIFIED <span class="text-orange-600">CHANNELS</span></span>
                    <span x-show="lang === 'BM'" style="display: none;">SALURAN <span class="text-orange-600">RASMI</span></span>
                </h2>
            </div>
            <p class="text-gray-600 text-sm sm:text-base max-w-md">
                <span x-show="lang === 'ENG'">Follow MIJ Digital ENT official channels for project updates, latest portfolio, and business credibility.</span>
                <span x-show="lang === 'BM'" style="display: none;">Ikuti saluran rasmi MIJ Digital ENT untuk kemaskini projek, portfolio terkini, dan kredibiliti perniagaan kami.</span>
            </p>
        </div>

        <?php
        include __DIR__ . '/includes/social-channels.php';
        $totalSocialCount = get_social_channels_count();
        render_social_channels(false);
        ?>

        <div class="mt-10 pt-8 border-t border-zinc-200 flex flex-col lg:flex-row lg:items-center justify-between gap-6" data-aos="fade-up">
            <div class="max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-wider text-orange-700 mb-1">
                    <span x-show="lang === 'ENG'">How? Lightweight PHP &amp; Low-CPU Automation (<?php echo $totalSocialCount; ?> Accounts)</span>
                    <span x-show="lang === 'BM'" style="display: none;">Bagaimana? Automasi PHP Ringan &amp; Hemat CPU (<?php echo $totalSocialCount; ?> Akaun)</span>
                </p>
                <p class="text-sm text-zinc-600 leading-relaxed">
                    <span x-show="lang === 'ENG'">All <?php echo $totalSocialCount; ?> channels stay updated automatically using lightweight PHP scripts with minimal CPU usage. Call for your own business automation (cost-effective &amp; budget-friendly).</span>
                    <span x-show="lang === 'BM'" style="display: none;">Semua <?php echo $totalSocialCount; ?> saluran dikemaskini secara automatik menggunakan skrip PHP ringan yang sangat menjimatkan CPU. Hubungi kami untuk automasi perniagaan anda (kos sangat hemat &amp; mampu milik).</span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="/contact#saluran-sosial" class="inline-flex items-center gap-2.5 min-h-[44px] px-6 py-3 bg-gradient-to-r from-[#e2e8f0] via-[#f8fafc] to-[#cbd5e1] text-slate-800 hover:text-orange-600 font-modernica font-black text-xs tracking-[0.15em] uppercase rounded-full border border-white/90 shadow-[6px_6px_14px_#d1d5db,-6px_-6px_14px_#ffffff] hover:shadow-[inset_3px_3px_6px_#cbd5e1,inset_-3px_-3px_6px_#ffffff] transition-all duration-300 group whitespace-nowrap active:scale-95">
                    <span x-show="lang === 'BM'">Lihat Semua <?php echo $totalSocialCount; ?> Saluran</span>
                    <span x-show="lang === 'ENG'" style="display: none;">View All <?php echo $totalSocialCount; ?> Channels</span>
                    <svg class="w-4 h-4 text-orange-600 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>
                <a href="/contact" class="inline-flex items-center justify-center min-h-[44px] px-5 py-3 text-xs font-bold uppercase tracking-wider text-orange-700 hover:text-orange-800 underline-offset-4 hover:underline">
                    <span x-show="lang === 'ENG'">Call for Your Automation</span>
                    <span x-show="lang === 'BM'" style="display: none;">Hubungi Untuk Automasi</span>
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>