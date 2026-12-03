<?php
namespace App\Controllers;
use App\Models\Db_model;
use CodeIgniter\Exceptions\PageNotFoundException;
class Oeuvre extends MainController {

    public function getIndex() {
        return 2;
    }

    public function afficher(string $code = "") {
        if ($code == "") {
            return redirect()->to('/');
        } else {
            $data['titre'] = 'Oeuvre :';
            $data['oeuvre'] = $this->model->get_oeuvre($code);
            if ($data['oeuvre']) {
                $data['traductions'] = $this->model->get_traductions($data['oeuvre']->oxp_id);
                $data['auteurs'] = $this->model->get_auteurs($data['oeuvre']->oxp_id);
            }
            return $this->display('affichage_oeuvre', $data);
        }
    }

    public function lister() {
        $data['titre'] = 'Galerie :';
        $data['oeuvres'] = $this->model->get_all_oeuvre();
        return $this->display('affichage_gallerie', $data);
    }

}