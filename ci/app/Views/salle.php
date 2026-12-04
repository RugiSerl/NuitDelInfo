<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Musée Qriosity — Galerie 3D</title>
  <style>
    :root {
      --bg: #070617;
      --panel: rgba(16, 13, 42, 0.94);
      --border: rgba(157, 78, 221, 0.45);
      --violet: #9d4edd;
      --blue: #3a86ff;
      --gold: #ffd60a;
      --text: #f8f9fa;
      --muted: #c7c4e2;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      background: var(--bg);
      color: var(--text);
      font-family: system-ui, -apple-system, sans-serif;
      overflow: hidden;
      height: 100vh;
      width: 100vw;
    }
    #room-3d {
      position: fixed;
      inset: 0;
      width: 100vw;
      height: 100vh;
      display: block;
      cursor: grab;
    }
    #room-3d:active { cursor: grabbing; }

    .top-bar {
      position: fixed;
      top: 14px;
      left: 50%;
      transform: translateX(-50%);
      z-index: 20;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 8px;
      max-width: 96vw;
    }
    .room-pill {
      background: var(--panel);
      border: 1px solid var(--border);
      color: var(--text);
      padding: 8px 14px;
      border-radius: 999px;
      font-size: 0.84rem;
      font-weight: 700;
      cursor: pointer;
      backdrop-filter: blur(10px);
    }
    .room-pill:hover { border-color: var(--blue); }
    .room-pill.active {
      background: var(--gold);
      color: #070617;
      border-color: var(--gold);
    }

    #hover-badge {
      position: fixed;
      z-index: 35;
      pointer-events: none;
      display: none;
      align-items: center;
      gap: 8px;
      padding: 8px 13px;
      border-radius: 999px;
      background: rgba(12, 9, 32, 0.96);
      border: 1.5px solid var(--gold);
      box-shadow: 0 0 24px rgba(255, 214, 10, 0.4);
      color: #fff;
      font-size: 0.82rem;
      font-weight: 700;
      transform: translate(14px, 14px);
    }
    #hover-badge.visible { display: flex; }
    .lamp-icon {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background: var(--gold);
      box-shadow: 0 0 10px var(--gold), 0 0 20px var(--gold);
      animation: lampPulse 1s infinite alternate;
    }
    @keyframes lampPulse {
      from { transform: scale(0.85); opacity: 0.75; }
      to { transform: scale(1.25); opacity: 1; }
    }

    .controls-hint {
      position: fixed;
      bottom: 16px;
      left: 16px;
      z-index: 20;
      background: var(--panel);
      border: 1px solid rgba(255, 255, 255, 0.16);
      border-radius: 12px;
      padding: 11px 14px;
      font-size: 0.8rem;
      color: var(--muted);
      backdrop-filter: blur(10px);
      max-width: 375px;
      line-height: 1.45;
    }
    .controls-hint strong { color: #fff; }
    .quick-spots {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
      margin-top: 8px;
    }
    .spot-btn {
      background: rgba(58, 134, 255, 0.22);
      border: 1px solid rgba(58, 134, 255, 0.5);
      color: #fff;
      padding: 5px 10px;
      border-radius: 8px;
      font-size: 0.76rem;
      font-weight: 600;
      cursor: pointer;
    }
    .spot-btn:hover { border-color: var(--gold); color: var(--gold); }

    /* Cadre au milieu de l'écran : n'apparaît que quand le curseur touche une œuvre (ou clic) */
    #center-modal-backdrop {
      position: fixed;
      inset: 0;
      z-index: 30;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
      background: rgba(4, 3, 15, 0.55);
      backdrop-filter: blur(4px);
      pointer-events: none;
    }
    #center-modal-backdrop.open {
      display: flex;
    }
    #center-modal-backdrop.locked {
      pointer-events: auto;
    }
    .center-card {
      position: relative;
      width: min(92vw, 560px);
      max-height: 86vh;
      overflow-y: auto;
      background: rgba(15, 12, 38, 0.97);
      border: 1.5px solid var(--gold);
      box-shadow: 0 0 42px rgba(255, 214, 10, 0.24), 0 20px 60px rgba(0, 0, 0, 0.65);
      border-radius: 18px;
      padding: 20px;
      pointer-events: auto;
      animation: popIn 0.16s ease-out;
    }
    @keyframes popIn {
      from { transform: scale(0.95); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }
    .modal-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 10px;
    }
    .year-pill {
      font-size: 0.78rem;
      font-weight: 800;
      padding: 4px 11px;
      border-radius: 999px;
      background: rgba(255, 214, 10, 0.18);
      color: var(--gold);
    }
    .lamp-label {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      font-size: 0.78rem;
      font-weight: 700;
      color: #ffe875;
    }
    .close-btn {
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.2);
      color: #fff;
      width: 30px;
      height: 30px;
      border-radius: 999px;
      font-size: 1rem;
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }
    .close-btn:hover {
      border-color: var(--gold);
      color: var(--gold);
    }
    .center-card h2 {
      font-size: 1.38rem;
      margin-bottom: 12px;
    }
    .art-img-box {
      width: 100%;
      aspect-ratio: 16 / 9;
      border-radius: 12px;
      overflow: hidden;
      border: 1px solid rgba(255, 255, 255, 0.18);
      background: #100c2b;
      margin-bottom: 14px;
    }
    .art-img-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }
    .art-desc {
      font-size: 0.95rem;
      line-height: 1.55;
      margin-bottom: 10px;
    }
    .art-info {
      border-top: 1px solid rgba(255, 255, 255, 0.12);
      padding-top: 9px;
      margin-top: 9px;
      font-size: 0.86rem;
      color: var(--muted);
      line-height: 1.45;
    }
    .art-info strong { color: #fff; }
  </style>
</head>
<body>
  <canvas id="room-3d"></canvas>

  <div id="hover-badge">
    <span class="lamp-icon"></span>
    <span id="hover-badge-text">Œuvre</span>
  </div>

  <div class="top-bar" id="top-bar"></div>

  <div class="controls-hint">
    <div><strong>Déplacer :</strong> ZQSD / WASD ou Flèches • <strong>Regarder :</strong> Glisser la souris</div>
    <div><strong>Curseur sur une œuvre :</strong> lampe + cadre au milieu</div>
    <div class="quick-spots" id="quick-spots"></div>
  </div>

  <div id="center-modal-backdrop">
    <div class="center-card" id="center-card"></div>
  </div>

  <script type="importmap">
    { "imports": { "three": "https://unpkg.com/three@0.160.0/build/three.module.js" } }
  </script>

  <script type="module">
    import * as THREE from 'three';

    const SALLES = [
      {
        id: 'modes-passees',
        nom: '01 • Modes passées',
        styleSalle: 'galerie-doree',
        accentHex: '#ffd60a',
        secondHex: '#ff595e',
        accent3d: 0xffd60a,
        wallColor: 0x1b1538,
        gridMain: 0xffd60a,
        gridSub: 0x382b66,
        oeuvres: [
          {
            titre: 'Hand Spinner',
            annee: '2017',
            image: '<?= base_url('image/hand-spinner.jpg') ?>',
            description: 'Objet rotatif à roulements devenu un phénomène planétaire dans les cours et bureaux.',
            contexte: 'Diffusé comme gadget anti-stress et objet de manipulation rapide.',
            anecdote: 'Clique sur le Hand Spinner 3D au centre de la salle pour lancer sa rotation.'
          },
          {
            titre: 'Le Dab',
            annee: '2015–2016',
            image: '<?= base_url('image/image2.png') ?>',
            description: 'Geste du bras replié vers le visage devenu une pose photo et une célébration.',
            contexte: 'Issu de la culture hip-hop et du sport avant de se répandre sur les réseaux.',
            anecdote: 'Un mouvement visuel net et facile à reprendre en photo.'
          },
          {
            titre: 'L’Hoverboard',
            annee: '2015',
            image: '',
            description: 'Planche électrique à deux roues gyroscopiques associée à une glisse urbaine futuriste.',
            contexte: 'Arrivé dans un imaginaire rétro-futuriste très présent autour de 2015.',
            anecdote: 'Son nom reprenait l’idée de glisse futuriste tout en reposant sur l’équilibre.'
          },
          {
            titre: 'Quoicoubeh',
            annee: '2022–2023',
            image: '',
            description: 'Réplique piégeuse née d’une variation humoristique de « quoi » devenue réflexe.',
            contexte: 'Lancée comme blague sur les réseaux sociaux puis reprise massivement.',
            anecdote: 'Montre comment une expression réflexe peut fédérer rapidement.'
          }
        ]
      },
      {
        id: 'web-reseaux',
        nom: '02 • Web & Réseaux',
        styleSalle: 'tunnel-web',
        accentHex: '#4cc9f0',
        secondHex: '#3a86ff',
        accent3d: 0x4cc9f0,
        wallColor: 0x112240,
        gridMain: 0x4cc9f0,
        gridSub: 0x1d3b70,
        oeuvres: [
          {
            titre: 'Vidéos & créateurs',
            annee: '2006–2012',
            image: '',
            description: 'Chacun peut publier et regarder des vidéos à la demande en ligne.',
            contexte: 'Démocratisation du haut débit et des formats vidéo web.',
            anecdote: 'Repère temporel 2006 de Musée Qriosity.'
          },
          {
            titre: 'Mobile tactile',
            annee: '2007–2013',
            image: '',
            description: 'Le web devient tactile, nomade et accessible à tout moment.',
            contexte: 'Généralisation des smartphones et des réseaux mobiles.',
            anecdote: 'A rendu instantanés l’accès aux vidéos, cartes et messages.'
          },
          {
            titre: 'Culture mème',
            annee: '2010–2018',
            image: '',
            description: 'Formats visuels et blagues réinterprétés par les communautés internet.',
            contexte: 'Circulation rapide des références sur les réseaux sociaux.',
            anecdote: 'Une même image peut être détournée de multiples façons.'
          },
          {
            titre: 'Web interactif & 3D',
            annee: '2012–2026',
            image: '',
            description: 'Le navigateur exécute directement des animations et scènes 3D.',
            contexte: 'Évolution des standards web et de WebGL/Three.js.',
            anecdote: 'Permet de visiter ces salles directement en ligne.'
          }
        ]
      },
      {
        id: 'cyber-escape',
        nom: '03 • Cyber Escape',
        styleSalle: 'arene-escape',
        accentHex: '#c77dff',
        secondHex: '#9d4edd',
        accent3d: 0xc77dff,
        wallColor: 0x22103b,
        gridMain: 0xc77dff,
        gridSub: 0x431d73,
        oeuvres: [
          {
            titre: 'Le Gardien',
            annee: '2026',
            image: '',
            description: 'Étape symbolique qui met à l’épreuve l’observation et la logique du visiteur.',
            contexte: 'Au cœur de la dimension jeu de Musée Qriosity.',
            anecdote: 'Donne du rythme et un défi concret à la visite.'
          },
          {
            titre: 'Indices cachés',
            annee: '2026',
            image: '',
            description: 'Détails et informations dissimulés à repérer au fil des salles.',
            contexte: 'Mécanique d’enquête inspirée des escape games.',
            anecdote: 'Chaque fiche et chaque élément visuel compte.'
          },
          {
            titre: 'Signal Morse',
            annee: '2026',
            image: '',
            description: 'Message encodé par impulsions courtes et longues à déchiffrer.',
            contexte: 'Clin d’œil aux transmissions et signaux.',
            anecdote: 'Allie observation, rythme et logique.'
          },
          {
            titre: 'Navigation hybride',
            annee: '2026',
            image: '',
            description: 'Liberté de circuler entre les salles pour tester et explorer sans blocage.',
            contexte: 'Pensé pour la démonstration et la découverte complète.',
            anecdote: 'Permet d’accéder facilement aux 4 salles.'
          }
        ]
      },
      {
        id: 'horizon-2046',
        nom: '04 • Horizon 2046',
        styleSalle: 'observatoire-2046',
        accentHex: '#ffd60a',
        secondHex: '#4cc9f0',
        accent3d: 0xffd60a,
        wallColor: 0x132238,
        gridMain: 0xffd60a,
        gridSub: 0x233d63,
        oeuvres: [
          {
            titre: 'Cap 2046',
            annee: '2046',
            image: '',
            description: 'Projection quarante ans après 2006, où les modes d’hier deviennent des archives.',
            contexte: 'Fil conducteur temporel de Musée Qriosity.',
            anecdote: 'Les tendances d’aujourd’hui seront les archives de demain.'
          },
          {
            titre: 'Connectivité fluide',
            annee: '2026–2046',
            image: '',
            description: 'Des réseaux rapides et fiables pour porter des expériences riches.',
            contexte: 'En lien direct avec l’esprit du défi TELEVORA.',
            anecdote: 'La fluidité soutient l’expérience utilisateur.'
          },
          {
            titre: 'Identité cyber-noir',
            annee: '2026',
            image: '',
            description: 'Fond sombre lumineux relevé d’accents or, bleu et violet.',
            contexte: 'Charte graphique du musée.',
            anecdote: 'Met en valeur les cadres et la lampe d’inspection.'
          },
          {
            titre: 'Mémoire vivante',
            annee: '2006–2046',
            image: '',
            description: 'Réunir année, description et anecdote dans une fiche lisible.',
            contexte: 'Objectif culturel du musée interactif.',
            anecdote: 'Passe le curseur sur une œuvre pour afficher sa fiche.'
          }
        ]
      }
    ];

    function genererAfficheOeuvre(oeuvre, salle, idx) {
      const c = document.createElement('canvas');
      c.width = 640;
      c.height = 360;
      const ctx = c.getContext('2d');

      const grad = ctx.createLinearGradient(0, 0, 640, 360);
      grad.addColorStop(0, '#141033');
      grad.addColorStop(0.55, '#1f184d');
      grad.addColorStop(1, '#0b0820');
      ctx.fillStyle = grad;
      ctx.fillRect(0, 0, c.width, c.height);

      const glow = ctx.createRadialGradient(480, 180, 15, 480, 180, 165);
      glow.addColorStop(0, salle.accentHex + '66');
      glow.addColorStop(1, 'transparent');
      ctx.fillStyle = glow;
      ctx.fillRect(0, 0, c.width, c.height);

      ctx.fillStyle = salle.accentHex;
      ctx.fillRect(0, 0, c.width, 8);

      ctx.save();
      ctx.translate(485, 180);
      ctx.strokeStyle = salle.accentHex;
      ctx.fillStyle = salle.accentHex;
      ctx.lineWidth = 5;

      if (oeuvre.titre.toLowerCase().includes('spinner')) {
        ctx.beginPath(); ctx.arc(0, 0, 18, 0, Math.PI * 2); ctx.stroke();
        for (let i = 0; i < 3; i++) {
          const a = (i / 3) * Math.PI * 2 - Math.PI / 2;
          ctx.beginPath();
          ctx.arc(Math.cos(a) * 52, Math.sin(a) * 52, 22, 0, Math.PI * 2);
          ctx.stroke();
        }
      } else if (oeuvre.titre.toLowerCase().includes('dab')) {
        ctx.lineWidth = 8;
        ctx.beginPath();
        ctx.moveTo(-55, 32);
        ctx.lineTo(5, -14);
        ctx.lineTo(65, -50);
        ctx.stroke();
        ctx.beginPath(); ctx.arc(5, -24, 15, 0, Math.PI * 2); ctx.stroke();
      } else if (oeuvre.titre.toLowerCase().includes('hoverboard')) {
        ctx.fillStyle = salle.secondHex;
        ctx.beginPath();
        ctx.roundRect(-72, -13, 144, 26, 13);
        ctx.fill();
        ctx.fillStyle = salle.accentHex;
        ctx.beginPath(); ctx.arc(-52, 13, 20, 0, Math.PI * 2); ctx.fill();
        ctx.beginPath(); ctx.arc(52, 13, 20, 0, Math.PI * 2); ctx.fill();
      } else {
        ctx.beginPath(); ctx.arc(0, 0, 58, 0, Math.PI * 2); ctx.stroke();
        ctx.strokeStyle = salle.secondHex;
        ctx.beginPath(); ctx.arc(0, 0, 34, 0, Math.PI * 2); ctx.stroke();
      }
      ctx.restore();

      ctx.fillStyle = salle.accentHex;
      ctx.font = 'bold 19px system-ui, sans-serif';
      ctx.fillText(`ŒUVRE 0${idx + 1} • ${oeuvre.annee}`, 32, 56);

      ctx.fillStyle = '#ffffff';
      ctx.font = 'bold 34px system-ui, sans-serif';
      ctx.fillText(oeuvre.titre.slice(0, 20), 32, 114);

      ctx.fillStyle = '#d6d3f0';
      ctx.font = '17px system-ui, sans-serif';
      const words = oeuvre.description.split(' ');
      let line = '';
      let y = 166;
      for (const w of words) {
        const test = line + w + ' ';
        if (ctx.measureText(test).width > 305) {
          ctx.fillText(line.trim(), 32, y);
          line = w + ' ';
          y += 24;
          if (y > 280) break;
        } else {
          line = test;
        }
      }
      if (line.trim() && y <= 280) ctx.fillText(line.trim(), 32, y);

      ctx.fillStyle = salle.accentHex;
      ctx.font = 'bold 15px system-ui, sans-serif';
      ctx.fillText('MUSÉE QRIOSITY', 32, 326);

      return c.toDataURL('image/png');
    }

    const canvas = document.getElementById('room-3d');
    const topBarEl = document.getElementById('top-bar');
    const quickSpotsEl = document.getElementById('quick-spots');
    const backdropEl = document.getElementById('center-modal-backdrop');
    const centerCardEl = document.getElementById('center-card');
    const hoverBadgeEl = document.getElementById('hover-badge');
    const hoverBadgeTextEl = document.getElementById('hover-badge-text');

    const scene = new THREE.Scene();
    scene.background = new THREE.Color(0x070617);
    scene.fog = new THREE.FogExp2(0x070617, 0.018);

    const camera = new THREE.PerspectiveCamera(60, window.innerWidth / window.innerHeight, 0.1, 100);
    camera.position.set(0, 1.75, 8.5);

    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true });
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));

    scene.add(new THREE.AmbientLight(0x6c63b5, 2.8));
    const dirLight = new THREE.DirectionalLight(0xffffff, 1.6);
    dirLight.position.set(4, 9, 7);
    scene.add(dirLight);

    const pLight1 = new THREE.PointLight(0xffd60a, 80, 35);
    pLight1.position.set(-4, 4, 2);
    scene.add(pLight1);
    const pLight2 = new THREE.PointLight(0x4cc9f0, 75, 35);
    pLight2.position.set(4, 4, -2);
    scene.add(pLight2);

    const wallMat = new THREE.MeshStandardMaterial({
      color: 0x1b1538,
      roughness: 0.55,
      metalness: 0.2
    });
    const trimMat = new THREE.MeshBasicMaterial({ color: 0xffd60a });

    const backWall = new THREE.Mesh(new THREE.BoxGeometry(20, 7, 0.35), wallMat);
    backWall.position.set(0, 3.5, -8.5);
    scene.add(backWall);

    const leftWall = new THREE.Mesh(new THREE.BoxGeometry(0.35, 7, 18), wallMat);
    leftWall.position.set(-10, 3.5, 0);
    scene.add(leftWall);

    const rightWall = new THREE.Mesh(new THREE.BoxGeometry(0.35, 7, 18), wallMat);
    rightWall.position.set(10, 3.5, 0);
    scene.add(rightWall);

    const backTrim = new THREE.Mesh(new THREE.BoxGeometry(19.8, 0.12, 0.42), trimMat);
    backTrim.position.set(0, 0.12, -8.45);
    scene.add(backTrim);

    let floorGrid = new THREE.GridHelper(24, 24, 0xffd60a, 0x382b66);
    scene.add(floorGrid);

    const decorGroup = new THREE.Group();
    scene.add(decorGroup);

    const centerPropGroup = new THREE.Group();
    centerPropGroup.position.set(0, 1.6, -1.5);
    scene.add(centerPropGroup);
    let spinnerSpeed = 0.03;

    function rebuildRoomArchitecture(salle) {
      scene.remove(floorGrid);
      floorGrid = new THREE.GridHelper(24, 24, salle.gridMain, salle.gridSub);
      scene.add(floorGrid);

      wallMat.color.setHex(salle.wallColor);
      trimMat.color.setHex(salle.accent3d);
      pLight1.color.setHex(salle.accent3d);

      while (decorGroup.children.length > 0) decorGroup.remove(decorGroup.children[0]);
      while (centerPropGroup.children.length > 0) centerPropGroup.remove(centerPropGroup.children[0]);

      const accentMat = new THREE.MeshStandardMaterial({
        color: salle.accent3d,
        emissive: salle.accent3d,
        emissiveIntensity: 0.4,
        metalness: 0.7,
        roughness: 0.25
      });

      if (salle.styleSalle === 'galerie-doree') {
        [[-6.8, -6.5], [6.8, -6.5], [-6.8, 3.5], [6.8, 3.5]].forEach(([x, z]) => {
          const col = new THREE.Mesh(new THREE.CylinderGeometry(0.28, 0.34, 6.5, 16), accentMat);
          col.position.set(x, 3.25, z);
          decorGroup.add(col);
        });

        const cap = new THREE.Mesh(new THREE.CylinderGeometry(0.32, 0.32, 0.18, 24), accentMat);
        cap.rotation.x = Math.PI / 2;
        centerPropGroup.add(cap);
        for (let i = 0; i < 3; i++) {
          const a = (i / 3) * Math.PI * 2;
          const lobe = new THREE.Mesh(new THREE.CylinderGeometry(0.38, 0.38, 0.16, 24), accentMat);
          lobe.rotation.x = Math.PI / 2;
          lobe.position.set(Math.cos(a) * 0.88, Math.sin(a) * 0.88, 0);
          centerPropGroup.add(lobe);
        }
      } else if (salle.styleSalle === 'tunnel-web') {
        [-5, -1.5, 2, 5.5].forEach((z) => {
          const arch = new THREE.Mesh(new THREE.TorusGeometry(5.8, 0.09, 12, 48, Math.PI), accentMat);
          arch.position.set(0, 0, z);
          decorGroup.add(arch);
        });
        centerPropGroup.add(new THREE.Mesh(new THREE.BoxGeometry(1.3, 1.3, 1.3), accentMat));
      } else if (salle.styleSalle === 'arene-escape') {
        [[-5.5, -5.5], [5.5, -5.5], [-5.5, 2.5], [5.5, 2.5]].forEach(([x, z]) => {
          const pillar = new THREE.Mesh(new THREE.BoxGeometry(0.45, 6.2, 0.45), accentMat);
          pillar.position.set(x, 3.1, z);
          decorGroup.add(pillar);
        });
        centerPropGroup.add(new THREE.Mesh(new THREE.OctahedronGeometry(1.05, 0), accentMat));
      } else {
        const r1 = new THREE.Mesh(new THREE.TorusGeometry(1.35, 0.07, 16, 64), accentMat);
        const r2 = new THREE.Mesh(new THREE.TorusGeometry(0.9, 0.06, 16, 64), accentMat);
        r2.rotation.x = Math.PI / 2.5;
        centerPropGroup.add(r1, r2);
      }
    }

    const positionsOeuvres = [
      { x: -4.1, y: 2.25, z: -8.1, rotY: 0 },
      { x: 4.1, y: 2.25, z: -8.1, rotY: 0 },
      { x: -9.6, y: 2.25, z: -1.5, rotY: Math.PI / 2 },
      { x: 9.6, y: 2.25, z: -1.5, rotY: -Math.PI / 2 }
    ];

    const artworksGroup = new THREE.Group();
    scene.add(artworksGroup);

    let currentSalleIdx = 0;
    let hoveredOeuvreIdx = -1;
    let lockedOeuvreIdx = -1;

    function buildRoomArtworks() {
      while (artworksGroup.children.length > 0) artworksGroup.remove(artworksGroup.children[0]);
      const salle = SALLES[currentSalleIdx];

      salle.oeuvres.forEach((oeuvre, idx) => {
        const pos = positionsOeuvres[idx];
        const holder = new THREE.Group();
        holder.position.set(pos.x, pos.y, pos.z);
        holder.rotation.y = pos.rotY;

        const src = (oeuvre.image && oeuvre.image.trim()) ? oeuvre.image.trim() : genererAfficheOeuvre(oeuvre, salle, idx);
        const tex = new THREE.TextureLoader().load(src);
        tex.colorSpace = THREE.SRGBColorSpace;

        const frame = new THREE.Mesh(
          new THREE.BoxGeometry(3.8, 2.45, 0.16),
          new THREE.MeshStandardMaterial({ color: 0x2a225c, roughness: 0.35, metalness: 0.65 })
        );
        holder.add(frame);

        const photoPlane = new THREE.Mesh(
          new THREE.PlaneGeometry(3.52, 2.18),
          new THREE.MeshBasicMaterial({ map: tex })
        );
        photoPlane.position.z = 0.09;
        photoPlane.userData = { oeuvreIdx: idx };
        holder.add(photoPlane);

        artworksGroup.add(holder);
      });
    }

    function updateCenterModal() {
      const salle = SALLES[currentSalleIdx];
      const activeIdx = lockedOeuvreIdx >= 0 ? lockedOeuvreIdx : hoveredOeuvreIdx;

      if (activeIdx < 0) {
        backdropEl.classList.remove('open', 'locked');
        return;
      }

      const oeuvre = salle.oeuvres[activeIdx];
      const imgSrc = (oeuvre.image && oeuvre.image.trim())
        ? oeuvre.image.trim()
        : genererAfficheOeuvre(oeuvre, salle, activeIdx);

      backdropEl.classList.add('open');
      backdropEl.classList.toggle('locked', lockedOeuvreIdx >= 0);

      centerCardEl.innerHTML = `
        <div class="modal-top">
          <span class="year-pill">APPARITION : ${oeuvre.annee}</span>
          <span class="lamp-label"><span class="lamp-icon"></span> ${lockedOeuvreIdx >= 0 ? 'FICHE VERROUILLÉE' : 'LAMPE SURVOL'}</span>
          <button type="button" class="close-btn" id="btn-close-modal" title="Fermer">×</button>
        </div>
        <h2>${oeuvre.titre}</h2>
        <div class="art-img-box">
          <img src="${imgSrc}" alt="${oeuvre.titre}" />
        </div>
        <p class="art-desc">${oeuvre.description}</p>
        <div class="art-info"><strong>Contexte :</strong> ${oeuvre.contexte}</div>
        <div class="art-info"><strong>À retenir :</strong> ${oeuvre.anecdote}</div>
      `;

      document.getElementById('btn-close-modal').addEventListener('click', () => {
        lockedOeuvreIdx = -1;
        hoveredOeuvreIdx = -1;
        updateCenterModal();
      });
    }

    function renderUI() {
      topBarEl.innerHTML = SALLES.map((s, idx) => `
        <button type="button" class="room-pill ${idx === currentSalleIdx ? 'active' : ''}" data-salle="${idx}">${s.nom}</button>
      `).join('');

      const salle = SALLES[currentSalleIdx];
      quickSpotsEl.innerHTML = salle.oeuvres.map((o, idx) => `
        <button type="button" class="spot-btn" data-spot="${idx}">Voir ${o.titre}</button>
      `).join('');

      topBarEl.querySelectorAll('.room-pill').forEach((btn) => {
        btn.addEventListener('click', () => {
          currentSalleIdx = Number(btn.dataset.salle);
          hoveredOeuvreIdx = -1;
          lockedOeuvreIdx = -1;
          rebuildRoomArchitecture(SALLES[currentSalleIdx]);
          buildRoomArtworks();
          renderUI();
          updateCenterModal();
        });
      });

      quickSpotsEl.querySelectorAll('.spot-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          const i = Number(btn.dataset.spot);
          const pos = positionsOeuvres[i];
          if (pos.rotY === 0) {
            camera.position.set(pos.x, 1.8, pos.z + 4.8);
            yaw = 0;
          } else if (pos.rotY > 0) {
            camera.position.set(pos.x + 4.8, 1.8, pos.z);
            yaw = Math.PI / 2;
          } else {
            camera.position.set(pos.x - 4.8, 1.8, pos.z);
            yaw = -Math.PI / 2;
          }
        });
      });
    }

    backdropEl.addEventListener('click', (e) => {
      if (e.target === backdropEl && lockedOeuvreIdx >= 0) {
        lockedOeuvreIdx = -1;
        updateCenterModal();
      }
    });

    window.addEventListener('keydown', (e) => {
      keys[e.key.toLowerCase()] = true;
      if (e.key === 'Escape') {
        lockedOeuvreIdx = -1;
        hoveredOeuvreIdx = -1;
        updateCenterModal();
      }
    });
    window.addEventListener('keyup', (e) => { keys[e.key.toLowerCase()] = false; });

    const keys = {};
    let isDragging = false;
    let prevX = 0;
    let prevY = 0;
    let yaw = 0;
    let pitch = 0;

    const raycaster = new THREE.Raycaster();
    const pointer = new THREE.Vector2();

    canvas.addEventListener('pointerdown', (e) => {
      isDragging = true;
      prevX = e.clientX;
      prevY = e.clientY;

      pointer.x = (e.clientX / window.innerWidth) * 2 - 1;
      pointer.y = -(e.clientY / window.innerHeight) * 2 + 1;
      raycaster.setFromCamera(pointer, camera);

      if (raycaster.intersectObject(centerPropGroup, true).length > 0) {
        spinnerSpeed = Math.min(spinnerSpeed + 0.18, 0.5);
      }
      const hits = raycaster.intersectObjects(artworksGroup.children, true);
      if (hits.length > 0 && typeof hits[0].object.userData.oeuvreIdx === 'number') {
        lockedOeuvreIdx = hits[0].object.userData.oeuvreIdx;
        updateCenterModal();
      }
    });

    window.addEventListener('pointerup', () => { isDragging = false; });

    window.addEventListener('pointermove', (e) => {
      hoverBadgeEl.style.left = `${e.clientX}px`;
      hoverBadgeEl.style.top = `${e.clientY}px`;

      if (isDragging) {
        yaw -= (e.clientX - prevX) * 0.005;
        pitch = Math.max(-0.5, Math.min(0.5, pitch - (e.clientY - prevY) * 0.004));
        prevX = e.clientX;
        prevY = e.clientY;
      }

      pointer.x = (e.clientX / window.innerWidth) * 2 - 1;
      pointer.y = -(e.clientY / window.innerHeight) * 2 + 1;
      raycaster.setFromCamera(pointer, camera);
      const hits = raycaster.intersectObjects(artworksGroup.children, true);

      let foundIdx = -1;
      if (hits.length > 0 && typeof hits[0].object.userData.oeuvreIdx === 'number') {
        foundIdx = hits[0].object.userData.oeuvreIdx;
      }

      if (foundIdx >= 0) {
        const oeuvre = SALLES[currentSalleIdx].oeuvres[foundIdx];
        hoverBadgeTextEl.textContent = `${oeuvre.titre} (${oeuvre.annee})`;
        hoverBadgeEl.classList.add('visible');
      } else {
        hoverBadgeEl.classList.remove('visible');
      }

      if (foundIdx !== hoveredOeuvreIdx) {
        hoveredOeuvreIdx = foundIdx;
        canvas.style.cursor = foundIdx >= 0 ? 'pointer' : (isDragging ? 'grabbing' : 'grab');
        if (lockedOeuvreIdx < 0) {
          updateCenterModal();
        }
      }
    });

    window.addEventListener('resize', () => {
      camera.aspect = window.innerWidth / window.innerHeight;
      camera.updateProjectionMatrix();
      renderer.setSize(window.innerWidth, window.innerHeight);
    });

    rebuildRoomArchitecture(SALLES[0]);
    buildRoomArtworks();
    renderUI();

    function animate() {
      requestAnimationFrame(animate);

      const moveSpeed = 0.12;
      const forwardX = -Math.sin(yaw);
      const forwardZ = -Math.cos(yaw);
      const rightX = Math.cos(yaw);
      const rightZ = -Math.sin(yaw);

      if (keys['z'] || keys['w'] || keys['arrowup']) {
        camera.position.x += forwardX * moveSpeed;
        camera.position.z += forwardZ * moveSpeed;
      }
      if (keys['s'] || keys['arrowdown']) {
        camera.position.x -= forwardX * moveSpeed;
        camera.position.z -= forwardZ * moveSpeed;
      }
      if (keys['q'] || keys['a'] || keys['arrowleft']) {
        camera.position.x -= rightX * moveSpeed;
        camera.position.z -= rightZ * moveSpeed;
      }
      if (keys['d'] || keys['arrowright']) {
        camera.position.x += rightX * moveSpeed;
        camera.position.z += rightZ * moveSpeed;
      }

      camera.position.x = Math.max(-8.8, Math.min(8.8, camera.position.x));
      camera.position.z = Math.max(-7.2, Math.min(8.8, camera.position.z));

      const euler = new THREE.Euler(pitch, yaw, 0, 'YXZ');
      camera.quaternion.setFromEuler(euler);

      const salle = SALLES[currentSalleIdx];
      if (salle.styleSalle === 'galerie-doree') {
        centerPropGroup.rotation.z += spinnerSpeed;
        spinnerSpeed = Math.max(0.03, spinnerSpeed * 0.99);
      } else {
        centerPropGroup.rotation.y += 0.015;
        centerPropGroup.rotation.x += 0.008;
      }

      renderer.render(scene, camera);
    }
    animate();
  </script>
</body>
</html>