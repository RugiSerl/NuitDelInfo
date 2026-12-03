<?php
namespace App\Controllers;
use App\Models\Db_model;
use CodeIgniter\Exceptions\PageNotFoundException;
class Profil extends MainController {

	public function getIndex(): int {
		return 0;
	}

	public function afficher() {
        $session=session();
        if ($session->has('user_id')) {
            $id = $session->get('user_id');
            $data['profil']=$this->model->get_compte_profil($id);
            if ($session->get('role') == 'A') {
                return $this->display_admin('affichage_profil', $data);
            } else {
                return $this->display_organisateur('affichage_profil', $data);
            }
        } else {
            return $this->display('connexion/compte_connecter', []);
        }
    }
}
?>