<?= $this->include('templates/haut') ?>

<h2>Créer un compte</h2>

<?php if (isset($validation)) : ?>
    <div style="color: red;">
        <?= $validation->listErrors() ?>
    </div>
<?php endif; ?>

<form action="<?= base_url('visiteur/creer') ?>" method="post">
    <?= csrf_field() ?>

    <div>
        <label for="email">Email :</label><br>
        <input type="email" name="email" id="email" value="<?= set_value('email') ?>" required>
    </div>
    <br>

    <div>
        <label for="password">Mot de passe :</label><br>
        <input type="password" name="password" id="password" required>
    </div>
    <br>

    <div>
        <label for="confirm_password">Confirmer le mot de passe :</label><br>
        <input type="password" name="confirm_password" id="confirm_password" required>
    </div>
    <br>

    <button type="submit">S'inscrire</button>
</form>

<?= $this->include('templates/bas') ?>