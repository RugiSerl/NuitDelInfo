<?php
$etapeActuelle = (int) ($etapeActuelle ?? 1);

$etapes = [
    1 => 'Étape 1',
    2 => 'Étape 2',
    3 => 'Étape 3',
    4 => 'Étape 4',
];
?>

<style>
  .escape-stepper-wrap {
    max-width: 820px;
    margin: 24px auto 12px;
    padding: 0 16px;
  }

  .escape-stepper-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
    font-size: 0.9rem;
    color: #c8c5e6;
  }

  .escape-stepper-current {
    color: #ffd60a;
    font-weight: 800;
  }

  .escape-stepper {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
  }

  .escape-step {
    position: relative;
    padding: 12px 10px;
    border-radius: 12px;
    text-align: center;
    font-weight: 700;
    font-size: 0.88rem;
    background: rgba(12, 10, 36, 0.85);
    border: 1px solid rgba(157, 78, 221, 0.35);
    color: #9e9bc4;
    transition: all 0.2s ease;
  }

  .escape-step .step-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    border-radius: 999px;
    margin-right: 6px;
    font-size: 0.8rem;
    font-weight: 900;
    background: rgba(58, 134, 255, 0.16);
    color: #a2d2ff;
  }

  .escape-step.is-done {
    border-color: rgba(58, 134, 255, 0.75);
    background: rgba(58, 134, 255, 0.14);
    color: #d6e8ff;
  }

  .escape-step.is-done .step-num {
    background: #3a86ff;
    color: #ffffff;
  }

  .escape-step.is-active {
    border-color: #ffd60a;
    background: rgba(255, 214, 10, 0.14);
    color: #ffd60a;
    box-shadow: 0 0 20px rgba(255, 214, 10, 0.22);
  }

  .escape-step.is-active .step-num {
    background: #ffd60a;
    color: #04030f;
  }

  @media (max-width: 600px) {
    .escape-stepper {
      grid-template-columns: repeat(2, 1fr);
    }
  }
  .escape-stepper-wrap {
    position: relative;
    z-index: 10;
    max-width: 820px;
    margin: 24px auto 12px;
    padding: 0 16px;
  }

  .escape-step {
    position: relative;
    z-index: 10;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 12px 10px;
    border-radius: 12px;
    text-align: center;
    font-weight: 700;
    font-size: 0.88rem;
    background: rgba(12, 10, 36, 0.92);
    border: 1px solid rgba(157, 78, 221, 0.35);
    color: #9e9bc4;
    transition: all 0.2s ease;
  }

  .escape-step .step-num {
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    border-radius: 999px;
    font-size: 0.8rem;
    font-weight: 900;
    background: rgba(58, 134, 255, 0.16);
    color: #a2d2ff;
  }
</style>

<div class="escape-stepper-wrap" aria-label="Progression Cyber Escape">
  <div class="escape-stepper-header">
    <span>Protocole Qriosity</span>
    <span class="escape-stepper-current">
      <?= $etapeActuelle >= 1 && $etapeActuelle <= 4 ? "Vous êtes à l'étape {$etapeActuelle} / 4" : "Aperçu des 4 étapes" ?>
    </span>
  </div>

  <div class="escape-stepper">
    <?php foreach ($etapes as $num => $libelle): ?>
      <?php
        $classeEtat = '';
        if ($etapeActuelle > 0 && $num < $etapeActuelle) {
            $classeEtat = 'is-done';
        } elseif ($num === $etapeActuelle) {
            $classeEtat = 'is-active';
        }
      ?>
      <div class="escape-step <?= $classeEtat ?>">
        <span class="step-num"><?= $num < $etapeActuelle && $etapeActuelle > 0 ? '✓' : $num ?></span>
        <span><?= esc($libelle) ?></span>
      </div>
    <?php endforeach; ?>
  </div>
</div>