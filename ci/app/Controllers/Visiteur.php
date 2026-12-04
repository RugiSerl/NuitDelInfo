<?php
namespace App\Controllers;
use App\Models\Db_model;
use CodeIgniter\Exceptions\PageNotFoundException;
class Visiteur extends BaseController {

    public function creer() {
        return view('affichage_inscription', []);
    }
}
?>