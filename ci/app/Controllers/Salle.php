<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class Salle extends BaseController
{
    /**
     * Liste blanche des illustrations disponibles pour les salles créées par les visiteurs.
     *
     * @return array<string, string>
     */
    private function allowedVisitorImages(): array
    {
        return [
            'assets/salles/salle1_robodog.svg'    => 'Compagnon robotique',
            'assets/salles/salle2_hoverboard.svg' => 'Hoverboard rétro-futuriste',
            'assets/salles/salle3_myspace.svg'    => 'Archive Web 2006',
            'assets/salles/salle4_win2046.svg'    => 'Interface neurale',
            'assets/salles/salle5_trollface.svg'  => 'Mème temporel',
            'assets/salles/salle6_paix_ia.svg'    => 'Diplomatie IA',
            'assets/salles/salle7_holo.svg'       => 'Textile caméléon',
            'assets/salles/salle8_nanomed.svg'    => 'Scanner médical',
        ];
    }

    /**
     * Affiche une salle (officielle dans l'ordre ou salle publique de visiteur).
     */
    public function afficher(int $salId)
    {
        $visiteur = $this->currentVisiteur();
        if ($visiteur === null) {
            return redirect()->to(site_url('connexion'));
        }

        $salle = $this->dbModel->get_salle($salId);
        if ($salle === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $visId     = (int) $visiteur->vis_id;
        $isDefault = ($salle->vis_id === null && $salle->sal_ordre !== null);

        if (! $isDefault && (int) $salle->sal_publie !== 1 && (int) $salle->vis_id !== $visId) {
            throw PageNotFoundException::forPageNotFound();
        }

        $activeScore = null;
        $nextSalle   = null;
        $claimedIds  = [];

        if ($isDefault) {
            $ordre      = (int) $salle->sal_ordre;
            $avancement = (int) $visiteur->vis_avancement;

            if ($avancement < 1 || $avancement > 8) {
                return redirect()->to(site_url('gardien?retour=ordre'))
                    ->with('gardien_message', 'Vous devez d\'abord lancer une visite depuis le hall d\'entrée.');
            }

            if ($ordre !== $avancement) {
                return redirect()->to(site_url('gardien?retour=ordre'))
                    ->with(
                        'gardien_message',
                        'Il faut impérativement suivre le sens de la visite ! Votre progression vous attend en Salle ' . $avancement . '.'
                    );
            }

            $activeScore = $this->dbModel->get_active_score($visId);
            if ($activeScore === null) {
                $scrId       = $this->dbModel->start_new_visit($visId);
                $activeScore = (object) ['scr_id' => $scrId, 'scr_points' => 0];
            }

            if ($ordre < 8) {
                $nextSalle = $this->dbModel->get_salle_by_ordre($ordre + 1);
            }

            $claimedIds = $this->dbModel->get_claimed_bonuses_for_salle($visId, $salId);
        }

        $scrId     = $activeScore !== null ? (int) $activeScore->scr_id : null;
        $elements  = $this->dbModel->get_elements_salle($salId);
        $questions = $this->dbModel->get_questions_salle_with_choices($salId, $scrId);

        return view('affichage_salle', [
            'title'            => $salle->sal_nom . ' — Musée Qriosity',
            'visiteur'         => $visiteur,
            'salle'            => $salle,
            'isDefault'        => $isDefault,
            'isCreator'        => ($salle->vis_id !== null && (int) $salle->vis_id === $visId),
            'activeScore'      => $activeScore,
            'nextSalle'        => $nextSalle,
            'elements'         => $elements,
            'questions'        => $questions,
            'claimedIds'       => $claimedIds,
            'likesCount'       => $this->dbModel->count_likes_salle($salId),
            'hasLiked'         => $this->dbModel->has_liked_salle($visId, $salId),
            'salleFeedback'    => $this->session->getFlashdata('salle_feedback'),
            'salleError'       => $this->session->getFlashdata('salle_error'),
            'visitorQstNotice' => $this->session->getFlashdata('visitor_qst_notice') ?? [],
        ]);
    }

    /**
     * Valide la réponse à une question QCM de la salle.
     */
    public function repondre(int $salId)
    {
        $visiteur = $this->currentVisiteur();
        if ($visiteur === null) {
            return redirect()->to(site_url('connexion'));
        }

        $salle = $this->dbModel->get_salle($salId);
        if ($salle === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $visId     = (int) $visiteur->vis_id;
        $isDefault = ($salle->vis_id === null && $salle->sal_ordre !== null);

        if ($isDefault && (int) $salle->sal_ordre !== (int) $visiteur->vis_avancement) {
            return redirect()->to(site_url('gardien?retour=ordre'))
                ->with('gardien_message', 'Vous ne pouvez répondre qu\'aux questions de votre salle en cours.');
        }

        $qstId = (int) ($this->request->getPost('qst_id') ?? 0);
        $choix = (int) ($this->request->getPost('choix') ?? 0);

        $question = $this->dbModel->get_question($qstId);
        if ($question === null || (int) $question->sal_id !== $salId || $choix < 1 || $choix > 4) {
            return redirect()->to(site_url('salle/' . $salId))
                ->with('salle_error', 'Veuillez sélectionner l\'une des 4 réponses proposées.');
        }

        $estCorrect = ($choix === (int) $question->qst_reponse);

        if (! $isDefault) {
            $msg = $estCorrect
                ? '🎉 Bonne réponse ! (Les salles de visiteurs sont jouables pour le plaisir et ne comptent pas dans le classement principal.)'
                : '❌ Mauvaise réponse ! Essayez encore ou explorez les autres salles.';

            return redirect()->to(site_url('salle/' . $salId))
                ->with('visitor_qst_notice', [$qstId => ['ok' => $estCorrect, 'msg' => $msg]]);
        }

        $activeScore = $this->dbModel->get_active_score($visId);
        if ($activeScore === null) {
            return redirect()->to(site_url('hall'));
        }

        $scrId = (int) $activeScore->scr_id;
        if ($this->dbModel->has_answered_question($scrId, $qstId)) {
            return redirect()->to(site_url('salle/' . $salId))
                ->with('salle_error', 'Vous avez déjà répondu à cette question lors de cette visite.');
        }

        $points = $estCorrect ? (int) $question->qst_points : 0;
        $this->dbModel->record_question_answer($scrId, $qstId, $choix, $points);

        if ($estCorrect) {
            return redirect()->to(site_url('salle/' . $salId))
                ->with('salle_feedback', '✅ Bonne réponse ! +' . $points . ' points ajoutés à votre score.');
        }

        return redirect()->to(site_url('salle/' . $salId))
            ->with('salle_error', '❌ Mauvaise réponse : 0 point accordé pour cette question.');
    }

    /**
     * Inspection d'un élément de la salle et attribution éventuelle d'un bonus caché (+5 à +20 pts).
     */
    public function bonus(int $salId)
    {
        $visiteur = $this->currentVisiteur();
        if ($visiteur === null) {
            return redirect()->to(site_url('connexion'));
        }

        $salle = $this->dbModel->get_salle($salId);
        if ($salle === null || $salle->vis_id !== null || (int) $salle->sal_ordre !== (int) $visiteur->vis_avancement) {
            return redirect()->to(site_url('gardien?retour=ordre'));
        }

        $eleId   = (int) ($this->request->getPost('ele_id') ?? 0);
        $element = $this->dbModel->get_element_by_id($eleId);
        if ($element === null || (int) $element->sal_id !== $salId) {
            return redirect()->to(site_url('salle/' . $salId));
        }

        $visId       = (int) $visiteur->vis_id;
        $activeScore = $this->dbModel->get_active_score($visId);
        if ($activeScore === null) {
            return redirect()->to(site_url('hall'));
        }

        if ($element->ele_points_bonus !== null) {
            if (! $this->dbModel->has_claimed_bonus($visId, $eleId)) {
                $bonus = (int) $element->ele_points_bonus;
                $this->dbModel->claim_bonus($visId, $eleId, (int) $activeScore->scr_id, $bonus);

                return redirect()->to(site_url('salle/' . $salId))
                    ->with('salle_feedback', '✨ Découverte cachée sur « ' . $element->ele_titre . ' » ! +' . $bonus . ' points bonus !');
            }

            return redirect()->to(site_url('salle/' . $salId))
                ->with('salle_feedback', '🔎 Vous avez déjà collecté le secret caché dans « ' . $element->ele_titre . ' ».');
        }

        return redirect()->to(site_url('salle/' . $salId))
            ->with('salle_feedback', '🖼️ Archive « ' . $element->ele_titre . ' » inspectée : aucun compartiment secret détecté ici.');
    }

    /**
     * Ajoute ou retire un like sur une salle (interdit sur sa propre salle).
     */
    public function like(int $salId)
    {
        $visiteur = $this->currentVisiteur();
        if ($visiteur === null) {
            return redirect()->to(site_url('connexion'));
        }

        $salle = $this->dbModel->get_salle($salId);
        if ($salle === null || (int) $salle->sal_publie !== 1) {
            throw PageNotFoundException::forPageNotFound();
        }

        $visId = (int) $visiteur->vis_id;
        if ($salle->vis_id !== null && (int) $salle->vis_id === $visId) {
            return redirect()->to(site_url('salle/' . $salId))
                ->with('salle_error', 'Vous ne pouvez pas liker votre propre salle.');
        }

        $res = $this->dbModel->toggle_like_salle($visId, $salId);
        $msg = $res['liked'] ? '❤️ Vous aimez désormais cette salle !' : '🤍 Like retiré.';

        return redirect()->to(site_url('salle/' . $salId))
            ->with('salle_feedback', $msg);
    }

    /**
     * Passe à la salle suivante (1 -> 8) ou termine la visite après la salle 8.
     */
    public function suivante(int $salId)
    {
        $visiteur = $this->currentVisiteur();
        if ($visiteur === null) {
            return redirect()->to(site_url('connexion'));
        }

        $salle = $this->dbModel->get_salle($salId);
        if ($salle === null || $salle->vis_id !== null || $salle->sal_ordre === null) {
            return redirect()->to(site_url('hall'));
        }

        $ordre      = (int) $salle->sal_ordre;
        $avancement = (int) $visiteur->vis_avancement;
        if ($ordre !== $avancement) {
            return redirect()->to(site_url('gardien?retour=ordre'))
                ->with('gardien_message', 'Vous devez suivre le sens officiel de la visite.');
        }

        $visId       = (int) $visiteur->vis_id;
        $activeScore = $this->dbModel->get_active_score($visId);

        if ($ordre < 8) {
            $nextOrdre = $ordre + 1;
            $this->dbModel->update_visiteur_avancement($visId, $nextOrdre);
            $nextSalle = $this->dbModel->get_salle_by_ordre($nextOrdre);

            if ($nextSalle !== null) {
                return redirect()->to(site_url('salle/' . (int) $nextSalle->sal_id));
            }
        }

        $points = $activeScore !== null ? (int) $activeScore->scr_points : 0;
        if ($activeScore !== null) {
            $this->dbModel->finish_visit($visId, (int) $activeScore->scr_id);
        } else {
            $this->dbModel->update_visiteur_avancement($visId, 9);
        }

        return redirect()->to(site_url('hall'))
            ->with('hall_message', '🏆 Visite terminée ! Votre score de ' . $points . ' points a été enregistré dans les archives du hall.');
    }

    /**
     * Galerie des salles créées par les visiteurs.
     */
    public function listeVisiteurs()
    {
        $visiteur = $this->currentVisiteur();
        if ($visiteur === null) {
            return redirect()->to(site_url('connexion'));
        }

        return view('affichage_salles_visiteurs', [
            'title'         => 'Salles des visiteurs — Musée Qriosity',
            'visiteur'      => $visiteur,
            'sallesPublic'  => $this->dbModel->get_visitor_salles(),
            'mesSalles'     => $this->dbModel->get_salles_by_visiteur((int) $visiteur->vis_id),
            'message'       => $this->session->getFlashdata('visiteur_salle_msg'),
        ]);
    }

    /**
     * Crée et publie immédiatement une salle de visiteur.
     */
    public function creer()
    {
        $visiteur = $this->currentVisiteur();
        if ($visiteur === null) {
            return redirect()->to(site_url('connexion'));
        }

        $erreur = null;
        $old    = ['nom' => '', 'theme' => '', 'description' => ''];

        if ($this->request->is('post')) {
            $nom         = trim((string) ($this->request->getPost('nom') ?? ''));
            $theme       = trim((string) ($this->request->getPost('theme') ?? ''));
            $description = trim((string) ($this->request->getPost('description') ?? ''));

            $old = ['nom' => $nom, 'theme' => $theme, 'description' => $description];

            if (mb_strlen($nom) < 3 || mb_strlen($nom) > 128) {
                $erreur = 'Le nom de la salle doit contenir entre 3 et 128 caractères.';
            } elseif (mb_strlen($theme) < 3 || mb_strlen($theme) > 255) {
                $erreur = 'Le thème doit contenir entre 3 et 255 caractères.';
            } else {
                $salId = $this->dbModel->create_visitor_salle((int) $visiteur->vis_id, $nom, $theme, $description);

                return redirect()->to(site_url('salle/' . $salId . '/gerer'))
                    ->with('gerer_msg', '🎉 Votre salle est créée et publiée ! Ajoutez-y maintenant des éléments et des questions QCM.');
            }
        }

        return view('affichage_creer_salle', [
            'title'    => 'Créer une salle — Musée Qriosity',
            'visiteur' => $visiteur,
            'erreur'   => $erreur,
            'old'      => $old,
        ]);
    }

    /**
     * Interface de gestion d'une salle créée par le visiteur connecté.
     */
    public function gerer(int $salId)
    {
        $visiteur = $this->currentVisiteur();
        if ($visiteur === null) {
            return redirect()->to(site_url('connexion'));
        }

        $salle = $this->getOwnedVisitorSalle($salId, (int) $visiteur->vis_id);

        return view('affichage_gerer_salle', [
            'title'         => 'Gérer ma salle — ' . $salle->sal_nom,
            'visiteur'      => $visiteur,
            'salle'         => $salle,
            'elements'      => $this->dbModel->get_elements_salle($salId),
            'questions'     => $this->dbModel->get_questions_salle_with_choices($salId),
            'allowedImages' => $this->allowedVisitorImages(),
            'message'       => $this->session->getFlashdata('gerer_msg'),
            'erreur'        => $this->session->getFlashdata('gerer_err'),
        ]);
    }

    /**
     * Ajoute un élément visuel à une salle possédée par le visiteur.
     */
    public function ajouterElement(int $salId)
    {
        $visiteur = $this->currentVisiteur();
        if ($visiteur === null) {
            return redirect()->to(site_url('connexion'));
        }

        $this->getOwnedVisitorSalle($salId, (int) $visiteur->vis_id);

        $titre       = trim((string) ($this->request->getPost('titre') ?? ''));
        $description = trim((string) ($this->request->getPost('description') ?? ''));
        $image       = trim((string) ($this->request->getPost('image') ?? ''));

        $images = $this->allowedVisitorImages();
        if (! array_key_exists($image, $images)) {
            $image = array_key_first($images);
        }

        if (mb_strlen($titre) < 2 || mb_strlen($titre) > 128 || $description === '') {
            return redirect()->to(site_url('salle/' . $salId . '/gerer'))
                ->with('gerer_err', 'Veuillez renseigner un titre (2 à 128 caractères) et une description pour l\'élément.');
        }

        $this->dbModel->add_element_salle($salId, $image, $titre, $description);

        return redirect()->to(site_url('salle/' . $salId . '/gerer'))
            ->with('gerer_msg', '🖼️ Élément ajouté à votre salle !');
    }

    /**
     * Ajoute une question QCM (4 choix) à une salle possédée par le visiteur.
     */
    public function ajouterQuestion(int $salId)
    {
        $visiteur = $this->currentVisiteur();
        if ($visiteur === null) {
            return redirect()->to(site_url('connexion'));
        }

        $this->getOwnedVisitorSalle($salId, (int) $visiteur->vis_id);

        $texte   = trim((string) ($this->request->getPost('texte') ?? ''));
        $reponse = (int) ($this->request->getPost('reponse') ?? 0);
        $choix   = [];

        for ($i = 1; $i <= 4; $i++) {
            $val = trim((string) ($this->request->getPost('choix_' . $i) ?? ''));
            if ($val === '' || mb_strlen($val) > 255) {
                return redirect()->to(site_url('salle/' . $salId . '/gerer'))
                    ->with('gerer_err', 'Les 4 choix de réponse doivent être remplis (255 caractères max).');
            }
            $choix[$i] = $val;
        }

        if ($texte === '' || $reponse < 1 || $reponse > 4) {
            return redirect()->to(site_url('salle/' . $salId . '/gerer'))
                ->with('gerer_err', 'Veuillez saisir l\'énoncé et indiquer la bonne réponse (1 à 4).');
        }

        $this->dbModel->add_question_salle($salId, $texte, $reponse, $choix);

        return redirect()->to(site_url('salle/' . $salId . '/gerer'))
            ->with('gerer_msg', '❓ Question QCM ajoutée à votre salle !');
    }

    /**
     * Supprime une salle créée par le visiteur (cascade sur ses données filles).
     */
    public function supprimer(int $salId)
    {
        $visiteur = $this->currentVisiteur();
        if ($visiteur === null) {
            return redirect()->to(site_url('connexion'));
        }

        $this->getOwnedVisitorSalle($salId, (int) $visiteur->vis_id);
        $this->dbModel->delete_visitor_salle($salId, (int) $visiteur->vis_id);

        return redirect()->to(site_url('salles-visiteurs'))
            ->with('visiteur_salle_msg', '🗑️ Votre salle a bien été supprimée.');
    }

    /**
     * Vérifie qu'une salle existe et appartient bien au visiteur connecté.
     */
    private function getOwnedVisitorSalle(int $salId, int $visId): object
    {
        $salle = $this->dbModel->get_salle($salId);
        if ($salle === null || $salle->vis_id === null || (int) $salle->vis_id !== $visId) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $salle;
    }
}
