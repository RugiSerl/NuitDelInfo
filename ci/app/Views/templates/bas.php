
  <footer id="footer" class="footer light-background">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-6 col-lg-3 mb-3 mb-md-0">
          <div class="widget">
            <h3 class="widget-heading">À propos</h3>
            <p class="mb-4">
              <?php echo "<strong>" . $pres->pre_intitule . "</strong> : " . $pres->pre_description ?>
            </p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 ps-lg-5 mb-3 mb-md-0">
          <div class="widget">
            <h3 class="widget-heading">Navigation</h3>
            <ul class="list-unstyled float-start me-5">
            <?php
            for ($i = 0; $i < count($menu); $i++) {
              echo "<li><a ";
              if ($pageIndex == $i) {
                echo ' class="active" ';
              }
              echo 'href="' . base_url() . $menu_liens[$i] . '">';
              echo $menu[$i];
              echo "</a></li>";
              if ($i % 3 == 2 && $i+1 < count($menu)) {
                echo '</ul>';
                echo '<ul class="list-unstyled float-start">';
              }
            }
            ?>
            </ul>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 pl-lg-5">
          <div class="widget">
            <h3 class="widget-heading">Actualités récentes</h3>
            <ul class="list-unstyled footer-blog-entry">
              <?php
              foreach ($acts_bas as $act) {
                echo '<li>';
                  echo '<span class="d-block date">' . $act['act_date'] . '</span>';
                  echo '<a href='. base_url() .'index.php/actualite/afficher/' . $act['act_id'] . '>' . $act['act_intitule'] . '</a>';
                echo '</li>';
              }
              ?>
            </ul>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 pl-lg-5">
          <div class="widget">
            <h3 class="widget-heading">Nous contacter</h3>
            <i class="bi bi-telephone" aria-hidden="true"></i> <?php echo  '+' . $pres->pre_telephone ?>
            <div><?php echo $pres->pre_rue . ", " . $pres->pre_ville . " (" . $pres->pre_code_postal . ")";?></div>
          </div>
        </div>
      </div>

    </div>
  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="<?php echo base_url();?>bootstrap/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?php echo base_url();?>bootstrap/assets/vendor/php-email-form/validate.js"></script>
  <script src="<?php echo base_url();?>bootstrap/assets/vendor/aos/aos.js"></script>
  <script src="<?php echo base_url();?>bootstrap/assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="<?php echo base_url();?>bootstrap/assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="<?php echo base_url();?>bootstrap/assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="<?php echo base_url();?>bootstrap/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="<?php echo base_url();?>bootstrap/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>

  <!-- Main JS File -->
  <script src="<?php echo base_url();?>bootstrap/assets/js/main.js"></script>

</body>

</html>
