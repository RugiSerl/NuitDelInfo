<?php
namespace App\Controllers;

use App\Models\Db_model;

class Visiteur extends BaseController {

    public function creer() {
        helper(['form']);
        $data = [];

        if ($this->request->getMethod() === 'POST') {
            
            // 1. Définition des règles de validation adaptées à t_visiteur_vis
            $rules = [
                'email' => [
                    'rules'  => 'required|valid_email|max_length[128]|is_unique[t_visiteur_vis.vis_mail]',
                    'errors' => [
                        'required'    => 'L\'adresse email est obligatoire.',
                        'valid_email' => 'Veuillez saisir une adresse email valide.',
                        'max_length'  => 'L\'adresse email ne doit pas dépasser 128 caractères.',
                        'is_unique'   => 'Cette adresse email est déjà utilisée.'
                    ]
                ],
                'password' => [
                    'rules'  => 'required|min_length[8]',
                    'errors' => [
                        'required'   => 'Le mot de passe est obligatoire.',
                        'min_length' => 'Le mot de passe doit contenir au moins 8 caractères.'
                    ]
                ],
                'confirm_password' => [
                    'rules'  => 'required|matches[password]',
                    'errors' => [
                        'required' => 'La confirmation du mot de passe est obligatoire.',
                        'matches'  => 'Les mots de passe ne correspondent pas.'
                    ]
                ]
            ];

            // 2. Exécution de la validation
            if ($this->validate($rules)) {
                $model = new Db_model();
                
                $email = $this->request->getPost('email');
                $password = $this->request->getPost('password');

                // Insertion en base via Db_model (le SHA2 est géré dans la requête SQL)
                $model->insert_visiteur($email, $password);

                // Redirection vers la page de connexion ou d'accueil avec un message
                return redirect()->to('/visiteur/connecter')->with('success', 'Compte créé avec succès !');
            } else {
                $data['validation'] = $this->validator;
            }
        }

        return view('affichage_inscription', $data);
    }

    public function connecter() {
        helper(['form']);
        $data = [];

        // Si le visiteur est déjà connecté, on le redirige directement vers le hall
        if (session()->get('vis_id')) {
            return redirect()->to('/hall');
        }

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'email' => [
                    'rules'  => 'required|valid_email',
                    'errors' => [
                        'required'    => 'L\'adresse email est obligatoire.',
                        'valid_email' => 'Veuillez saisir une adresse email valide.'
                    ]
                ],
                'password' => [
                    'rules'  => 'required',
                    'errors' => [
                        'required' => 'Le mot de passe est obligatoire.'
                    ]
                ]
            ];

            if ($this->validate($rules)) {
                $model = new Db_model();

                $email    = $this->request->getPost('email');
                $password = $this->request->getPost('password');

                // Vérification du couple email / mot de passe (haché en SHA2-512 dans Db_model)
                $visiteur = $model->connect_visiteur($email, $password);

                if ($visiteur) {
                    // Connexion réussie : on enregistre les infos utiles en session
                    session()->set([
                        'vis_id'         => $visiteur->vis_id,
                        'vis_mail'       => $visiteur->vis_mail,
                        'vis_avancement' => $visiteur->vis_avancement,
                        'est_connecte'   => true
                    ]);

                    return redirect()->to('/hall');
                } else {
                    // Identifiants incorrects
                    $data['erreur'] = 'Adresse email ou mot de passe incorrect.';
                }
            } else {
                $data['validation'] = $this->validator;
            }
        }

        return view('affichage_connexion', $data);
    }

    // Bonus : méthode pour se déconnecter proprement
    public function deconnecter() {
        session()->destroy();
        return redirect()->to('/');
    }
}