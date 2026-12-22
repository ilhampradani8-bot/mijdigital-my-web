(() => {
    const TOTAL_FRAMES = 360;
    const FRAME_BASE_PATH = 'frames/fpv-city-hd/';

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

    // Glide lebih pelan, panjang & tetap responsif
    const lenis = new Lenis({
        lerp: 0.09,
        smoothWheel: true,
        wheelMultiplier: 0.75,
        touchMultiplier: 1.0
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
        lenis.stop();
        document.documentElement.style.overflow = 'hidden';

        let doneCount = 0;
        const batchSize = 20;

        for (let start = 0; start < TOTAL_FRAMES; start += batchSize) {
            const batch = [];
            for (let i = start; i < Math.min(TOTAL_FRAMES, start + batchSize); i++) {
                batch.push(
                    loadSingleFrame(i).then(() => {
                        doneCount++;
                        const pct = Math.round((doneCount / TOTAL_FRAMES) * 100);
                        preloaderBar.style.width = `${pct}%`;
                        preloaderText.textContent = `Memuat pengalaman 3D HD (${pct}%)...`;
                    })
                );
            }
            await Promise.all(batch);
        }

        renderFrame(0);
        document.documentElement.style.overflow = '';
        lenis.start();
        preloader.classList.add('hidden');
    }

    window.addEventListener('resize', resizeCanvas);

    resizeCanvas();
    initScrollTrigger();
    preloadFrames();
})();
