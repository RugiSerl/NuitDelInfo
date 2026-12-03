<?= session()->getFlashdata('error') ?>

<?php
echo form_open('/compte/connecter'); ?>
    <?= csrf_field() ?>
    <div class="d-flex flex-row justify-content-center">
        <div class="w-25">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Connexion</h4>
                    <div class="form-group">
                        <label for="pseudo">Adresse mail : </label>
                        <input type="input" name="pseudo" class="form-control" placeholder="ex : julie@mail.fr">
                        <span class="danger"><?= validation_show_error('pseudo') ?> </span>
                        <br/>
                        
                        <label for="mdp">Mot de passe : </label>
                        <input class="form-control" type="password" name="mdp">
                        <span class="danger"><?= validation_show_error('mdp') ?> </span>

                        <span class="danger">
                        <?php
                            if (isset($erreur)) {
                                echo 'Erreur : ' . $erreur;
                            }
                        ?>
                        </span>

                        <br/>
                        <div class="d-flex flex-row justify-content-end">
                            <input class="btn btn-secondary" type="submit" name="submit" value="Connexion">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <br/>
</form>