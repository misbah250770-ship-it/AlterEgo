import * as THREE from 'three';

let cleanupFn = null;

function hasWebGL() {
    try {
        const canvas = document.createElement('canvas');
        return !!(window.WebGLRenderingContext && (canvas.getContext('webgl2') || canvas.getContext('webgl')));
    } catch {
        return false;
    }
}

export function initThreeHero() {
    if (cleanupFn) {
        cleanupFn();
        cleanupFn = null;
    }

    const container = document.getElementById('hero-3d-canvas');
    const fallback = document.getElementById('hero-3d-fallback');
    if (!container) return;

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced || !hasWebGL()) {
        if (fallback) fallback.classList.remove('hidden');
        return;
    }

    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
    } catch {
        if (fallback) fallback.classList.remove('hidden');
        return;
    }

    if (fallback) fallback.classList.add('hidden');

    const width = container.clientWidth || 480;
    const height = container.clientHeight || 420;
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setSize(width, height);
    container.innerHTML = '';
    container.appendChild(renderer.domElement);

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(42, width / height, 0.1, 100);
    camera.position.set(0, 0, 6.2);

    // Lighting
    const ambient = new THREE.AmbientLight(0xffffff, 0.65);
    scene.add(ambient);

    const redKey = new THREE.PointLight(0xff1744, 28, 20);
    redKey.position.set(2.8, 2.2, 3.5);
    scene.add(redKey);

    const rimLight = new THREE.PointLight(0xff3b30, 18, 20);
    rimLight.position.set(-3.2, -2.0, 2.5);
    scene.add(rimLight);

    // AlterEgo dual-core sculpture: inner obsidian crystal + crimson wireframe + dual orbiting rings
    const root = new THREE.Group();
    scene.add(root);

    const coreGeo = new THREE.OctahedronGeometry(1.25, 1);
    const coreMat = new THREE.MeshStandardMaterial({
        color: 0x16070a,
        emissive: 0xb80000,
        emissiveIntensity: 0.45,
        metalness: 0.8,
        roughness: 0.22,
        flatShading: true,
    });
    const coreMesh = new THREE.Mesh(coreGeo, coreMat);
    root.add(coreMesh);

    const wireMat = new THREE.MeshBasicMaterial({
        color: 0xff3b30,
        wireframe: true,
        transparent: true,
        opacity: 0.55,
    });
    const wireMesh = new THREE.Mesh(new THREE.IcosahedronGeometry(1.52, 1), wireMat);
    root.add(wireMesh);

    const ringGeo1 = new THREE.TorusGeometry(2.05, 0.045, 16, 100);
    const ringMat1 = new THREE.MeshStandardMaterial({
        color: 0xe10600,
        emissive: 0xff1744,
        emissiveIntensity: 0.85,
        metalness: 0.6,
        roughness: 0.18,
    });
    const ring1 = new THREE.Mesh(ringGeo1, ringMat1);
    ring1.rotation.x = Math.PI / 3;
    ring1.rotation.y = Math.PI / 6;
    root.add(ring1);

    const ringGeo2 = new THREE.TorusGeometry(2.35, 0.028, 16, 100);
    const ringMat2 = new THREE.MeshStandardMaterial({
        color: 0xffffff,
        emissive: 0xff3b30,
        emissiveIntensity: 0.45,
        metalness: 0.7,
        roughness: 0.2,
    });
    const ring2 = new THREE.Mesh(ringGeo2, ringMat2);
    ring2.rotation.x = -Math.PI / 4;
    ring2.rotation.z = Math.PI / 5;
    root.add(ring2);

    let pointerX = 0;
    let pointerY = 0;
    let scrollFactor = 0;
    let alterBoost = false;

    const onPointerMove = (e) => {
        const rect = container.getBoundingClientRect();
        pointerX = ((e.clientX - rect.left) / Math.max(1, rect.width) - 0.5) * 2;
        pointerY = ((e.clientY - rect.top) / Math.max(1, rect.height) - 0.5) * 2;
    };

    const onScroll = () => {
        scrollFactor = Math.min(1.5, window.scrollY / 600);
    };

    const onAlterToggle = (e) => {
        alterBoost = !!(e.detail && e.detail.alter);
        coreMat.emissiveIntensity = alterBoost ? 0.95 : 0.45;
        wireMat.opacity = alterBoost ? 0.85 : 0.55;
    };

    const onResize = () => {
        const w = container.clientWidth || 480;
        const h = container.clientHeight || 420;
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h);
    };

    window.addEventListener('pointermove', onPointerMove, { passive: true });
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('alterego:mode-change', onAlterToggle);
    window.addEventListener('resize', onResize);

    let rafId = null;
    const clock = new THREE.Clock();

    const animate = () => {
        const t = clock.getElapsedTime();
        const speed = alterBoost ? 1.85 : 1;

        coreMesh.rotation.y = t * 0.45 * speed + pointerX * 0.45;
        coreMesh.rotation.x = Math.sin(t * 0.4) * 0.25 + pointerY * 0.35;

        wireMesh.rotation.y = -t * 0.28 * speed;
        wireMesh.rotation.z = t * 0.18 * speed;

        ring1.rotation.z = t * 0.55 * speed;
        ring2.rotation.y = -t * 0.42 * speed;

        root.rotation.y += (pointerX * 0.35 - root.rotation.y) * 0.06;
        root.rotation.x += (-pointerY * 0.25 + scrollFactor * 0.35 - root.rotation.x) * 0.06;
        root.position.y = Math.sin(t * 1.4) * 0.12 - scrollFactor * 0.3;

        renderer.render(scene, camera);
        rafId = requestAnimationFrame(animate);
    };

    animate();

    cleanupFn = () => {
        if (rafId) cancelAnimationFrame(rafId);
        window.removeEventListener('pointermove', onPointerMove);
        window.removeEventListener('scroll', onScroll);
        window.removeEventListener('alterego:mode-change', onAlterToggle);
        window.removeEventListener('resize', onResize);
        renderer.dispose();
        coreGeo.dispose();
        coreMat.dispose();
        ringGeo1.dispose();
        ringMat1.dispose();
        ringGeo2.dispose();
        ringMat2.dispose();
    };
}

export function destroyThreeHero() {
    if (cleanupFn) {
        cleanupFn();
        cleanupFn = null;
    }
}
