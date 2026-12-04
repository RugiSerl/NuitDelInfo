<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

class Gardien extends BaseController
{
    public function index(): string
    {
        $session = session();

        $data = [
            'escape'         => false,
            'message_retour' => $session->getFlashdata('message_retour'),
            'erreur'         => $session->getFlashdata('erreur_gardien'),
        ];

        return view('affichage_gardient', $data);
    }

    public function verifier(): RedirectResponse
    {
        $session = session();
        $reponse = trim((string) $this->request->getPost('reponse_gardien'));

        // Réponse attendue côté serveur uniquement (jamais envoyée au JS)
        if ($reponse === '2046') {
            $session->set('gardien_valide', true);
            $session->regenerate();

            return redirect()->to(site_url('connexion'));
        }

        $session->setFlashdata('erreur_gardien', 'Réponse incorrecte. Observe bien l’entrée du musée.');

        return redirect()->to(site_url('gardien'));
    }
}