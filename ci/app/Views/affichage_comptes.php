<h2><?php echo $titre; ?></h2>
<div class="d-flex flex-row justify-content-between">
    <div>
        Nombre d'utilisateurs : <?= $nb_compte->nb_compte ?>
    </div>
    <div>
        <a href="<?= base_url() ?>index.php/compte/creer" class="btn btn-primary p-3" style="height: auto">
            <i class="bi bi-plus-circle-fill" aria-hidden="true"></i>
            Créer un compte
        </a>
    </div>
</div>
<?php if (isset($message)) :?>
    <span class="text-success"><?= $message ?></span>
<?php endif ?>

<?php
if (! empty($comptes) && is_array($comptes)) {
    echo "<table class=\"table table-bordered\">";
    echo "<thead class=\"table-light\"> <th> Adresse email </th> <th> Prénom </th> <th> Nom </th> <th> Rôle </th> <th> État </th> <th> Action </th> </thead>";
    foreach ($comptes as $pseudo) {
        echo "<tr>";
        echo "<td>" . $pseudo["cpt_mail"] . "</td>";
        if ($pseudo["pro_etat"]) {
            echo "<td>" . $pseudo["pro_prenom"] . "</td>";
            echo "<td>" . $pseudo["pro_nom"] . "</td>";
            if ($pseudo["pro_role"] == 'A') {
                echo "<td>Administrateur</td>";
            } else {
                echo "<td>Organisateur</td>";
            }
            if ($pseudo["pro_etat"] == 'A') {
                echo "<td>Activé</td>";
                echo '<td><a class="btn btn-success m-1 text-dark" href="'. base_url() .'index.php/compte/desactiver/'. $pseudo["cpt_id"] .'"><i class="bi bi-toggle-on"></i></a>';
            } else {
                echo "<td>Désactivé</td>";
                echo '<td><a class="btn btn-warning m-1 text-dark" href="'. base_url() .'index.php/compte/activer/'. $pseudo["cpt_id"] .'"/><i class="bi bi-toggle-off"></i></a>';
            }
            
        } else {
            // Si il n'y a pas de profil associé.
            echo "<td>—</td><td>—</td><td>—</td><td>—</td><td>";
        }
        echo '<a class="btn btn-secondary m-1"><i class="bi bi-eye"></i></a>';
        echo '<a class="btn btn-primary m-1"><i class="bi bi-pencil-square"></i></a>';
        echo '<a class="btn btn-danger m-1"><i class="bi bi-trash"></i></a>';
        echo "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo("<h3>Aucun compte pour le moment</h3>");
}
?>