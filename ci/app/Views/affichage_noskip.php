<?= $this->include('templates/haut') ?>

<div class="q-container" style="max-width: 720px;">
  <div class="q-card" style="text-align: center;">
    <span class="q-badge">Rappel du Gardien</span>
    <h1 class="q-title">Suivez le sens de la <span>visite</span> !</h1>
    <div class="q-alert q-alert-gold" style="margin-top: 16px;">
      <?= esc($message ?? 'Il faut impérativement respecter l\'ordre chronologique des salles du Musée Qriosity (de la Salle 1 à la Salle 8).') ?>
    </div>
    <div style="margin-top: 20px;">
      <a href="<?= site_url('gardien?retour=ordre') ?>" class="q-btn q-btn-gold">Parler au Gardien →</a>
    </div>
  </div>
</div>

<?= $this->include('templates/bas') ?>
