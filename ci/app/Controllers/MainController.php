<?php

namespace App\Controllers;
use App\Models\Db_model;

abstract class MainController extends BaseController {
    
    public $model;
    public function __construct() {
        helper('form');
        $this->model = model(Db_model::class);
    }

    abstract protected function getIndex();

    private $menu = [
        "Accueil",
        "Livre d'or",
        "Galerie",
        "Se connecter",
    ];
    private $menu_liens = [
        "",
        "index.php/livreor/afficher",
        "index.php/oeuvre/lister",
        "index.php/compte/connecter",
    ];
    private $menu_organisateur = [
        "Mon profil",
        "Gestion des tickets",
        "Déconnexion",
    ];
    private $menu_liens_organisateur = [
        "index.php/profil/afficher",
        "index.php/ticket/lister",
        "index.php/compte/deconnecter",
    ];
    private $menu_admin = [
        "Mon profil",
        "Comptes/Profils",
        "Déconnexion",
    ];
    private $menu_liens_admin = [
        "index.php/profil/afficher",
        "index.php/compte/lister",
        "index.php/compte/deconnecter",
    ];

    public function display($viewName, $data) {
        $data['menu'] = $this->menu;
        $data['menu_liens'] = $this->menu_liens;
        return $this->_display($viewName, 'templates/haut', 'templates/bas', $data);
    }

    public function display_admin($viewName, $data) {
        $session=session();
        if ($session->has('user') && $session->get('role') == 'A') {
            $data['menu'] = $this->menu_admin;
            $data['menu_liens'] = $this->menu_liens_admin;
            return $this->_display($viewName, 'templates/haut2', 'templates/bas2', $data);
        } else {
            return $this->display('connexion/compte_connecter', ["titre" => "Se connecter"]);
        }
    }

    public function display_organisateur($viewName, $data) {
        $session=session();
        if ($session->has('user') && $session->get('role') == 'O') {
            $data['menu'] = $this->menu_organisateur;
            $data['menu_liens'] = $this->menu_liens_organisateur;
            return $this->_display($viewName, 'templates/haut2', 'templates/bas2', $data);
        } else {
            return $this->display('connexion/compte_connecter', ["titre" => "Se connecter"]);
        }
    }

    private function _display($viewName, $template_haut, $template_bas, $data) {
        if (!isset($data['pageIndex'])) {
            $data['pageIndex'] = $this->getIndex();
        }
        $data['pres'] = $this->model->get_presentation();
        $data['acts_bas'] = $this->model->get_all_actualite(2);
        return view($template_haut, $data)
            . view($viewName)
            . view($template_bas);
    }
}


?>