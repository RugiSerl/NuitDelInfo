<h1><?php echo $titre;?></h1><br />
<?php if (isset($news)) : ?>
<div class="d-flex flex-row justify-content-center p-4">
    <div class="card w-25 p-2">
    <div class="card-body">
        <h5 class="card-title"><?= $news->act_intitule ?></h5>
        <h6 class="card-subtitle mb-2 text-body-secondary"><?= $news->act_date ?> · <?= $news->cpt_mail ?> </h6>
        <p class="card-text"><?= $news->act_description ?></p>
        <a class="btn btn-secondary" href="<?= base_url() ?>">Accueil</a>
    </div>
    </div>
</div>
<?php else : ?>
    Il n'y a pas d'actualité associée à cet ID
<?php endif?>