(function () {
    const viewer = document.getElementById('bike');
    if (!viewer) return;

    // ---- Carga del visor ----
    const section = document.getElementById('bike-scroll-section');
 
    // Imagen fija mientras llega el modelo
    const showPoster = () => {
        const portrait = viewer.clientHeight > viewer.clientWidth;
        const poster = (portrait && viewer.dataset.posterPortrait) || viewer.dataset.poster;
        if (!poster) return;
        Object.assign(viewer.style, {
            backgroundImage: `url("${poster}")`,
            backgroundSize: 'contain',
            backgroundPosition: 'center',
            backgroundRepeat: 'no-repeat',
        });
        viewer.addEventListener('load', () => {
            requestAnimationFrame(() => requestAnimationFrame(() => {
                viewer.style.backgroundImage = 'none';
            }));
        }, { once: true });
    };
    const hasWebGL = () => {
        try {
            const canvas = document.createElement('canvas');
            return !!(canvas.getContext('webgl2') || canvas.getContext('webgl'));
        } catch {
            return false;
        }
    };
    const loadViewer = () => {
        showPoster();
        if (!hasWebGL()) return;
        import(window.crushersModelViewerSrc);
    };
    const watchSection = () => {
        const io = new IntersectionObserver((entries) => {
            if (!entries.some((entry) => entry.isIntersecting)) return;
            io.disconnect();
            loadViewer();
        }, { rootMargin: '200% 0px' });
        io.observe(section);
    };
    if (!('IntersectionObserver' in window) || !section) {
        loadViewer();
    } else if (window.scrollY > 0) {
        watchSection();
    } else {
        window.addEventListener('scroll', watchSection, { once: true, passive: true });
    }

    // En táctil, arrastrar el visor bloquearía el scroll
    const canDrag = window.matchMedia('(pointer: fine)').matches;

    // Movimiento reducido: texto visible y sin recorrido
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        if (canDrag) viewer.setAttribute('camera-controls', '');
        return;
    }

    gsap.registerPlugin(ScrollTrigger);
    ScrollTrigger.config({ ignoreMobileResize: true });
    // Al recargar, arriba: el pin aún no existe y la página saltaría
    ScrollTrigger.clearScrollMemory('manual');

    // ---- Paradas de la cámara ----

    const STOPS = [
        { theta: 140, phi: 78, radius: 3.66, x: -0.105, y: -0.037, z: -0.111 },
        { theta: 115, phi: 84, radius: 1.4, x: 0.014, y: 0.31, z: -0.395, desc: 0 },
        { theta: 90, phi: 80, radius: 1.98, x: 0, y: 0.179, z: -0.163, desc: 1 },
        { theta: 70, phi: 82, radius: 0.84, x: 0, y: -0.011, z: 0.107, desc: 2 },
        { theta: 55, phi: 80, radius: 0.98, x: 0, y: -0.181, z: 0.177, desc: 3 },
        { theta: 40, phi: 80, radius: 1.59, x: 0, y: -0.181, z: 0.657, desc: 4 },
        { theta: -150, phi: 78, radius: 3.66, x: 0.115, y: -0.058, z: -0.09 },
    ];
    const camera = { ...STOPS[0] };
    delete camera.desc;

    // ---- Scroll o arrastre ----
    let dragged = false;

    function writeCamera() {
        viewer.setAttribute('camera-orbit', `${camera.theta}deg ${camera.phi}deg ${camera.radius}m`);
        viewer.setAttribute('camera-target', `${camera.x}m ${camera.y}m ${camera.z}m`);
    }

    function syncCameraMode(scrollDriven) {
        if (scrollDriven) {
            viewer.removeAttribute('camera-controls');
            dragged = false;
            writeCamera();
            return;
        }
        if (!canDrag) return;
        viewer.setAttribute('camera-controls', '');
    }

    viewer.addEventListener('camera-change', (event) => {
        if (event.detail.source === 'user-interaction') dragged = true;
    });

    // ---- Pin ----
    function setupPin() {
        const descs = gsap.utils.toArray('.bike-desc');
        gsap.set(descs, { position: 'absolute', left: 0, right: 0, bottom: 0, autoAlpha: 0 });

        const timeline = gsap.timeline({
            defaults: { ease: 'power1.inOut' },
            onUpdate() {
                if (dragged) return;
                writeCamera();
            },
            scrollTrigger: {
                trigger: '#bike-scroll-section',
                start: 'top top',
                end: '+=300%',
                pin: true,
                scrub: 0.6,
                anticipatePin: 1,
                onToggle: (self) => syncCameraMode(self.isActive),
                onRefresh() {
                    if (!dragged) writeCamera();
                },
            },
        });

        STOPS.slice(1).forEach((stop, index) => {
            const { desc, ...target } = stop;
            const at = index * 1.15;
            timeline.to(camera, { ...target, duration: 1 }, at);
            if (desc === undefined) return;
            timeline.to(descs[desc], { autoAlpha: 1, duration: 0.15 }, at + 0.55);
            timeline.to(descs[desc], { autoAlpha: 0, duration: 0.15 }, at + 1.05);
        });

        syncCameraMode(timeline.scrollTrigger.isActive);

        // Las imágenes diferidas de arriba mueven la sección al cargar
        const refreshSoon = gsap.delayedCall(0.3, () => ScrollTrigger.refresh()).pause();
        document.querySelectorAll('img[loading="lazy"]').forEach((img) => {
            if (img.complete) return;
            img.addEventListener('load', () => refreshSoon.restart(true), { once: true });
        });
    }

    // ---- Arranque con el primer gesto ----
    const GESTURES = ['scroll', 'wheel', 'touchstart', 'pointerdown', 'keydown'];

    function armPinOnFirstGesture(onFirstGesture) {
        let fired = false;
        const fire = () => {
            if (fired) return;
            fired = true;
            GESTURES.forEach((type) => window.removeEventListener(type, fire));
            onFirstGesture();
        };
        // Entrada por un ancla: la página ya está bajada
        if (window.scrollY > 0) {
            fire();
            return;
        }
        GESTURES.forEach((type) => window.addEventListener(type, fire, { passive: true }));
    }

    armPinOnFirstGesture(setupPin);
})();
