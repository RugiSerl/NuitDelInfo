<?php

namespace App\Controllers;

class Visiteur extends BaseController
{
    /**
     * Connexion d'un visiteur existant avec reprise automatique de sa progression.
     */
    public function connexion()
    {
        $visiteurConnecte = $this->currentVisiteur();
        if ($visiteurConnecte !== null) {
            return $this->redirectAfterLogin($visiteurConnecte);
        }

        $erreur = null;

        if ($this->request->is('post')) {
            $mail = trim((string) ($this->request->getPost('mail') ?? ''));
            $mdp  = (string) ($this->request->getPost('mdp') ?? '');

            if ($mail === '' || $mdp === '') {
                $erreur = 'Veuillez renseigner votre adresse e-mail et votre mot de passe.';
            } else {
                $visiteur = $this->dbModel->connect_visiteur($mail, $mdp);

                if ($visiteur === null) {
                    $erreur = 'Identifiants invalides : adresse e-mail ou mot de passe incorrect.';
                } else {
                    $this->session->regenerate(true);
                    $this->session->set([
                        'vis_id'         => (int) $visiteur->vis_id,
                        'vis_pseudo'     => $visiteur->vis_pseudo,
                        'vis_mail'       => $visiteur->vis_mail,
                        'gardien_valide' => true,
                    ]);

                    return $this->redirectAfterLogin($visiteur);
                }
            }
        }

        return view('affichage_connexion', [
            'title'         => 'Connexion — Musée Qriosity',
            'visiteur'      => null,
            'erreur'        => $erreur,
            'succes'        => $this->session->getFlashdata('auth_success'),
            'gardienValide' => (bool) $this->session->get('gardien_valide'),
        ]);
    }

    /**
     * Création d'un compte visiteur (pseudo et mail uniques, mot de passe SHA-512).
     */
    public function inscription()
    {
        $visiteurConnecte = $this->currentVisiteur();
        if ($visiteurConnecte !== null) {
            return redirect()->to(site_url('hall'));
        }

        $erreur = null;
        $old    = ['pseudo' => '', 'mail' => ''];

        if ($this->request->is('post')) {
            $pseudo     = trim((string) ($this->request->getPost('pseudo') ?? ''));
            $mail       = trim((string) ($this->request->getPost('mail') ?? ''));
            $mdp        = (string) ($this->request->getPost('mdp') ?? '');
            $mdpConfirm = (string) ($this->request->getPost('mdp_confirm') ?? '');

            $old = ['pseudo' => $pseudo, 'mail' => $mail];

            if (mb_strlen($pseudo) < 3 || mb_strlen($pseudo) > 64) {
                $erreur = 'Le pseudo doit contenir entre 3 et 64 caractères.';
            } elseif (! filter_var($mail, FILTER_VALIDATE_EMAIL) || mb_strlen($mail) > 128) {
                $erreur = 'Veuillez saisir une adresse e-mail valide.';
            } elseif (mb_strlen($mdp) < 6) {
                $erreur = 'Le mot de passe doit contenir au moins 6 caractères.';
            } elseif ($mdp !== $mdpConfirm) {
                $erreur = 'Les deux mots de passe ne correspondent pas.';
            } else {
                $existing = $this->dbModel->exist_pseudo_or_mail($pseudo, $mail);
                if ($existing['pseudo_exists']) {
                    $erreur = 'Ce pseudo est déjà utilisé par un autre visiteur.';
                } elseif ($existing['mail_exists']) {
                    $erreur = 'Un compte existe déjà avec cette adresse e-mail.';
                } else {
                    $visId = $this->dbModel->create_visiteur($pseudo, $mail, $mdp);

                    $this->session->regenerate(true);
                    $this->session->set([
                        'vis_id'         => $visId,
                        'vis_pseudo'     => $pseudo,
                        'vis_mail'       => $mail,
                        'gardien_valide' => true,
                    ]);

                    return redirect()->to(site_url('hall'))
                        ->with('hall_message', 'Bienvenue au Musée Qriosity, ' . $pseudo . ' ! Votre passe est activé.');
                }
            }
        }

        return view('affichage_inscription', [
            'title'         => 'Créer un compte — Musée Qriosity',
            'visiteur'      => null,
            'erreur'        => $erreur,
            'old'           => $old,
            'gardienValide' => (bool) $this->session->get('gardien_valide'),
        ]);
    }

