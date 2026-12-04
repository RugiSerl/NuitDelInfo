<?php
$retour       = $retour ?? '';
$depuis       = $depuis ?? '';
$message      = $message ?? '';
$erreur       = $erreur ?? '';
$visiteur     = $visiteur ?? null;
$salleEnCours = $salleEnCours ?? null;
?>

<style>
  html, body {
    margin: 0;
    padding: 0;
    width: 100%;
    min-height: 100vh;
    background-color: #04030f;
  }

  .gardien-page {
    /* Utilisez 100vh si vous n'avez pas de navbar/footer, ou ajustez exactement à leur hauteur */
    min-height: 100vh; 
    box-sizing: border-box;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 36px 18px;
    /* Fond opaque (#04030f) sous le dégradé pour éviter que le blanc ne transparaîsse */
    background: radial-gradient(circle at top, rgba(157, 78, 221, 0.16), rgba(4, 3, 15, 0.96) 70%), #04030f;
  }

  .gardien-box {
    width: 100%;
    max-width: 760px;
    background: rgba(12, 10, 36, 0.94);
    border: 1px solid #9d4edd;
    border-radius: 20px;
    padding: 36px 28px;
    text-align: center;
    color: #f4f3ff;
    box-shadow: 0 0 40px rgba(157, 78, 221, 0.22);
  }

  .gardien-tag {
    display: inline-block;
    padding: 6px 16px;
    border-radius: 999px;
    border: 1px solid #3a86ff;
    background: rgba(58, 134, 255, 0.14);
    color: #a2d2ff;
    font-size: 0.85rem;
    font-weight: 700;
    letter-spacing: 0.5px;
  }

  .gardien-icon {
    font-size: 3.4rem;
    margin: 18px auto 10px;
    line-height: 1;
  }

  .gardien-titre {
    font-size: clamp(1.7rem, 3.5vw, 2.3rem);
    font-weight: 800;
    margin: 0 0 12px;
  }

  .gardien-titre span {
    color: #ffd60a;
  }

  .gardien-texte {
    color: #c8c5e6;
    font-size: 1rem;
    line-height: 1.6;
    margin: 0 auto 20px;
    max-width: 600px;
  }

  .gardien-rappel {
    margin: 18px auto;
    padding: 16px 18px;
    border-radius: 14px;
    background: rgba(255, 214, 10, 0.12);
    border: 1px solid #ffd60a;
    color: #ffe66d;
    text-align: left;
    line-height: 1.55;
  }

  .gardien-enigme {
    margin: 18px auto 22px;
    padding: 18px 20px;
    border-radius: 14px;
    border-left: 4px solid #ffd60a;
    background: rgba(58, 134, 255, 0.1);
    color: #eceaff;
    text-align: left;
    font-style: italic;
    line-height: 1.65;
  }

  .gardien-erreur {
    margin: 14px auto 18px;
    padding: 12px 16px;
    border-radius: 12px;
    background: rgba(255, 42, 85, 0.16);
    border: 1px solid #ff2a55;
    color: #ff9ebb;
    font-weight: 700;
    max-width: 440px;
  }

  .gardien-form {
    max-width: 440px;
    margin: 18px auto 0;
    text-align: left;
  }

  .gardien-label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: #e2e0f5;
  }

  .gardien-input {
    width: 100%;
    padding: 13px 15px;
    border-radius: 12px;
    border: 1px solid #9d4edd;
    background: #04030f;
    color: #ffffff;
    font-size: 1rem;
    box-sizing: border-box;
    margin-bottom: 14px;
  }

  .gardien-input:focus {
    outline: none;
    border-color: #ffd60a;
    box-shadow: 0 0 0 3px rgba(255, 214, 10, 0.2);
  }

  .gardien-actions {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 12px;
    margin-top: 22px;
  }

  .g-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 20px;
    border-radius: 12px;
    font-weight: 800;
    font-size: 0.95rem;
    text-decoration: none;
    cursor: pointer;
    border: none;
    transition: transform 0.15s ease, opacity 0.15s ease;
  }

  .g-btn:hover {
    transform: translateY(-1px);
  }

  .g-btn-gold {
    background: #ffd60a;
    color: #04030f;
  }

  .g-btn-blue {
    background: #3a86ff;
    color: #ffffff;
  }

  .g-btn-outline {
    background: transparent;
    color: #d8d5f5;
    border: 1px solid rgba(157, 78, 221, 0.65);
  }

  .g-btn-outline:hover {
    border-color: #ffd60a;
    color: #ffd60a;
  }
