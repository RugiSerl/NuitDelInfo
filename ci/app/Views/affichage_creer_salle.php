<?= $this->include('templates/haut') ?>

<div class="q-container" style="max-width: 660px;">
  <div class="q-card">
    <span class="q-badge">Création de Salle</span>
    <h1 class="q-title">Publier ma <span>salle</span></h1>
    <p class="q-muted" style="margin-bottom: 20px;">
      Votre salle est publiée immédiatement sur la galerie communautaire. Vous pourrez y ajouter vos objets et questions QCM juste après.
    </p>

    <?php if (! empty($erreur)): ?>
      <div class="q-alert q-alert-err"><?= esc($erreur) ?></div>
    <?php endif; ?>

    <form action="<?= site_url('salles/creer') ?>" method="post">
      <?= csrf_field() ?>

      <div class="q-field">
        <label for="nom">Nom de la salle</label>
        <input type="text" id="nom" name="nom" class="q-input" value="<?= esc($old['nom']) ?>" minlength="3" maxlength="128" placeholder="Ex : Consoles rétro & Hologrammes" required />
      </div>

      <div class="q-field">
        <label for="theme">Thème (2006 – 2046)</label>
        <input type="text" id="theme" name="theme" class="q-input" value="<?= esc($old['theme']) ?>" minlength="3" maxlength="255" placeholder="Ex : Jeu vidéo de la DS à la réalité neurale" required />
      </div>

      <div class="q-field">
        <label for="description">Description</label>
        <textarea id="description" name="description" class="q-textarea" rows="4" placeholder="Présentez brièvement votre salle aux autres visiteurs..."><?= esc($old['description']) ?></textarea>
      </div>

      <div style="display: flex; gap: 12px; flex-wrap: wrap;">
        <button type="submit" class="q-btn q-btn-gold" style="flex: 1;">Créer et publier →</button>
        <a href="<?= site_url('salles-visiteurs') ?>" class="q-btn q-btn-outline">Annuler</a>
      </div>
    </form>
  </div>
</div>

<?= $this->include('templates/bas') ?>