    /**
     * Déconnexion du visiteur.
     */
    public function deconnexion()
    {
        $this->session->destroy();
        return redirect()->to(site_url('connexion'))
            ->with('auth_success', 'Vous avez été déconnecté. À bientôt entre 2006 et 2046 !');
    }

    /**
     * Hall d'entrée : classements, statistiques globales et plan interactif du musée.
     */
    public function hall()
    {
        $visiteur = $this->currentVisiteur();
        if ($visiteur === null) {
            return redirect()->to(site_url('connexion'))
                ->with('auth_success', 'Connectez-vous pour accéder au hall du musée.');
        }

        $visId       = (int) $visiteur->vis_id;
        $avancement  = (int) $visiteur->vis_avancement;
        $activeScore = $this->dbModel->get_active_score($visId);

        $salleEnCours = null;
        if ($avancement >= 1 && $avancement <= 8) {
            $salleEnCours = $this->dbModel->get_salle_by_ordre($avancement);
        }

        return view('affichage_hall', [
            'title'        => 'Hall d\'entrée — Musée Qriosity',
            'visiteur'     => $visiteur,
            'activeScore'  => $activeScore,
            'bestScore'    => $this->dbModel->get_best_score_visiteur($visId),
            'salles'       => $this->dbModel->get_default_salles(),
            'salleEnCours' => $salleEnCours,
            'topVisites'   => $this->dbModel->get_top_visites(10),
            'topScores'    => $this->dbModel->get_top_scores(10),
            'stats'        => $this->dbModel->get_statistiques_hall(),
            'hallMessage'  => $this->session->getFlashdata('hall_message'),
        ]);
    }

    /**
     * Démarre une nouvelle visite (ou reprend la salle en cours si non terminée).
     */
    public function demarrerVisite()
    {
        $visiteur = $this->currentVisiteur();
        if ($visiteur === null) {
            return redirect()->to(site_url('connexion'));
        }

        $visId       = (int) $visiteur->vis_id;
        $avancement  = (int) $visiteur->vis_avancement;
        $activeScore = $this->dbModel->get_active_score($visId);
        $forceNew    = $this->request->getPost('recommencer') === '1';

        if (! $forceNew && $avancement >= 1 && $avancement <= 8 && $activeScore !== null) {
            $salle = $this->dbModel->get_salle_by_ordre($avancement);
            if ($salle !== null) {
                return redirect()->to(site_url('salle/' . (int) $salle->sal_id));
            }
        }

        $this->dbModel->start_new_visit($visId);
        $salle1 = $this->dbModel->get_salle_by_ordre(1);

        if ($salle1 === null) {
            return redirect()->to(site_url('hall'))
                ->with('hall_message', 'Aucune salle par défaut n\'est disponible.');
        }

        return redirect()->to(site_url('salle/' . (int) $salle1->sal_id));
    }

    /**
     * Salle des toilettes : page bonus humoristique sans impact sur le score.
     */
    public function toilettes()
    {
        $visiteur = $this->currentVisiteur();
        if ($visiteur === null) {
            return redirect()->to(site_url('connexion'));
        }

        return view('affichage_toilettes', [
            'title'    => 'Toilettes Quantiques — Musée Qriosity',
            'visiteur' => $visiteur,
        ]);
    }

    /**
     * Redirige le visiteur vers la salle en cours s'il a une visite active, sinon vers le hall.
     */
    private function redirectAfterLogin(object $visiteur)
    {
        $visId      = (int) $visiteur->vis_id;
        $avancement = (int) $visiteur->vis_avancement;

        if ($avancement >= 1 && $avancement <= 8) {
            $activeScore = $this->dbModel->get_active_score($visId);
            $salle       = $this->dbModel->get_salle_by_ordre($avancement);
            if ($activeScore !== null && $salle !== null) {
                return redirect()->to(site_url('salle/' . (int) $salle->sal_id));
            }
        }

        return redirect()->to(site_url('hall'));
    }
}
