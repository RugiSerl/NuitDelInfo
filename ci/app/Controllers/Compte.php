<?php
namespace App\Controllers;
class Compte extends MainController {

    public function getIndex() {
        return 3;
    }
    
    public function lister($data = []) {
        $data['titre'] = "Gestion des comptes / profils";
        $data['comptes'] = $this->model->get_all_compte_profils();
        $data['nb_compte'] = $this->model->get_nb_compte();
        $data['pageIndex'] = 1;
        return $this->display_admin('affichage_comptes', $data);
    }

    public function activer(int $id) {
        $this->model->enable_compte($id);
        return redirect()->to('/index.php/compte/lister');
    }

    public function desactiver(int $id) {
        $this->model->disable_compte($id);
        return redirect()->to('/index.php/compte/lister');
    }

    public function creer() {
        if ($this->request->getMethod()=="POST") {
            if (! $this->validate([
                'pseudo' => 'required|max_length[255]|min_length[2]',
                'mdp' => 'required|max_length[255]|min_length[8]'
            ],
            [ // Configuration des messages d’erreurs
                'pseudo' => [
                    'required' => 'Veuillez entrer un pseudo pour le compte !',
                    'max_length' => 'Le pseudo entré est trop long (max : 255 caractères)',
                    'min_length' => 'Le pseudo entré est trop court (min : 2 caractères)',
                ],
                'mdp' => [
                    'required' => 'Veuillez entrer un mot de passe !',
                    'max_length' => 'Le mot de passe saisi est trop long (max : 255 caractères)',
                    'min_length' => 'Le mot de passe saisi est trop court (min : 8 caractères)',
                ],
            ])) {
                // La validation du formulaire a échoué, retour au formulaire !
                return $this->display_admin('compte/compte_creer', ['titre' => 'Créer un compte', 'pageIndex' => 1]);
            }
            
            // La validation du formulaire a réussi, traitement du formulaire
            $recuperation = $this->validator->getValidated();

            // Le compte existe déjà dans la base de données.
            if ($this->model->exist_compte($recuperation['pseudo'])->nb_comptes == 1) {
                return $this->display_admin('compte/compte_creer', ['titre' => 'Créer un compte', 'pageIndex' => 1, 'erreur' => 'Un compte associé à ce login existe déjà']);
            }
            $this->model->insert_compte($recuperation['pseudo'], $recuperation['mdp']);
            return $this->lister(['message' => 'Compte créé avec succès !']);
        }
        
        // L’utilisateur veut afficher le formulaire pour créer un compte
        return $this->display_admin('compte/compte_creer', ['titre' => 'Créer un compte', 'pageIndex' => 1]);
    }

    public function connecter() {
        $session = session();
        // L’utilisateur a validé le formulaire en cliquant sur le bouton
        if ($this->request->getMethod()=="POST") {
            if (!$this->validate([
                'pseudo' => 'required',
                'mdp' => 'required'
            ])) {
                return $this->display('connexion/compte_connecter', ['titre' => 'Se connecter']);
            }

            // La validation du formulaire a réussi, traitement du formulaire
            $username = $this->request->getVar('pseudo');
            $password = $this->request->getVar('mdp');
            $resultat = $this->model->connect_compte($username, $password);
            if ($resultat == true && $resultat->pro_etat=='A') {
                $session=session();
                $session->set('user',$username);
                $session->set('user_id',$resultat->cpt_id);
                $session->set('role',$resultat->pro_role);
                $data['pageIndex'] = 0;
                if ($resultat->pro_role == 'A') {
                    return $this->display_admin('connexion/compte_accueil', $data);
                } else {
                    return $this->display_organisateur('connexion/compte_accueil', $data);
                }
            } else{
                return $this->display('connexion/compte_connecter', ['titre' => 'Se connecter', 'erreur' => 'identifiant ou mot de passe invalide']);
            }
        } else if ($session->has('user_id')) {
            $data['pageIndex'] = 0;
            if ($session->get('role') == 'A') {
                return $this->display_admin('connexion/compte_accueil', $data);
            } else {
                return $this->display_organisateur('connexion/compte_accueil', $data);
                    
            }
        }
        // L’utilisateur veut afficher le formulaire pour se connecter
        return $this->display('connexion/compte_connecter', ['titre' => 'Se connecter']);
    }

    public function deconnecter() {
        $session=session();
        $session->destroy();
        return $this->display('connexion/compte_connecter', ['titre' => 'Se connecter']);
    }
}