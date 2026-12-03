<div class="row justify-content-center">
    <div>
        
        <div class="d-flex flex-row justify-content-center p-4">
            <div>
                Erreur lors de l'ajout du ticket :
                <br/>
                <span class="text-danger">
                    <?php
                        if ($code_erreur == -1) {
                            echo "Le délai de 3h pour publier le commentaire est échu";
                        } else if ($code_erreur == -2) {
                            echo "Un commentaire a déjà été publié avec ce ticket";
                        } else if ($code_erreur == -3) {
                            echo "Le couple mot de passe/matricule est incorrect";
                        } else {
                            echo "Erreur inconnue";
                        }
                    ?>
                </span>
                <div class="d-flex flex-row justify-content-end">
                    <a class="btn btn-secondary m-1" href="<?= base_url() ?>index.php/livreor/ajouter">Retour au formulaire</a>
                </div>
            </div>
        </div>
    </div>
</div>