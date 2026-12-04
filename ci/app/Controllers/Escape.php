<?php

namespace App\Controllers;

class Escape extends BaseController
{
    public function index()
    {
        return view('escape/etape1', [
            'title'  => 'Énigme 1 : Archives Camouflées — Musée Qriosity',
            'escape' => true,
        ]);
    }

    public function verifier()
    {
        $motSecret = 'AMAN-QRIOSITY-2046';
        $saisie    = strtoupper(trim((string) ($this->request->getPost('mot') ?? '')));

        if ($saisie === $motSecret) {
            return $this->jsonEscape(true, '✅ Mot secret validé ! Archive de 2046 restaurée.');
        }

        return $this->jsonEscape(false, '❌ Accès refusé : continuez de chercher dans l\'ombre...');
    }

    public function etape2()
    {
        return view('escape/etape2', [
            'title'  => 'Énigme 2 : Signal Temporel — Musée Qriosity',
            'escape' => true,
        ]);
    }

    public function verifier2()
    {
        $motSecret = 'AMAN-2046';
        $saisie    = strtoupper(trim((string) ($this->request->getPost('mot') ?? '')));

        if ($saisie === $motSecret) {
            return $this->jsonEscape(true, '🏆 Transmission décodée ! Toutes les archives de 2046 sont restaurées.');
        }

        return $this->jsonEscape(false, '❌ Signal incorrect. Réécoutez les bips courts (.) et longs (-).');
    }

    public function etape3()
    {
        return view('escape/etape3', [
            'title'  => 'Énigme 3 : Intrusion dans le Coffre — Musée Qriosity',
            'escape' => true,
        ]);
    }

    public function verifier3()
    {
        $ipAttaquant = '10.0.42.99';
        $saisie      = trim((string) ($this->request->getPost('mot') ?? ''));

        if ($saisie === $ipAttaquant) {
            return $this->jsonEscape(true, '🏆 Intrusion neutralisée ! Passez maintenant à l\'ultime verrou.');
        }

        return $this->jsonEscape(false, '❌ Adresse IP incorrecte. Repérez la ligne avec le statut BYPASS_AUTH.');
    }

    public function etape4()
    {
        return view('escape/etape4', [
            'title'  => 'Énigme 4 : Le Sceau Final — Musée Qriosity',
            'escape' => true,
        ]);
    }

    public function verifier4()
    {
        $motSecret = 'AMAN';
        $saisie    = strtoupper(trim((string) ($this->request->getPost('mot') ?? '')));

        if ($saisie === $motSecret) {
            return $this->jsonEscape(true, '🏆 Sceau AMAN déverrouillé ! Toutes les archives du Musée Qriosity sont sauvées.');
        }

        return $this->jsonEscape(false, '❌ Signature incorrecte. Observez la longueur des arcs verts du logo (court = . et long = -).');
    }

    private function jsonEscape(bool $succes, string $message)
    {
        return $this->response->setJSON([
            'succes'     => $succes,
            'message'    => $message,
            'csrf_token' => csrf_token(),
            'csrf_hash'  => csrf_hash(),
        ]);
    }
}
