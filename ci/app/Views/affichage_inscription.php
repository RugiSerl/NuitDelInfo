<?= $this->include('templates/haut') ?>

<div class="q-container" style="max-width: 560px;">
  <div class="q-card">
    <span class="q-badge">Nouveau Passe Visiteur</span>
    <h1 class="q-title">Créer un <span>compte</span></h1>
    <p class="q-muted" style="margin-bottom: 20px;">
      Le gardien note votre pseudo pour les classements officiels du hall d'entrée.
    </p>

    <?php if (! empty($erreur)): ?>
      <div class="q-alert q-alert-err"><?= esc($erreur) ?></div>
    <?php endif; ?>

    <form action="<?= site_url('inscription') ?>" method="post">
      <?= csrf_field() ?>

      <div class="q-field">
        <label for="pseudo">Pseudo (affiché dans les classements)</label>
        <input
          type="text"
          id="pseudo"
          name="pseudo"
          class="q-input"
          value="<?= esc($old['pseudo'] ?? '') ?>"
          minlength="3"
          maxlength="64"
          placeholder="Ex : ChronoVoyageur"
          required
        />
      </div>

      <div class="q-field">
        <label for="mail">Adresse e-mail</label>
        <input
          type="email"
          id="mail"
          name="mail"
          class="q-input"
          value="<?= esc($old['mail'] ?? '') ?>"
          maxlength="128"
          placeholder="visiteur@qriosity.fr"
          required
        />
      </div>

      <div class="q-field">
        <label for="mdp">Mot de passe (6 caractères minimum)</label>
        <input type="password" id="mdp" name="mdp" class="q-input" minlength="6" required />
      </div>

      <div class="q-field">
        <label for="mdp_confirm">Confirmer le mot de passe</label>
        <input type="password" id="mdp_confirm" name="mdp_confirm" class="q-input" minlength="6" required />
      </div>

      <button type="submit" class="q-btn q-btn-gold" style="width: 100%; margin-top: 6px;">
        Valider mon inscription →
      </button>
    </form>

    <div style="margin-top: 22px; padding-top: 18px; border-top: 1px solid rgba(255,255,255,0.1); display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
      <a href="<?= site_url('connexion') ?>" class="q-btn q-btn-outline" style="flex: 1;">Déjà un compte ? Connexion</a>
      <a href="<?= site_url('gardien') ?>" class="q-btn q-btn-outline">← Gardien</a>
    </div>
  </div>
</div>

<?= $this->include('templates/bas') ?>
