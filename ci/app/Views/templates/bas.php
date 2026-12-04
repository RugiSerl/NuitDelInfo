  </div> <!-- Fin de .page-wrapper ouverte dans haut.php -->

  <style>
    .footer-qriosity {
      position: relative;
      z-index: 10;
      margin-top: auto;
      padding: 22px 6%;
      background: rgba(4, 3, 15, 0.94);
      border-top: 1px solid rgba(157, 78, 221, 0.25);
      color: var(--text-muted, #b8b5d6);
      font-size: 0.88rem;
    }

    .footer-inner {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
    }

    .footer-brand strong {
      color: #ffffff;
    }

    .footer-links {
      display: flex;
      flex-wrap: wrap;
      gap: 18px;
      list-style: none;
    }

    .footer-links a {
      color: var(--text-muted, #b8b5d6);
      text-decoration: none;
      transition: color 0.2s ease;
    }

    .footer-links a:hover {
      color: var(--gold, #ffd60a);
    }

    .footer-meta {
      font-size: 0.82rem;
      color: #8c88b0;
    }
  </style>

  <footer class="footer-qriosity">
    <div class="footer-inner">
      <div class="footer-brand">
        <strong>🏛️ Musée Qriosity</strong> <span>(2006 – 2046)</span>
        <div class="footer-meta">Musée virtuel interactif • Équipe 404 brain not found</div>
      </div>

      <ul class="footer-links">
        <li><a href="<?= site_url('/') ?>">Entrée 3D</a></li>
        <li><a href="<?= site_url('gardien') ?>">Gardien</a></li>
        <?php if (session()->has('vis_id')): ?>
          <li><a href="<?= site_url('hall') ?>">Hall d'entrée</a></li>
          <li><a href="<?= site_url('salles-visiteurs') ?>">Salles des visiteurs</a></li>
        <?php else: ?>
          <li><a href="<?= site_url('connexion') ?>">Connexion</a></li>
        <?php endif; ?>
        <li><a href="<?= site_url('escape') ?>">🔐 Cyber Escape</a></li>
      </ul>
    </div>
  </footer>

</body>
</html>
