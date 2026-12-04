document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('mascot-canvas');
    if (!canvas || typeof THREE === 'undefined') return;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(34, Math.max(canvas.clientWidth, 1) / Math.max(canvas.clientHeight, 1), 0.1, 100);
    camera.position.set(0, 0.04, 6.0);

    const renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true, antialias: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.setSize(canvas.clientWidth, canvas.clientHeight, false);

    // Procedural ribbed fabric texture
    const ribCanvas = document.createElement('canvas');
    ribCanvas.width = 64;
    ribCanvas.height = 64;
    const rCtx = ribCanvas.getContext('2d');
    rCtx.fillStyle = '#c2c8d4';
    rCtx.fillRect(0, 0, 64, 64);
    rCtx.fillStyle = '#adb5c4';
    for (let x = 0; x < 64; x += 4) rCtx.fillRect(x, 0, 2, 64);
    const ribTex = new THREE.CanvasTexture(ribCanvas);
    ribTex.wrapS = THREE.RepeatWrapping;
    ribTex.wrapT = THREE.RepeatWrapping;
    ribTex.repeat.set(14, 10);

    // Studio lighting
    scene.add(new THREE.AmbientLight(0xffffff, 1.35));
    const keyLight = new THREE.DirectionalLight(0xffffff, 1.45);
    keyLight.position.set(2.8, 4.6, 5.2);
    scene.add(keyLight);
    const blueRim = new THREE.DirectionalLight(0x93c5fd, 1.4);
    blueRim.position.set(-3.6, 2.8, -2.2);
    scene.add(blueRim);

    const hoodieMat = new THREE.MeshStandardMaterial({ color: 0xc5cbd6, bumpMap: ribTex, bumpScale: 0.018, roughness: 0.78, metalness: 0.04, side: THREE.DoubleSide });
    const hoodieDarkMat = new THREE.MeshStandardMaterial({ color: 0x9aa3b2, bumpMap: ribTex, bumpScale: 0.02, roughness: 0.82, metalness: 0.04 });
    const visorMat = new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.38, metalness: 0.16 });
    const mechMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.35, metalness: 0.65 });
    const pantsMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.8 });
    const shoeWhiteMat = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.4 });
    const peachMat = new THREE.MeshStandardMaterial({ color: 0xf4b6a8, roughness: 0.5 });

    const eyeOuterMat = new THREE.MeshBasicMaterial({ color: 0xff6e59, transparent: true, opacity: 0.42 });
    const eyeGlowMat = new THREE.MeshBasicMaterial({ color: 0xff9380 });
    const eyeCoreMat = new THREE.MeshBasicMaterial({ color: 0xfff5f2 });

    const robot = new THREE.Group();
    robot.position.y = 0.04;
    robot.scale.setScalar(1.06);
    scene.add(robot);

    const groundShadow = new THREE.Mesh(
        new THREE.CircleGeometry(1.02, 32),
        new THREE.MeshBasicMaterial({ color: 0x94a3b8, transparent: true, opacity: 0.25 })
    );
    groundShadow.rotation.x = -Math.PI / 2;
    groundShadow.position.y = -1.24;
    scene.add(groundShadow);

    // Head & open hood
    const headGroup = new THREE.Group();
    headGroup.position.y = 0.62;
    robot.add(headGroup);

    const hoodOuter = new THREE.Mesh(new THREE.SphereGeometry(0.84, 40, 32, Math.PI * 0.80, Math.PI * 1.40, 0, Math.PI * 0.86), hoodieMat);
    hoodOuter.scale.set(1.1, 0.98, 1.02);
    headGroup.add(hoodOuter);

    const hoodRim = new THREE.Mesh(new THREE.TorusGeometry(0.66, 0.16, 24, 48), hoodieMat);
    hoodRim.position.set(0, 0, 0.36);
    hoodRim.scale.set(1.12, 0.92, 0.72);
    headGroup.add(hoodRim);

    const visor = new THREE.Mesh(new THREE.SphereGeometry(0.68, 36, 32), visorMat);
    visor.scale.set(1.08, 0.9, 0.86);
    visor.position.set(0, -0.01, 0.14);
    headGroup.add(visor);

    const eyesGroup = new THREE.Group();
    eyesGroup.position.set(0, -0.01, 0.735);
    headGroup.add(eyesGroup);

    function createEye(xPos, rotY) {
        const g = new THREE.Group();
        g.position.set(xPos, 0, -Math.abs(xPos) * 0.12);
        g.rotation.y = rotY;
        const outer = new THREE.Mesh(new THREE.CapsuleGeometry(0.092, 0.145, 14, 20), eyeOuterMat);
        outer.scale.set(1, 1, 0.25);
        const mid = new THREE.Mesh(new THREE.CapsuleGeometry(0.068, 0.128, 14, 20), eyeGlowMat);
        mid.scale.set(1, 1, 0.28);
        mid.position.z = 0.008;
        const core = new THREE.Mesh(new THREE.CapsuleGeometry(0.044, 0.1, 14, 20), eyeCoreMat);
        core.scale.set(1, 1, 0.3);
        core.position.z = 0.016;
        g.add(outer, mid, core);
        return g;
    }
    const leftEye = createEye(-0.23, -0.18);
    const rightEye = createEye(0.23, 0.18);
    eyesGroup.add(leftEye, rightEye);

    // Body
    const bodyGroup = new THREE.Group();
    bodyGroup.position.y = -0.3;
    robot.add(bodyGroup);

    const torso = new THREE.Mesh(new THREE.CylinderGeometry(0.48, 0.64, 0.82, 36), hoodieMat);
    torso.scale.set(1.08, 1, 0.86);
    bodyGroup.add(torso);

    const neck = new THREE.Mesh(new THREE.CylinderGeometry(0.28, 0.32, 0.22, 24), mechMat);
    neck.position.set(0, 0.44, 0);
    bodyGroup.add(neck);

    const hem = new THREE.Mesh(new THREE.CylinderGeometry(0.63, 0.61, 0.12, 36), hoodieDarkMat);
    hem.position.y = -0.42;
    hem.scale.set(1.08, 1, 0.86);
    bodyGroup.add(hem);

    const pocket = new THREE.Mesh(new THREE.CapsuleGeometry(0.13, 0.32, 12, 20), hoodieDarkMat);
    pocket.rotation.z = Math.PI / 2;
    pocket.scale.set(1, 1, 0.55);
    pocket.position.set(0, -0.18, 0.5);
    bodyGroup.add(pocket);

    [-1, 1].forEach(function (side) {
        const cord = new THREE.Mesh(new THREE.CapsuleGeometry(0.02, 0.42, 8, 12), peachMat);
        cord.position.set(side * 0.11, 0.12, 0.53);
        cord.rotation.z = -side * 0.06;
        bodyGroup.add(cord);
    });

    function createArm(side) {
        const pivot = new THREE.Group();
        pivot.position.set(side * 0.54, 0.28, 0.02);
        const sleeve = new THREE.Mesh(new THREE.CapsuleGeometry(0.18, 0.36, 14, 20), hoodieMat);
        sleeve.position.set(side * 0.13, -0.22, 0.04);
        sleeve.rotation.z = side * 0.28;
        pivot.add(sleeve);
        const hand = new THREE.Mesh(new THREE.SphereGeometry(0.095, 16, 16), mechMat);
        hand.position.set(side * 0.25, -0.55, 0.08);
        pivot.add(hand);
        return pivot;
    }
    const leftArm = createArm(-1);
    const rightArm = createArm(1);
    bodyGroup.add(leftArm, rightArm);

    [-1, 1].forEach(function (side) {
        const leg = new THREE.Group();
        leg.position.set(side * 0.25, -0.58, 0.02);
        const pant = new THREE.Mesh(new THREE.CylinderGeometry(0.20, 0.215, 0.42, 24), pantsMat);
        pant.position.y = 0.04;
        const shoe = new THREE.Mesh(new THREE.SphereGeometry(0.2, 24, 20), peachMat);
        shoe.scale.set(1.02, 0.62, 1.32);
        shoe.position.set(0, -0.27, 0.08);
        const sole = new THREE.Mesh(new THREE.CylinderGeometry(0.21, 0.21, 0.065, 24), shoeWhiteMat);
        sole.scale.set(1.02, 1, 1.35);
        sole.position.set(0, -0.34, 0.08);
        leg.add(pant, shoe, sole);
        bodyGroup.add(leg);
    });

    let isPaused = prefersReducedMotion;
    let mx = 0, my = 0, waveTimer = prefersReducedMotion ? 0 : 2.2, blinkTimer = 0, nextBlink = 2.4;

    const toggleBtn = document.getElementById('mascot-motion-toggle');
    const toggleLabel = document.getElementById('mascot-motion-label');
    if (toggleBtn && toggleLabel) {
        const sync = () => {
            toggleBtn.setAttribute('aria-pressed', isPaused ? 'true' : 'false');
            toggleLabel.textContent = isPaused ? 'Putar' : 'Jeda';
        };
        sync();
        toggleBtn.addEventListener('click', () => { isPaused = !isPaused; sync(); });
    }

    window.addEventListener('pointermove', (e) => {
        if (isPaused) return;
        mx = (e.clientX / window.innerWidth) * 2 - 1;
        my = -(e.clientY / window.innerHeight) * 2 + 1;
    });
    canvas.addEventListener('click', () => { if (!isPaused) waveTimer = 2.0; });

    function onResize() {
        const w = canvas.clientWidth, h = canvas.clientHeight;
        if (w > 0 && h > 0) {
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h, false);
        }
    }
    window.addEventListener('resize', onResize);

    const clock = new THREE.Clock();
    function animate() {
        requestAnimationFrame(animate);
        const dt = Math.min(clock.getDelta(), 0.05);
        if (!isPaused) {
            const t = clock.getElapsedTime();
            const floatY = Math.sin(t * 2.2) * 0.04;
            robot.position.y = 0.04 + floatY;
            groundShadow.scale.setScalar(1 - floatY * 0.4);
            headGroup.rotation.y = THREE.MathUtils.lerp(headGroup.rotation.y, THREE.MathUtils.clamp(mx * 0.45, -0.5, 0.5), 0.08);
            headGroup.rotation.x = THREE.MathUtils.lerp(headGroup.rotation.x, THREE.MathUtils.clamp(-my * 0.25, -0.28, 0.28), 0.08);
            blinkTimer += dt;
            if (blinkTimer > nextBlink) {
                const p = (blinkTimer - nextBlink) / 0.16;
                if (p < 1) {
                    const s = Math.max(0.08, Math.abs(Math.cos(p * Math.PI)));
                    leftEye.scale.y = rightEye.scale.y = s;
                } else {
                    leftEye.scale.y = rightEye.scale.y = 1;
                    blinkTimer = 0;
                    nextBlink = 2.5 + Math.random() * 2.5;
                }
            }
            if (waveTimer > 0) {
                waveTimer -= dt;
                rightArm.rotation.z = THREE.MathUtils.lerp(rightArm.rotation.z, -2.2 + Math.sin(t * 14) * 0.3, 0.18);
            } else {
                rightArm.rotation.z = THREE.MathUtils.lerp(rightArm.rotation.z, Math.sin(t * 2) * 0.05, 0.1);
            }
            leftArm.rotation.z = -Math.sin(t * 2) * 0.05;
        }
        renderer.render(scene, camera);
    }
    onResize();
    animate();
});
