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
    const frameCounter = document.getElementById('frame-counter');

    // Story typography blocks
    const elIntroLeft = document.getElementById('el-intro-left');
    const elOceanLeft = document.getElementById('el-ocean-left');
    const elOceanRight = document.getElementById('el-ocean-right');
    const elDoorOpen = document.getElementById('el-door-open');
    const elFinalCenter = document.getElementById('el-final-center');

    const bitmaps = new Array(TOTAL_FRAMES);
    const loadedFlags = new Array(TOTAL_FRAMES).fill(false);

    const sequence = { frame: 0 };
    let lastDrawnIndex = -1;

    // Glide pelan, panjang & tetap responsif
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

    function renderFrame(rawIndex) {
        const targetIdx = Math.max(0, Math.min(TOTAL_FRAMES - 1, rawIndex));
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

    function clamp01(v) {
        return Math.max(0, Math.min(1, v));
    }

    function range(val, min, max) {
        return clamp01((val - min) / (max - min));
    }

    /**
     * Animasi tulisan mengikuti nomor frame secara langsung (scroll-driven)
     * 1. Intro Kiri: Frame 1..48 -> hide ke kiri saat masuk lubang server (36..52)
     * 2. Laut Kiri & Kanan: masuk frame laut (75..188) -> hide saat sampai server kanan (168..188)
     * 3. Buka Pintu: Frame 302..338
     * 4. Final Center: Frame 340..360 (pemandangan setelah buka pintu)
     */
    function updateStoryTypography(frameNum) {
        // 1. Awalan Kiri (muncul dari frame 1, hide ke kiri 36 -> 52)
        const introExit = range(frameNum, 36, 52);
        const introOpacity = 1 - introExit;
        const introX = -110 * introExit;
        elIntroLeft.style.opacity = introOpacity.toFixed(3);
        elIntroLeft.style.transform = `translate3d(${introX.toFixed(1)}px, -50%, 0)`;

        // 2A. Laut Kiri (masuk 75 -> 92, hide ke kiri 168 -> 186)
        const oceanLIn = range(frameNum, 75, 92);
        const oceanLOut = range(frameNum, 168, 186);
        const oceanLOp = Math.min(oceanLIn, 1 - oceanLOut);
        const oceanLX = (1 - oceanLIn) * -60 + oceanLOut * -110;
        elOceanLeft.style.opacity = oceanLOp.toFixed(3);
        elOceanLeft.style.transform = `translate3d(${oceanLX.toFixed(1)}px, -50%, 0)`;

        // 2B. Laut Kanan (masuk 88 -> 106, hide ke kanan 170 -> 188)
        const oceanRIn = range(frameNum, 88, 106);
        const oceanROut = range(frameNum, 170, 188);
        const oceanROp = Math.min(oceanRIn, 1 - oceanROut);
        const oceanRX = (1 - oceanRIn) * 60 + oceanROut * 110;
        elOceanRight.style.opacity = oceanROp.toFixed(3);
        elOceanRight.style.transform = `translate3d(${oceanRX.toFixed(1)}px, -50%, 0)`;

        // 3. View Buka Pintu (302 -> 316 masuk, 330 -> 340 keluar)
        const doorIn = range(frameNum, 302, 316);
        const doorOut = range(frameNum, 330, 340);
        const doorOp = Math.min(doorIn, 1 - doorOut);
        const doorX = (1 - doorIn) * -50 + doorOut * -80;
        elDoorOpen.style.opacity = doorOp.toFixed(3);
        elDoorOpen.style.transform = `translate3d(${doorX.toFixed(1)}px, -50%, 0)`;

        // 4. Final Center Setelah Buka Pintu (340 -> 352 masuk & bertahan)
        const finalIn = range(frameNum, 340, 352);
        const finalY = -50 + (1 - finalIn) * 8;
        elFinalCenter.style.opacity = finalIn.toFixed(3);
        elFinalCenter.style.transform = `translate3d(-50%, ${finalY.toFixed(1)}%, 0)`;
        elFinalCenter.style.pointerEvents = finalIn > 0.6 ? 'auto' : 'none';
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
                    scrollHint.classList.toggle('hidden', p > 0.015);
                }
            },
            onUpdate: () => {
                const idx = Math.round(sequence.frame);
                const frameNum = idx + 1;
                renderFrame(idx);
                updateStoryTypography(frameNum);
                frameCounter.textContent = `${String(frameNum).padStart(3, '0')} / ${TOTAL_FRAMES}`;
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
        updateStoryTypography(1);
        frameCounter.textContent = `001 / ${TOTAL_FRAMES}`;
        document.documentElement.style.overflow = '';
        lenis.start();
        preloader.classList.add('hidden');
    }

    window.addEventListener('resize', resizeCanvas);

    resizeCanvas();
    updateStoryTypography(1);
    initScrollTrigger();
    preloadFrames();
})();
