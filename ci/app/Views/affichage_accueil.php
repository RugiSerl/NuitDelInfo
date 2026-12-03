
    

<div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-body-tertiary">
    <div class="col-md-6 p-lg-5 mx-auto my-5">
        <h1 class="display-3 fw-bold"><?php echo $pres->pre_intitule;?></h1>
        <h3 class="fw-normal text-muted mb-3"><?php echo $pres->pre_description;?></h3>
        <div class="d-flex gap-3 justify-content-center lead fw-normal"></div>
    </div>
    <div class="product-device shadow-sm d-none d-md-block"></div>
    <div class="product-device product-device-2 shadow-sm d-none d-md-block"></div> 
</div>
<div class="d-flex flex-column justify-content-center align-items-center">
    <div class="d-flex align-items-center" style="height: 150px">
        <h1>
            <i class="bi bi-clock" aria-hidden="true"></i>
            <?php
            if ($pres->jours_avant_vernissage > 0) {
                echo "Délai avant le vernissage : " . $pres->jours_avant_vernissage . " jours";
            } else {
                echo "Le vernissage est terminé. Réservez vos places dès maintenant !";
            }
            ?>
            <i class="bi bi-clock" aria-hidden="true"></i>
        </h1>
    </div>
    <div class="w-75">
        <?php
        echo('<br>');

        if (isset($actualites)) {
            if (count($actualites) == 0) {
                echo "Pas d'actualités pour le moment...";
            } else {
                echo "<table class=\"table table-bordered\">";
                echo "<thead class=\"table-light\"> <th> Intitulé </th> <th> Description </th> <th> Date de publication </th> <th> Auteur </th> <th> Consulter </th> </thead>";
                foreach ($actualites as $act) {
                    echo "<tr>";
                    echo "<td>" . $act["act_intitule"] . "</td>";
                    echo "<td>" . $act["act_description"] . "</td>";
                    echo "<td>" . $act["act_date"] . "</td>";
                    echo "<td>" . $act["cpt_mail"] . "</td>";
                    echo "<td> <a class=\"btn btn-secondary\" href=\"" . base_url() . "index.php/actualite/afficher/" . $act["act_id"] . "\">Consulter</a></td>";
                    echo "</tr>";
                }
                echo "</table>";
            }
        }
        ?>
    </div>
</div>