</style>

<div class="gardien-page">
  <div class="gardien-box">
    <span class="gardien-tag">Gardien des Archives • 2006 – 2046</span>

    <div class="gardien-icon" aria-hidden="true">🛡️</div>

    <?php if ($retour === 'salle' || $retour === 'ordre'): ?>
      <h1 class="gardien-titre">Halte là, <span>voyageur</span> !</h1>
      <div class="gardien-rappel">
        <strong>Le Gardien vous rappelle le règlement :</strong><br />
        <?= esc($message ?: 'Il faut impérativement suivre le sens officiel de la visite du Musée Qriosity ! Pas de retour en arrière ni de raccourci entre les époques.') ?>
      </div>

      <div class="gardien-actions">
        <?php if ($salleEnCours !== null): ?>
          <a href="<?= site_url('salle/' . (int) $salleEnCours->sal_id) ?>" class="g-btn g-btn-gold">
            Reprendre la visite : <?= esc($salleEnCours->sal_nom) ?> →
          </a>
        <?php endif; ?>
        <?php if ($visiteur !== null): ?>
          <a href="<?= site_url('hall') ?>" class="g-btn g-btn-outline">Retourner au Hall d'entrée</a>
        <?php else: ?>
          <a href="<?= site_url('connexion') ?>" class="g-btn g-btn-blue">Se connecter</a>
        <?php endif; ?>
      </div>

    <?php elseif ($depuis === 'hall' && $visiteur !== null): ?>
      <h1 class="gardien-titre">Alors, <span><?= esc($visiteur->vis_pseudo) ?></span> ?</h1>
      <p class="gardien-texte">
        « Cette traversée entre 2006 et 2046 s'est-elle bien passée ? N'oubliez pas d'observer attentivement chaque archive et de tenter les QCM ! »
      </p>

      <div class="gardien-actions">
        <a href="<?= site_url('hall') ?>" class="g-btn g-btn-gold">Retour au Hall d'entrée</a>
        <?php if ($salleEnCours !== null): ?>
          <a href="<?= site_url('salle/' . (int) $salleEnCours->sal_id) ?>" class="g-btn g-btn-blue">
            Continuer : Salle <?= (int) $salleEnCours->sal_ordre ?> →
          </a>
        <?php endif; ?>
      </div>

    <?php else: ?>
      <h1 class="gardien-titre">L'Énigme du <span>Gardien</span></h1>
      <p class="gardien-texte">
        Avant d'accéder aux registres du musée, prouvez que vous avez bien observé les portes d'entrée.
      </p>

      <div class="gardien-enigme">
        « Voyageur, entre le passé et le futur s'étend une période de quarante ans gravée sur le fronton du musée.
        <strong>En quelle année future le Musée Qriosity s'achève-t-il et ouvre-t-il ses portes ?</strong> »
      </div>

      <?php if (! empty($erreur)): ?>
        <div class="gardien-erreur"><?= esc($erreur) ?></div>
      <?php endif; ?>

      <form action="<?= site_url('gardien/verifier') ?>" method="post" class="gardien-form">
        <?= csrf_field() ?>
        <label for="gardien-reponse" class="gardien-label">Votre réponse (année à 4 chiffres)</label>
        <input
          type="text"
          id="gardien-reponse"
          name="reponse"
          class="gardien-input"
          placeholder="Ex : 1996"
          autocomplete="off"
          required
        />
        <button type="submit" class="g-btn g-btn-gold" style="width: 100%;">
          Répondre au Gardien →
        </button>
      </form>

      <div class="gardien-actions">
        <a href="<?= site_url('connexion') ?>" class="g-btn g-btn-outline">Déjà inscrit ? Se connecter</a>
        <a href="<?= site_url('/') ?>" class="g-btn g-btn-outline">← Revenir aux portes 3D</a>
      </div>
    <?php endif; ?>
  </div>
</div>