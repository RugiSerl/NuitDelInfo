<?php
namespace App\Controllers;
use App\Models\Db_model;
use CodeIgniter\Exceptions\PageNotFoundException;
class Actualite extends MainController {

    public function getIndex() {
        return 2;
    }

    public function afficher(int $numero = 0) {
        if ($numero == 0) {
            return redirect()->to('/');
        } else {
            $data['titre'] = 'Actualité :';
            $data['news'] = $this->model->get_actualite($numero);
            return $this->display('affichage_actualite', $data);
        }
    }
}