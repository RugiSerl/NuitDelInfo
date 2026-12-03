<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Énigme Camouflage — Musée Qriosity</title>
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

    ::selection {
      background: var(--gold);
      color: #04030f;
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
      max-width: 700px;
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

    h1 { font-size: 2.1rem; margin-bottom: 16px; }
    h1 span { color: var(--gold); }

    .riddle-box {
      background: rgba(58, 134, 255, 0.08);
      border-left: 4px solid var(--gold);
      padding: 18px;
      border-radius: 10px;
      margin: 20px 0;
      line-height: 1.65;
      color: #e2e0f5;
      font-style: italic;
    }

    .mot-cache-body {
      position: relative;
      z-index: 10;
      color: var(--bg-exact);
      background-color: var(--bg-exact);
      font-family: monospace;
      font-size: 1.2rem;
      font-weight: 900;
      letter-spacing: 3px;
      margin-top: 24px;
      user-select: text;
    }

    .form-row {
      display: flex;
      gap: 10px;
      justify-content: center;
      margin-top: 20px;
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

    #indice-msg { display: none; margin-top: 12px; font-size: 0.92rem; color: #a2d2ff; }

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
    <span class="badge">Cyber Escape • AMAN Technologies</span>
    <h1>L'Archive <span>Invisible</span> de 2046</h1>

    <div class="riddle-box">
      Je suis gravé sur ce mur, juste sous votre regard,<br>
      Mais l'obscurité du décor me sert de rempart.<br>
      Balayez les ténèbres pour me mettre à nu,<br>
      Ou scrutez l'envers du décor pour lire ce qui est tu.
    </div>

    <form id="escape-form" class="form-row">
      <?= csrf_field() ?>
      <input type="text" id="user-input" name="mot" placeholder="Entrez le mot caché..." autocomplete="off" required />
      <button type="submit" class="btn-valider">Déverrouiller</button>
      <button type="button" class="btn-indice" onclick="document.getElementById('indice-msg').style.display='block'">Indice</button>
    </form>

    <div id="feedback"></div>
    <div id="indice-msg">
      💡 Indice : Appuyez sur <strong>Ctrl + A</strong> pour révéler le texte caché sur le fond noir.
    </div>

   <div id="victoire-panel">
      <h2 style="color: var(--gold); margin-bottom: 8px;">🔓 Souvenir restauré !</h2>
      <p>La clé d'accès aux archives de 2046 a été validée.</p>
      <a href="<?= base_url('index.php/escape/etape2') ?>" class="btn-retour" style="background: var(--gold); color: #04030f;">
        Passer à l'Énigme 2 →
      </a>
    </div>
  </main>

  <div class="mot-cache-body">AMAN-QRIOSITY-2046</div>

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

    function animate() {
      requestAnimationFrame(animate);
      torus.rotation.x += 0.005;
      torus.rotation.y += 0.008;
      renderer.render(scene, camera);
    }
    animate();
  </script>

  <script>
    document.getElementById('escape-form').addEventListener('submit', async function (e) {
      e.preventDefault();
      const fb = document.getElementById('feedback');
      const url = window.location.href.split('?')[0].replace(/\/+$/, '') + '/verifier';

      try {
        const response = await fetch(url, {
          method: 'POST',
          body: new FormData(this)
        });

        const data = await response.json();
        fb.textContent = data.message;

        if (data.succes) {
          fb.className = 'ok';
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