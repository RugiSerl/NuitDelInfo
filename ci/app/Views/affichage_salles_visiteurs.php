<?= $this->include('templates/haut') ?>

<div class="q-container">

  <div class="q-card" style="margin-bottom: 24px;">
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px;">
      <div>
        <span class="q-badge">Espace Communautaire</span>
        <h1 class="q-title">Salles des <span>Visiteurs</span></h1>
        <p class="q-muted">
          Explorez les salles imaginées et publiées par les autres visiteurs, ou créez votre propre exposition (jouable librement sans affecter le classement principal).
        </p>
      </div>
      <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="<?= site_url('salles/creer') ?>" class="q-btn q-btn-gold">+ Créer une salle</a>
        <a href="<?= site_url('hall') ?>" class="q-btn q-btn-outline">← Hall d'entrée</a>
      </div>
    </div>
  </div>

  <?php if (! empty($message)): ?>
    <div class="q-alert q-alert-ok"><?= esc($message) ?></div>
  <?php endif; ?>

  <?php if ($mesSalles !== []): ?>
    <div class="q-card" style="margin-bottom: 24px;">
      <h2 style="font-size: 1.25rem; margin-bottom: 14px;">🛠️ Mes salles créées</h2>
      <div class="q-grid-3">
        <?php foreach ($mesSalles as $s): ?>
          <div style="border: 1px solid rgba(58,134,255,0.4); background: rgba(5,4,20,0.7); border-radius: 14px; padding: 16px; display: flex; flex-direction: column; justify-content: space-between; gap: 12px;">
            <div>
              <h3 style="font-size: 1.05rem; margin-bottom: 4px;"><?= esc($s['sal_nom']) ?></h3>
              <p class="q-muted" style="font-size: 0.86rem; margin-bottom: 8px;"><?= esc($s['sal_theme']) ?></p>
              <p style="font-size: 0.84rem; color: #a2d2ff;">
                🖼️ <?= (int) $s['nb_elements'] ?> élément(s) • ❓ <?= (int) $s['nb_questions'] ?> QCM • ❤️ <?= (int) $s['nb_likes'] ?>
              </p>
            </div>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
              <a href="<?= site_url('salle/' . (int) $s['sal_id'] . '/gerer') ?>" class="q-btn q-btn-blue" style="flex: 1; padding: 8px 10px; font-size: 0.86rem;">Gérer</a>
              <a href="<?= site_url('salle/' . (int) $s['sal_id']) ?>" class="q-btn q-btn-outline" style="flex: 1; padding: 8px 10px; font-size: 0.86rem;">Visiter</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>

  <div class="q-card">
    <h2 style="font-size: 1.25rem; margin-bottom: 14px;">🌐 Toutes les salles publiées</h2>
    <?php if ($sallesPublic === []): ?>
      <p class="q-muted">Aucune salle de visiteur n'a encore été publiée. Soyez le premier à en créer une !</p>
    <?php else: ?>
      <div class="q-grid-3">
        <?php foreach ($sallesPublic as $s): ?>
          <div style="border: 1px solid rgba(157,78,221,0.35); background: rgba(5,4,20,0.7); border-radius: 14px; padding: 16px; display: flex; flex-direction: column; justify-content: space-between; gap: 12px;">
            <div>
              <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 6px;">
                <span class="q-badge" style="font-size: 0.72rem;">Par <?= esc($s['createur_pseudo']) ?></span>
                <span style="color: #ff9eb0; font-weight: 700; font-size: 0.88rem;">❤️ <?= (int) $s['nb_likes'] ?></span>
              </div>
              <h3 style="font-size: 1.06rem; margin-bottom: 4px;"><?= esc($s['sal_nom']) ?></h3>
              <p class="q-muted" style="font-size: 0.86rem; margin-bottom: 6px;"><?= esc($s['sal_theme']) ?></p>
              <?php if (! empty($s['sal_description'])): ?>
                <p class="q-muted" style="font-size: 0.84rem;"><?= esc($s['sal_description']) ?></p>
              <?php endif; ?>
            </div>
            <a href="<?= site_url('salle/' . (int) $s['sal_id']) ?>" class="q-btn q-btn-gold" style="padding: 9px 14px; font-size: 0.88rem;">
              Explorer (<?= (int) $s['nb_elements'] ?> objets, <?= (int) $s['nb_questions'] ?> QCM) →
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

</div>

<?= $this->include('templates/bas') ?>
