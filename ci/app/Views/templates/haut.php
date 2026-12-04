<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= esc($title ?? 'Musée Qriosity — Les Réussites de l’Humanité (2006 – 2046)') ?></title>
  <style>
    :root {
      --bg-exact: #04030f;
      --bg-card: #0c0a24;
      --bg-soft: rgba(18, 15, 48, 0.85);
      --blue: #3a86ff;
      --violet: #9d4edd;
      --gold: #ffd60a;
      --teal: #2ec4b6;
      --danger: #ff4d6d;
      --text-main: #f8f9fa;
      --text-muted: #b8b5d6;
      --border-soft: rgba(157, 78, 221, 0.32);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      background: radial-gradient(circle at top center, #140f36 0%, var(--bg-exact) 65%);
      color: var(--text-main);
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      line-height: 1.55;
    }

    a {
      color: inherit;
    }

    /* Barre de navigation globale */
    .navbar-qriosity {
      position: sticky;
      top: 0;
      z-index: 1000;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      padding: 14px 6%;
      background: rgba(4, 3, 15, 0.92);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(157, 78, 221, 0.28);
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
      color: #ffffff;
      font-weight: 800;
      font-size: 1.2rem;
      letter-spacing: 0.4px;
      white-space: nowrap;
    }

    .brand-tag {
      font-size: 0.72rem;
      padding: 3px 9px;
      border-radius: 6px;
      background: rgba(58, 134, 255, 0.18);
      border: 1px solid var(--blue);
      color: #a2d2ff;
      font-weight: 700;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 22px;
      list-style: none;
    }

    .nav-links a {
      color: var(--text-muted);
      text-decoration: none;
      font-size: 0.94rem;
      font-weight: 500;
      transition: color 0.2s ease;
    }

    .nav-links a:hover {
      color: var(--gold);
    }

    .nav-actions {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }

    .nav-user-pill {
      padding: 6px 13px;
      border-radius: 99px;
      background: rgba(58, 134, 255, 0.16);
      border: 1px solid rgba(58, 134, 255, 0.45);
      color: #cfe2ff;
      font-size: 0.85rem;
      font-weight: 600;
    }

    .btn-escape-nav {
      background: rgba(255, 214, 10, 0.12);
      border: 1px solid var(--gold);
      color: var(--gold);
      padding: 8px 16px;
      border-radius: 99px;
      text-decoration: none;
      font-weight: 700;
      font-size: 0.88rem;
      transition: all 0.25s ease;
      box-shadow: 0 0 15px rgba(255, 214, 10, 0.12);
    }

    .btn-escape-nav:hover {
      background: var(--gold);
      color: #04030f;
      box-shadow: 0 0 20px rgba(255, 214, 10, 0.35);
    }

    /* Conteneur principal des pages */
    .page-wrapper {
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .q-container {
      width: 100%;
      max-width: 1140px;
      margin: 0 auto;
      padding: 34px 20px 56px;
    }

    .q-card {
      background: var(--bg-soft);
      border: 1px solid var(--border-soft);
      border-radius: 18px;
      padding: 26px;
      box-shadow: 0 18px 45px rgba(0, 0, 0, 0.35);
    }

    .q-badge {
      display: inline-block;
      padding: 5px 14px;
      border-radius: 99px;
      border: 1px solid var(--blue);
      background: rgba(58, 134, 255, 0.15);
      color: #a2d2ff;
      font-size: 0.8rem;
      font-weight: 700;
      letter-spacing: 0.5px;
      text-transform: uppercase;
    }

    .q-title {
      font-size: clamp(1.7rem, 3.2vw, 2.5rem);
      font-weight: 800;
      margin: 12px 0 8px;
    }

    .q-title span {
      color: var(--gold);
    }

    .q-muted {
      color: var(--text-muted);
    }

    .q-grid-2 {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 22px;
    }

    .q-grid-3 {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    /* Boutons et formulaires */
    .q-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 11px 20px;
      border-radius: 12px;
      border: 1px solid transparent;
      font-weight: 700;
      font-size: 0.95rem;
      text-decoration: none;
      cursor: pointer;
      transition: transform 0.15s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .q-btn:hover {
      transform: translateY(-1px);
    }

    .q-btn-gold {
      background: linear-gradient(135deg, #ffd60a 0%, #ffb703 100%);
      color: #04030f;
      box-shadow: 0 6px 20px rgba(255, 214, 10, 0.25);
    }

    .q-btn-blue {
      background: var(--blue);
      color: #ffffff;
    }

    .q-btn-outline {
      background: transparent;
      border-color: rgba(255, 255, 255, 0.25);
      color: var(--text-main);
    }

    .q-btn-outline:hover {
      border-color: var(--gold);
      color: var(--gold);
    }

    .q-btn-danger {
      background: rgba(255, 77, 109, 0.18);
      border-color: var(--danger);
      color: #ff9eb0;
    }

    .q-field {
      margin-bottom: 16px;
      text-align: left;
    }

    .q-field label {
      display: block;
      font-weight: 600;
      font-size: 0.92rem;
      margin-bottom: 6px;
      color: #dcd9f8;
    }

    .q-input, .q-textarea, .q-select {
      width: 100%;
      padding: 12px 14px;
      border-radius: 11px;
      border: 1px solid rgba(157, 78, 221, 0.45);
      background: #050414;
      color: #ffffff;
      font-size: 0.98rem;
      font-family: inherit;
    }

    .q-input:focus, .q-textarea:focus, .q-select:focus {
      outline: none;
      border-color: var(--gold);
      box-shadow: 0 0 0 3px rgba(255, 214, 10, 0.15);
    }

    .q-alert {
      padding: 14px 18px;
      border-radius: 12px;
      margin-bottom: 18px;
      font-weight: 600;
    }

    .q-alert-ok {
      background: rgba(46, 196, 182, 0.15);
      border: 1px solid var(--teal);
      color: #a9f5ee;
    }

    .q-alert-gold {
      background: rgba(255, 214, 10, 0.12);
      border: 1px solid var(--gold);
      color: #ffe98a;
    }

    .q-alert-err {
      background: rgba(255, 77, 109, 0.14);
      border: 1px solid var(--danger);
      color: #ffb3c1;
    }

    .q-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
      font-size: 0.94rem;
    }

    .q-table th, .q-table td {
      padding: 10px 12px;
      text-align: left;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .q-table th {
      color: #a2d2ff;
      font-size: 0.82rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    /* Conteneur de centrage pour les pages du Cyber Escape */
    .escape-stage {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 32px 20px;
    }

    @media (max-width: 880px) {
      .nav-links {
        display: none;
      }
    }
  </style>
</head>
<body>

  <?php $isLoggedIn = session()->has('vis_id'); ?>

  <header class="navbar-qriosity">
    <a href="<?= site_url($isLoggedIn ? 'hall' : '/') ?>" class="brand">
      🏛️ Musée Qriosity <span class="brand-tag">2006 – 2046</span>
    </a>

    <nav aria-label="Navigation principale">
      <ul class="nav-links">
        <?php if ($isLoggedIn): ?>
          <li><a href="<?= site_url('hall') ?>">Hall d'entrée</a></li>
          <li><a href="<?= site_url('salles-visiteurs') ?>">Salles des visiteurs</a></li>
          <li><a href="<?= site_url('toilettes') ?>">Toilettes</a></li>
          <li><a href="<?= site_url('gardien?depuis=hall') ?>">Gardien</a></li>
        <?php else: ?>
          <li><a href="<?= site_url('/') ?>">Entrée 3D</a></li>
          <li><a href="<?= site_url('gardien') ?>">Gardien</a></li>
          <li><a href="<?= site_url('connexion') ?>">Connexion</a></li>
          <li><a href="<?= site_url('inscription') ?>">Inscription</a></li>
        <?php endif; ?>
      </ul>
    </nav>

    <div class="nav-actions">
      <?php if ($isLoggedIn): ?>
        <span class="nav-user-pill">👤 <?= esc(session()->get('vis_pseudo')) ?></span>
        <a href="<?= site_url('escape') ?>" class="btn-escape-nav">🔐 Cyber Escape</a>
        <a href="<?= site_url('deconnexion') ?>" class="q-btn q-btn-outline" style="padding: 7px 14px; font-size: 0.85rem;">Déconnexion</a>
      <?php else: ?>
        <a href="<?= site_url('escape') ?>" class="btn-escape-nav">🔐 Cyber Escape</a>
      <?php endif; ?>
    </div>
  </header>

  <div class="page-wrapper">
