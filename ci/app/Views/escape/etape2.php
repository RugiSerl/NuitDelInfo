<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Énigme 2 : Signal Morse — Musée Qriosity</title>
  <style>
    :root {
      --bg-exact: #04030f;
      --blue: #3a86ff;
      --violet: #9d4edd;
      --gold: #ffd60a;
      --danger: #ff4d6d;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      background-color: var(--bg-exact);
      color: #f8f9fa;
      font-family: 'Segoe UI', system-ui, sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    #bg-3d {
      position: fixed;
      inset: 0;
      z-index: 0;
      pointer-events: none;
    }

    .container {
      position: relative;
      z-index: 10;
      max-width: 720px;
      width: 100%;
      background: rgba(12, 10, 36, 0.88);
      border: 1px solid var(--violet);
      border-radius: 20px;
      padding: 34px;
      text-align: center;
    }

    .badge {
      display: inline-block;
      padding: 6px 16px;
      border-radius: 99px;
      border: 1px solid var(--blue);
      color: #a2d2ff;
      font-size: 0.85rem;
      font-weight: 700;
      margin-bottom: 16px;
    }

    h1 { font-size: 2rem; margin-bottom: 14px; }
    h1 span { color: var(--gold); }

    .riddle-box {
      background: rgba(58, 134, 255, 0.08);
      border-left: 4px solid var(--gold);
      padding: 16px;
      border-radius: 10px;
      margin: 16px 0;
      line-height: 1.6;
      color: #e2e0f5;
      font-style: italic;
    }

    .morse-display {
      background: #04030f;
      border: 1px solid var(--blue);
      border-radius: 12px;
      padding: 18px;
      margin: 18px 0;
      font-family: monospace;
      font-size: 1.45rem;
      letter-spacing: 3px;
      color: var(--gold);
      font-weight: bold;
      word-break: break-word;
    }

    .btn-audio {
      background: rgba(58, 134, 255, 0.2);
      border: 1px solid var(--blue);
      color: #fff;
      padding: 10px 20px;
      border-radius: 99px;
      font-weight: 700;
      cursor: pointer;
      margin-bottom: 16px;
    }

    .btn-audio:hover { background: var(--blue); }

    .form-row {
      display: flex;
      gap: 10px;
      justify-content: center;
      margin-top: 14px;
    }

    input[type="text"] {
      flex: 1;
      padding: 14px;
      border-radius: 12px;
      border: 1px solid var(--violet);
      background: #04030f;
      color: #fff;
      font-size: 1rem;
      font-family: monospace;
      text-transform: uppercase;
    }

    .btn-valider {
      background: var(--gold);
      color: #04030f;
      font-weight: 900;
      padding: 14px 24px;
      border: none;
      border-radius: 12px;
      cursor: pointer;
    }

    .btn-indice {
      background: transparent;
      border: 1px solid rgba(255, 255, 255, 0.3);
      color: #ccc;
      padding: 14px 16px;
      border-radius: 12px;
      cursor: pointer;
    }

    #feedback { margin-top: 16px; font-weight: 700; }
    .ok { color: var(--gold); }
    .err { color: var(--danger); }

    #indice-msg {
      display: none;
      margin-top: 14px;
      padding: 12px;
      border-radius: 10px;
      background: rgba(255, 255, 255, 0.05);
      font-size: 0.92rem;
      color: #a2d2ff;
      font-family: monospace;
    }

    #victoire-panel {
      display: none;
      margin-top: 24px;
      padding: 20px;
      border-radius: 14px;
      background: rgba(255, 214, 10, 0.12);
      border: 1px solid var(--gold);
    }

    .btn-retour {
      display: inline-block;
      margin-top: 14px;
      background: var(--blue);
      color: #fff;
      text-decoration: none;
      font-weight: 700;
      padding: 10px 22px;
      border-radius: 99px;
    }
  </style>
