<?= $this->include('templates/haut') ?>

<div class="q-container" style="max-width: 540px;">
  <div class="q-card">
    <span class="q-badge">Accueil des Visiteurs</span>
    <h1 class="q-title">Se <span>connecter</span></h1>
    <p class="q-muted" style="margin-bottom: 20px;">
      Entrez vos identifiants pour accéder au hall d'entrée ou reprendre automatiquement votre visite en cours.
    </p>

    <?php if (! empty($succes)): ?>
      <div class="q-alert q-alert-ok"><?= esc($succes) ?></div>
    <?php endif; ?>

    <?php if (! empty($erreur)): ?>
      <div class="q-alert q-alert-err"><?= esc($erreur) ?></div>
    <?php endif; ?>

    <form action="<?= site_url('connexion') ?>" method="post">
      <?= csrf_field() ?>

      <div class="q-field">
        <label for="mail">Adresse e-mail</label>
        <input type="email" id="mail" name="mail" class="q-input" placeholder="visiteur@qriosity.fr" required />
      </div>

      <div class="q-field">
        <label for="mdp">Mot de passe</label>
        <input type="password" id="mdp" name="mdp" class="q-input" placeholder="••••••••" required />
      </div>

      <button type="submit" class="q-btn q-btn-gold" style="width: 100%; margin-top: 6px;">
        Entrer dans le Musée →
      </button>
    </form>

    <div style="margin-top: 22px; padding-top: 18px; border-top: 1px solid rgba(255,255,255,0.1); display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
      <a href="<?= site_url('inscription') ?>" class="q-btn q-btn-blue" style="flex: 1;">Créer un compte</a>
      <a href="<?= site_url('gardien') ?>" class="q-btn q-btn-outline">← Voir le Gardien</a>
    </div>
  </div>
</div>

<?= $this->include('templates/bas') ?>
