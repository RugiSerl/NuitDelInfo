<?= $this->include('templates/haut') ?>

<style>
  #bg-3d {
    position: fixed;
    inset: 0;
    z-index: 0;
    pointer-events: none;
  }

  .escape-container {
    position: relative;
    z-index: 10;
    max-width: 760px;
    width: 100%;
    background: rgba(12, 10, 36, 0.9);
    border: 1px solid var(--violet);
    border-radius: 20px;
    padding: 34px;
    text-align: center;
  }

  .escape-badge {
    display: inline-block;
    padding: 6px 16px;
    border-radius: 99px;
    border: 1px solid var(--blue);
    color: #a2d2ff;
    font-size: 0.85rem;
    font-weight: 700;
    margin-bottom: 16px;
  }

  .escape-container h1 { font-size: 2rem; margin-bottom: 14px; }
  .escape-container h1 span { color: var(--gold); }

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

  .seal-box {
    margin: 20px auto;
    padding: 18px;
    border-radius: 16px;
    background: #03020c;
    border: 1px solid rgba(46, 196, 182, 0.45);
    display: inline-block;
  }

  .form-row {
    display: flex;
    gap: 10px;
    justify-content: center;
    margin-top: 16px;
    flex-wrap: wrap;
  }

  .escape-input {
    flex: 1;
    min-width: 200px;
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
  }

  #victoire-panel {
    display: none;
    margin-top: 24px;
    padding: 20px;
    border-radius: 14px;
    background: rgba(255, 214, 10, 0.12);
    border: 1px solid var(--gold);
  }
</style>

<div class="escape-stage">
  <canvas id="bg-3d"></canvas>

  <main class="escape-container">
    <span class="escape-badge">Étape 4 / 4 • Le Sceau Final</span>
    <h1>La Signature <span>Vert Émeraude</span></h1>

    <div class="riddle-box">
      Un dernier sceau protège le noyau des archives du Musée Qriosity.<br />
      Déchiffrez les 4 lignes d'arcs lumineux verts (de haut en bas) pour retrouver le mot-clé de 4 lettres.
    </div>

    <div class="seal-box" aria-label="Logo chiffré par des arcs verts">
      <svg viewBox="0 0 360 190" width="320" height="170">
        <!-- Ligne 1 : court (.) puis long (-) => A -->
        <text x="20" y="38" fill="#8c88b0" font-family="monospace" font-size="14">1.</text>
        <path d="M 65 34 Q 80 20 95 34" fill="none" stroke="#2ec4b6" stroke-width="6" stroke-linecap="round" />
        <path d="M 125 34 Q 185 12 245 34" fill="none" stroke="#2ec4b6" stroke-width="6" stroke-linecap="round" />

        <!-- Ligne 2 : long (-) puis long (-) => M -->
        <text x="20" y="78" fill="#8c88b0" font-family="monospace" font-size="14">2.</text>
        <path d="M 65 74 Q 125 52 185 74" fill="none" stroke="#2ec4b6" stroke-width="6" stroke-linecap="round" />
        <path d="M 210 74 Q 270 52 330 74" fill="none" stroke="#2ec4b6" stroke-width="6" stroke-linecap="round" />

        <!-- Ligne 3 : court (.) puis long (-) => A -->
        <text x="20" y="118" fill="#8c88b0" font-family="monospace" font-size="14">3.</text>
        <path d="M 65 114 Q 80 100 95 114" fill="none" stroke="#2ec4b6" stroke-width="6" stroke-linecap="round" />
        <path d="M 125 114 Q 185 92 245 114" fill="none" stroke="#2ec4b6" stroke-width="6" stroke-linecap="round" />

        <!-- Ligne 4 : long (-) puis court (.) => N -->
        <text x="20" y="158" fill="#8c88b0" font-family="monospace" font-size="14">4.</text>
        <path d="M 65 154 Q 125 132 185 154" fill="none" stroke="#2ec4b6" stroke-width="6" stroke-linecap="round" />
        <path d="M 215 154 Q 230 140 245 154" fill="none" stroke="#2ec4b6" stroke-width="6" stroke-linecap="round" />
      </svg>
    </div>

    <form id="escape-form" class="form-row">
      <?= csrf_field() ?>
      <input type="text" name="mot" class="escape-input" placeholder="Entrez la signature (4 lettres)..." autocomplete="off" required />
      <button type="submit" class="btn-valider">Briser le sceau</button>
      <button type="button" class="btn-indice" onclick="document.getElementById('indice-msg').style.display='block'">Indice</button>
    </form>

    <div id="feedback"></div>

    <div id="indice-msg">
      💡 Chaque ligne code une lettre en Morse : arc court = <code>.</code> et arc long = <code>-</code>.<br />
      <code>.-</code> = A &nbsp;|&nbsp; <code>--</code> = M &nbsp;|&nbsp; <code>-.</code> = N
    </div>

    <div id="victoire-panel">
      <h2 style="color: var(--gold); margin-bottom: 8px;">🏆 Protocole Qriosity terminé !</h2>
      <p>Toutes les failles sont refermées et les archives du Musée Qriosity sont sauvées.</p>
      <div style="display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; margin-top: 14px;">
        <a href="<?= site_url(session()->has('vis_id') ? 'hall' : '/') ?>" class="q-btn q-btn-gold">
          <?= session()->has('vis_id') ? 'Retourner au Hall d\'entrée' : 'Retourner à l\'entrée du Musée' ?>
        </a>
      </div>
    </div>
  </main>
</div>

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
  const pointLight = new THREE.PointLight(0x2ec4b6, 80, 40);
  pointLight.position.set(4, 4, 6);
  scene.add(pointLight);

  const torus = new THREE.Mesh(
    new THREE.TorusGeometry(3.5, 0.14, 16, 80),
    new THREE.MeshStandardMaterial({ color: 0x2ec4b6, emissive: 0x0b3954, metalness: 0.8, roughness: 0.2 })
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

    try {
      const response = await fetch('<?= site_url('escape/verifier4') ?>', {
        method: 'POST',
        body: new FormData(this)
      });

      const data = await response.json();
      if (data.csrf_token && data.csrf_hash) {
        const tokenInput = this.querySelector('input[name="' + data.csrf_token + '"]');
        if (tokenInput) tokenInput.value = data.csrf_hash;
      }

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
      fb.textContent = '❌ Erreur de connexion au serveur.';
      fb.className = 'err';
    }
  });
</script>

<?= $this->include('templates/bas') ?>
