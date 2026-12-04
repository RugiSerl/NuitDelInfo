<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return view('affichage_accueil');
    }

    /**
     * Affiche le gardien du musée (énigme d'accès ou rappel de sens de visite).
     */
    public function gardien()
    {
        $retour   = (string) ($this->request->getGet('retour') ?? '');
        $depuis   = (string) ($this->request->getGet('depuis') ?? '');
        $visiteur = $this->currentVisiteur();

        $salleEnCours = null;
        if ($visiteur !== null && (int) $visiteur->vis_avancement >= 1 && (int) $visiteur->vis_avancement <= 8) {
            $salleEnCours = $this->dbModel->get_salle_by_ordre((int) $visiteur->vis_avancement);
        }

        return view('affichage_gardient', [
            'title'          => 'Le Gardien — Musée Qriosity',
            'retour'         => $retour,
            'depuis'         => $depuis,
            'visiteur'       => $visiteur,
            'salleEnCours'   => $salleEnCours,
            'gardienValide'  => (bool) $this->session->get('gardien_valide'),
            'erreur'         => $this->session->getFlashdata('gardien_erreur'),
            'message'        => $this->session->getFlashdata('gardien_message'),
        ]);
    }

    /**
     * Valide côté serveur la réponse à l'énigme du gardien (année d'ouverture : 2046).
     */
    public function verifierGardien()
    {
        $reponse = trim((string) ($this->request->getPost('reponse') ?? ''));

        if ($reponse === '2046') {
            $this->session->set('gardien_valide', true);

            if ($this->currentVisiteur() !== null) {
                return redirect()->to(site_url('hall'))
                    ->with('hall_message', 'Le gardien vous salue : bon retour dans le hall du Musée Qriosity !');
            }

            return redirect()->to(site_url('connexion'))
                ->with('auth_success', 'Bonne réponse ! Le gardien vous laisse passer. Identifiez-vous ou créez votre passe visiteur.');
        }

        return redirect()->to(site_url('gardien'))
            ->with('gardien_erreur', 'Le gardien secoue la tête : « Regardez bien l\'inscription au-dessus des portes d\'entrée (2006 – ____) ! »');
    }
}
