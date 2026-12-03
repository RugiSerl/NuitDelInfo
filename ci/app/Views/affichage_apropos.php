<h1><?php echo $titre;?></h1><br />
<?php
if (isset($pres)) {
    echo $pres->pre_intitule;
    echo $pres->pre_description;
} else {
    echo "erreur";
}
?>