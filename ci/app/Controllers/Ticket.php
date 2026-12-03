<?php

namespace App\Controllers;

class Ticket extends MainController {
    
    public function getIndex() : int {
        return 1;
    }

    public function lister() {
        $data['titre'] = "Gestion des tickets";
        $data['tickets'] = $this->model->get_all_tickets();
        $data['stats'] = $this->model->get_ticket_stats();
        return $this->display_organisateur('affichage_tickets', $data);
    }

    public static function genererChaineAleatoire($longueur = 10) {
        $caracteres = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $chaine = '';
        $max = strlen($caracteres) - 1;
        for ($i = 0; $i < $longueur; $i++) {
            $chaine .= $caracteres[random_int(0, $max)];
        }
        return $chaine;
    }

    public function generer() {
        $session=session();
        if ($session->has('user_id')) {
            $id = $session->get('user_id');
            if ($this->request->getMethod()=="POST") {
                if (!$this->validate(['nbtickets' => 'required'])) {
                    return $this->display_organisateur('ticket/generer_ticket', ["titre" => "Générer des tickets"]);
                }
                $recuperation = $this->validator->getValidated();
                $nbtickets=$recuperation['nbtickets'];
                if ($nbtickets > 10) {
                    $nbtickets = 10;
                }
                for ($i=0; $i < $nbtickets; $i++) { 
                    $matricule = $this->genererChaineAleatoire(6);
                    $mdp = $this->genererChaineAleatoire(15);
                    $this->model->add_ticket($id, $matricule, $mdp);
                }
                return redirect()->to('index.php/ticket/lister');
            }
            return $this->display_organisateur('ticket/generer_ticket', ["titre" => "Générer des tickets"]);
        } else {
            return $this->display('connexion/compte_connecter', []);
        }  
    }

    public function supprimer($tic_id) {
        $session = session();
        if ($session->has('role') && $session->get('role') == 'O') {
            $this->model->remove_ticket($tic_id);
            return redirect()->to('index.php/ticket/lister');
        } else {
            return $this->display('connexion/compte_connecter', []);
        }
    }
}


?>