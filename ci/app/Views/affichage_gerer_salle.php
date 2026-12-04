<?= $this->include('templates/haut') ?>

<div class="q-container">

  <div class="q-card" style="margin-bottom: 24px;">
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px;">
      <div>
        <span class="q-badge">Éditeur de Salle</span>
        <h1 class="q-title"><?= esc($salle->sal_nom) ?></h1>
        <p class="q-muted"><?= esc($salle->sal_theme) ?></p>
      </div>
      <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="<?= site_url('salle/' . (int) $salle->sal_id) ?>" class="q-btn q-btn-gold">Voir la salle →</a>
        <a href="<?= site_url('salles-visiteurs') ?>" class="q-btn q-btn-outline">← Galerie visiteurs</a>
        <form action="<?= site_url('salle/' . (int) $salle->sal_id . '/supprimer') ?>" method="post" style="display: inline;">
          <?= csrf_field() ?>
          <button type="submit" class="q-btn q-btn-danger" onclick="return confirm('Supprimer définitivement cette salle et tout son contenu ?');">
            Supprimer
          </button>
        </form>
      </div>
    </div>
  </div>

  <?php if (! empty($message)): ?>
    <div class="q-alert q-alert-ok"><?= esc($message) ?></div>
  <?php endif; ?>

  <?php if (! empty($erreur)): ?>
    <div class="q-alert q-alert-err"><?= esc($erreur) ?></div>
  <?php endif; ?>

  <div class="q-grid-2">
    <!-- Ajouter un élément -->
    <div class="q-card">
      <h2 style="font-size: 1.25rem; margin-bottom: 14px;">🖼️ Ajouter un élément visuel</h2>
      <form action="<?= site_url('salle/' . (int) $salle->sal_id . '/element/ajouter') ?>" method="post">
        <?= csrf_field() ?>

        <div class="q-field">
          <label for="el-titre">Titre de l'objet</label>
          <input type="text" id="el-titre" name="titre" class="q-input" minlength="2" maxlength="128" required />
        </div>

        <div class="q-field">
          <label for="el-image">Illustration</label>
          <select id="el-image" name="image" class="q-select">
            <?php foreach ($allowedImages as $path => $label): ?>
              <option value="<?= esc($path) ?>"><?= esc($label) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="q-field">
          <label for="el-desc">Description</label>
          <textarea id="el-desc" name="description" class="q-textarea" rows="3" required></textarea>
        </div>

        <button type="submit" class="q-btn q-btn-blue" style="width: 100%;">+ Ajouter l'élément</button>
      </form>

      <?php if ($elements !== []): ?>
        <hr style="border: 0; border-top: 1px solid rgba(255,255,255,0.1); margin: 20px 0;" />
        <h3 style="font-size: 1rem; margin-bottom: 8px;">Éléments actuels (<?= count($elements) ?>)</h3>
        <ul style="padding-left: 18px; color: var(--text-muted); font-size: 0.92rem;">
          <?php foreach ($elements as $el): ?>
            <li><strong><?= esc($el['ele_titre']) ?></strong></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>

    <!-- Ajouter une question QCM -->
    <div class="q-card">
      <h2 style="font-size: 1.25rem; margin-bottom: 14px;">❓ Ajouter une question QCM</h2>
      <form action="<?= site_url('salle/' . (int) $salle->sal_id . '/question/ajouter') ?>" method="post">
        <?= csrf_field() ?>

        <div class="q-field">
          <label for="q-texte">Question</label>
          <textarea id="q-texte" name="texte" class="q-textarea" rows="2" required></textarea>
        </div>

        <?php for ($i = 1; $i <= 4; $i++): ?>
          <div class="q-field">
            <label for="q-choix-<?= $i ?>">Choix <?= $i ?></label>
            <input type="text" id="q-choix-<?= $i ?>" name="choix_<?= $i ?>" class="q-input" maxlength="255" required />
          </div>
        <?php endfor; ?>

        <div class="q-field">
          <label for="q-rep">Numéro de la bonne réponse</label>
          <select id="q-rep" name="reponse" class="q-select">
            <option value="1">Choix 1</option>
            <option value="2">Choix 2</option>
            <option value="3">Choix 3</option>
            <option value="4">Choix 4</option>
          </select>
        </div>

        <button type="submit" class="q-btn q-btn-gold" style="width: 100%;">+ Ajouter la question</button>
      </form>

      <?php if ($questions !== []): ?>
        <hr style="border: 0; border-top: 1px solid rgba(255,255,255,0.1); margin: 20px 0;" />
        <h3 style="font-size: 1rem; margin-bottom: 8px;">Questions actuelles (<?= count($questions) ?>)</h3>
        <ul style="padding-left: 18px; color: var(--text-muted); font-size: 0.92rem;">
          <?php foreach ($questions as $q): ?>
            <li><?= esc($q['qst_texte']) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
  </div>

</div>

<?= $this->include('templates/bas') ?>
