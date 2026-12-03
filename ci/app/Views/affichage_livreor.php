<div class="d-flex flex-column justify-content-center align-items-center">
    <div class="w-75">
        <div class="d-flex flex-row justify-content-between" style="height: 150px">
            <h1>
                <i class="bi bi-book" aria-hidden="true"></i>
                Livre d'or
            </h1>
            <div class="d-flex flex-column">
                <a href="<?= base_url() ?>index.php/livreor/ajouter" class="btn btn-secondary p-3" style="height: auto">
                    <i class="bi bi-plus-circle-fill" aria-hidden="true"></i>
                    Ajouter un commentaire
                </a>
            </div>
        </div>

        <?php
        echo('<br>');
        if (isset($commentaires)) {
            if (count($commentaires) == 0) {
                echo "Pas de commentaires pour le moment";
            } else {
                foreach ($commentaires as $com) {
                    echo '<div style="font-family:Calligraffiti; font-size: 30px;">';
                    echo "<div>" . $com["com_contenu"] . "</div>";
                    echo '<div style="margin-left: auto; margin-right: 0; width: 30%;">' . $com["vis_mail"] . "</div>";
                    echo '<div style="margin-left: auto; margin-right: 0; width: 30%; font-size: 15px">' . $com["com_date"] . "</div>";
                    echo "</div>";
                    echo "<br/>";
                    echo "<br/>";
                }
            }
        }
        ?>

    </div>
</div>