<h2><?php echo $titre; ?></h2>

<div class="d-flex flex-row justify-content-between">
    <div>
        Nombre total de tickets : <?= $stats->nb_tickets ?> <br/>
        Nombre de commentaires : <?= $stats->nb_com ?> <br/>
        Nombre de visiteurs uniques : <?= $stats->nb_vis ?> <br/>
    </div>
    <div>
        <a href="<?= base_url() ?>index.php/ticket/generer" class="btn btn-primary p-3" style="height: auto">
            <i class="bi bi-plus-circle-fill" aria-hidden="true"></i>
            Générer des tickets
        </a>
    </div>
</div>
<?php if (isset($tickets) && count($tickets) > 0) : ?>
    <table class="table table-bordered">
    <thead class="table-light"> <th> Matricule </th> <th> Mot de passe </th> <th> Date de création </th> <th> Données visiteur </th> <th> Commentaire </th> <th> Date de publication </th> <th> État </th> <th> Actions </th> </thead>
    <?php
    foreach ($tickets as $ticket) {
        echo "<tr>";
        echo "<td>" . $ticket['tic_matricule'] . "</td>";
        echo "<td>" . $ticket['tic_mdp'] . "</td>";
        echo "<td>" . $ticket['tic_date'] . "</td>";
        if (isset($ticket['vis_mail'])) {
            echo "<td>" . $ticket['vis_mail'] . "<br/>" . $ticket['vis_prenom'] . " " . $ticket['vis_nom'] . " (" . $ticket['vis_departement'] . ")" . "</td>";
        } else {
            echo "<td>—</td>";
        }
        if (isset($ticket['com_etat'])) {
            echo "<td>" . $ticket['com_contenu'] . "</td>";
            echo "<td>" . $ticket['com_date'] . "</td>";
            if ($ticket['com_etat'] == 'A') {
                echo "<td>Activé</td>";
                echo '<td><a class="btn btn-success m-1 text-dark"><i class="bi bi-toggle-on"></i></a>';

            } else {
                echo "<td>Désactivé</td>";
                echo '<td><a class="btn btn-warning m-1 text-dark"/><i class="bi bi-toggle-off"></i></a>';
            }
            
        } else {
            echo "<td>—</td><td>—</td><td>—</td><td>";
        }
        echo '<a class="btn btn-danger m-1 text-dark" href="'. base_url() .'index.php/ticket/supprimer/'. $ticket["tic_id"] .'"/><i class="bi bi-trash"></i></a>';
        
        echo "</td>";

        echo "</tr>";
    }
    ?>
    </table>
<?php else : ?>
    <div>
        Il n'y a aucun ticket pour le moment.
    </div>
<?php endif; ?>