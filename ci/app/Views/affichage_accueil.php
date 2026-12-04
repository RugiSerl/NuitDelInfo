<?= $this->include('templates/haut') ?>

<style>/* 1. Correction de l'étoile (*) pour supprimer les marges blanches par défaut */
  * { 
    box-sizing: border-box; 
    margin: 0; 
    padding: 0; 
  }

  html, body {
    width: 100%;
    height: 100%;
    background-color: #04030f; /* Évite tout flash blanc au chargement */
    overflow-x: hidden;
  }

  .accueil-stage {
    position: relative;
    width: 100%;
    /* 2. Utilisez 100vh si vous n'avez pas de navbar de 64px, sinon gardez calc(100vh - 64px) */
    height: 100vh; 
    overflow: hidden;
  }

  #door-canvas {
    display: block; /* 3. Supprime l'espace fantôme sous le canvas */
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    z-index: 1;
    cursor: pointer;
  }

  .top-banner {
    position: absolute;
    top: 5%;
    width: 100%;
    text-align: center;
    z-index: 10;
    pointer-events: none;
    transition: opacity 0.6s ease, transform 0.6s ease;
  }

  .top-banner.hide {
    opacity: 0;
    transform: translateY(-20px);
  }

  .epoque-pill {
    display: inline-block;
    padding: 5px 18px;
    border-radius: 99px;
    background: rgba(58, 134, 255, 0.18);
    border: 1px solid #3a86ff;
    color: #a2d2ff;
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 4px;
    text-transform: uppercase;
    margin-bottom: 10px;
    backdrop-filter: blur(6px);
  }

  .accueil-stage h1 {
    font-size: clamp(2.2rem, 5vw, 4rem);
    font-weight: 900;
    letter-spacing: 6px;
    text-transform: uppercase;
    text-shadow: 0 0 30px rgba(157, 78, 221, 0.9);
    color: white;
  }

  .accueil-stage h1 .q-gold {
    color: #ffd60a;
    text-shadow: 0 0 35px #ffd60a, 0 0 65px #ff9e00;
  }

  .bottom-action {
    position: absolute;
    bottom: 7%;
    width: 100%;
    text-align: center;
    z-index: 10;
    transition: opacity 0.5s ease, transform 0.5s ease;
  }

  .bottom-action.hide {
    opacity: 0;
    transform: translateY(20px);
    pointer-events: none;
  }

  .btn-open {
    background: linear-gradient(135deg, #ffd60a 0%, #ffb703 100%);
    color: #04030f;
    font-size: 1.1rem;
    font-weight: 900;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    padding: 18px 40px;
    border: none;
    border-radius: 50px;
    cursor: pointer;
    box-shadow: 0 0 30px rgba(255, 214, 10, 0.7), 0 0 60px rgba(157, 78, 221, 0.5);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
  }

  .btn-open:hover {
    transform: scale(1.06);
    box-shadow: 0 0 45px rgba(255, 214, 10, 1), 0 0 80px rgba(58, 134, 255, 0.7);
  }

  #light-flash {
    position: absolute;
    inset: 0;
    background: radial-gradient(circle, #ffffff 10%, #ffd60a 55%, #9d4edd 100%);
    opacity: 0;
    pointer-events: none;
    z-index: 50;
  }
</style>

<div class="accueil-stage">
  <canvas id="door-canvas"></canvas>
  <div id="light-flash"></div>

  <div id="top-banner" class="top-banner">
    <span class="epoque-pill">2006 — 2046</span>
    <h1>MUSÉE <span class="q-gold">Q</span>RIOSITY</h1>
  </div>

  <div id="bottom-action" class="bottom-action">
    <button id="open-btn" type="button" class="btn-open">Ouvrir les portes du Musée ➔</button>
  </div>
</div>

<script type="importmap">
  { "imports": { "three": "https://unpkg.com/three@0.160.0/build/three.module.js" } }
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

<script type="module">
  import * as THREE from 'three';

  const gardienUrl = <?= json_encode(site_url('gardien')) ?>;
  const stage = document.querySelector('.accueil-stage');
  const canvas = document.getElementById('door-canvas');
  const scene = new THREE.Scene();
  scene.fog = new THREE.FogExp2(0x04030f, 0.03);

  const getSize = () => ({
    width: stage.clientWidth || window.innerWidth,
    height: stage.clientHeight || window.innerHeight
  });

  const initialSize = getSize();
  const camera = new THREE.PerspectiveCamera(55, initialSize.width / initialSize.height, 0.1, 1000);
  camera.position.set(0, 0.5, 11.5);

  const renderer = new THREE.WebGLRenderer({ canvas, antialias: true });
  renderer.setSize(initialSize.width, initialSize.height);
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));

  scene.add(new THREE.AmbientLight(0x231942, 3));

  const blueSpot = new THREE.PointLight(0x3a86ff, 90, 40);
  blueSpot.position.set(-6, 4, 8);
  scene.add(blueSpot);

  const violetSpot = new THREE.PointLight(0x9d4edd, 90, 40);
  violetSpot.position.set(6, 4, 8);
  scene.add(violetSpot);

  const interiorGlow = new THREE.PointLight(0xffd60a, 0, 35);
  interiorGlow.position.set(0, 0.5, -2.5);
  scene.add(interiorGlow);

  const floor = new THREE.Mesh(
    new THREE.PlaneGeometry(40, 40),
    new THREE.MeshStandardMaterial({ color: 0x07061a, roughness: 0.25, metalness: 0.8 })
  );
  floor.rotation.x = -Math.PI / 2;
  floor.position.y = -3.2;
  scene.add(floor);

  const frameGroup = new THREE.Group();
  const frameMat = new THREE.MeshStandardMaterial({
    color: 0x3c096c, emissive: 0x240046, roughness: 0.3, metalness: 0.85
  });
  const neonVioletMat = new THREE.MeshBasicMaterial({ color: 0x9d4edd });

  const leftPillar = new THREE.Mesh(new THREE.BoxGeometry(0.6, 6.6, 0.8), frameMat);
  leftPillar.position.set(-2.5, 0, 0);
  frameGroup.add(leftPillar);

  const rightPillar = new THREE.Mesh(new THREE.BoxGeometry(0.6, 6.6, 0.8), frameMat);
  rightPillar.position.set(2.5, 0, 0);
  frameGroup.add(rightPillar);

  const topBeam = new THREE.Mesh(new THREE.BoxGeometry(5.8, 0.65, 0.9), frameMat);
  topBeam.position.set(0, 3.3, 0);
  frameGroup.add(topBeam);

  const leftNeon = new THREE.Mesh(new THREE.BoxGeometry(0.08, 6.4, 0.85), neonVioletMat);
  leftNeon.position.set(-2.22, 0, 0);
  frameGroup.add(leftNeon);

  const rightNeon = new THREE.Mesh(new THREE.BoxGeometry(0.08, 6.4, 0.85), neonVioletMat);
  rightNeon.position.set(2.22, 0, 0);
  frameGroup.add(rightNeon);

  scene.add(frameGroup);

  const doorMat = new THREE.MeshStandardMaterial({
    color: 0x0d1b3e, emissive: 0x071026, roughness: 0.25, metalness: 0.9
  });
  const goldTrimMat = new THREE.MeshStandardMaterial({
    color: 0xffd60a, emissive: 0xd99b00, roughness: 0.2, metalness: 0.95
  });
  const blueLineMat = new THREE.MeshBasicMaterial({ color: 0x3a86ff });

  const leftDoorPivot = new THREE.Group();
  leftDoorPivot.position.set(-2.15, 0, 0);

  const leftDoorMesh = new THREE.Mesh(new THREE.BoxGeometry(2.12, 6.1, 0.22), doorMat);
  leftDoorMesh.position.set(1.06, 0, 0);
  leftDoorPivot.add(leftDoorMesh);

  const leftBorder = new THREE.Mesh(new THREE.BoxGeometry(1.7, 5.5, 0.25), blueLineMat);
  leftBorder.position.set(1.06, 0, 0);
  leftDoorPivot.add(leftBorder);
  const leftInner = new THREE.Mesh(new THREE.BoxGeometry(1.6, 5.4, 0.27), doorMat);
  leftInner.position.set(1.06, 0, 0);
  leftDoorPivot.add(leftInner);

  const leftHandle = new THREE.Mesh(new THREE.CylinderGeometry(0.06, 0.06, 1.1, 16), goldTrimMat);
  leftHandle.position.set(1.9, 0, 0.18);
  leftDoorPivot.add(leftHandle);

  const leftQArc = new THREE.Mesh(
    new THREE.TorusGeometry(0.95, 0.09, 16, 48, Math.PI),
    goldTrimMat
  );
  leftQArc.rotation.z = Math.PI / 2;
  leftQArc.position.set(2.12, 0.2, 0.15);
  leftDoorPivot.add(leftQArc);

  scene.add(leftDoorPivot);

  const rightDoorPivot = new THREE.Group();
  rightDoorPivot.position.set(2.15, 0, 0);

  const rightDoorMesh = new THREE.Mesh(new THREE.BoxGeometry(2.12, 6.1, 0.22), doorMat);
  rightDoorMesh.position.set(-1.06, 0, 0);
  rightDoorPivot.add(rightDoorMesh);

  const rightBorder = new THREE.Mesh(new THREE.BoxGeometry(1.7, 5.5, 0.25), blueLineMat);
  rightBorder.position.set(-1.06, 0, 0);
  rightDoorPivot.add(rightBorder);
  const rightInner = new THREE.Mesh(new THREE.BoxGeometry(1.6, 5.4, 0.27), doorMat);
  rightInner.position.set(-1.06, 0, 0);
  rightDoorPivot.add(rightInner);

  const rightHandle = new THREE.Mesh(new THREE.CylinderGeometry(0.06, 0.06, 1.1, 16), goldTrimMat);
  rightHandle.position.set(-1.9, 0, 0.18);
  rightDoorPivot.add(rightHandle);

  const rightQArc = new THREE.Mesh(
    new THREE.TorusGeometry(0.95, 0.09, 16, 48, Math.PI),
    goldTrimMat
  );
  rightQArc.rotation.z = -Math.PI / 2;
  rightQArc.position.set(-2.12, 0.2, 0.15);
  rightDoorPivot.add(rightQArc);

  const qTail = new THREE.Mesh(new THREE.CylinderGeometry(0.08, 0.08, 0.9, 16), goldTrimMat);
  qTail.position.set(-1.45, -0.5, 0.16);
  qTail.rotation.z = Math.PI / 4;
  rightDoorPivot.add(qTail);

  scene.add(rightDoorPivot);

  const portalBackdrop = new THREE.Mesh(
    new THREE.PlaneGeometry(4.3, 6.1),
    new THREE.MeshBasicMaterial({ color: 0xffd60a })
  );
  portalBackdrop.position.set(0, 0, -0.3);
  scene.add(portalBackdrop);

  const starGeo = new THREE.BufferGeometry();
  const count = 700;
  const pos = new Float32Array(count * 3);
  const colors = new Float32Array(count * 3);
  const palette = [new THREE.Color(0x3a86ff), new THREE.Color(0x9d4edd), new THREE.Color(0xffd60a)];

  for (let i = 0; i < count; i++) {
    pos[i * 3] = (Math.random() - 0.5) * 26;
    pos[i * 3 + 1] = (Math.random() - 0.2) * 14;
    pos[i * 3 + 2] = (Math.random() - 0.5) * 18;
    const c = palette[i % 3];
    colors[i * 3] = c.r; colors[i * 3 + 1] = c.g; colors[i * 3 + 2] = c.b;
  }
  starGeo.setAttribute('position', new THREE.BufferAttribute(pos, 3));
  starGeo.setAttribute('color', new THREE.BufferAttribute(colors, 3));
  const stars = new THREE.Points(starGeo, new THREE.PointsMaterial({ size: 0.12, vertexColors: true }));
  scene.add(stars);

  let isOpening = false;
  function openMuseumDoors() {
    if (isOpening) return;
    isOpening = true;

    document.getElementById('top-banner').classList.add('hide');
    document.getElementById('bottom-action').classList.add('hide');

    const tl = gsap.timeline({
      onComplete: () => {
        window.location.href = gardienUrl;
      }
    });

    tl.to(leftDoorPivot.rotation, { y: -1.85, duration: 1.5, ease: "power2.inOut" }, 0)
      .to(rightDoorPivot.rotation, { y: 1.85, duration: 1.5, ease: "power2.inOut" }, 0)
      .to(interiorGlow, { intensity: 250, duration: 1.4, ease: "power2.in" }, 0.2)
      .to(camera.position, { z: 1.5, duration: 1.2, ease: "power2.in" }, 0.7)
      .to("#light-flash", { opacity: 1, duration: 0.45, ease: "power1.in" }, 1.45);
  }

  document.getElementById('open-btn').addEventListener('click', openMuseumDoors);
  canvas.addEventListener('click', openMuseumDoors);

  window.addEventListener('resize', () => {
    const nextSize = getSize();
    camera.aspect = nextSize.width / nextSize.height;
    camera.updateProjectionMatrix();
    renderer.setSize(nextSize.width, nextSize.height);
  });

  function animate() {
    requestAnimationFrame(animate);
    stars.rotation.y += 0.0008;
    renderer.render(scene, camera);
  }
  animate();
</script>
