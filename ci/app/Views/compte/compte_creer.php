<h2><?php echo $titre; ?></h2>

<?= session()->getFlashdata('error') ?>

<?php
echo form_open('/compte/creer'); ?>
    <?= csrf_field() ?>
    <div class="d-flex flex-row justify-content-center">
        <div class="w-25">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Création d'un compte</h4>
                    <div class="form-group">
                        <label for="pseudo">Adresse mail : </label>
                        <input type="input" name="pseudo" class="form-control" placeholder="ex : julie@mail.fr">
                        <span class="danger"><?= validation_show_error('pseudo') ?> </span>
                        <br/>
                        
                        <label for="mdp">Mot de passe : </label>
                        <input class="form-control" type="password" name="mdp">
                        <span class="danger"><?= validation_show_error('mdp') ?> </span>

                        <?php
                        if (isset($erreur)) {
                            echo '<span class="danger">' . $erreur . '</span>';
                        }
                        ?>
                        <br/>

                        <div class="d-flex flex-row justify-content-end">
                            <a class="btn btn-secondary m-1" href="<?= base_url() ?>index.php/compte/lister">Annuler</a>
                            <input class="btn btn-primary m-1" type="submit" name="submit" value="Valider">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <br/>
</form>