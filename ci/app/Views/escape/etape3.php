<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Énigme 3 : Analyse Forensics — Musée Qriosity</title>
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
      max-width: 780px;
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

    .log-terminal {
      background: #02010a;
      border: 1px solid var(--blue);
      border-radius: 12px;
      padding: 16px;
      margin: 18px 0;
      text-align: left;
      font-family: 'Courier New', monospace;
      font-size: 0.86rem;
      line-height: 1.7;
      color: #cbd5e1;
      overflow-x: auto;
      white-space: pre;
    }

    .form-row {
      display: flex;
      gap: 10px;
      justify-content: center;
      margin-top: 16px;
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
    <span class="badge">Étape 3 / 3 • Digital Forensics</span>
    <h1>L'Intrusion dans le <span>Coffre</span></h1>

    <div class="riddle-box">
      Le journal d'accès du serveur a enregistré l'attaque contre le coffre-fort du Musée.<br>
      Identifiez <strong>l'adresse IP</strong> qui a réussi à contourner l'authentification (<code>BYPASS_AUTH</code>).
    </div>

    <div class="log-terminal">[23:40:12] 192.168.1.14   GET  /expositions/2026     200 OK
[23:41:01] 10.0.42.99     POST /admin/login          401 UNAUTHORIZED
[23:41:02] 10.0.42.99     POST /admin/login          401 UNAUTHORIZED
[23:41:03] 10.0.42.99     POST /admin/login          401 UNAUTHORIZED
[23:41:04] 10.0.42.99     POST /admin/login          200 OK
[23:41:05] 10.0.42.99     GET  /vault/export-keys    200 OK
[23:41:50] 192.168.1.22   GET  /archives/energie     200 OK</div>

    <form id="escape-form" class="form-row">
      <?= csrf_field() ?>
      <input type="text" name="mot" placeholder="Ex: 192.168.0.1" autocomplete="off" required />
      <button type="submit" class="btn-valider">Bannir l'IP</button>
      <button type="button" class="btn-indice" onclick="document.getElementById('indice-msg').style.display='block'">Indice</button>
    </form>

    <div id="feedback"></div>

    <div id="indice-msg">
      💡 Indice : Les requêtes <code>GET</code> sont de simples visiteurs, et le code <code>401</code> est une tentative bloquée. Cherchez la ligne <code>POST /vault/override</code> avec le statut <code>200 BYPASS_AUTH</code> et recopiez son adresse IP.
    </div>

    <div id="victoire-panel">
  <h2 style="color: var(--gold); margin-bottom: 8px;">🔓 Intrusion neutralisée !</h2>
  <p>Troisième verrou levé. Accédez maintenant au sceau final du fondateur.</p>
  <a href="#" onclick="window.location.href = window.location.href.split('?')[0].replace(/\/etape3\/?$/, '') + '/etape4'; return false;" class="btn-retour" style="background: var(--gold); color: #04030f;">
    Passer à l'Énigme 4 (Sceau Final) →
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
      const url = window.location.href.split('?')[0].replace(/\/etape3\/?$/, '') + '/verifier3';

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