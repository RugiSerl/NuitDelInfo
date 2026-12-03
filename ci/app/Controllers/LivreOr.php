<?php
namespace App\Controllers;
use App\Models\Db_model;
use CodeIgniter\Exceptions\PageNotFoundException;
class LivreOr extends MainController {

	public function getIndex(): int {
		return 1;
	}

	public function afficher() {
		$data['commentaires'] = $this->model->get_all_commentaires_visiteurs();
		return $this->display('affichage_livreor', $data);
	}

	public function ajouter() {
		if ($this->request->getMethod()=="POST") {
            if (! $this->validate([
                'mat' 	=> 'required|max_length[6]|min_length[6]',
                'mdp' 	=> 'required|max_length[15]|min_length[15]',
                'com' 	=> 'required|max_length[500]',
                'mail' 	=> 'required|max_length[100]|min_length[3]',
                'nom' 	=> 'max_length[45]',
                'prenom'=> 'max_length[45]',
                'dep' 	=> 'max_length[80]',
            ],
            [ // Configuration des messages d’erreurs
                'mat' => [
                    'required' => 'Veuillez entrer le matricule de votre ticket.',
                    'min_length' => 'Le matricule fait exactement 6 caractères',
                    'max_length' => 'Le matricule fait exactement 6 caractères',
                ],
                'mdp' => [
                    'required' => 'Veuillez entrer le mot de passe de votre ticket.',
                    'max_length' => 'Le mot de passe fait exactement 15 caractères',
                    'min_length' => 'Le mot de passe fait exactement 15 caractères',
                ],
				'com' => [
                    'required' => 'Veuillez entrer votre commentaire.',
					'max_length' => 'Le commentaire ne peut pas dépasser 500 caractères',
				],
				'mail' => [
                    'required' => 'Veuillez entrer votre mail.',
                    'min_length' => 'Votre mail doit faire au moins 3 caractères',
                    'max_length' => 'Votre mail doit faire au plus 100 caractères',
                ],
				'nom' => [
					'max_length' => 'Votre nom est trop long'
				],
				'prenom' => [
					'max_length' => 'Votre prénom est trop long'
				],
				'dep' => [
					'max_length' => 'Votre nom de département est trop long'
				]
            ])) {
                // La validation du formulaire a échoué, retour au formulaire !
                return $this->display('livreor/livreor_ajouter', []);
            }
            
            // La validation du formulaire a réussi, traitement du formulaire
            $recuperation = $this->validator->getValidated();
            $code = $this->model->add_commentaire($recuperation);
            if ($code->code_erreur == 0) {
                $data['commentaires'] = $this->model->get_all_commentaires_visiteurs();
                return $this->display('affichage_livreor', $data);
            } else {
                $data['code_erreur'] = $code->code_erreur;
                return $this->display('livreor/livreor_ajouter_erreur', $data);
            }
        }

        // L’utilisateur veut afficher le formulaire pour créer un compte
        return $this->display('livreor/livreor_ajouter', []);
	}
}
?>