</head>
<body>

  <canvas id="bg-3d"></canvas>

  <main class="container">
    <span class="badge">Étape 2 / 2 • Cryptography</span>
    <h1>La Balise <span>Morse</span> de 2046</h1>

    <div class="riddle-box">
      Une balise de détresse émet un signal en boucle depuis les archives du futur.<br>
      Traduisez ces impulsions courtes et longues pour restaurer la clé finale.
    </div>

  <!--  <div class="morse-display">.- -- .- -. -....- ..--- ----- ....- -....</div> -->

    <button type="button" class="btn-audio" onclick="jouerMorse()">🔊 Écouter et voir le signal lumineux</button>

    <form id="escape-form" class="form-row">
      <?= csrf_field() ?>
      <input type="text" name="mot" placeholder="Ex: CODE-1234" autocomplete="off" required />
      <button type="submit" class="btn-valider">Déverrouiller</button>
      <button type="button" class="btn-indice" onclick="document.getElementById('indice-msg').style.display='block'">Table Morse</button>
    </form>

    <div id="feedback"></div>

    <div id="indice-msg">
      💡 Table de décodage :<br>
      <strong>.-</strong> = A  |  <strong>--</strong> = M  |  <strong>-.</strong> = N  |  <strong>-....-</strong> = -<br>
      <strong>..---</strong> = 2  |  <strong>-----</strong> = 0  |  <strong>....-</strong> = 4  |  <strong>-....</strong> = 6
    </div>

    <div id="victoire-panel">
  <h2 style="color: var(--gold); margin-bottom: 8px;">🔓 Signal décodé !</h2>
  <p>Deuxième verrou levé. Passez maintenant à l'enquête finale sur l'intrusion.</p>
  <a href="#" onclick="window.location.href = window.location.href.split('?')[0].replace(/\/etape2\/?$/, '') + '/etape3'; return false;" class="btn-retour" style="background: var(--gold); color: #04030f;">
    Passer à l'Énigme 3 (Finale) →
  </a>
</div>
  </main>

  <script type="importmap">
    { "imports": { "three": "https://unpkg.com/three@0.160.0/build/three.module.js" } }
  </script>
  <script type="module">
    import * as THREE from 'three';

    const canvas = document.getElementById('bg-3d');
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(60, window.innerWidth / window.innerHeight, 0.1, 1000);
    camera.position.z = 9;

    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
    renderer.setSize(window.innerWidth, window.innerHeight);

    scene.add(new THREE.AmbientLight(0x2a1b4e, 3));
    const pointLight = new THREE.PointLight(0x9d4edd, 80, 40);
    pointLight.position.set(4, 4, 6);
    scene.add(pointLight);

    const torus = new THREE.Mesh(
      new THREE.TorusGeometry(3.5, 0.14, 16, 80),
      new THREE.MeshStandardMaterial({ color: 0x3a86ff, emissive: 0x1d3557, metalness: 0.8, roughness: 0.2 })
    );
    scene.add(torus);
    window.ringMesh = torus;
    window.etapeValidee = false;

    function animate() {
      requestAnimationFrame(animate);
      torus.rotation.x += 0.005;
      torus.rotation.y += 0.008;
      renderer.render(scene, camera);
    }
    animate();
  </script>

  <script>
    // Génère le son Morse et fait clignoter l'anneau 3D en doré
    async function jouerMorse() {
      const code = ".- -- .- -. -....- ..--- ----- ....- -....";
      const ctx = new (window.AudioContext || window.webkitAudioContext)();
      const dot = 110; // durée d'un point en ms

      const bip = (duree) => new Promise(resolve => {
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.frequency.value = 650;
        gain.gain.value = 0.15;
        osc.connect(gain);
        gain.connect(ctx.destination);

        if (window.ringMesh && !window.etapeValidee) {
          window.ringMesh.material.color.setHex(0xffd60a);
          window.ringMesh.material.emissive.setHex(0xd99b00);
        }

        osc.start();
        setTimeout(() => {
          osc.stop();
          if (window.ringMesh && !window.etapeValidee) {
            window.ringMesh.material.color.setHex(0x3a86ff);
            window.ringMesh.material.emissive.setHex(0x1d3557);
          }
          setTimeout(resolve, dot);
        }, duree);
      });

      for (const symbole of code) {
        if (symbole === '.') await bip(dot);
        else if (symbole === '-') await bip(dot * 3);
        else if (symbole === ' ') await new Promise(r => setTimeout(r, dot * 2.5));
      }
    }

    // Validation serveur vers Escape::verifier2
    document.getElementById('escape-form').addEventListener('submit', async function (e) {
      e.preventDefault();
      const fb = document.getElementById('feedback');
      const url = window.location.href.split('?')[0].replace(/\/etape2\/?$/, '') + '/verifier2';

      try {
        const response = await fetch(url, {
          method: 'POST',
          body: new FormData(this)
        });

        const data = await response.json();
        fb.textContent = data.message;

        if (data.succes) {
          fb.className = 'ok';
          window.etapeValidee = true;
          document.getElementById('victoire-panel').style.display = 'block';
          if (window.ringMesh) {
            window.ringMesh.material.color.setHex(0xffd60a);
            window.ringMesh.material.emissive.setHex(0xd99b00);
          }
        } else {
          fb.className = 'err';
        }
      } catch (err) {
        fb.textContent = "❌ Erreur de connexion au serveur.";
        fb.className = 'err';
      }
    });
  </script>
</body>
</html>