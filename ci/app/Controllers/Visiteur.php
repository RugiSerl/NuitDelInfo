<?php
namespace App\Controllers;
use App\Models\Db_model;
use CodeIgniter\Exceptions\PageNotFoundException;
class Visiteur   extends MainController {



	public function afficher()
    {
        // Ouvre (ou récupère) automatiquement la session
        $session = session();

        // Exemple : initialiser une donnée de session si c'est la première visite
        if (! $session->has('visiteur_id')) {
            $session->set('visiteur_id', uniqid('visiteur_'));
            $session->set('salles_visitees', []);
        }

        // Exemple : récupérer les salles ou enregistrer la salle actuelle
        $data['salle'] = $this->model->get_salle(1);

        return $this->display('affichage_salle', $data);
    }
}
?>