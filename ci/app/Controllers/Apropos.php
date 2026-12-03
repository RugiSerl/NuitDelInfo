<?php
namespace App\Controllers;
use App\Models\Db_model;
class Apropos extends MainController {

    public function getIndex(): int {
        return 1;
    }


    public function afficher() {
        $data['titre'] = 'À propos';
        return $this->display('affichage_apropos', $data);
    }
}