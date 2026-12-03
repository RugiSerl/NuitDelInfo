<h1><?php echo $titre;?></h1><br />


<?php if (isset($oeuvre)) : ?>

    <div class="d-flex flex-row justify-content-center">
        <div class="card mb-3" style="max-width: 960px;">
            <div class="row g-0">
                <div class="col-md-4">
                <img src="<?= base_url() . "oeuvres/" . $oeuvre->oxp_image ?>" class="img-fluid rounded-start" alt="Image de l'oeuvre <?= $oeuvre->oxp_intitule ?>">
                </div>
                <div class="col-md-8">
                <div class="card-body">
                    <h5 class="card-title"><?= $oeuvre->oxp_intitule ?></h5>
                    <h6 class="card-subtitle mb-2 text-body-secondary">Date de sortie : <?= $oeuvre->oxp_date ?></h6>
                    <p class="card-text">
                        <?php
                        echo $traductions[0]['tra_contenu'];
                        ?>
                    </p>
                    <p class="card-text">
                        <strong> Artistes ayant participé : </strong>
                        <ul>
                            <?php
                                foreach ($auteurs as $auteur) {
                                    echo '<li>'. $auteur['exp_prenom'] . ' ' . $auteur['exp_nom'] .'</li>';
                                }
                            ?>
                        </ul>
                    </p>
                    <a class="btn btn-secondary" href="<?= base_url() ?>index.php/oeuvre/lister">Retour à la galerie</a>

                </div>
                </div>
            </div>
        </div>
    </div>
<?php else : ?>
    <div>
        Aucune œuvre connue !
    </div>
<?php endif; ?>
