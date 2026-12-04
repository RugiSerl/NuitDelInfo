<?= $this->include('templates/haut') ?>

<div class="q-container">

  <!-- En-tête de salle -->
  <div class="q-card" style="margin-bottom: 24px;">
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-start; gap: 18px;">
      <div style="flex: 1; min-width: 260px;">
        <?php if ($isDefault): ?>
          <span class="q-badge">Salle <?= (int) $salle->sal_ordre ?> / 8 • Parcours Officiel</span>
        <?php else: ?>
          <span class="q-badge" style="border-color: var(--violet); color: #e0baff;">
            Salle Communautaire • Créée par <?= esc($salle->createur_pseudo ?? 'un visiteur') ?>
          </span>
        <?php endif; ?>

        <h1 class="q-title"><?= esc($salle->sal_nom) ?></h1>
        <p style="color: #a2d2ff; font-weight: 600; margin-bottom: 8px;"><?= esc($salle->sal_theme) ?></p>
        <?php if (! empty($salle->sal_description)): ?>
          <p class="q-muted"><?= esc($salle->sal_description) ?></p>
        <?php endif; ?>
      </div>

      <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 10px;">
        <?php if ($isDefault && $activeScore !== null): ?>
          <div style="padding: 10px 18px; border-radius: 12px; background: rgba(255, 214, 10, 0.12); border: 1px solid var(--gold); text-align: right;">
            <div style="font-size: 0.78rem; color: #ffe98a; text-transform: uppercase;">Score courant</div>
            <div style="font-size: 1.5rem; font-weight: 800; color: var(--gold);"><?= (int) $activeScore->scr_points ?> pts</div>
          </div>
        <?php endif; ?>

        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
          <?php if (! $isCreator): ?>
            <form action="<?= site_url('salle/' . (int) $salle->sal_id . '/like') ?>" method="post">
              <?= csrf_field() ?>
              <button type="submit" class="q-btn <?= $hasLiked ? 'q-btn-danger' : 'q-btn-outline' ?>" style="padding: 8px 16px;">
                <?= $hasLiked ? '❤️ Aimée' : '🤍 Liker' ?> (<?= (int) $likesCount ?>)
              </button>
            </form>
          <?php else: ?>
            <span class="q-btn q-btn-outline" style="padding: 8px 16px; cursor: default;">
              ❤️ <?= (int) $likesCount ?> like(s)
            </span>
            <a href="<?= site_url('salle/' . (int) $salle->sal_id . '/gerer') ?>" class="q-btn q-btn-blue" style="padding: 8px 16px;">
              ✏️ Gérer ma salle
            </a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <?php if (! empty($salleFeedback)): ?>
    <div class="q-alert q-alert-ok"><?= esc($salleFeedback) ?></div>
  <?php endif; ?>

  <?php if (! empty($salleError)): ?>
    <div class="q-alert q-alert-err"><?= esc($salleError) ?></div>
  <?php endif; ?>

  <!-- Éléments exposés dans la salle -->
  <h2 style="font-size: 1.35rem; margin-bottom: 14px;">🖼️ Archives & Objets exposés</h2>

  <?php if ($elements === []): ?>
    <div class="q-card" style="margin-bottom: 24px;">
      <p class="q-muted">Aucun objet exposé dans cette salle pour le moment.</p>
    </div>
  <?php else: ?>
    <div class="q-grid-3" style="margin-bottom: 28px;">
      <?php foreach ($elements as $el): ?>
        <article class="q-card" style="display: flex; flex-direction: column; justify-content: space-between; gap: 14px; padding: 18px;">
          <div>
            <div style="border-radius: 12px; overflow: hidden; background: #04030f; border: 1px solid rgba(58,134,255,0.25); margin-bottom: 14px; aspect-ratio: 16 / 10; display: flex; align-items: center; justify-content: center;">
              <img
                src="<?= base_url($el['ele_image']) ?>"
                alt="<?= esc($el['ele_titre']) ?>"
                style="width: 100%; height: 100%; object-fit: cover;"
              />
            </div>
            <h3 style="font-size: 1.1rem; margin-bottom: 6px; color: #ffffff;"><?= esc($el['ele_titre']) ?></h3>
            <p class="q-muted" style="font-size: 0.92rem;"><?= esc($el['ele_description']) ?></p>
          </div>

          <?php if ($isDefault): ?>
            <form action="<?= site_url('salle/' . (int) $salle->sal_id . '/bonus') ?>" method="post">
              <?= csrf_field() ?>
              <input type="hidden" name="ele_id" value="<?= (int) $el['ele_id'] ?>" />
              <button type="submit" class="q-btn q-btn-outline" style="width: 100%; padding: 9px 14px; font-size: 0.88rem;">
                🔎 Examiner la pièce
              </button>
            </form>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <!-- Questions QCM -->
  <h2 style="font-size: 1.35rem; margin-bottom: 14px;">❓ Défis QCM de la salle</h2>

  <?php if ($questions === []): ?>
    <div class="q-card" style="margin-bottom: 24px;">
      <p class="q-muted">Aucune question QCM dans cette salle pour le moment.</p>
    </div>
  <?php else: ?>
    <div style="display: flex; flex-direction: column; gap: 18px; margin-bottom: 28px;">
      <?php foreach ($questions as $index => $q): ?>
        <?php
          $qid     = (int) $q['qst_id'];
          $rep     = $q['reponse_visite'];
          $vNotice = $visitorQstNotice[$qid] ?? null;
        ?>
        <div class="q-card">
          <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 10px;">
            <span class="q-badge">Question <?= $index + 1 ?></span>
            <?php if ($isDefault): ?>
              <span class="q-muted" style="font-size: 0.85rem;">+<?= (int) $q['qst_points'] ?> points si exacte</span>
            <?php else: ?>
              <span class="q-muted" style="font-size: 0.85rem;">Mode libre (sans classement)</span>
            <?php endif; ?>
          </div>

          <p style="font-size: 1.08rem; font-weight: 700; margin-bottom: 14px;"><?= esc($q['qst_texte']) ?></p>

          <?php if ($vNotice !== null): ?>
            <div class="q-alert <?= $vNotice['ok'] ? 'q-alert-ok' : 'q-alert-err' ?>">
              <?= esc($vNotice['msg']) ?>
            </div>
          <?php endif; ?>

          <?php if ($isDefault && $rep !== null): ?>
            <div class="q-alert <?= $rep['rep_points'] > 0 ? 'q-alert-ok' : 'q-alert-err' ?>" style="margin-bottom: 0;">
              <?php if ($rep['rep_points'] > 0): ?>
                ✅ Réponse validée lors de cette visite (+<?= (int) $rep['rep_points'] ?> points).
              <?php else: ?>
                ❌ Réponse enregistrée lors de cette visite (0 point).
              <?php endif; ?>
            </div>
          <?php else: ?>
            <form action="<?= site_url('salle/' . (int) $salle->sal_id . '/repondre') ?>" method="post">
              <?= csrf_field() ?>
              <input type="hidden" name="qst_id" value="<?= $qid ?>" />

              <div style="display: grid; gap: 10px; margin-bottom: 16px;">
                <?php foreach ($q['choix'] as $c): ?>
                  <label style="display: flex; align-items: center; gap: 10px; padding: 11px 14px; border-radius: 10px; border: 1px solid rgba(157, 78, 221, 0.35); background: rgba(4, 3, 15, 0.7); cursor: pointer;">
                    <input type="radio" name="choix" value="<?= (int) $c['cho_index'] ?>" required />
                    <span><?= esc($c['cho_texte']) ?></span>
                  </label>
                <?php endforeach; ?>
              </div>

              <button type="submit" class="q-btn q-btn-blue">Valider ma réponse</button>
            </form>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <!-- Navigation bas de salle -->
  <div class="q-card" style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 14px;">
    <?php if ($isDefault): ?>
      <a href="<?= site_url('gardien?retour=salle') ?>" class="q-btn q-btn-outline">
        ← Retour
      </a>

      <form action="<?= site_url('salle/' . (int) $salle->sal_id . '/suivante') ?>" method="post">
        <?= csrf_field() ?>
        <?php if ((int) $salle->sal_ordre < 8 && $nextSalle !== null): ?>
          <button type="submit" class="q-btn q-btn-gold">
            Salle suivante : Salle <?= (int) $nextSalle->sal_ordre ?> →
          </button>
        <?php else: ?>
          <button type="submit" class="q-btn q-btn-gold">
            Terminer la visite & retourner au Hall 🏆
          </button>
        <?php endif; ?>
      </form>
    <?php else: ?>
      <a href="<?= site_url('salles-visiteurs') ?>" class="q-btn q-btn-outline">
        ← Salles des visiteurs
      </a>
      <a href="<?= site_url('hall') ?>" class="q-btn q-btn-gold">
        Retourner au Hall d'entrée
      </a>
    <?php endif; ?>
  </div>

</div>

<?= $this->include('templates/bas') ?>
