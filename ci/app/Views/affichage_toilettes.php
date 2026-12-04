<?= $this->include('templates/haut') ?>

<div class="q-container" style="max-width: 780px;">
  <div class="q-card" style="text-align: center;">
    <span class="q-badge">Zone Bonus • Niveau -1</span>
    <h1 class="q-title">Les <span>Toilettes Quantiques</span></h1>
    <p class="q-muted" style="margin-bottom: 24px;">
      Pause technique garantie sans aucun point ni progression perdue. (Attention : les lois de la physique y sont approximatives.)
    </p>

    <div class="q-grid-2" style="text-align: left; margin-bottom: 24px;">
      <div class="q-card" style="background: rgba(58, 134, 255, 0.08);">
        <h2 style="font-size: 1.15rem; margin-bottom: 8px; color: var(--gold);">🧻 Papier Toilette Wi-Fi 9G</h2>
        <p class="q-muted">
          Connecté au cloud depuis 2038. Malheureusement, le rouleau réclame une mise à jour de 14 Go avant chaque feuille.
        </p>
      </div>
      <div class="q-card" style="background: rgba(157, 78, 221, 0.1);">
        <h2 style="font-size: 1.15rem; margin-bottom: 8px; color: var(--gold);">🧼 Lavabo Temporel</h2>
        <p class="q-muted">
          L'eau coule uniquement si vous chantez « Joyeux Anniversaire » à Clippy en binaire. Savon goût « Windows XP ».
        </p>
      </div>
    </div>

    <div class="q-alert q-alert-gold" id="blague-toilette">
      💡 Conseil du concierge : « Ne tirez jamais la chasse d'eau en même temps qu'un voyage dans le temps, sinon vous revenez en 2006 avec les chaussettes mouillées. »
    </div>

    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 14px; margin-top: 22px;">
      <button type="button" id="btn-chasse" class="q-btn q-btn-blue">
        🚽 Tirer la chasse quantique
      </button>
      <a href="<?= site_url('hall') ?>" class="q-btn q-btn-gold">
        ← Retourner au Hall d'entrée
      </a>
    </div>
  </div>
</div>

<script>
  const blagues = [
    "SPLASH ! Félicitations, vous venez de téléporter un canard en plastique dans Windows Vista.",
    "GLOUPS ! Le tuyau a répondu « 404 Water Not Found ». Réessayez en 2046.",
    "BIP BOUP ! La chasse d'eau a redémarré pour installer 42 mises à jour critiques.",
    "WOUF ! Un chien-robot vient de sortir du siphon pour vérifier votre pass sanitaire de 2020.",
    "CHUT ! Le papier toilette vous a mis un 0/10 pour votre technique de pliage."
  ];
  let idx = 0;
  document.getElementById('btn-chasse').addEventListener('click', () => {
    const box = document.getElementById('blague-toilette');
    box.textContent = blagues[idx % blagues.length];
    idx++;
  });
</script>

<?= $this->include('templates/bas') ?>
