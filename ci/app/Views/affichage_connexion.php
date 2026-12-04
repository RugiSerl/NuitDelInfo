<?= $this->include('templates/haut') ?>

<style>
  html, body {
    margin: 0;
    padding: 0;
    width: 100%;
    min-height: 100vh;
    background-color: #04030f;
  }

  .connexion-page {
    min-height: calc(100vh - 64px);
    box-sizing: border-box;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 36px 18px;
    background: radial-gradient(circle at top, rgba(157, 78, 221, 0.16), rgba(4, 3, 15, 0.96) 70%), #04030f;
  }

  .connexion-box {
    width: 100%;
    max-width: 480px;
    background: rgba(12, 10, 36, 0.94);
    border: 1px solid #9d4edd;
    border-radius: 20px;
    padding: 36px 28px;
    text-align: center;
    color: #f4f3ff;
    box-shadow: 0 0 40px rgba(157, 78, 221, 0.22);
  }

  .connexion-tag {
    display: inline-block;
    padding: 6px 16px;
    border-radius: 999px;
    border: 1px solid #3a86ff;
    background: rgba(58, 134, 255, 0.14);
    color: #a2d2ff;
    font-size: 0.85rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    margin-bottom: 14px;
  }

  .connexion-titre {
    font-size: clamp(1.6rem, 3.5vw, 2.1rem);
    font-weight: 800;
    margin: 0 0 10px;
  }

  .connexion-titre span {
    color: #ffd60a;
  }

  .connexion-texte {
    color: #c8c5e6;
    font-size: 0.95rem;
    line-height: 1.5;
    margin: 0 auto 22px;
  }

  .alert-erreur {
    margin: 0 auto 18px;
    padding: 12px 16px;
    border-radius: 12px;
    background: rgba(255, 42, 85, 0.16);
    border: 1px solid #ff2a55;
    color: #ff9ebb;
    font-weight: 600;
    font-size: 0.9rem;
    text-align: left;
  }

  .alert-erreur ul {
    margin: 0;
    padding-left: 18px;
  }

  .alert-succes {
    margin: 0 auto 18px;
    padding: 12px 16px;
    border-radius: 12px;
    background: rgba(58, 134, 255, 0.18);
    border: 1px solid #3a86ff;
    color: #a2d2ff;
    font-weight: 600;
    font-size: 0.9rem;
  }

  .connexion-form {
    text-align: left;
  }

  .connexion-label {
    display: block;
    font-weight: 600;
    margin-bottom: 6px;
    color: #e2e0f5;
    font-size: 0.95rem;
  }

  .connexion-input {
    width: 100%;
    padding: 13px 15px;
    border-radius: 12px;
    border: 1px solid #9d4edd;
    background: #04030f;
    color: #ffffff;
    font-size: 1rem;
    box-sizing: border-box;
    margin-bottom: 16px;
  }

  .connexion-input:focus {
    outline: none;
    border-color: #ffd60a;
    box-shadow: 0 0 0 3px rgba(255, 214, 10, 0.2);
  }

  .btn-submit {
    width: 100%;
    padding: 13px 20px;
    border-radius: 12px;
    font-weight: 800;
    font-size: 1rem;
    cursor: pointer;
    border: none;
    background: #ffd60a;
    color: #04030f;
    margin-top: 6px;
    transition: transform 0.15s ease;
  }

  .btn-submit:hover {
    transform: translateY(-1px);
  }

  .connexion-links {
    margin-top: 22px;
    padding-top: 18px;
    border-top: 1px solid rgba(157, 78, 221, 0.3);
    display: flex;
    flex-direction: column;
    gap: 10px;
    font-size: 0.9rem;
  }

  .connexion-links a {
    color: #a2d2ff;
    text-decoration: none;
    transition: color 0.15s ease;
  }

  .connexion-links a:hover {
    color: #ffd60a;
  }
</style>

<div class="connexion-page">
  <div class="connexion-box">
    <span class="connexion-tag">Accès Visiteur • Musée Qriosity</span>
    <h1 class="connexion-titre">Se <span>connecter</span></h1>
    <p class="connexion-texte">Entrez vos identifiants pour reprendre votre exploration des archives.</p>

    <!-- Message de succès après inscription (via ->with('success', ...)) -->
    <?php if (session()->getFlashdata('success')) : ?>
      <div class="alert-succes">
        <?= esc(session()->getFlashdata('success')) ?>
      </div>
    <?php endif; ?>

    <!-- Erreur d'authentification (mauvais mail ou mot de passe) -->
    <?php if (isset($erreur)) : ?>
      <div class="alert-erreur">
        <?= esc($erreur) ?>
      </div>
    <?php endif; ?>

    <!-- Erreurs de validation du formulaire -->
    <?php if (isset($validation)) : ?>
      <div class="alert-erreur">
        <?= $validation->listErrors() ?>
      </div>
    <?php endif; ?>

    <form action="<?= site_url('visiteur/connecter') ?>" method="post" class="connexion-form">
      <?= csrf_field() ?>

      <label for="email" class="connexion-label">Adresse email</label>
      <input 
        type="email" 
        name="email" 
        id="email" 
        class="connexion-input" 
        value="<?= set_value('email') ?>" 
        placeholder="voyageur@exemple.fr"
        required
      >

      <label for="password" class="connexion-label">Mot de passe</label>
      <input 
        type="password" 
        name="password" 
        id="password" 
        class="connexion-input" 
        placeholder="••••••••"
        required
      >

      <button type="submit" class="btn-submit">Entrer dans le Musée ➔</button>
    </form>

    <div class="connexion-links">
      <a href="<?= site_url('visiteur/creer') ?>">Pas encore de compte ? S'inscrire</a>
      <a href="<?= site_url('/') ?>">← Retour à l'accueil</a>
    </div>
  </div>
</div>

<?= $this->include('templates/bas') ?>