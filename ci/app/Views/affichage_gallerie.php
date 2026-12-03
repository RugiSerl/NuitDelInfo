<h1><?php echo $titre;?></h1><br />

<div class="row gx-2 gy-2 justify-content-md-center">
    <?php
    if (isset($oeuvres)) {
        foreach ($oeuvres as $oeuvre) {
            echo '<div style="width: 20em">';
                echo '<div class="card">
                    <img src="' . base_url() . "oeuvres/" . $oeuvre["oxp_image"] . '" class="card-img-top" alt="image de l\'oeuvre : ' . $oeuvre["oxp_intitule"] . '">
                    <div class="card-body">
                        <h5 class="card-title">' . $oeuvre["oxp_intitule"] . '</h5>
                        <p class="card-text">' . $oeuvre["liste_auteurs"] . '</p>
                        <p class="card-text"><small class="text-muted">' . $oeuvre["liste_langues"] . '</small></p>
                        <a href="' . base_url() . 'index.php/oeuvre/afficher/' . $oeuvre["oxp_code"] . '" class="btn btn-secondary">Détails</a>
                    </div>
                    </div>';
            echo "</div>";
        }
    } else {
        echo("<h3>Aucune oeuvre dans la gallerie</h3>");
    }

    ?>
</div>
