<?php

namespace App\Controllers;

class Musee extends BaseController
{
    public function galerie3d(): string
    {
        return view('salle');
    }
}