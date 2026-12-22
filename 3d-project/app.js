(() => {
    const TOTAL_FRAMES = 360;
    const INITIAL_PRELOAD_COUNT = 15;
    const FRAME_BASE_PATH = 'frames/drone-city-hd/';

    const canvas = document.getElementById('fpv-canvas');
    const ctx = canvas.getContext('2d', { alpha: false, desynchronized: true });
    const preloader = document.getElementById('preloader');
    const preloaderBar = document.getElementById('preloader-bar');
    const preloaderText = document.getElementById('preloader-text');
    const progressFill = document.getElementById('scroll-progress-fill');
    const scrollHint = document.getElementById('scroll-hint');

    const bitmaps = new Array(TOTAL_FRAMES);
    const loadedFlags = new Array(TOTAL_FRAMES).fill(false);

    const sequence = { frame: 0 };
    let lastDrawnIndex = -1;

    // Responsif & mulus tanpa double-lag
    const lenis = new Lenis({
        lerp: 0.14,
        smoothWheel: true,
        wheelMultiplier: 1.15,
        touchMultiplier: 1.35
    });

    gsap.registerPlugin(ScrollTrigger);
    lenis.on('scroll', ScrollTrigger.update);

    gsap.ticker.add((time) => {
        lenis.raf(time * 1000);
    });
    gsap.ticker.lagSmoothing(0);

    function getFrameUrl(indexZeroBased) {
        const num = String(indexZeroBased + 1).padStart(5, '0');
        return `${FRAME_BASE_PATH}${num}.webp`;
    }

    function resizeCanvas() {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        const width = window.innerWidth;
        const height = window.innerHeight;
        canvas.width = Math.floor(width * dpr);
        canvas.height = Math.floor(height * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        ctx.imageSmoothingEnabled = true;
        ctx.imageSmoothingQuality = 'high';
        lastDrawnIndex = -1;
        renderFrame(Math.round(sequence.frame));
    }

    function getNearestLoadedIndex(desiredIndex) {
        if (loadedFlags[desiredIndex]) return desiredIndex;
        for (let offset = 1; offset < TOTAL_FRAMES; offset++) {
            const back = desiredIndex - offset;
            if (back >= 0 && loadedFlags[back]) return back;
            const fwd = desiredIndex + offset;
            if (fwd < TOTAL_FRAMES && loadedFlags[fwd]) return fwd;
        }
        return 0;
    }

    function renderFrame(rawIndex) {
        const clamped = Math.max(0, Math.min(TOTAL_FRAMES - 1, rawIndex));
        const targetIdx = getNearestLoadedIndex(clamped);
        if (targetIdx === lastDrawnIndex) return;

        const bmp = bitmaps[targetIdx];
        if (!bmp) return;
        lastDrawnIndex = targetIdx;

        const cw = window.innerWidth;
        const ch = window.innerHeight;
        const iw = bmp.width;
        const ih = bmp.height;

        const scale = Math.max(cw / iw, ch / ih);
        const dw = iw * scale;
        const dh = ih * scale;
        const dx = (cw - dw) / 2;
        const dy = (ch - dh) / 2;

        ctx.drawImage(bmp, dx, dy, dw, dh);
    }

    function initScrollTrigger() {
        gsap.to(sequence, {
            frame: TOTAL_FRAMES - 1,
            snap: 'frame',
            ease: 'none',
            scrollTrigger: {
                trigger: '#scroll-track',
                start: 'top top',
                end: 'bottom bottom',
                scrub: true,
                onUpdate: (self) => {
                    const p = self.progress;
                    progressFill.style.width = `${(p * 100).toFixed(2)}%`;
                    scrollHint.classList.toggle('hidden', p > 0.02);
                }
            },
            onUpdate: () => {
                renderFrame(Math.round(sequence.frame));
            }
        });
    }

    async function loadSingleFrame(index) {
        try {
            const res = await fetch(getFrameUrl(index));
            if (!res.ok) return false;
            const blob = await res.blob();
            const bitmap = await createImageBitmap(blob);
            bitmaps[index] = bitmap;
            loadedFlags[index] = true;
            return true;
        } catch {
            return false;
        }
    }

    async function preloadFrames() {
        let initialDone = 0;
        const initialPromises = [];
        for (let i = 0; i < INITIAL_PRELOAD_COUNT; i++) {
            initialPromises.push(
                loadSingleFrame(i).then(() => {
                    initialDone++;
                    const pct = Math.round((initialDone / INITIAL_PRELOAD_COUNT) * 100);
                    preloaderBar.style.width = `${pct}%`;
                    preloaderText.textContent = `Memuat frame HD (${pct}%)...`;
                })
            );
        }
        await Promise.all(initialPromises);
        renderFrame(0);
        preloader.classList.add('hidden');

        // Tahap 2: Multi-pass stride loading (tiap 4 frame -> tiap 2 frame -> sisanya)
        // agar seluruh timeline 0%-100% cepat terisi frame HD saat di-scroll cepat
        const order = [];
        const queued = new Array(TOTAL_FRAMES).fill(false);
        for (let i = 0; i < INITIAL_PRELOAD_COUNT; i++) queued[i] = true;

        for (const step of [4, 2, 1]) {
            for (let i = INITIAL_PRELOAD_COUNT; i < TOTAL_FRAMES; i += step) {
                if (!queued[i]) {
                    queued[i] = true;
                    order.push(i);
                }
            }
        }

        const batchSize = 18;
        for (let start = 0; start < order.length; start += batchSize) {
            const batch = [];
            for (let j = start; j < Math.min(order.length, start + batchSize); j++) {
                batch.push(loadSingleFrame(order[j]));
            }
            await Promise.all(batch);
        }
    }

    window.addEventListener('resize', resizeCanvas);

    resizeCanvas();
    initScrollTrigger();
    preloadFrames();
})();
