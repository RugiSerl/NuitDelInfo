<?php

namespace App\Controllers;

use App\Models\Db_model;
use CodeIgniter\HTTP\RedirectResponse;

class Gardien extends BaseController
{
    protected Db_model $dbModel;

    public function __construct()
    {
        $this->dbModel = new Db_model();
    }

    public function index(): string
    {
        $session = session();

        $visId        = $session->get('vis_id');
        $visiteur     = null;
        $salleEnCours = null;

        if (! empty($visId) && method_exists($this->dbModel, 'getVisiteurParId')) {
            $visiteur = $this->dbModel->getVisiteurParId((int) $visId);

            if ($visiteur !== null && (int) ($visiteur->vis_avancement ?? 0) >= 1 && method_exists($this->dbModel, 'getSalleParOrdre')) {
                $salleEnCours = $this->dbModel->getSalleParOrdre((int) $visiteur->vis_avancement);
            }
        }

        $retour  = (string) ($session->getFlashdata('retour') ?? $this->request->getGet('retour') ?? '');
        $depuis  = (string) ($session->getFlashdata('depuis') ?? $this->request->getGet('depuis') ?? '');
        $message = (string) ($session->getFlashdata('message') ?? $session->getFlashdata('message_retour') ?? '');
        $erreur  = (string) ($session->getFlashdata('erreur') ?? $session->getFlashdata('erreur_gardien') ?? '');

        $data = [
            'escape'       => false,
            'retour'       => $retour,
            'depuis'       => $depuis,
            'message'      => $message,
            'erreur'       => $erreur,
            'visiteur'     => $visiteur,
            'salleEnCours' => $salleEnCours,
        ];

        return view('affichage_gardien', $data);
    }

    public function verifier(): RedirectResponse
    {
        $session = session();
        $reponse = trim((string) ($this->request->getPost('reponse') ?? ''));

        if ($reponse === '2046') {
            $session->set('gardien_valide', true);
            $session->regenerate();

            if (! empty($session->get('connecte')) && ! empty($session->get('vis_id'))) {
                return redirect()->to(site_url('hall'));
            }

            return redirect()->to(site_url('visiteur/connecter'));
        }

        $session->setFlashdata(
            'erreur',
            'Mauvaise réponse ! Observe bien l’horizon (2006 – 2046) gravé à l’entrée du musée.'
        );

        return redirect()->to(site_url('gardien'));
    }
}