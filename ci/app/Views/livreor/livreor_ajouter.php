<?= session()->getFlashdata('error') ?>

<?php
echo form_open('/livreor/ajouter'); ?>
    <?= csrf_field() ?>
    <div class="d-flex flex-row justify-content-center">
        <div class="w-50">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Ajout d'un commentaire</h4>
                    <div class="form-group">
                        <label for="mat">Matricule du ticket : </label>
                        <input type="input" name="mat" class="form-control" placeholder="ex : lM9kVB">
                        <span class="danger"><?= validation_show_error('mat') ?> </span>
                        <br/>
                        
                        <label for="mdp">Mot de passe du ticket : </label>
                        <input class="form-control" type="password" name="mdp">
                        <span class="danger"><?= validation_show_error('mdp') ?> </span>
                        <br/>
                    
                        <label for="com">Commentaire : </label>
                        <textarea class="form-control" name="com" rows="5" cols="33"></textarea>
                        <span class="danger"><?= validation_show_error('com') ?> </span>
                        <br/>
                    
                        <label for="mail">Adresse mail : </label>
                        <input class="form-control" type="input" name="mail" placeholder="ex : example@mail.fr">
                        <span class="danger"><?= validation_show_error('mail') ?> </span>
                        <br/>
                    
                        <label for="nom">Nom : </label>
                        <input class="form-control" type="input" name="nom" placeholder="ex : Michel">
                        <span class="danger"><?= validation_show_error('nom') ?> </span>
                        <br/>
                    
                        <label for="prenom">Prénom : </label>
                        <input class="form-control" type="input" name="prenom" placeholder="ex : Dupont">
                        <span class="danger"><?= validation_show_error('prenom') ?> </span>
                        <br/>
                    
                        <label for="dep">Département : </label>
                        <input class="form-control" type="input" name="dep" placeholder="ex : Finistère">
                        <span class="danger"><?= validation_show_error('dep') ?> </span>
                        <br/>
                        <div class="d-flex flex-row justify-content-end">
                            <a class="btn btn-secondary m-1" href="<?= base_url() ?>index.php/livreor/afficher">Annuler</a>
                            <input class="btn btn-primary m-1" type="submit" name="submit" value="Ajouter un commentaire">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <br/>
</form>