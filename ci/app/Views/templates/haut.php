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
      --blue: #3a86ff;
      --violet: #9d4edd;
      --gold: #ffd60a;
      --danger: #ff4d6d;
      --text-main: #f8f9fa;
      --text-muted: #b8b5d6;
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
      background-color: var(--bg-exact);
      color: var(--text-main);
      font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* Barre de navigation globale */
    .navbar-qriosity {
      position: sticky;
      top: 0;
      z-index: 1000;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 15px 6%;
      background: rgba(4, 3, 15, 0.9);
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
      font-size: 1.25rem;
      letter-spacing: 0.4px;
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
      gap: 26px;
      list-style: none;
    }

    .nav-links a {
      color: var(--text-muted);
      text-decoration: none;
      font-size: 0.95rem;
      font-weight: 500;
      transition: color 0.2s ease;
    }

    .nav-links a:hover {
      color: var(--gold);
    }

    .nav-actions {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .btn-escape-nav {
      background: rgba(255, 214, 10, 0.12);
      border: 1px solid var(--gold);
      color: var(--gold);
      padding: 9px 18px;
      border-radius: 99px;
      text-decoration: none;
      font-weight: 700;
      font-size: 0.9rem;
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

    /* Conteneur de centrage pour les pages du Cyber Escape */
    .escape-stage {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 32px 20px;
    }

    @media (max-width: 820px) {
      .nav-links {
        display: none;
      }
    }
  </style>
</head>
<body>

  <header class="navbar-qriosity">
    <a href="<?= base_url('/') ?>" class="brand">
      🏛️ Musée Qriosity <span class="brand-tag">2006 – 2046</span>
    </a>

    <nav aria-label="Navigation principale">
      <ul class="nav-links">
        <li><a href="<?= base_url('/') ?>">Accueil</a></li>
        <li><a href="<?= base_url('/') ?>#galerie">Salles d'exposition</a></li>
        <li><a href="<?= base_url('/') ?>#chronologie">Frise 2006–2046</a></li>
        <li><a href="<?= base_url('/') ?>#vision-2046">Archives du Futur</a></li>
      </ul>
    </nav>

    <div class="nav-actions">
      <a href="<?= base_url('index.php/escape') ?>" class="btn-escape-nav">🔐 Cyber Escape</a>
    </div>
  </header>

  <div class="page-wrapper"></div>