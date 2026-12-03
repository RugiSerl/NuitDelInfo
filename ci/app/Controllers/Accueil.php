<?php
namespace App\Controllers;
use App\Models\Db_model;
use CodeIgniter\Exceptions\PageNotFoundException;
class Accueil extends MainController {

	public function getIndex(): int {
		return 0;
	}

	public function afficher() {
		$data['actualites'] = $this->model->get_all_actualite();
		return $this->display('affichage_accueil', $data);
	}
}
?>
