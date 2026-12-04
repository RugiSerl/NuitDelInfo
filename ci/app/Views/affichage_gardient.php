<?= $this->include('templates/haut') ?>

<div class="q-container" style="max-width: 780px;">
  <div class="q-card" style="text-align: center;">
    <span class="q-badge">Gardien des Archives • 2006 – 2046</span>

    <div style="margin: 22px auto 12px; font-size: 3.4rem;" aria-hidden="true">🛡️</div>

    <?php if ($retour === 'salle' || $retour === 'ordre'): ?>
      <h1 class="q-title">Halte là, <span>voyageur</span> !</h1>
      <div class="q-alert q-alert-gold" style="margin-top: 16px; text-align: left;">
        <strong>Le Gardien vous rappelle le règlement :</strong><br />
        <?= esc($message ?: 'Il faut impérativement suivre le sens officiel de la visite du Musée Qriosity ! Pas de retour en arrière ni de raccourci entre les époques.') ?>
      </div>

      <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; margin-top: 22px;">
        <?php if ($salleEnCours !== null): ?>
          <a href="<?= site_url('salle/' . (int) $salleEnCours->sal_id) ?>" class="q-btn q-btn-gold">
            Reprendre la visite : <?= esc($salleEnCours->sal_nom) ?> →
          </a>
        <?php endif; ?>
        <?php if ($visiteur !== null): ?>
          <a href="<?= site_url('hall') ?>" class="q-btn q-btn-outline">Retourner au Hall d'entrée</a>
        <?php else: ?>
          <a href="<?= site_url('connexion') ?>" class="q-btn q-btn-blue">Se connecter</a>
        <?php endif; ?>
      </div>

    <?php elseif ($depuis === 'hall' && $visiteur !== null): ?>
      <h1 class="q-title">Alors, <span><?= esc($visiteur->vis_pseudo) ?></span> ?</h1>
      <p class="q-muted" style="font-size: 1.05rem; margin: 12px 0 22px;">
        « Cette traversée entre 2006 et 2046 s'est-elle bien passée ? N'oubliez pas d'observer attentivement chaque archive et de tenter les QCM ! »
      </p>

      <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 12px;">
        <a href="<?= site_url('hall') ?>" class="q-btn q-btn-gold">Retour au Hall d'entrée</a>
        <?php if ($salleEnCours !== null): ?>
          <a href="<?= site_url('salle/' . (int) $salleEnCours->sal_id) ?>" class="q-btn q-btn-blue">
            Continuer : Salle <?= (int) $salleEnCours->sal_ordre ?> →
          </a>
        <?php endif; ?>
      </div>

    <?php else: ?>
      <h1 class="q-title">L'Énigme du <span>Gardien</span></h1>
      <p class="q-muted" style="margin-bottom: 20px;">
        Avant d'accéder aux registres du musée, prouvez que vous avez bien observé les portes d'entrée.
      </p>

      <div class="q-alert q-alert-gold" style="text-align: left; font-style: italic;">
        « Voyageur, entre le passé et le futur s'étend une période de quarante ans gravée sur le fronton du musée.
        <strong>En quelle année future le Musée Qriosity s'achève-t-il et ouvre-t-il ses portes ?</strong> »
      </div>

      <?php if (! empty($erreur)): ?>
        <div class="q-alert q-alert-err"><?= esc($erreur) ?></div>
      <?php endif; ?>

      <form action="<?= site_url('gardien/verifier') ?>" method="post" style="max-width: 440px; margin: 20px auto 0;">
        <?= csrf_field() ?>
        <div class="q-field">
          <label for="gardien-reponse">Votre réponse (année à 4 chiffres)</label>
          <input
            type="text"
            id="gardien-reponse"
            name="reponse"
            class="q-input"
            placeholder="Ex : 2042"
            autocomplete="off"
            required
          />
        </div>
        <button type="submit" class="q-btn q-btn-gold" style="width: 100%;">
          Répondre au Gardien →
        </button>
      </form>

      <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; margin-top: 24px;">
        <a href="<?= site_url('connexion') ?>" class="q-btn q-btn-outline">Déjà inscrit ? Se connecter</a>
        <a href="<?= site_url('/') ?>" class="q-btn q-btn-outline">← Revenir aux portes 3D</a>
      </div>
    <?php endif; ?>
  </div>
</div>

<?= $this->include('templates/bas') ?>
