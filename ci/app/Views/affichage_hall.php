<?= $this->include('templates/haut') ?>

<?php
$avancement = (int) $visiteur->vis_avancement;
$enCours    = ($avancement >= 1 && $avancement <= 8 && $salleEnCours !== null && $activeScore !== null);
?>

<div class="q-container">

  <?php if (! empty($hallMessage)): ?>
    <div class="q-alert q-alert-ok"><?= esc($hallMessage) ?></div>
  <?php endif; ?>

  <!-- Bandeau d'accueil et action principale -->
  <div class="q-card" style="margin-bottom: 24px;">
    <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px;">
      <div>
        <span class="q-badge">Hall d'entrée • Musée Qriosity</span>
        <h1 class="q-title">Bienvenue, <span><?= esc($visiteur->vis_pseudo) ?></span></h1>
        <p class="q-muted">
          Visites effectuées : <strong><?= (int) $visiteur->vis_nb_visites ?></strong>
          • Meilleur score : <strong><?= (int) $bestScore ?> pts</strong>
          <?php if ($enCours): ?>
            • Score de la visite en cours : <strong style="color: var(--gold);"><?= (int) $activeScore->scr_points ?> pts</strong>
          <?php endif; ?>
        </p>
      </div>

      <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
        <?php if ($enCours): ?>
          <a href="<?= site_url('salle/' . (int) $salleEnCours->sal_id) ?>" class="q-btn q-btn-gold">
            Reprendre : Salle <?= (int) $salleEnCours->sal_ordre ?> →
          </a>
          <form action="<?= site_url('visite/demarrer') ?>" method="post" style="display: inline;">
            <?= csrf_field() ?>
            <input type="hidden" name="recommencer" value="1" />
            <button type="submit" class="q-btn q-btn-outline" onclick="return confirm('Recommencer une nouvelle visite depuis la Salle 1 ?');">
              Nouvelle visite
            </button>
          </form>
        <?php else: ?>
          <form action="<?= site_url('visite/demarrer') ?>" method="post" style="display: inline;">
            <?= csrf_field() ?>
            <button type="submit" class="q-btn q-btn-gold">
              <?= $avancement === 9 ? 'Recommencer une visite →' : 'Commencer la visite →' ?>
            </button>
          </form>
        <?php endif; ?>
      </div>
    </div>

    <!-- Raccourcis du Hall -->
    <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 20px; padding-top: 18px; border-top: 1px solid rgba(255,255,255,0.08);">
      <a href="<?= site_url('toilettes') ?>" class="q-btn q-btn-outline">🚻 Toilettes (bonus)</a>
      <a href="<?= site_url('salles-visiteurs') ?>" class="q-btn q-btn-blue">🧩 Salles des visiteurs</a>
      <a href="<?= site_url('salles/creer') ?>" class="q-btn q-btn-outline">✨ Créer ma salle</a>
      <a href="<?= site_url('gardien?depuis=hall') ?>" class="q-btn q-btn-outline">🛡️ Retour voir le Gardien</a>
      <a href="<?= site_url('escape') ?>" class="q-btn q-btn-outline" style="border-color: var(--gold); color: var(--gold);">🔐 Cyber Escape</a>
    </div>
  </div>

  <!-- Plan du musée (8 salles dans l'ordre) -->
  <div class="q-card" style="margin-bottom: 24px;">
    <h2 style="font-size: 1.35rem; margin-bottom: 6px;">🗺️ Plan du Musée (2006 – 2046)</h2>
    <p class="q-muted" style="margin-bottom: 18px; font-size: 0.94rem;">
      La visite suit un parcours chronologique strict de la Salle 1 à la Salle 8. Seule votre salle en cours est accessible.
    </p>

    <div class="q-grid-3">
      <?php foreach ($salles as $s): ?>
        <?php
          $ordre   = (int) $s['sal_ordre'];
          $isActif = ($enCours && $ordre === $avancement);
          $isDone  = ($avancement === 9 || ($enCours && $ordre < $avancement));

          $borderColor = $isActif ? 'var(--gold)' : ($isDone ? 'var(--teal)' : 'rgba(255,255,255,0.12)');
          $bgColor     = $isActif ? 'rgba(255, 214, 10, 0.08)' : 'rgba(5, 4, 20, 0.65)';
        ?>
        <div style="border: 1px solid <?= $borderColor ?>; background: <?= $bgColor ?>; border-radius: 14px; padding: 16px; display: flex; flex-direction: column; justify-content: space-between; gap: 10px;">
          <div>
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 6px;">
              <span class="q-badge" style="<?= $isActif ? 'border-color: var(--gold); color: var(--gold);' : '' ?>">
                Salle <?= $ordre ?>
              </span>
              <?php if ($isActif): ?>
                <span style="color: var(--gold); font-size: 0.82rem; font-weight: 700;">● En cours</span>
              <?php elseif ($isDone): ?>
                <span style="color: var(--teal); font-size: 0.82rem; font-weight: 700;">✓ Visitée</span>
              <?php else: ?>
                <span style="color: #7d79a3; font-size: 0.82rem;">🔒 Verrouillée</span>
              <?php endif; ?>
            </div>
            <h3 style="font-size: 1.02rem; margin-bottom: 4px;"><?= esc($s['sal_nom']) ?></h3>
            <p class="q-muted" style="font-size: 0.85rem;"><?= esc($s['sal_theme']) ?></p>
          </div>

          <?php if ($isActif): ?>
            <a href="<?= site_url('salle/' . (int) $s['sal_id']) ?>" class="q-btn q-btn-gold" style="padding: 8px 12px; font-size: 0.88rem;">
              Entrer dans la salle →
            </a>
          <?php else: ?>
            <span class="q-btn q-btn-outline" style="padding: 8px 12px; font-size: 0.85rem; opacity: 0.45; cursor: not-allowed;">
              <?= $isDone ? 'Déjà parcourue' : 'Non débloquée' ?>
            </span>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Statistiques globales -->
  <div class="q-card" style="margin-bottom: 24px;">
    <h2 style="font-size: 1.3rem; margin-bottom: 14px;">📊 Statistiques globales du musée</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 14px;">
      <div style="background: rgba(58,134,255,0.09); border: 1px solid rgba(58,134,255,0.3); border-radius: 12px; padding: 14px; text-align: center;">
        <div style="font-size: 1.7rem; font-weight: 800; color: var(--gold);"><?= (int) $stats['nb_visiteurs'] ?></div>
        <div class="q-muted" style="font-size: 0.85rem;">Visiteurs inscrits</div>
      </div>
      <div style="background: rgba(157,78,221,0.09); border: 1px solid rgba(157,78,221,0.3); border-radius: 12px; padding: 14px; text-align: center;">
        <div style="font-size: 1.7rem; font-weight: 800; color: var(--gold);"><?= (int) $stats['nb_salles_publiees'] ?></div>
        <div class="q-muted" style="font-size: 0.85rem;">Salles publiées</div>
      </div>
      <div style="background: rgba(46,196,182,0.09); border: 1px solid rgba(46,196,182,0.3); border-radius: 12px; padding: 14px; text-align: center;">
        <div style="font-size: 1.7rem; font-weight: 800; color: var(--gold);"><?= (int) $stats['nb_questions'] ?></div>
        <div class="q-muted" style="font-size: 0.85rem;">Questions QCM</div>
      </div>
      <div style="background: rgba(255,214,10,0.08); border: 1px solid rgba(255,214,10,0.3); border-radius: 12px; padding: 14px; text-align: center;">
        <div style="font-size: 1.7rem; font-weight: 800; color: var(--gold);"><?= (int) $stats['nb_parties_terminees'] ?></div>
        <div class="q-muted" style="font-size: 0.85rem;">Visites terminées</div>
      </div>
      <div style="background: rgba(255,77,109,0.08); border: 1px solid rgba(255,77,109,0.3); border-radius: 12px; padding: 14px; text-align: center;">
        <div style="font-size: 1.7rem; font-weight: 800; color: var(--gold);"><?= (int) $stats['nb_likes'] ?></div>
        <div class="q-muted" style="font-size: 0.85rem;">Likes cumulés</div>
      </div>
    </div>
  </div>

  <!-- Classements Top Visites & Top Scores -->
  <div class="q-grid-2">
    <div class="q-card">
      <h2 style="font-size: 1.25rem; margin-bottom: 10px;">🏆 Top Scores</h2>
      <p class="q-muted" style="font-size: 0.86rem; margin-bottom: 10px;">
        Meilleur score terminé par visiteur (départage à la date la plus ancienne).
      </p>
      <?php if ($topScores === []): ?>
        <p class="q-muted">Aucune visite complète terminée pour le moment.</p>
      <?php else: ?>
        <table class="q-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Visiteur</th>
              <th>Meilleur score</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($topScores as $idx => $row): ?>
              <tr>
                <td><strong><?= $idx + 1 ?></strong></td>
                <td><?= esc($row['vis_pseudo']) ?></td>
                <td style="color: var(--gold); font-weight: 700;"><?= (int) $row['best_score'] ?> pts</td>
                <td class="q-muted"><?= esc(date('d/m/Y H:i', strtotime($row['best_date']))) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>

    <div class="q-card">
      <h2 style="font-size: 1.25rem; margin-bottom: 10px;">🧭 Top Visites</h2>
      <p class="q-muted" style="font-size: 0.86rem; margin-bottom: 10px;">
        Explorateurs les plus assidus du Musée Qriosity.
      </p>
      <?php if ($topVisites === []): ?>
        <p class="q-muted">Aucun visiteur enregistré pour le moment.</p>
      <?php else: ?>
        <table class="q-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Visiteur</th>
              <th>Visites</th>
              <th>Statut</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($topVisites as $idx => $row): ?>
              <?php
                $av = (int) $row['vis_avancement'];
                $statut = $av === 9 ? 'Terminée' : ($av >= 1 ? 'Salle ' . $av : 'Hall');
              ?>
              <tr>
                <td><strong><?= $idx + 1 ?></strong></td>
                <td><?= esc($row['vis_pseudo']) ?></td>
                <td style="color: var(--gold); font-weight: 700;"><?= (int) $row['vis_nb_visites'] ?></td>
                <td class="q-muted"><?= esc($statut) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>

</div>

<?= $this->include('templates/bas') ?>
