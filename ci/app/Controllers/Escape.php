<?php

namespace App\Controllers;

class Escape extends BaseController
{
    public function index()
    {
        return view('escape/etape1');
    }

    // Accessible via : votre-site.fr/escape/verifier
    public function verifier()
    {
        $motSecret = 'AMAN-QRIOSITY-2046';
        $saisie = strtoupper(trim($this->request->getPost('mot') ?? ''));

        if ($saisie === $motSecret) {
            return $this->response->setJSON([
                'succes'  => true,
                'message' => '✅ Mot secret validé ! Archive de 2046 restaurée.'
            ]);
        }

        return $this->response->setJSON([
            'succes'  => false,
            'message' => '❌ Accès refusé : continuez de chercher dans l\'ombre...'
        ]);
    }


    public function etape2()
    {
        return view('escape/etape2');
    }

    public function verifier2()
    {
        $motSecret = 'AMAN-2046';
        $saisie = strtoupper(trim($this->request->getPost('mot') ?? ''));

        if ($saisie === $motSecret) {
            return $this->response->setJSON([
                'succes'  => true,
                'message' => '🏆 Transmission décodée ! Toutes les archives de 2046 sont restaurées.'
            ]);
        }

        return $this->response->setJSON([
            'succes'  => false,
            'message' => '❌ Signal incorrect. Réécoutez les bips courts (.) et longs (-).'
        ]);
    }
}
